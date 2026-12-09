<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CalculateQuotationRequest;
use App\Http\Requests\Admin\StoreQuotationRequest;
use App\Http\Requests\Admin\UpdateQuotationRequest;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Quotation;
use App\Models\QuotationTemplate;
use App\Models\TaxRate;
use App\Mail\QuotationMail;
use App\Models\TermsCondition;
use App\Services\ActivityLogger;
use App\Services\CompanyMailer;
use App\Services\QuotationCalculationService;
use App\Services\QuotationNumberService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class QuotationController extends Controller
{
    public function __construct(
        private readonly QuotationCalculationService $calculationService,
        private readonly QuotationNumberService $numberService,
    ) {
    }

    public function index(Request $request): View
    {
        $quotations = Quotation::query()
            ->with('customer')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%'.$request->string('search').'%';
                $q->where(function ($sub) use ($term) {
                    $sub->where('quotation_number', 'like', $term)
                        ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', $term));
                });
            })
            ->when($request->filled('date_from'), fn ($q) => $q->whereDate('quotation_date', '>=', $request->date('date_from')))
            ->when($request->filled('date_to'), fn ($q) => $q->whereDate('quotation_date', '<=', $request->date('date_to')))
            ->latest('quotation_date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $statusCounts = Quotation::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.quotations.index', compact('quotations', 'statusCounts'));
    }

    public function create(): View
    {
        return view('admin.quotations.builder', $this->builderData());
    }

    public function store(StoreQuotationRequest $request): RedirectResponse
    {
        $quotation = DB::transaction(function () use ($request) {
            $customer = Customer::findOrFail($request->integer('customer_id'));
            $company = $customer->company;

            $calculated = $this->calculationService->recalculate($request->input('items'), $request->only(['discount_type', 'discount_value', 'shipping']));

            $quotation = Quotation::create([
                'company_id' => $company->id,
                'customer_id' => $customer->id,
                'quotation_template_id' => $request->input('quotation_template_id'),
                'quotation_number' => $this->numberService->generate($company),
                'quotation_date' => $request->date('quotation_date'),
                'valid_until' => $request->date('valid_until'),
                'subject' => $request->input('subject'),
                'reference' => $request->input('reference'),
                'currency' => $company->currency,
                'notes' => $request->input('notes'),
                'status' => 'draft',
                'created_by' => $request->user()->id,
                'updated_by' => $request->user()->id,
                ...$this->totalsFromCalculation($calculated),
            ]);

            $this->syncItems($quotation, $calculated['items'], $request->input('items'));
            $this->syncTerms($quotation, $request->input('term_ids', []));

            return $quotation;
        });

        return redirect()->route('admin.quotations.show', $quotation)->with('success', 'Quotation created successfully.');
    }

    public function calculate(CalculateQuotationRequest $request): JsonResponse
    {
        $calculated = $this->calculationService->recalculate(
            $request->input('items', []),
            $request->only(['discount_type', 'discount_value', 'shipping'])
        );

        return response()->json($calculated);
    }

    public function show(Quotation $quotation): View
    {
        $quotation->load(['company', 'customer', 'template', 'items.taxRate', 'items.options', 'items.item', 'terms', 'creator', 'salesOrders', 'invoices']);

        return view('admin.quotations.show', compact('quotation'));
    }

    public function edit(Quotation $quotation): View|RedirectResponse
    {
        if (! $quotation->isEditable()) {
            return redirect()->route('admin.quotations.show', $quotation)->with('error', 'Only draft quotations can be edited.');
        }

        $quotation->load(['items.item', 'items.options', 'terms', 'template']);

        return view('admin.quotations.builder', array_merge($this->builderData(), ['quotation' => $quotation]));
    }

    public function update(UpdateQuotationRequest $request, Quotation $quotation): RedirectResponse
    {
        if (! $quotation->isEditable()) {
            return redirect()->route('admin.quotations.show', $quotation)->with('error', 'Only draft quotations can be edited.');
        }

        DB::transaction(function () use ($request, $quotation) {
            $calculated = $this->calculationService->recalculate($request->input('items'), $request->only(['discount_type', 'discount_value', 'shipping']));

            $templateId = $request->input('quotation_template_id');
            if ($templateId === null && $quotation->template?->company_id === null) {
                $templateId = $quotation->template?->id;
            }

            $quotation->update([
                'customer_id' => $request->integer('customer_id'),
                'quotation_template_id' => $templateId,
                'quotation_date' => $request->date('quotation_date'),
                'valid_until' => $request->date('valid_until'),
                'subject' => $request->input('subject'),
                'reference' => $request->input('reference'),
                'notes' => $request->input('notes'),
                'updated_by' => $request->user()->id,
                ...$this->totalsFromCalculation($calculated),
            ]);

            $quotation->items()->delete();
            $this->syncItems($quotation, $calculated['items'], $request->input('items'));
            $legacyTermIds = $quotation->terms()->whereNull('terms_conditions.company_id')->pluck('terms_conditions.id')->all();
            $this->syncTerms($quotation, array_unique([...$request->input('term_ids', []), ...$legacyTermIds]));
        });

        return redirect()->route('admin.quotations.show', $quotation)->with('success', 'Quotation updated successfully.');
    }

    public function destroy(Quotation $quotation): RedirectResponse
    {
        if (! in_array($quotation->status, ['draft', 'cancelled'], true)) {
            return back()->with('error', 'Only draft or cancelled quotations can be deleted.');
        }

        $quotation->delete();

        return redirect()->route('admin.quotations.index')->with('success', 'Quotation deleted successfully.');
    }

    public function duplicate(Request $request, Quotation $quotation): RedirectResponse
    {
        $quotation->load('items.options', 'terms');

        $newQuotation = DB::transaction(function () use ($request, $quotation) {
            $company = $quotation->company;

            $copy = Quotation::create([
                'company_id' => $company->id,
                'customer_id' => $quotation->customer_id,
                'quotation_template_id' => $quotation->quotation_template_id,
                'quotation_number' => $this->numberService->generate($company),
                'quotation_date' => now()->toDateString(),
                'valid_until' => now()->addDays(15)->toDateString(),
                'subject' => $quotation->subject,
                'reference' => $quotation->reference,
                'currency' => $quotation->currency,
                'notes' => $quotation->notes,
                'subtotal' => $quotation->subtotal,
                'discount_type' => $quotation->discount_type,
                'discount_value' => $quotation->discount_value,
                'discount_amount' => $quotation->discount_amount,
                'tax_total' => $quotation->tax_total,
                'shipping' => $quotation->shipping,
                'round_off' => $quotation->round_off,
                'grand_total' => $quotation->grand_total,
                'status' => 'draft',
                'created_by' => $request->user()->id,
                'updated_by' => $request->user()->id,
            ]);

            foreach ($quotation->items as $item) {
                $newItem = $copy->items()->create($item->only([
                    'item_id', 'name', 'description', 'quantity', 'unit', 'unit_price',
                    'discount_type', 'discount_value', 'discount_amount', 'tax_rate_id',
                    'tax_rate_snapshot', 'tax_amount', 'total', 'sort_order',
                ]));

                foreach ($item->options as $option) {
                    $newItem->options()->create($option->only(['custom_field_id', 'label', 'value', 'sort_order']));
                }
            }

            $copy->terms()->sync(
                $quotation->terms->mapWithKeys(fn ($term, $index) => [$term->id => ['sort_order' => $index]])->toArray()
            );

            return $copy;
        });

        return redirect()->route('admin.quotations.edit', $newQuotation)->with('success', 'Quotation duplicated as a new draft.');
    }

    public function sendEmail(Request $request, Quotation $quotation): RedirectResponse
    {
        $request->validate(['message' => ['nullable', 'string', 'max:2000']]);

        abort_unless($quotation->customer->email, 422, 'This customer has no email address on file.');

        $quotation->load(['company', 'customer', 'template', 'items.taxRate', 'items.options', 'terms']);

        $message = $request->input('message') ?: "Please find attached quotation {$quotation->quotation_number}. You can view, accept or reject it online using the link below.";

        Mail::mailer(CompanyMailer::mailerFor($quotation->company))
            ->to($quotation->customer->email)
            ->send(new QuotationMail($quotation, $message));

        if ($quotation->status === 'draft') {
            $quotation->update(['status' => 'sent', 'sent_at' => now()]);
        }

        ActivityLogger::log('emailed', 'quotations', $quotation, description: "Emailed quotation {$quotation->quotation_number} to {$quotation->customer->email}");

        return back()->with('success', 'Quotation emailed to '.$quotation->customer->email.'.');
    }

    public function updateStatus(Request $request, Quotation $quotation): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'in:draft,sent,viewed,accepted,rejected,expired,cancelled'],
            'rejection_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $status = $request->string('status')->toString();
        $updates = ['status' => $status, 'updated_by' => $request->user()->id];

        match ($status) {
            'sent' => $updates['sent_at'] = $quotation->sent_at ?? now(),
            'accepted' => $updates['accepted_at'] = now(),
            'rejected' => $updates += ['rejected_at' => now(), 'rejection_reason' => $request->input('rejection_reason')],
            default => null,
        };

        $quotation->update($updates);

        $actionLabels = ['sent' => 'sent', 'accepted' => 'accepted', 'rejected' => 'rejected', 'viewed' => 'viewed', 'expired' => 'expired', 'cancelled' => 'cancelled'];
        if (isset($actionLabels[$status])) {
            ActivityLogger::log(
                $actionLabels[$status],
                'quotations',
                $quotation,
                description: "Quotation {$quotation->quotation_number} marked as {$status}"
            );
        }

        return back()->with('success', 'Quotation status updated to '.ucfirst($status).'.');
    }

    private function builderData(): array
    {
        return [
            'customers' => Customer::where('status', true)->orderBy('name')->get(),
            'categories' => Category::where('status', true)->with(['modules' => fn ($q) => $q->where('status', true)])->orderBy('name')->get(),
            'catalogItems' => \App\Models\Item::where('status', true)->orderBy('name')->get(['id', 'category_id', 'module_id', 'name']),
            'taxRates' => TaxRate::where('status', true)->orderBy('name')->get(),
            'templates' => QuotationTemplate::where('status', true)->orderByDesc('is_default')->get(),
            'terms' => TermsCondition::where('status', true)->orderBy('type')->get(),
        ];
    }

    private function totalsFromCalculation(array $calculated): array
    {
        return [
            'subtotal' => $calculated['subtotal'],
            'discount_type' => $calculated['discount_type'],
            'discount_value' => $calculated['discount_value'],
            'discount_amount' => $calculated['discount_amount'],
            'tax_total' => $calculated['tax_total'],
            'shipping' => $calculated['shipping'],
            'round_off' => $calculated['round_off'],
            'grand_total' => $calculated['grand_total'],
        ];
    }

    private function syncItems(Quotation $quotation, array $calculatedItems, array $rawItems): void
    {
        foreach ($calculatedItems as $index => $line) {
            $quotationItem = $quotation->items()->create($line);

            foreach ($rawItems[$index]['options'] ?? [] as $optIndex => $option) {
                if (empty($option['label'])) {
                    continue;
                }

                $quotationItem->options()->create([
                    'custom_field_id' => $option['custom_field_id'] ?? null,
                    'label' => $option['label'],
                    'value' => $option['value'] ?? null,
                    'sort_order' => $optIndex,
                ]);
            }
        }
    }

    private function syncTerms(Quotation $quotation, array $termIds): void
    {
        $sync = [];
        foreach (array_values($termIds) as $index => $termId) {
            $sync[$termId] = ['sort_order' => $index];
        }
        $quotation->terms()->sync($sync);
    }
}
