@extends('layouts.admin')

@section('title', 'Customer Report')
@section('page-title', 'Customer Report')

@section('content')
    <x-page-header icon="person-lines-fill" title="Customer Report" description="Quotation volume and value per customer." color="info" />

    <div class="card">
        <div class="card-body p-0">
            @if ($customers->isEmpty())
                <x-empty-state icon="person-lines-fill" title="No customer activity yet" description="This report populates once customers have quotations." />
            @else
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Customer</th>
                                <th>Quotations</th>
                                <th>Accepted</th>
                                <th>Total Value</th>
                                <th class="text-end pe-4">Accepted Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($customers as $customer)
                                <tr>
                                    <td class="ps-4"><a href="{{ route('admin.customers.show', $customer) }}" class="text-decoration-none fw-semibold">{{ $customer->name }}</a></td>
                                    <td>{{ $customer->quotations_count }}</td>
                                    <td>{{ $customer->accepted_count }}</td>
                                    <td>₹{{ number_format($customer->quotations_sum_grand_total ?? 0, 2) }}</td>
                                    <td class="text-end pe-4">₹{{ number_format($customer->accepted_value ?? 0, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    @if ($customers->hasPages())
        <div class="mt-3">{{ $customers->links() }}</div>
    @endif
@endsection
