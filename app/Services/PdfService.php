<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Quotation;
use App\Models\Receipt;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as PdfInstance;

class PdfService
{
    public function quotation(Quotation $quotation): PdfInstance
    {
        $quotation->loadMissing(['company', 'customer', 'template', 'items.taxRate', 'items.options', 'terms']);

        return Pdf::loadView('pdf.quotation', ['quotation' => $quotation])
            ->setPaper('a4', 'portrait');
    }

    public function invoice(Invoice $invoice): PdfInstance
    {
        $invoice->loadMissing(['company', 'customer', 'items.taxRate']);

        return Pdf::loadView('pdf.invoice', ['invoice' => $invoice])
            ->setPaper('a4', 'portrait');
    }

    public function invoicePos(Invoice $invoice): PdfInstance
    {
        $invoice->loadMissing(['company', 'customer', 'items.taxRate', 'payments']);

        return Pdf::loadView('pdf.invoice-pos', ['invoice' => $invoice])
            ->setPaper([0, 0, 226.77, 1500]);
    }

    public function receipt(Receipt $receipt): PdfInstance
    {
        $receipt->loadMissing(['company', 'customer', 'invoice', 'payment']);

        return Pdf::loadView('pdf.receipt', ['receipt' => $receipt])
            ->setPaper('a4', 'portrait');
    }
}
