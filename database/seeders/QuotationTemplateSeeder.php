<?php

namespace Database\Seeders;

use App\Models\QuotationTemplate;
use Illuminate\Database\Seeder;

class QuotationTemplateSeeder extends Seeder
{
    public function run(): void
    {
        QuotationTemplate::withoutGlobalScopes()->firstOrCreate(
            ['name' => 'Modern', 'company_id' => null],
            [
                'layout' => 'modern',
                'config' => [
                    'primary_color' => '#4f46e5',
                    'font' => 'Inter, sans-serif',
                    'show_bank_details' => true,
                    'show_signature' => true,
                    'show_notes' => true,
                ],
                'is_default' => true,
                'status' => true,
            ]
        );
    }
}
