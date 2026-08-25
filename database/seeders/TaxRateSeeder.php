<?php

namespace Database\Seeders;

use App\Models\TaxRate;
use Illuminate\Database\Seeder;

class TaxRateSeeder extends Seeder
{
    public function run(): void
    {
        $rates = [
            ['name' => 'GST 18%', 'code' => 'GST18', 'rate' => 18.000, 'type' => 'gst'],
            ['name' => 'GST 12%', 'code' => 'GST12', 'rate' => 12.000, 'type' => 'gst'],
            ['name' => 'GST 5%', 'code' => 'GST5', 'rate' => 5.000, 'type' => 'gst'],
            ['name' => 'CGST 9%', 'code' => 'CGST9', 'rate' => 9.000, 'type' => 'cgst'],
            ['name' => 'SGST 9%', 'code' => 'SGST9', 'rate' => 9.000, 'type' => 'sgst'],
            ['name' => 'IGST 18%', 'code' => 'IGST18', 'rate' => 18.000, 'type' => 'igst'],
            ['name' => 'No Tax', 'code' => 'NIL', 'rate' => 0.000, 'type' => 'other'],
        ];

        foreach ($rates as $rate) {
            TaxRate::withoutGlobalScopes()->firstOrCreate(
                ['code' => $rate['code'], 'company_id' => null],
                $rate + ['status' => true]
            );
        }
    }
}
