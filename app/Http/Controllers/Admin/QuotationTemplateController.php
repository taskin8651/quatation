<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreQuotationTemplateRequest;
use App\Http\Requests\Admin\UpdateQuotationTemplateRequest;
use App\Models\QuotationTemplate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuotationTemplateController extends Controller
{
    public function index(): View
    {
        $templates = QuotationTemplate::orderByDesc('is_default')->orderBy('name')->paginate(15);

        return view('admin.quotation-templates.index', compact('templates'));
    }

    public function create(): View
    {
        return view('admin.quotation-templates.create', ['template' => new QuotationTemplate]);
    }

    public function store(StoreQuotationTemplateRequest $request): RedirectResponse
    {
        $data = $this->prepare($request);

        $template = QuotationTemplate::create($data);
        $this->handleDefault($request, $template);

        return redirect()->route('admin.quotation-templates.index')->with('success', 'Template created successfully.');
    }

    public function edit(Request $request, QuotationTemplate $quotationTemplate): View
    {
        $this->ensureAccess($request, $quotationTemplate);

        return view('admin.quotation-templates.edit', ['template' => $quotationTemplate]);
    }

    public function update(UpdateQuotationTemplateRequest $request, QuotationTemplate $quotationTemplate): RedirectResponse
    {
        $this->ensureAccess($request, $quotationTemplate);

        $data = $this->prepare($request);

        $quotationTemplate->update($data);
        $this->handleDefault($request, $quotationTemplate);

        return redirect()->route('admin.quotation-templates.index')->with('success', 'Template updated successfully.');
    }

    public function destroy(Request $request, QuotationTemplate $quotationTemplate): RedirectResponse
    {
        $this->ensureAccess($request, $quotationTemplate);

        $quotationTemplate->delete();

        return redirect()->route('admin.quotation-templates.index')->with('success', 'Template deleted successfully.');
    }

    private function ensureAccess(Request $request, QuotationTemplate $quotationTemplate): void
    {
        abort_unless(
            $request->user()->isSuperAdmin() || $quotationTemplate->company_id === $request->user()->company_id,
            403,
            'You cannot modify a shared default template.'
        );
    }

    private function prepare(Request $request): array
    {
        return [
            'name' => $request->input('name'),
            'layout' => $request->input('layout'),
            'config' => [
                'primary_color' => $request->input('config.primary_color', '#4f46e5'),
                'font' => $request->input('config.font', 'Inter, sans-serif'),
                'show_bank_details' => $request->boolean('config.show_bank_details', true),
                'show_signature' => $request->boolean('config.show_signature', true),
                'show_notes' => $request->boolean('config.show_notes', true),
            ],
            'is_default' => $request->boolean('is_default'),
            'status' => $request->boolean('status', true),
        ];
    }

    private function handleDefault(Request $request, QuotationTemplate $template): void
    {
        if ($request->boolean('is_default')) {
            // Scoped to the same owner (a company's own templates, or the
            // shared/system set) so marking one default never flips the
            // default flag on a template that belongs to another company.
            QuotationTemplate::where('company_id', $template->company_id)
                ->where('id', '!=', $template->id)
                ->update(['is_default' => false]);
        }
    }
}
