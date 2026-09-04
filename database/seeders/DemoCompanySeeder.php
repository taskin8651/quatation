<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\PermissionRegistrar;

class DemoCompanySeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::firstOrCreate(
            ['name' => 'Demo IT Solutions'],
            [
                'legal_name' => 'Demo IT Solutions Private Limited',
                'email' => 'contact@demoitsolutions.test',
                'phone' => '+91 98765 43210',
                'alternate_phone' => '+91 98765 43211',
                'website' => 'https://demoitsolutions.test',
                'gstin' => '27ABCDE1234F1Z5',
                'pan' => 'ABCDE1234F',
                'cin' => 'U72900MH2015PTC123456',
                'address' => '4th Floor, Tech Park, Andheri East',
                'city' => 'Mumbai',
                'state' => 'Maharashtra',
                'country' => 'India',
                'pincode' => '400069',
                'currency' => 'INR',
                'bank_name' => 'HDFC Bank',
                'account_holder' => 'Demo IT Solutions Pvt Ltd',
                'account_number' => '50100123456789',
                'ifsc' => 'HDFC0001234',
                'branch' => 'Andheri East Branch',
                'upi' => 'demoit@hdfcbank',
                'authorized_person' => 'Rohan Sharma',
                'designation' => 'Director',
                'terms' => "1. Prices are valid for the validity period mentioned in the quotation.\n2. 50% advance payment required to initiate the project.\n3. Delivery timelines start after advance payment is received.",
                'quotation_prefix' => 'QT',
                'quotation_number_format' => '{PREFIX}-{YEAR}-{NUMBER}',
                'quotation_number_padding' => 4,
                'status' => true,
            ]
        );

        // This seeder only ever runs in local/testing (see DatabaseSeeder), so a
        // fixed, well-known password is fine here — it never reaches a real deploy.
        $admin = User::firstOrCreate(
            ['email' => 'admin@demoitsolutions.test'],
            [
                'name' => 'Demo Admin',
                'password' => Hash::make('password'),
                'company_id' => $company->id,
                'status' => true,
                'email_verified_at' => now(),
            ]
        );

        app(PermissionRegistrar::class)->setPermissionsTeamId($company->id);
        $admin->syncRoles(['Admin']);
    }
}
