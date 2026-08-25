@extends('layouts.public')

@section('title', $quotation->quotation_number.' — '.$quotation->company->name)

@php $rejectUrl = route('public.quotations.reject', $quotation->secure_token); @endphp

@section('content')
    @if (session('public_status') === 'accepted')
        <div class="alert alert-success d-flex align-items-center gap-2 mb-4"><i class="bi bi-check-circle-fill fs-5"></i> Thank you! You've accepted this quotation.</div>
    @elseif (session('public_status') === 'rejected')
        <div class="alert alert-secondary d-flex align-items-center gap-2 mb-4"><i class="bi bi-x-circle fs-5"></i> This quotation has been marked as rejected.</div>
    @endif

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="d-flex align-items-center gap-2">
            @if ($quotation->company->logo)
                <img src="{{ asset('storage/'.$quotation->company->logo) }}" style="height:36px;">
            @else
                <h5 class="fw-bold mb-0">{{ $quotation->company->name }}</h5>
            @endif
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('public.quotations.pdf', $quotation->secure_token) }}" class="btn btn-light border"><i class="bi bi-download me-1"></i>Download PDF</a>
            @if (in_array($quotation->status, ['draft', 'sent', 'viewed']))
                <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#reject-modal">Reject</button>
                <form method="POST" action="{{ route('public.quotations.accept', $quotation->secure_token) }}">
                    @csrf
                    <button type="submit" class="btn btn-success"><i class="bi bi-check-lg me-1"></i>Accept Quotation</button>
                </form>
            @endif
        </div>
    </div>

    @if ($quotation->status === 'accepted')
        <div class="alert alert-success">This quotation was accepted on {{ $quotation->accepted_at?->format('d M Y, h:i A') }}.</div>
    @elseif ($quotation->status === 'rejected')
        <div class="alert alert-secondary">This quotation was rejected on {{ $quotation->rejected_at?->format('d M Y, h:i A') }}.@if($quotation->rejection_reason) Reason: {{ $quotation->rejection_reason }}@endif</div>
    @endif

    <div class="card">
        <div class="card-body p-4 p-md-5">
            <div class="row mb-5">
                <div class="col-6">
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
                </div>
            </div>

            <div class="mb-4">
                <div class="text-secondary small text-uppercase fw-bold mb-1">Bill To</div>
                <div class="fw-semibold">{{ $quotation->customer->name }}</div>
                @if ($quotation->customer->company_name)<div>{{ $quotation->customer->company_name }}</div>@endif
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
                </div>
                <div class="col-md-5">
                    <div class="bg-light rounded-3 p-3">
                        <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Subtotal</span><span>₹{{ number_format($quotation->subtotal, 2) }}</span></div>
                        <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Discount</span><span class="text-danger">- ₹{{ number_format($quotation->discount_amount, 2) }}</span></div>
                        <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Tax</span><span>₹{{ number_format($quotation->tax_total, 2) }}</span></div>
                        <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Shipping</span><span>₹{{ number_format($quotation->shipping, 2) }}</span></div>
                        <hr>
                        <div class="d-flex justify-content-between fs-5 fw-bold"><span>Grand Total</span><span>₹{{ number_format($quotation->grand_total, 2) }}</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <p class="text-center text-secondary small mt-4">Powered by {{ config('app.name') }}</p>
@endsection
