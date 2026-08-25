@extends('layouts.admin')

@section('title', 'Tax Rates')
@section('page-title', 'Tax Rates')

@section('content')
    <x-page-header icon="percent" title="Tax Rates" description="GST, CGST, SGST, IGST and other rates you can apply on quotation items." :count="$taxRates->total()" color="pink">
        <x-slot:actions>
            @can('taxrate.create')
                <a href="{{ route('admin.tax-rates.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Tax Rate</a>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="card">
        <div class="card-body p-0">
            @if ($taxRates->isEmpty())
                <x-empty-state icon="percent" title="No tax rates configured" description="Add GST, CGST, SGST, IGST or other tax rates to apply on quotation items."
                    actionLabel="Add Tax Rate" :actionUrl="route('admin.tax-rates.create')" />
            @else
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Name</th>
                                <th>Code</th>
                                <th>Type</th>
                                <th>Rate</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($taxRates as $rate)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="row-avatar bg-primary-subtle text-primary"><i class="bi bi-percent"></i></span>
                                            <span class="fw-semibold">{{ $rate->name }}</span>
                                        </div>
                                    </td>
                                    <td><code>{{ $rate->code }}</code></td>
                                    <td class="text-uppercase">{{ $rate->type }}</td>
                                    <td class="tnum">{{ number_format($rate->rate, 2) }}%</td>
                                    <td><x-status-badge :status="$rate->status ? 'active' : 'inactive'" /></td>
                                    <td class="text-end pe-4">
                                        <div class="row-actions">
                                            @can('taxrate.edit')
                                                <a href="{{ route('admin.tax-rates.edit', $rate) }}" class="btn btn-sm"><i class="bi bi-pencil"></i></a>
                                            @endcan
                                            @can('taxrate.delete')
                                                <form action="{{ route('admin.tax-rates.destroy', $rate) }}" method="POST" data-confirm="Delete this tax rate?">
                                                    @csrf @method('DELETE')
                                                    <button class="btn btn-sm text-danger"><i class="bi bi-trash"></i></button>
                                                </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    @if ($taxRates->hasPages())
        <div class="mt-3">{{ $taxRates->links() }}</div>
    @endif
@endsection
