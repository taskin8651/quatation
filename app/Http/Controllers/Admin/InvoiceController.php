<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Quotation;
use App\Models\SalesOrder;
use App\Services\InvoiceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $invoices = Invoice::query()
            ->with('customer')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%'.$request->string('search').'%';
                $q->where('invoice_number', 'like', $term)->orWhereHas('customer', fn ($c) => $c->where('name', 'like', $term));
            })
            ->latest('invoice_date')
            ->paginate(15)
            ->withQueryString();

        return view('admin.invoices.index', compact('invoices'));
    }

    public function show(Invoice $invoice): View
    {
        $invoice->load(['company', 'customer', 'items.taxRate', 'salesOrder', 'quotation', 'payments']);

        return view('admin.invoices.show', compact('invoice'));
    }

    public function createFromSalesOrder(Request $request, SalesOrder $salesOrder, InvoiceService $invoiceService): RedirectResponse
    {
        $invoice = $invoiceService->createFromSalesOrder($salesOrder, $request->user(), $request->input('due_date'));

        return redirect()->route('admin.invoices.show', $invoice)->with('success', 'Invoice created successfully.');
    }

    public function createFromQuotation(Request $request, Quotation $quotation, InvoiceService $invoiceService): RedirectResponse
    {
        abort_unless($quotation->status === 'accepted', 422, 'Only accepted quotations can be invoiced.');

        $invoice = $invoiceService->createFromQuotation($quotation, $request->user(), $request->input('due_date'));

        return redirect()->route('admin.invoices.show', $invoice)->with('success', 'Invoice created successfully.');
    }

    public function updateStatus(Request $request, Invoice $invoice): RedirectResponse
    {
        $request->validate(['status' => ['required', 'in:draft,sent,cancelled']]);

        $invoice->update(['status' => $request->input('status'), 'updated_by' => $request->user()->id]);

        return back()->with('success', 'Invoice status updated.');
    }

    public function destroy(Invoice $invoice): RedirectResponse
    {
        abort_unless($invoice->status === 'draft', 403, 'Only draft invoices can be deleted.');

        $invoice->delete();

        return redirect()->route('admin.invoices.index')->with('success', 'Invoice deleted successfully.');
    }
}
