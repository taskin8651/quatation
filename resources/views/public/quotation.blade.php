@extends('layouts.public')

@section('title', $quotation->quotation_number.' — '.$quotation->company->name)

@php
    $rejectUrl = route('public.quotations.reject', $quotation->secure_token);
    $viewMeta = [
        'accepted' => ['icon' => 'check-circle-fill'], 'rejected' => ['icon' => 'x-circle-fill'],
        'expired' => ['icon' => 'hourglass-bottom'], 'cancelled' => ['icon' => 'slash-circle'],
        'sent' => ['icon' => 'send-check'], 'viewed' => ['icon' => 'eye-fill'],
    ];
    $statusIcon = $viewMeta[$quotation->status]['icon'] ?? 'file-earmark-text';
    $canRespond = in_array($quotation->status, ['draft', 'sent', 'viewed']);
@endphp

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

        .public-quote-brand {
            height: 44px;
            max-width: 220px;
            object-fit: contain;
            background: #fff;
            border-radius: 0.6rem;
            padding: 6px 10px;
        }

        .quote-doc-logo {
            height: 46px;
            object-fit: contain;
        }

        .quote-footer-note {
            border-top: 1px solid #e7e9f2;
            padding-top: 1.25rem;
        }

        .quote-summary-box {
            background: #f8f9fc;
            border: 1px solid #edeef7;
        }
    </style>
@endpush

