<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreItemRequest;
use App\Http\Requests\Admin\UpdateItemRequest;
use App\Models\Category;
use App\Models\CustomField;
use App\Models\Item;
use App\Models\ItemCustomField;
use App\Models\Module;
use App\Models\TaxRate;
use App\Services\PricingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(Request $request): View
    {
        $items = Item::query()
            ->with(['category', 'module'])
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%'.$request->string('search').'%';
                $q->where(function ($sub) use ($term) {
                    $sub->where('name', 'like', $term)->orWhere('sku', 'like', $term);
                });
            })
            ->when($request->filled('category_id'), fn ($q) => $q->where('category_id', $request->integer('category_id')))
            ->when($request->filled('type'), fn ($q) => $q->where('item_type', $request->string('type')))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('admin.items.index', compact('items', 'categories'));
    }

    public function create(): View
    {
        return view('admin.items.create', array_merge($this->formData(), [
            'item' => new Item,
            'assignedFieldIds' => [],
        ]));
    }

    public function store(StoreItemRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);
        $data['status'] = $request->boolean('status', true);
        $data['created_by'] = $request->user()->id;
        $data['company_id'] = Category::findOrFail($data['category_id'])->company_id;
        unset($data['custom_field_ids'], $data['tiers']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products/images', 'local');
        }

        $item = Item::create($data);
        $this->syncCustomFields($item, $request->input('custom_field_ids', []));
        $this->syncTiers($item, $request->input('tiers', []));

        return redirect()->route('admin.items.index')->with('success', 'Item created successfully.');
    }

    public function edit(Request $request, Item $item): View
    {
        $this->ensureAccess($request, $item);

        $item->load(['prices', 'customFieldAssignments']);
        $assignedFieldIds = $item->customFieldAssignments()->pluck('custom_field_id')->all();

        return view('admin.items.edit', array_merge($this->formData(), [
            'item' => $item,
            'assignedFieldIds' => $assignedFieldIds,
        ]));
    }

    public function update(UpdateItemRequest $request, Item $item): RedirectResponse
    {
        $this->ensureAccess($request, $item);

        $data = $request->validated();
        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);
        $data['status'] = $request->boolean('status', true);
        unset($data['custom_field_ids'], $data['tiers']);

        if ($request->hasFile('image')) {
            if ($item->image) {
                Storage::disk('local')->delete($item->image);
            }
            $data['image'] = $request->file('image')->store('products/images', 'local');
        }

        $item->update($data);
        $this->syncCustomFields($item, $request->input('custom_field_ids', []));
        $this->syncTiers($item, $request->input('tiers', []));

        return redirect()->route('admin.items.index')->with('success', 'Item updated successfully.');
    }

    public function destroy(Request $request, Item $item): RedirectResponse
    {
        $this->ensureAccess($request, $item);

        $item->delete();

        return redirect()->route('admin.items.index')->with('success', 'Item deleted successfully.');
    }

    private function ensureAccess(Request $request, Item $item): void
    {
        abort_unless(
            $request->user()->isSuperAdmin() || $item->company_id === $request->user()->company_id,
            403,
            'You cannot modify a shared default item.'
        );
    }

    /**
     * Used by the quotation builder to fetch an item's price, tax and
     * dynamic custom fields without a full page reload.
     */
    public function details(Item $item, PricingService $pricingService): JsonResponse
    {
        $item->load(['taxRate', 'prices']);

        return response()->json([
            'id' => $item->id,
            'name' => $item->name,
            'description' => $item->short_description,
            'unit' => $item->unit,
            'base_price' => (float) $item->base_price,
            'price_at_qty_1' => $pricingService->resolvePrice($item, 1),
            'tax_rate_id' => $item->tax_rate_id,
            'tax_rate' => $item->taxRate ? (float) $item->taxRate->rate : 0,
            'tiers' => $item->prices->map(fn ($p) => [
                'min_qty' => $p->min_qty,
                'max_qty' => $p->max_qty,
                'price' => (float) $p->price,
            ]),
            'custom_fields' => $item->resolveCustomFields()->map(fn (CustomField $field) => [
                'id' => $field->id,
                'label' => $field->label,
                'name' => $field->name,
                'field_type' => $field->field_type,
                'is_required' => $field->is_required,
                'default_value' => $field->default_value,
                'options' => $field->options->map(fn ($o) => ['label' => $o->label, 'value' => $o->value]),
            ]),
        ]);
    }

    private function formData(): array
    {
        return [
            'categories' => Category::where('status', true)->with('modules')->orderBy('name')->get(),
            'taxRates' => TaxRate::where('status', true)->orderBy('name')->get(),
            'customFields' => CustomField::where('status', true)->orderBy('label')->get(),
        ];
    }

    private function syncCustomFields(Item $item, array $customFieldIds): void
    {
        $item->customFieldAssignments()->delete();

        foreach (array_values($customFieldIds) as $index => $customFieldId) {
            ItemCustomField::create([
                'fieldable_type' => Item::class,
                'fieldable_id' => $item->id,
                'custom_field_id' => $customFieldId,
                'sort_order' => $index,
            ]);
        }
    }

    private function syncTiers(Item $item, array $tiers): void
    {
        $item->prices()->delete();

        foreach ($tiers as $index => $tier) {
            if (empty($tier['min_qty']) || $tier['price'] === null || $tier['price'] === '') {
                continue;
            }

            $item->prices()->create([
                'min_qty' => $tier['min_qty'],
                'max_qty' => $tier['max_qty'] ?? null,
                'price' => $tier['price'],
                'sort_order' => $index,
            ]);
        }
    }
}
