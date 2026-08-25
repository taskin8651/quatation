@extends('layouts.admin')

@section('title', 'Service Report')
@section('page-title', 'Service Report')

@section('content')
    <x-page-header icon="box-seam" title="Service Report" description="Most quoted products and services by revenue and quantity." color="warning" />

    <form method="GET" class="list-toolbar mb-3">
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control" style="max-width:180px;">
            <span class="text-secondary small">to</span>
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control" style="max-width:180px;">
            <button class="btn btn-light border" type="submit">Filter</button>
        </div>
    </form>

    <div class="card">
        <div class="card-body p-0">
            @if ($items->isEmpty())
                <x-empty-state icon="box-seam" title="No items quoted yet" />
            @else
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Item</th>
                                <th>Times Quoted</th>
                                <th>Total Quantity</th>
                                <th class="text-end pe-4">Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $item)
                                <tr>
                                    <td class="ps-4 fw-semibold">{{ $item->name }}</td>
                                    <td>{{ $item->times_quoted }}</td>
                                    <td>{{ rtrim(rtrim(number_format($item->total_quantity, 2), '0'), '.') }}</td>
                                    <td class="text-end pe-4">₹{{ number_format($item->revenue, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    @if ($items->hasPages())
        <div class="mt-3">{{ $items->links() }}</div>
    @endif
@endsection
