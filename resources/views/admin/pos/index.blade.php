@extends('layouts.admin')

@section('title', 'Point of Sale')
@section('page-title', 'Point of Sale')

@section('content')
    @php
        $hour = now()->hour;
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
        $paymentMethods = [
            'cash' => ['label' => 'Cash', 'icon' => 'cash-stack'],
            'upi' => ['label' => 'UPI', 'icon' => 'phone'],
            'card' => ['label' => 'Card', 'icon' => 'credit-card'],
            'bank_transfer' => ['label' => 'Bank', 'icon' => 'bank'],
            'cheque' => ['label' => 'Cheque', 'icon' => 'receipt'],
            'other' => ['label' => 'Other', 'icon' => 'three-dots'],
        ];
    @endphp

    <div class="page-hero mb-4">
        <div class="hero-content d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="opacity-75 small fw-semibold mb-1">{{ now()->format('l, d M Y · h:i A') }}</div>
                <h3 class="fw-bold mb-1"><i class="bi bi-shop me-1"></i>{{ $greeting }}, {{ explode(' ', auth()->user()->name)[0] }}</h3>
                <p class="mb-0 opacity-90">Build the cart, take payment and print an invoice — all in one screen.</p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2 gap-sm-3 w-100 w-sm-auto">
                <div class="pos-hero-stat text-center flex-fill flex-sm-grow-0 d-flex align-items-center gap-2">
                    <i class="bi bi-cart-check fs-5 opacity-75"></i>
                    <div class="text-start">
                        <div class="fs-5 fw-bold tnum js-count-up lh-1" data-count-to="{{ $todaySalesCount }}">0</div>
                        <div class="small opacity-75">Sales today</div>
                    </div>
                </div>
                <div class="pos-hero-stat text-center flex-fill flex-sm-grow-0 d-flex align-items-center gap-2">
                    <i class="bi bi-cash-coin fs-5 opacity-75"></i>
                    <div class="text-start">
                        <div class="fs-5 fw-bold tnum js-count-up lh-1" data-count-to="{{ (float) $todaySalesTotal }}" data-count-prefix="₹">₹0</div>
                        <div class="small opacity-75">Revenue today</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.pos.store') }}" id="quotation-form">
        @csrf

        <div class="row">
            <div class="col-xl-8">
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0"><i class="bi bi-person-vcard me-1 text-primary"></i>Customer</h6>
                            <div class="pos-segmented" role="tablist">
                                <button type="button" class="pos-segmented-btn active" id="tab-existing-customer">
                                    <i class="bi bi-person-check me-1"></i>Existing
                                </button>
                                <button type="button" class="pos-segmented-btn" id="tab-new-customer">
                                    <i class="bi bi-person-plus me-1"></i>Walk-in / New
                                </button>
                            </div>
                        </div>

                        <div id="existing-customer-block">
                            <label class="form-label fw-semibold">Customer <span class="text-danger">*</span></label>
                            <select name="customer_id" id="customer-id" class="form-select ts-select @error('customer_id') is-invalid @enderror" data-placeholder="Search customers...">
                                <option value="">Select customer</option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }} @if($customer->company_name) ({{ $customer->company_name }}) @endif @if($customer->phone) &middot; {{ $customer->phone }} @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('customer_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        <div id="new-customer-block" class="d-none">
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label class="form-label fw-semibold">Customer Name <span class="text-danger">*</span></label>
                                    <input type="text" name="customer_name" id="customer-name" value="{{ old('customer_name') }}" class="form-control @error('customer_name') is-invalid @enderror" placeholder="Walk-in customer name">
                                    @error('customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label fw-semibold">Phone</label>
                                    <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" class="form-control" placeholder="Phone number">
                                </div>
                            </div>
                            <p class="small text-secondary mb-0"><i class="bi bi-info-circle me-1"></i>A new customer record will be created automatically for this sale.</p>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0"><i class="bi bi-cart3 me-1 text-primary"></i>Cart</h6>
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
                                            {{ in_array($term->id, old('term_ids', [])) ? 'checked' : '' }}>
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
                        <textarea name="notes" rows="2" class="form-control" placeholder="Optional notes for this sale">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="card mb-3 sticky-sidebar">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3"><i class="bi bi-receipt-cutoff me-1 text-primary"></i>Bill Summary</h6>

                        <div class="row g-2 mb-2">
                            <div class="col-7">
                                <label class="form-label small">Discount</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">₹</span>
                                    <input type="number" step="0.01" id="meta-discount-value" name="discount_value" value="{{ old('discount_value', 0) }}" class="form-control">
                                </div>
                            </div>
                            <div class="col-5">
                                <label class="form-label small">&nbsp;</label>
                                <select id="meta-discount-type" name="discount_type" class="form-select form-select-sm">
                                    <option value="fixed" {{ old('discount_type', 'fixed') === 'fixed' ? 'selected' : '' }}>₹ Fixed</option>
                                    <option value="percentage" {{ old('discount_type') === 'percentage' ? 'selected' : '' }}>% Percent</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">Shipping / Other Charges</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">₹</span>
                                <input type="number" step="0.01" id="meta-shipping" name="shipping" value="{{ old('shipping', 0) }}" class="form-control">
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
                            <span id="summary-grandtotal" class="fs-4 fw-bold tnum">₹0.00</span>
                        </div>

                        <label class="form-label small fw-semibold">Payment Method <span class="text-danger">*</span></label>
                        <div class="row g-2 mb-3">
                            @foreach ($paymentMethods as $value => $meta)
                                <div class="col-4 payment-method-chip">
                                    <input type="radio" name="payment_method" id="pm-{{ $value }}" value="{{ $value }}" {{ old('payment_method', 'cash') === $value ? 'checked' : '' }}>
                                    <label for="pm-{{ $value }}">
                                        <i class="bi bi-{{ $meta['icon'] }}"></i>
                                        {{ $meta['label'] }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        @error('payment_method')<div class="text-danger small mb-2">{{ $message }}</div>@enderror

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Amount Paid <span class="text-danger">*</span></label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">₹</span>
                                <input type="number" step="0.01" min="0" name="amount_paid" id="amount-paid" value="{{ old('amount_paid', 0) }}" class="form-control @error('amount_paid') is-invalid @enderror">
                            </div>
                            @error('amount_paid')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            <div class="form-text small">Defaults to the grand total. Lower it to record a partial payment.</div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-2 py-2">
                            <i class="bi bi-check-circle me-1"></i>Complete Sale
                        </button>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-light border w-100">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </form>

    {{-- Data payload for the shared vanilla-JS cart builder (resources/js/quotation-builder.js) --}}
    <script id="quotation-builder-data" type="application/json">
        {!! json_encode([
            'categories' => $categories->map(fn($c) => ['id' => $c->id, 'name' => $c->name])->values(),
            'items' => $catalogItems->map(fn($i) => [
                'id' => $i->id, 'category_id' => $i->category_id, 'module_id' => $i->module_id, 'name' => $i->name,
            ])->values(),
            'taxRates' => $taxRates->map(fn($t) => ['id' => $t->id, 'name' => $t->name, 'rate' => (float) $t->rate])->values(),
            'calculateUrl' => route('admin.pos.calculate'),
            'itemDetailsUrl' => route('admin.items.details', ['item' => '__ID__']),
            'existingItems' => [],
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
        /* Below the xl breakpoint the summary column drops beneath the cart,
           so a sticky sidebar would awkwardly chase the scroll instead of
           just sitting in flow. Scoped to POS only — other forms use the
           lg breakpoint for their own .sticky-sidebar and stay unaffected. */
        @media (max-width: 1199.98px) {
            #quotation-form .sticky-sidebar {
                position: static;
                top: auto;
            }
        }

        @media (max-width: 575.98px) {
            .pos-hero-stat {
                min-width: 0;
            }
        }
    </style>
@endpush

@push('scripts')
    <script src="{{ versioned_asset('js/quotation-builder.js') }}"></script>
    <script>
        (function () {
            const existingBlock = document.getElementById('existing-customer-block');
            const newBlock = document.getElementById('new-customer-block');
            const tabExisting = document.getElementById('tab-existing-customer');
            const tabNew = document.getElementById('tab-new-customer');
            const customerSelect = document.getElementById('customer-id');
            const customerNameInput = document.getElementById('customer-name');

            function showExisting() {
                existingBlock.classList.remove('d-none');
                newBlock.classList.add('d-none');
                tabExisting.classList.add('active');
                tabNew.classList.remove('active');
                customerNameInput.value = '';
            }

            function showNew() {
                newBlock.classList.remove('d-none');
                existingBlock.classList.add('d-none');
                tabNew.classList.add('active');
                tabExisting.classList.remove('active');
                if (customerSelect.tomselect) customerSelect.tomselect.clear();
            }

            tabExisting.addEventListener('click', showExisting);
            tabNew.addEventListener('click', showNew);

            // Auto-fill Amount Paid with the live grand total, unless the
            // cashier has already typed their own value.
            const amountPaid = document.getElementById('amount-paid');
            const grandTotalEl = document.getElementById('summary-grandtotal');
            let amountPaidTouched = false;

            amountPaid.addEventListener('input', function () { amountPaidTouched = true; });

            function parseCurrency(text) {
                return parseFloat((text || '').replace(/[^0-9.]/g, '')) || 0;
            }

            new MutationObserver(function () {
                if (!amountPaidTouched) {
                    amountPaid.value = parseCurrency(grandTotalEl.textContent).toFixed(2);
                }
            }).observe(grandTotalEl, { childList: true, characterData: true, subtree: true });
        })();
    </script>
@endpush
