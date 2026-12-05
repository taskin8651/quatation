<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Customer;
use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\TermsCondition;
use App\Services\PdfService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class LandingPageController extends Controller
{
    public function __invoke(): View
    {
        return view('public.home', ['sampleQuotation' => $this->sampleQuotation()]);
    }

    public function samplePdf(PdfService $pdfService): Response
    {
        $quotation = $this->sampleQuotation();

        $response = $pdfService->quotation($quotation)->stream($quotation->quotation_number.'.pdf');
        $response->headers->set('X-Robots-Tag', 'noindex');

        return $response;
    }

    private function sampleQuotation(): Quotation
    {
        $quotation = new Quotation([
            'quotation_number' => 'DEMO-QT-001',
            'quotation_date' => '2026-12-01',
            'valid_until' => '2026-12-31',
            'subject' => 'Office IT setup',
            'status' => 'accepted',
            'notes' => 'Sample quotation for demonstration purposes.',
            'subtotal' => 100000,
            'discount_amount' => 0,
            'tax_total' => 18000,
            'shipping' => 0,
            'round_off' => 0,
            'grand_total' => 118000,
        ]);

        $quotation->setRelation('company', new Company([
            'name' => 'Demo IT Supplier',
            'address' => '10 Example Avenue',
            'email' => 'sales@example.test',
        ]));
        $quotation->setRelation('customer', new Customer([
            'name' => 'Example Office',
            'billing_address' => '20 Sample Street',
            'email' => 'office@example.test',
        ]));
        $quotation->setRelation('template', null);
        $quotation->setRelation('items', new Collection([
            $this->sampleItem('Business laptops', 'Hardware', 2, 'pcs', 40000),
            $this->sampleItem('On-site setup', 'Service', 1, 'visit', 5000),
            $this->sampleItem('Annual support package', 'Package', 1, 'year', 15000),
        ]));
        $quotation->setRelation('terms', new Collection([
            new TermsCondition(['title' => 'Payment terms', 'content' => '50% upfront and 50% after installation.']),
            new TermsCondition(['title' => 'Delivery', 'content' => 'Within 10 business days of order confirmation.']),
        ]));

        return $quotation;
    }

    private function sampleItem(string $name, string $description, int $quantity, string $unit, int $price): QuotationItem
    {
        $subtotal = $quantity * $price;
        $taxRate = 18;
        $tax = $subtotal * $taxRate / 100;

        $item = new QuotationItem([
            'name' => $name,
            'description' => $description,
            'quantity' => $quantity,
            'unit' => $unit,
            'unit_price' => $price,
            'discount_amount' => 0,
            'tax_rate_snapshot' => $taxRate,
            'tax_amount' => $tax,
            'total' => $subtotal + $tax,
        ]);

        return $item->setRelation('taxRate', null)->setRelation('options', new Collection);
    }
}
