<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Core setup data every real deployment needs: roles/permissions, the
        // one system Super Admin, and the shared catalog defaults (tax rates,
        // terms, quotation template) that companies build on top of.
        $this->call([
            RolePermissionSeeder::class,
            AdminUserSeeder::class,
            TaxRateSeeder::class,
            TermsConditionSeeder::class,
            QuotationTemplateSeeder::class,
            ExpenseCategorySeeder::class,
        ]);

        // Fake company + sample customers/catalog/quotations for local dev
        // and manual QA only — must never run against a production database.
        if (app()->environment(['local', 'testing'])) {
            $this->call([
                DemoCompanySeeder::class,
                CatalogSeeder::class,
                CustomerSeeder::class,
                DemoQuotationSeeder::class,
            ]);
        }
    }
}
