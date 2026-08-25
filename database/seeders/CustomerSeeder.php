<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::where('name', 'Demo IT Solutions')->first();

        if (! $company) {
            return;
        }

        $customers = [
            ['name' => 'Rahul Mehta', 'customer_type' => 'individual', 'email' => 'rahul.mehta@example.test', 'phone' => '9820011223', 'city' => 'Mumbai', 'state' => 'Maharashtra'],
            ['name' => 'Priya Nair', 'company_name' => 'Nair Textiles', 'customer_type' => 'business', 'email' => 'priya@nairtextiles.test', 'phone' => '9820011224', 'city' => 'Pune', 'state' => 'Maharashtra'],
            ['name' => 'Arjun Kapoor', 'company_name' => 'Kapoor Logistics Pvt Ltd', 'customer_type' => 'company', 'email' => 'arjun@kapoorlogistics.test', 'phone' => '9820011225', 'city' => 'Ahmedabad', 'state' => 'Gujarat', 'gstin' => '24AAACK1234F1Z1'],
            ['name' => 'Municipal Corporation Office', 'customer_type' => 'government', 'email' => 'procurement@municipal.test', 'phone' => '9820011226', 'city' => 'Nagpur', 'state' => 'Maharashtra'],
        ];

        foreach ($customers as $data) {
            Customer::withoutGlobalScopes()->firstOrCreate(
                ['email' => $data['email'], 'company_id' => $company->id],
                $data + ['company_id' => $company->id, 'country' => 'India', 'status' => true]
            );
        }
    }
}
