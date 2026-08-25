<?php

namespace Database\Seeders;

use App\Models\TermsCondition;
use Illuminate\Database\Seeder;

class TermsConditionSeeder extends Seeder
{
    public function run(): void
    {
        $terms = [
            [
                'title' => 'General Terms',
                'type' => 'general',
                'content' => "This quotation is valid until the date mentioned above.\nPrices are subject to change without prior notice after expiry.\nAll disputes are subject to local jurisdiction.",
            ],
            [
                'title' => 'Payment Terms',
                'type' => 'payment',
                'content' => "50% advance payment is required to begin work.\nRemaining 50% is due upon delivery/completion.\nPayments can be made via bank transfer, UPI, or cheque.",
            ],
            [
                'title' => 'Software Development Terms',
                'type' => 'software',
                'content' => "Scope of work is limited to the modules listed in this quotation.\nAdditional features requested during development will be quoted separately.\nSource code is delivered after full payment is received.",
            ],
            [
                'title' => 'Hardware Terms',
                'type' => 'hardware',
                'content' => "Hardware pricing excludes installation unless explicitly mentioned.\nManufacturer warranty applies as per product terms.\nDelivery timelines depend on stock availability.",
            ],
            [
                'title' => 'Warranty Terms',
                'type' => 'warranty',
                'content' => "Standard warranty period is 12 months from the date of delivery.\nWarranty covers manufacturing defects only, not physical/water damage.",
            ],
            [
                'title' => 'AMC Terms',
                'type' => 'amc',
                'content' => "AMC covers preventive maintenance visits as per the agreed schedule.\nSpare parts, if required, are billed separately unless included in the plan.",
            ],
            [
                'title' => 'Delivery Terms',
                'type' => 'delivery',
                'content' => "Estimated delivery timelines are indicative and may vary based on project complexity.\nDelays due to client-side dependencies are not the responsibility of the vendor.",
            ],
            [
                'title' => 'Hosting Terms',
                'type' => 'hosting',
                'content' => "Hosting charges are billed annually in advance.\nDowntime caused by third-party infrastructure providers is outside our control.",
            ],
        ];

        foreach ($terms as $term) {
            TermsCondition::withoutGlobalScopes()->firstOrCreate(
                ['title' => $term['title'], 'company_id' => null],
                $term + ['status' => true]
            );
        }
    }
}
