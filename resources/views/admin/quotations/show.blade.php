@extends('layouts.admin')

@section('title', $quotation->quotation_number)
@section('page-title', 'Quotation Preview')

@push('styles')
    <style>
        @media print {
            body * { visibility: hidden; }
            #quotation-document, #quotation-document * { visibility: visible; }
            #quotation-document {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                margin: 0;
                padding: 0;
                box-shadow: none !important;
                border: none !important;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $viewMeta = [
            'accepted' => ['icon' => 'check-circle-fill'], 'rejected' => ['icon' => 'x-circle-fill'],
            'expired' => ['icon' => 'hourglass-bottom'], 'cancelled' => ['icon' => 'slash-circle'],
            'sent' => ['icon' => 'send-check'], 'viewed' => ['icon' => 'eye-fill'],
        ];
        $statusIcon = $viewMeta[$quotation->status]['icon'] ?? 'file-earmark-text';
    @endphp

    <div class="page-hero mb-4">
        <div class="hero-content d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                    <span class="quick-action-chip" style="cursor:default;">
                        <i class="bi bi-{{ $statusIcon }}"></i>{{ ucfirst($quotation->status) }}
                    </span>
                </div>
                <h3 class="fw-bold mb-1"><i class="bi bi-file-earmark-text me-1"></i>{{ $quotation->quotation_number }}</h3>
                <p class="mb-0 opacity-90">
                    <i class="bi bi-person me-1"></i>{{ $quotation->customer->name }}
                    <span class="opacity-75 mx-1">&middot;</span>
                    <i class="bi bi-calendar3 me-1"></i>{{ $quotation->quotation_date->format('d M Y') }}
                    @if ($quotation->valid_until)
                        <span class="opacity-75 mx-1">&middot;</span>Valid until {{ $quotation->valid_until->format('d M Y') }}
                    @endif
                </p>
            </div>
            <div class="pos-hero-stat text-center">
                <div class="fs-5 fw-bold tnum lh-1">₹{{ number_format($quotation->grand_total, 2) }}</div>
                <div class="small opacity-75">Grand Total</div>
            </div>
        </div>
    </div>

    <div class="list-toolbar mb-3 d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <x-status-badge :status="$quotation->status" />
        <div class="d-flex flex-wrap gap-2">
            @can('quotation.edit')
                @if ($quotation->isEditable())
                    <a href="{{ route('admin.quotations.edit', $quotation) }}" class="btn btn-light border"><i class="bi bi-pencil me-1"></i>Edit</a>
                @endif
            @endcan
            @can('quotation.download')
                <a href="{{ route('admin.quotations.pdf', $quotation) }}" class="btn btn-light border"><i class="bi bi-download me-1"></i>Download PDF</a>
            @endcan
            <a href="{{ route('admin.quotations.print', $quotation) }}" target="_blank" class="btn btn-light border"><i class="bi bi-printer me-1"></i>Print</a>
            @can('quotation.create')
                <form action="{{ route('admin.quotations.duplicate', $quotation) }}" method="POST">
                    @csrf
                    <button class="btn btn-light border"><i class="bi bi-copy me-1"></i>Duplicate</button>
                </form>
            @endcan
            @can('quotation.send')
                @if ($quotation->customer->email)
                    <button type="button" class="btn btn-light border" data-bs-toggle="modal" data-bs-target="#email-modal"><i class="bi bi-envelope me-1"></i>Email</button>
                @endif
            @endcan
            @can('followup.create')
                <a href="{{ route('admin.follow-ups.create', ['quotation_id' => $quotation->id, 'customer_id' => $quotation->customer_id]) }}" class="btn btn-light border"><i class="bi bi-telephone-outbound me-1"></i>Add Follow-up</a>
            @endcan

            @if ($quotation->status === 'accepted')
                @can('salesorder.create')
                    @if ($quotation->salesOrders->isEmpty())
                        <form action="{{ route('admin.quotations.create-sales-order', $quotation) }}" method="POST">
                            @csrf
                            <button class="btn btn-light border"><i class="bi bi-cart-check me-1"></i>Create Sales Order</button>
                        </form>
                    @else
                        <a href="{{ route('admin.sales-orders.show', $quotation->salesOrders->first()) }}" class="btn btn-light border"><i class="bi bi-cart-check me-1"></i>View Sales Order</a>
                    @endif
                @endcan
                @can('invoice.create')
                    @if ($quotation->invoices->isEmpty() && $quotation->salesOrders->isEmpty())
                        <form action="{{ route('admin.quotations.create-invoice', $quotation) }}" method="POST">
                            @csrf
                            <button class="btn btn-light border"><i class="bi bi-file-earmark-spreadsheet me-1"></i>Create Invoice</button>
                        </form>
                    @elseif ($quotation->invoices->isNotEmpty())
                        <a href="{{ route('admin.invoices.show', $quotation->invoices->first()) }}" class="btn btn-light border"><i class="bi bi-file-earmark-spreadsheet me-1"></i>View Invoice</a>
                    @endif
                @endcan
            @endif

            @can('quotation.send')
                <div class="dropdown">
                    <button class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">Update Status</button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        @foreach (['draft', 'sent', 'viewed', 'accepted', 'rejected', 'expired', 'cancelled'] as $status)
                            @if ($status !== $quotation->status)
                                <li>
                                    @if ($status === 'rejected')
                                        <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#reject-modal">Mark as Rejected</button>
                                    @else
                                        <form action="{{ route('admin.quotations.status', $quotation) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="{{ $status }}">
                                            <button class="dropdown-item text-capitalize">Mark as {{ $status }}</button>
                                        </form>
                                    @endif
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            @endcan
        </div>
    </div>

    @if ($quotation->status === 'rejected' && $quotation->rejection_reason)
        <div class="alert alert-danger"><strong>Rejection reason:</strong> {{ $quotation->rejection_reason }}</div>
    @endif

    <div class="card mb-3">
        <div class="card-body d-flex flex-wrap align-items-center gap-3 py-3">
            <div class="flex-grow-1">
                <div class="text-secondary small mb-1 fw-semibold"><i class="bi bi-link-45deg me-1"></i>Public link (share with customer)</div>
                <input type="text" readonly class="form-control form-control-sm" value="{{ route('public.quotations.show', $quotation->secure_token) }}" onclick="this.select()" style="max-width:520px;">
            </div>
            <div class="text-secondary small">
                @if ($quotation->first_viewed_at)
                    <i class="bi bi-eye text-success"></i> First viewed {{ $quotation->first_viewed_at->diffForHumans() }}
                    @if ($quotation->last_viewed_at && ! $quotation->last_viewed_at->eq($quotation->first_viewed_at))
                        &middot; Last viewed {{ $quotation->last_viewed_at->diffForHumans() }}
                    @endif
                @else
                    <i class="bi bi-eye-slash"></i> Not viewed by customer yet
                @endif
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4 p-md-5" id="quotation-document">
            <div class="row mb-5">
                <div class="col-6">
                    @if ($quotation->company->logo)
                        <img src="{{ route('admin.assets.company', [$quotation->company, 'logo']) }}" style="height:48px;" class="mb-2">
                    @else
                        <h4 class="fw-bold">{{ $quotation->company->name }}</h4>
                    @endif
                    <div class="text-secondary small" style="white-space: pre-line;">{{ $quotation->company->address }}</div>
                    <div class="text-secondary small">{{ $quotation->company->city }}{{ $quotation->company->city && $quotation->company->state ? ',' : '' }} {{ $quotation->company->state }} {{ $quotation->company->pincode }}</div>
                    <div class="text-secondary small">{{ $quotation->company->email }} @if($quotation->company->phone) &middot; {{ $quotation->company->phone }} @endif</div>
                    @if ($quotation->company->gstin)<div class="text-secondary small">GSTIN: {{ $quotation->company->gstin }}</div>@endif
                </div>
                <div class="col-6 text-end">
                    <h4 class="fw-bold text-primary mb-1">QUOTATION</h4>
                    <div class="small"><span class="text-secondary">Number:</span> <strong>{{ $quotation->quotation_number }}</strong></div>
                    <div class="small"><span class="text-secondary">Date:</span> {{ $quotation->quotation_date->format('d M Y') }}</div>
                    @if ($quotation->valid_until)
                        <div class="small"><span class="text-secondary">Valid Until:</span> {{ $quotation->valid_until->format('d M Y') }}</div>
                    @endif
                    @if ($quotation->reference)
                        <div class="small"><span class="text-secondary">Reference:</span> {{ $quotation->reference }}</div>
                    @endif
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-6">
                    <div class="text-secondary small text-uppercase fw-bold mb-1">Bill To</div>
                    <div class="fw-semibold">{{ $quotation->customer->name }}</div>
                    @if ($quotation->customer->company_name)<div>{{ $quotation->customer->company_name }}</div>@endif
                    <div class="text-secondary small" style="white-space: pre-line;">{{ $quotation->customer->billing_address }}</div>
                    <div class="text-secondary small">{{ $quotation->customer->email }} @if($quotation->customer->phone) &middot; {{ $quotation->customer->phone }} @endif</div>
                    @if ($quotation->customer->gstin)<div class="text-secondary small">GSTIN: {{ $quotation->customer->gstin }}</div>@endif
                </div>
                @if ($quotation->subject)
                    <div class="col-6 text-end">
                        <div class="text-secondary small text-uppercase fw-bold mb-1">Subject</div>
                        <div>{{ $quotation->subject }}</div>
                    </div>
                @endif
            </div>

            <div class="table-responsive mb-4">
                <table class="table table-modern align-top">
                    <thead>
                        <tr>
                            <th class="ps-0">#</th>
                            <th>Item</th>
                            <th class="text-end">Qty</th>
                            <th class="text-end">Price</th>
                            <th class="text-end">Discount</th>
                            <th class="text-end">Tax</th>
                            <th class="text-end pe-0">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($quotation->items as $index => $item)
                            <tr>
                                <td class="ps-0">{{ $index + 1 }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $item->name }}</div>
                                    @if ($item->description)<div class="text-secondary small">{{ $item->description }}</div>@endif
                                    @if ($item->options->isNotEmpty())
                                        <div class="small text-secondary mt-1">
                                            @foreach ($item->options as $option)
                                                <span class="badge text-bg-light border me-1 mb-1">{{ $option->label }}: {{ $option->value ?: '—' }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                                <td class="text-end">{{ rtrim(rtrim(number_format($item->quantity, 2), '0'), '.') }} {{ $item->unit }}</td>
                                <td class="text-end">₹{{ number_format($item->unit_price, 2) }}</td>
                                <td class="text-end">₹{{ number_format($item->discount_amount, 2) }}</td>
                                <td class="text-end">{{ number_format($item->tax_rate_snapshot, 2) }}%</td>
                                <td class="text-end pe-0 fw-semibold">₹{{ number_format($item->total, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="row">
                <div class="col-md-7">
                    @if ($quotation->notes)
                        <div class="mb-4">
                            <div class="text-secondary small text-uppercase fw-bold mb-1">Notes</div>
                            <div class="small" style="white-space: pre-line;">{{ $quotation->notes }}</div>
                        </div>
                    @endif

                    @if ($quotation->terms->isNotEmpty())
                        <div class="mb-4">
                            <div class="text-secondary small text-uppercase fw-bold mb-1">Terms &amp; Conditions</div>
                            @foreach ($quotation->terms as $term)
                                <div class="mb-2">
                                    <div class="fw-semibold small">{{ $term->title }}</div>
                                    <div class="small text-secondary" style="white-space: pre-line;">{{ $term->content }}</div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if ($quotation->company->bank_name)
                        <div>
                            <div class="text-secondary small text-uppercase fw-bold mb-1">Bank Details</div>
                            <div class="small">{{ $quotation->company->bank_name }} &middot; {{ $quotation->company->account_holder }}</div>
                            <div class="small text-secondary">A/C: {{ $quotation->company->account_number }} &middot; IFSC: {{ $quotation->company->ifsc }}</div>
                            @if ($quotation->company->upi)<div class="small text-secondary">UPI: {{ $quotation->company->upi }}</div>@endif
                        </div>
                    @endif
                </div>
                <div class="col-md-5">
                    <div class="bg-light rounded-3 p-3">
                        <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Subtotal</span><span>₹{{ number_format($quotation->subtotal, 2) }}</span></div>
                        <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Discount</span><span class="text-danger">- ₹{{ number_format($quotation->discount_amount, 2) }}</span></div>
                        <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Tax</span><span>₹{{ number_format($quotation->tax_total, 2) }}</span></div>
                        <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Shipping</span><span>₹{{ number_format($quotation->shipping, 2) }}</span></div>
                        <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Round Off</span><span>₹{{ number_format($quotation->round_off, 2) }}</span></div>
                        <hr>
                        <div class="d-flex justify-content-between fs-5 fw-bold"><span>Grand Total</span><span>₹{{ number_format($quotation->grand_total, 2) }}</span></div>
                    </div>

                    @if ($quotation->company->signature)
                        <div class="text-end mt-4">
                            <img src="{{ route('admin.assets.company', [$quotation->company, 'signature']) }}" style="height:50px;">
                            <div class="small text-secondary mt-1">{{ $quotation->company->authorized_person }}</div>
                            <div class="small text-secondary">{{ $quotation->company->designation }}</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @can('quotation.send')
        @if ($quotation->customer->email)
            <div class="modal fade" id="email-modal" tabindex="-1">
                <div class="modal-dialog">
                    <form class="modal-content" action="{{ route('admin.quotations.send-email', $quotation) }}" method="POST">
                        @csrf
                        <div class="modal-body p-4">
                            <h5 class="fw-bold mb-1">Email Quotation</h5>
                            <p class="text-secondary small mb-3">Sends to <strong>{{ $quotation->customer->email }}</strong> with the quotation PDF attached and a link to view/accept/reject online.</p>
                            <label class="form-label small fw-semibold">Message</label>
                            <textarea name="message" rows="4" class="form-control" placeholder="Please find attached quotation {{ $quotation->quotation_number }}...">Please find attached quotation {{ $quotation->quotation_number }}. You can view, accept or reject it online using the link below.</textarea>
                        </div>
                        <div class="modal-footer border-0">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary"><i class="bi bi-envelope me-1"></i>Send Email</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    @endcan

    @can('quotation.send')
        <div class="modal fade" id="reject-modal" tabindex="-1">
            <div class="modal-dialog">
                <form class="modal-content" action="{{ route('admin.quotations.status', $quotation) }}" method="POST">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="rejected">
                    <div class="modal-body p-4">
                        <h5 class="fw-bold mb-3">Mark as Rejected</h5>
                        <label class="form-label small fw-semibold">Rejection Reason</label>
                        <textarea name="rejection_reason" rows="3" class="form-control" placeholder="Why was this quotation rejected?"></textarea>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Mark as Rejected</button>
                    </div>
                </form>
            </div>
        </div>
    @endcan
@endsection
