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
        $invoice->loadMissing(['company', 'customer', 'items.taxRate', 'terms']);

        return Pdf::loadView('pdf.invoice', ['invoice' => $invoice])
            ->setPaper('a4', 'portrait');
    }

    public function invoicePos(Invoice $invoice): PdfInstance
    {
        $invoice->loadMissing(['company', 'customer', 'items.taxRate', 'payments', 'terms']);

        return Pdf::loadView('pdf.invoice-pos', ['invoice' => $invoice])
            ->setPaper([0, 0, 226.77, $this->estimatePosReceiptHeight($invoice)]);
    }

    /**
     * The POS receipt is an 80mm thermal-style layout, so the page height
     * must track the actual content — a fixed tall page leaves a large
     * blank gap below the receipt on real prints/PDFs.
     */
    private function estimatePosReceiptHeight(Invoice $invoice): float
    {
        $lineHeight = 13;
        $lines = 0;

        $lines++; // shop name
        if ($invoice->company->address) $lines++;
        $lines++; // city/state/pincode line
        if ($invoice->company->phone) $lines++;
        if ($invoice->company->gstin) $lines++;

        $lines += 3; // invoice #, date, customer
        if ($invoice->customer->phone) $lines++;

        $lines++; // items table header row
        foreach ($invoice->items as $item) {
            $lines += max(1, (int) ceil(mb_strlen($item->name) / 19));
        }

        $lines++; // subtotal
        if ($invoice->discount_amount > 0) $lines++;
        if ($invoice->tax_total > 0) $lines++;
        if ($invoice->shipping > 0) $lines++;
        $lines += 2; // grand total, paid
        if ($invoice->balanceDue() > 0) $lines++;
        if ($invoice->payments->isNotEmpty()) $lines++;

        if ($invoice->terms->isNotEmpty()) {
            $lines++; // "Terms & Conditions" heading
            foreach ($invoice->terms as $term) {
                $lines += max(1, (int) ceil(mb_strlen($term->title) / 34));
            }
        }

        $lines++; // footer

        $dividers = 4 * 12;
        $padding = 50;

        return max(280, ($lines * $lineHeight) + $dividers + $padding);
    }

    public function receipt(Receipt $receipt): PdfInstance
    {
        $receipt->loadMissing(['company', 'customer', 'invoice', 'payment']);

        return Pdf::loadView('pdf.receipt', ['receipt' => $receipt])
            ->setPaper('a4', 'portrait');
    }
}
