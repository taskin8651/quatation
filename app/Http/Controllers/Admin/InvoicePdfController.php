<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Services\PdfService;
use Symfony\Component\HttpFoundation\Response;

class InvoicePdfController extends Controller
{
    public function download(Invoice $invoice, PdfService $pdfService): Response
    {
        return $pdfService->invoice($invoice)->download($invoice->invoice_number.'.pdf');
    }

    public function printA4(Invoice $invoice, PdfService $pdfService): Response
    {
        return $pdfService->invoice($invoice)->stream($invoice->invoice_number.'.pdf');
    }

    public function printPos(Invoice $invoice, PdfService $pdfService): Response
    {
        return $pdfService->invoicePos($invoice)->stream($invoice->invoice_number.'-receipt.pdf');
    }
}
