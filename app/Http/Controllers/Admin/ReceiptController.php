<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Receipt;
use App\Services\PdfService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class ReceiptController extends Controller
{
    public function index(Request $request): View
    {
        $receipts = Receipt::query()
            ->with(['customer', 'invoice', 'payment'])
            ->when($request->filled('customer_id'), fn ($q) => $q->where('customer_id', $request->integer('customer_id')))
            ->latest('issued_date')
            ->paginate(20)
            ->withQueryString();

        return view('admin.receipts.index', compact('receipts'));
    }

    public function show(Receipt $receipt): View
    {
        $receipt->load(['company', 'customer', 'invoice', 'payment']);

        return view('admin.receipts.show', compact('receipt'));
    }

    public function pdf(Receipt $receipt, PdfService $pdfService): Response
    {
        $receipt->load(['company', 'customer', 'invoice', 'payment']);

        return $pdfService->receipt($receipt)->download($receipt->receipt_number.'.pdf');
    }
}
