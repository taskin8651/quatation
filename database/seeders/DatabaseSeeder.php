<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            DemoCompanySeeder::class,
            AdminUserSeeder::class,
            TaxRateSeeder::class,
            TermsConditionSeeder::class,
            QuotationTemplateSeeder::class,
            CatalogSeeder::class,
            CustomerSeeder::class,
            DemoQuotationSeeder::class,
        ]);
    }
}