@section('content')
    @if (session('public_status') === 'accepted')
        <div class="alert alert-success d-flex align-items-center gap-2 mb-4 border-0 shadow-sm rounded-4">
            <i class="bi bi-check-circle-fill fs-5"></i> Thank you! You've accepted this quotation.
        </div>
    @elseif (session('public_status') === 'rejected')
        <div class="alert alert-secondary d-flex align-items-center gap-2 mb-4 border-0 shadow-sm rounded-4">
            <i class="bi bi-x-circle fs-5"></i> This quotation has been marked as rejected.
        </div>
    @endif

    <div class="page-hero mb-4">
        <div class="hero-content d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-3 flex-wrap">
                    <span class="quick-action-chip" style="cursor:default;"><i class="bi bi-{{ $statusIcon }}"></i>{{ ucfirst($quotation->status) }}</span>
                    <span class="quick-action-chip" style="cursor:default;"><i class="bi bi-shield-lock"></i>Secure link</span>
                </div>
                @if ($quotation->company->logo)
                    <img src="{{ route('admin.assets.company', [$quotation->company, 'logo']) }}" class="public-quote-brand mb-2">
                @else
                    <h3 class="fw-bold mb-1">{{ $quotation->company->name }}</h3>
                @endif
                <p class="mb-0 opacity-90">
                    <i class="bi bi-file-earmark-text me-1"></i>{{ $quotation->quotation_number }}
                    <span class="opacity-75 mx-1">&middot;</span>
                    <i class="bi bi-calendar3 me-1"></i>{{ $quotation->quotation_date->format('d M Y') }}
                    @if ($quotation->valid_until)
                        <span class="opacity-75 mx-1">&middot;</span>Valid until {{ $quotation->valid_until->format('d M Y') }}
                    @endif
                </p>
            </div>
            <div class="pos-hero-stat text-center">
                <div class="fs-4 fw-bold tnum lh-1">₹{{ number_format($quotation->grand_total, 2) }}</div>
                <div class="small opacity-75">Grand Total</div>
            </div>
        </div>
    </div>

    @if ($quotation->status === 'accepted' && ! session('public_status'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">
            <i class="bi bi-check-circle-fill me-1"></i> This quotation was accepted on {{ $quotation->accepted_at?->format('d M Y, h:i A') }}.
        </div>
    @elseif ($quotation->status === 'rejected' && ! session('public_status'))
        <div class="alert alert-secondary border-0 shadow-sm rounded-4 mb-4">
            <i class="bi bi-x-circle me-1"></i> This quotation was rejected on {{ $quotation->rejected_at?->format('d M Y, h:i A') }}.
            @if($quotation->rejection_reason) Reason: {{ $quotation->rejection_reason }}@endif
        </div>
    @endif

    <div class="list-toolbar mb-3 d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <div class="text-secondary small">
            <i class="bi bi-info-circle me-1"></i>
            @if ($canRespond)
                Please review the quotation below and let us know your decision.
            @else
                A copy of this quotation is available for your records.
            @endif
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('public.quotations.pdf', $quotation->secure_token) }}" class="btn btn-light border"><i class="bi bi-download me-1"></i>Download PDF</a>
            @if ($canRespond)
                <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#reject-modal"><i class="bi bi-x-lg me-1"></i>Reject</button>
                <form method="POST" action="{{ route('public.quotations.accept', $quotation->secure_token) }}">
                    @csrf
                    <button type="submit" class="btn btn-success"><i class="bi bi-check-lg me-1"></i>Accept Quotation</button>
                </form>
            @endif
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 p-md-5" id="quotation-document">
            <div class="row mb-5">
                <div class="col-md-6 mb-4 mb-md-0">
                    @if ($quotation->company->logo)
                        <img src="{{ route('admin.assets.company', [$quotation->company, 'logo']) }}" class="quote-doc-logo mb-2">
                    @else
                        <h4 class="fw-bold">{{ $quotation->company->name }}</h4>
                    @endif
                    <div class="text-secondary small" style="white-space: pre-line;">{{ $quotation->company->address }}</div>
                    <div class="text-secondary small">{{ $quotation->company->city }}{{ $quotation->company->city && $quotation->company->state ? ',' : '' }} {{ $quotation->company->state }} {{ $quotation->company->pincode }}</div>
                    <div class="text-secondary small">{{ $quotation->company->email }} @if($quotation->company->phone) &middot; {{ $quotation->company->phone }} @endif</div>
                    @if ($quotation->company->gstin)<div class="text-secondary small">GSTIN: {{ $quotation->company->gstin }}</div>@endif
                </div>
                <div class="col-md-6 text-md-end">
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
                <div class="col-md-6">
                    <div class="text-secondary small text-uppercase fw-bold mb-1">Bill To</div>
                    <div class="fw-semibold">{{ $quotation->customer->name }}</div>
                    @if ($quotation->customer->company_name)<div>{{ $quotation->customer->company_name }}</div>@endif
                    <div class="text-secondary small" style="white-space: pre-line;">{{ $quotation->customer->billing_address }}</div>
                    <div class="text-secondary small">{{ $quotation->customer->email }} @if($quotation->customer->phone) &middot; {{ $quotation->customer->phone }} @endif</div>
                    @if ($quotation->customer->gstin)<div class="text-secondary small">GSTIN: {{ $quotation->customer->gstin }}</div>@endif
                </div>
                @if ($quotation->subject)
                    <div class="col-md-6 text-md-end mt-3 mt-md-0">
                        <div class="text-secondary small text-uppercase fw-bold mb-1">Subject</div>
                        <div>{{ $quotation->subject }}</div>
                    </div>
                @endif
            </div>

            <div class="table-responsive mb-4">
                <table class="table table-modern align-top">
                    <thead>
                        <tr>
                            <th class="ps-0">Item</th>
                            <th class="text-end">Qty</th>
                            <th class="text-end">Price</th>
                            <th class="text-end pe-0">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($quotation->items as $item)
                            <tr>
                                <td class="ps-0">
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
                    <div class="quote-summary-box rounded-3 p-3">
                        <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Subtotal</span><span>₹{{ number_format($quotation->subtotal, 2) }}</span></div>
                        <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Discount</span><span class="text-danger">- ₹{{ number_format($quotation->discount_amount, 2) }}</span></div>
                        <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Tax</span><span>₹{{ number_format($quotation->tax_total, 2) }}</span></div>
                        <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Shipping</span><span>₹{{ number_format($quotation->shipping, 2) }}</span></div>
                        <hr>
                        <div class="d-flex justify-content-between fs-5 fw-bold text-primary"><span>Grand Total</span><span>₹{{ number_format($quotation->grand_total, 2) }}</span></div>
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

    <div class="quote-footer-note text-center text-secondary small mt-4">
        <i class="bi bi-shield-lock me-1"></i>This is a secure, private link generated for you &middot; Powered by {{ config('app.name') }}
    </div>
@endsection
