@extends('layouts.admin')

@php $editing = isset($quotation); @endphp

@section('title', $editing ? 'Edit Quotation' : 'New Quotation')
@section('page-title', $editing ? 'Edit Quotation' : 'New Quotation')

@section('content')
    <div class="page-hero mb-4">
        <div class="hero-content d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <a href="{{ $editing ? route('admin.quotations.show', $quotation) : route('admin.quotations.index') }}" class="text-white text-decoration-none d-inline-flex align-items-center gap-1 mb-2 opacity-75" style="font-size:.8rem;">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
                <h3 class="fw-bold mb-1"><i class="bi bi-file-earmark-text me-1"></i>{{ $editing ? 'Edit Quotation' : 'New Quotation' }}</h3>
                <p class="mb-0 opacity-90">{{ $editing ? 'Editable while still a draft.' : 'Build a quotation with live, server-verified totals.' }}</p>
            </div>
            <div class="pos-hero-stat text-center">
                <div class="fs-5 fw-bold tnum lh-1" id="hero-grandtotal">₹0.00</div>
                <div class="small opacity-75">Grand Total</div>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ $editing ? route('admin.quotations.update', $quotation) : route('admin.quotations.store') }}" id="quotation-form">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="row">
            <div class="col-xl-8">
                <div class="card mb-3">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3"><i class="bi bi-info-circle me-1 text-primary"></i>Quotation Details</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Customer <span class="text-danger">*</span></label>
                                <select name="customer_id" class="form-select ts-select @error('customer_id') is-invalid @enderror" data-placeholder="Search customers..." required>
                                    <option value="">Select customer</option>
                                    @foreach ($customers as $customer)
                                        <option value="{{ $customer->id }}" {{ old('customer_id', $quotation->customer_id ?? '') == $customer->id ? 'selected' : '' }}>
                                            {{ $customer->name }} @if($customer->company_name) ({{ $customer->company_name }}) @endif
                                        </option>
                                    @endforeach
                                </select>
                                @error('customer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Template</label>
                                <select name="quotation_template_id" class="form-select">
                                    <option value="">{{ isset($quotation) && $quotation->template && $quotation->template->company_id === null ? 'Keep saved template' : 'Default' }}</option>
                                    @foreach ($templates as $template)
                                        <option value="{{ $template->id }}" {{ old('quotation_template_id', $quotation->quotation_template_id ?? '') == $template->id ? 'selected' : '' }}>{{ $template->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Quotation Date <span class="text-danger">*</span></label>
                                <input type="date" name="quotation_date" value="{{ old('quotation_date', isset($quotation) ? $quotation->quotation_date->format('Y-m-d') : now()->format('Y-m-d')) }}" class="form-control @error('quotation_date') is-invalid @enderror" required>
                                @error('quotation_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Valid Until</label>
                                <input type="date" name="valid_until" value="{{ old('valid_until', isset($quotation) && $quotation->valid_until ? $quotation->valid_until->format('Y-m-d') : now()->addDays(15)->format('Y-m-d')) }}" class="form-control">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Reference</label>
                                <input type="text" name="reference" value="{{ old('reference', $quotation->reference ?? '') }}" class="form-control">
                            </div>
                        </div>
                        <div class="mb-1">
                            <label class="form-label fw-semibold">Subject</label>
                            <input type="text" name="subject" value="{{ old('subject', $quotation->subject ?? '') }}" class="form-control" placeholder="e.g. Website Development Proposal">
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0"><i class="bi bi-cart3 me-1 text-primary"></i>Items</h6>
                            <button type="button" class="btn btn-sm btn-primary" id="add-item-row"><i class="bi bi-plus-lg me-1"></i>Add Item</button>
                        </div>
                        <div id="items-container"></div>
                        @error('items')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3"><i class="bi bi-file-earmark-check me-1 text-primary"></i>Terms &amp; Conditions</h6>
                        <div class="row">
                            @forelse ($terms as $term)
                                <div class="col-md-6">
                                    <label class="term-check-card mb-2" for="term{{ $term->id }}">
                                        <input class="form-check-input" type="checkbox" name="term_ids[]" value="{{ $term->id }}" id="term{{ $term->id }}"
                                            {{ in_array($term->id, old('term_ids', isset($quotation) ? $quotation->terms->pluck('id')->all() : [])) ? 'checked' : '' }}>
                                        <span>
                                            <strong>{{ $term->title }}</strong>
                                            <span class="text-secondary d-block small">{{ $term->type === 'amc' ? 'AMC' : ucfirst($term->type) }}</span>
                                        </span>
                                    </label>
                                </div>
                            @empty
                                <p class="text-secondary small mb-0">No terms configured yet.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3"><i class="bi bi-sticky me-1 text-primary"></i>Notes</h6>
                        <textarea name="notes" rows="3" class="form-control" placeholder="Notes visible to the customer">{{ old('notes', $quotation->notes ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="card mb-3 sticky-sidebar">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3"><i class="bi bi-receipt-cutoff me-1 text-primary"></i>Summary</h6>

                        <div class="row g-2 mb-2">
                            <div class="col-7">
                                <label class="form-label small">Discount</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">₹</span>
                                    <input type="number" step="0.01" id="meta-discount-value" name="discount_value" value="{{ old('discount_value', $quotation->discount_value ?? 0) }}" class="form-control">
                                </div>
                            </div>
                            <div class="col-5">
                                <label class="form-label small">&nbsp;</label>
                                <select id="meta-discount-type" name="discount_type" class="form-select form-select-sm">
                                    <option value="fixed" {{ old('discount_type', $quotation->discount_type ?? 'fixed') === 'fixed' ? 'selected' : '' }}>₹ Fixed</option>
                                    <option value="percentage" {{ old('discount_type', $quotation->discount_type ?? '') === 'percentage' ? 'selected' : '' }}>% Percent</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">Shipping / Other Charges</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">₹</span>
                                <input type="number" step="0.01" id="meta-shipping" name="shipping" value="{{ old('shipping', $quotation->shipping ?? 0) }}" class="form-control">
                            </div>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Subtotal</span><span id="summary-subtotal" class="tnum">₹0.00</span></div>
                        <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Discount</span><span id="summary-discount" class="tnum text-danger">- ₹0.00</span></div>
                        <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Tax</span><span id="summary-tax" class="tnum">₹0.00</span></div>
                        <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Shipping</span><span id="summary-shipping" class="tnum">₹0.00</span></div>
                        <div class="d-flex justify-content-between small mb-3"><span class="text-secondary">Round Off</span><span id="summary-roundoff" class="tnum">₹0.00</span></div>

                        <div class="total-highlight d-flex justify-content-between align-items-center mb-3">
                            <span class="fw-semibold opacity-90">Grand Total</span>
                            <span id="summary-grandtotal" class="fs-5 fw-bold tnum">₹0.00</span>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-2 py-2">
                            <i class="bi bi-check-lg me-1"></i>{{ $editing ? 'Update Quotation' : 'Save Quotation' }}
                        </button>
                        <a href="{{ $editing ? route('admin.quotations.show', $quotation) : route('admin.quotations.index') }}" class="btn btn-light border w-100">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </form>

    {{-- Data payload for the vanilla-JS quotation builder --}}
    <script id="quotation-builder-data" type="application/json">
        {!! json_encode([
            'categories' => $categories->map(fn($c) => ['id' => $c->id, 'name' => $c->name])->values(),
            'items' => $catalogItems->map(fn($i) => [
                'id' => $i->id, 'category_id' => $i->category_id, 'module_id' => $i->module_id, 'name' => $i->name,
            ])->values(),
            'taxRates' => $taxRates->map(fn($t) => ['id' => $t->id, 'name' => $t->name, 'rate' => (float) $t->rate])->values(),
            'calculateUrl' => route('admin.quotations.calculate'),
            'itemDetailsUrl' => route('admin.items.details', ['item' => '__ID__']),
            'existingItems' => isset($quotation) ? $quotation->items->map(fn($item) => [
                'item_id' => $item->item?->id,
                'category_id' => $item->item?->category_id,
                'name' => $item->name,
                'description' => $item->description,
                'quantity' => (float) $item->quantity,
                'unit' => $item->unit,
                'unit_price' => (float) $item->unit_price,
                'discount_type' => $item->discount_type,
                'discount_value' => (float) $item->discount_value,
                'tax_rate_id' => $item->tax_rate_id,
                'options' => $item->options->map(fn($o) => ['custom_field_id' => $o->custom_field_id, 'value' => $o->value])->values(),
            ])->values() : [],
        ]) !!}
    </script>

    <template id="item-row-template">
        <div class="quotation-item-row pos-item-row card card-hover mb-3 bg-light-subtle" data-row>
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="pos-row-badge"></span>
                    <span class="small text-secondary fw-semibold">Line item</span>
                </div>
                <div class="row g-2">
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Category</label>
                        <select class="form-select form-select-sm row-category"></select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Catalog Item</label>
                        <select class="form-select form-select-sm row-item"></select>
                        <input type="hidden" class="row-item-id" data-name="items[__INDEX__][item_id]">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold">Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm row-name" data-name="items[__INDEX__][name]" required>
                    </div>
                </div>
                <div class="row g-2 mt-1">
                    <div class="col-12">
                        <textarea class="form-control form-control-sm row-description" data-name="items[__INDEX__][description]" rows="1" placeholder="Description (optional)"></textarea>
                    </div>
                </div>
                <div class="row g-2 mt-2 align-items-end">
                    <div class="col-6 col-md-2">
                        <label class="form-label small">Qty</label>
                        <input type="number" step="0.01" min="0.01" class="form-control form-control-sm row-qty" data-name="items[__INDEX__][quantity]" value="1" required>
                    </div>
                    <div class="col-6 col-md-2">
                        <label class="form-label small">Unit</label>
                        <input type="text" class="form-control form-control-sm row-unit" data-name="items[__INDEX__][unit]" value="unit">
                    </div>
                    <div class="col-6 col-md-2">
                        <label class="form-label small">Price</label>
                        <input type="number" step="0.01" class="form-control form-control-sm row-price" data-name="items[__INDEX__][unit_price]" value="0" required>
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="form-label small">Discount</label>
                        <div class="input-group input-group-sm">
                            <input type="number" step="0.01" class="form-control row-discount-value" data-name="items[__INDEX__][discount_value]" value="0">
                            <select class="form-select row-discount-type" data-name="items[__INDEX__][discount_type]" style="max-width:65px;">
                                <option value="fixed">₹</option>
                                <option value="percentage">%</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-6 col-md-2">
                        <label class="form-label small">Tax</label>
                        <select class="form-select form-select-sm row-tax" data-name="items[__INDEX__][tax_rate_id]">
                            <option value="">No Tax</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-1 text-end">
                        <label class="form-label small d-block">Total</label>
                        <div class="fw-bold small row-total tnum">₹0.00</div>
                    </div>
                </div>
                <div class="row-custom-fields"></div>
                <div class="text-end mt-2">
                    <button type="button" class="btn btn-sm btn-light border row-duplicate" title="Duplicate"><i class="bi bi-copy"></i></button>
                    <button type="button" class="btn btn-sm btn-light border text-danger row-remove" title="Remove"><i class="bi bi-trash"></i></button>
                </div>
            </div>
        </div>
    </template>
@endsection

@push('styles')
    <style>
        /* Below the xl breakpoint the summary column drops beneath the items,
           so a sticky sidebar would awkwardly chase the scroll instead of
           just sitting in flow. Scoped to this form only. */
        @media (max-width: 1199.98px) {
            #quotation-form .sticky-sidebar {
                position: static;
                top: auto;
            }
        }

        .term-check-card {
            display: flex;
            align-items: flex-start;
            gap: 0.6rem;
            padding: 0.65rem 0.85rem;
            border: 1.5px solid #e7e9f2;
            border-radius: var(--bs-border-radius-sm, 0.5rem);
            cursor: pointer;
            margin-bottom: 0;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        .term-check-card:hover {
            border-color: #c3c8d6;
        }

        .term-check-card:has(input:checked) {
            border-color: #4f46e5;
            background: rgba(79, 70, 229, 0.05);
        }

        .term-check-card input {
            margin-top: 0.2rem;
        }
    </style>
@endpush

@push('scripts')
    <script src="{{ versioned_asset('js/quotation-builder.js') }}"></script>
    <script>
        (function () {
            const heroTotal = document.getElementById('hero-grandtotal');
            const grandTotalEl = document.getElementById('summary-grandtotal');
            if (!heroTotal || !grandTotalEl) return;

            new MutationObserver(function () {
                heroTotal.textContent = grandTotalEl.textContent;
            }).observe(grandTotalEl, { childList: true, characterData: true, subtree: true });
        })();
    </script>
@endpush
