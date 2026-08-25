<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quotation;
use App\Models\SalesOrder;
use App\Services\SalesOrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SalesOrderController extends Controller
{
    public function index(Request $request): View
    {
        $salesOrders = SalesOrder::query()
            ->with('customer')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%'.$request->string('search').'%';
                $q->where('sales_order_number', 'like', $term)->orWhereHas('customer', fn ($c) => $c->where('name', 'like', $term));
            })
            ->latest('order_date')
            ->paginate(15)
            ->withQueryString();

        return view('admin.sales-orders.index', compact('salesOrders'));
    }

    public function show(SalesOrder $salesOrder): View
    {
        $salesOrder->load(['company', 'customer', 'items.taxRate', 'quotation', 'invoices']);

        return view('admin.sales-orders.show', compact('salesOrder'));
    }

    public function createFromQuotation(Request $request, Quotation $quotation, SalesOrderService $salesOrderService): RedirectResponse
    {
        abort_unless($quotation->status === 'accepted', 422, 'Only accepted quotations can be converted to a sales order.');

        if ($quotation->salesOrders()->exists()) {
            return redirect()->route('admin.sales-orders.show', $quotation->salesOrders()->first())->with('success', 'A sales order already exists for this quotation.');
        }

        $salesOrder = $salesOrderService->createFromQuotation($quotation, $request->user());

        return redirect()->route('admin.sales-orders.show', $salesOrder)->with('success', 'Sales order created successfully.');
    }

    public function updateStatus(Request $request, SalesOrder $salesOrder): RedirectResponse
    {
        $request->validate(['status' => ['required', 'in:'.implode(',', SalesOrder::STATUSES)]]);

        $salesOrder->update(['status' => $request->input('status'), 'updated_by' => $request->user()->id]);

        return back()->with('success', 'Sales order status updated.');
    }

    public function destroy(SalesOrder $salesOrder): RedirectResponse
    {
        abort_unless($salesOrder->status === 'draft', 403, 'Only draft sales orders can be deleted.');

        $salesOrder->delete();

        return redirect()->route('admin.sales-orders.index')->with('success', 'Sales order deleted successfully.');
    }
}
