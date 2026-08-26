<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quotation;
use App\Services\ActivityLogger;
use App\Services\PdfService;
use Symfony\Component\HttpFoundation\Response;

class QuotationPdfController extends Controller
{
    public function download(Quotation $quotation, PdfService $pdfService): Response
    {
        $pdf = $pdfService->quotation($quotation);

        ActivityLogger::log('downloaded', 'quotations', $quotation, description: "Downloaded PDF for {$quotation->quotation_number}");

        return $pdf->download($quotation->quotation_number.'.pdf');
    }

    public function print(Quotation $quotation, PdfService $pdfService): Response
    {
        return $pdfService->quotation($quotation)->stream($quotation->quotation_number.'.pdf');
    }
}
