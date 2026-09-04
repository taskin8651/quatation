<?php

namespace Database\Seeders;

use App\Models\ExpenseCategory;
use Illuminate\Database\Seeder;

class ExpenseCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Rent', 'Salary & Wages', 'Utilities', 'Office Supplies',
            'Travel & Transport', 'Marketing & Advertising', 'Software & Subscriptions',
            'Maintenance & Repairs', 'Taxes & Licenses', 'Other',
        ];

        foreach ($categories as $name) {
            ExpenseCategory::withoutGlobalScopes()->firstOrCreate(
                ['name' => $name, 'company_id' => null],
                ['status' => true]
            );
        }
    }
}
