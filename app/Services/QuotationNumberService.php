<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Quotation;
use Illuminate\Support\Facades\DB;

class QuotationNumberService
{
    /**
     * Generate the next quotation number for a company, guarding against
     * duplicates under concurrent requests via a row lock on the company.
     */
    public function generate(Company $company): string
    {
        return DB::transaction(function () use ($company) {
            DB::table('companies')->where('id', $company->id)->lockForUpdate()->first();

            $year = now()->year;

            $lastNumber = Quotation::withTrashed()
                ->where('company_id', $company->id)
                ->where('quotation_number', 'like', $company->quotation_prefix.'-'.$year.'-%')
                ->lockForUpdate()
                ->orderByDesc('id')
                ->value('quotation_number');

            $nextSequence = 1;

            if ($lastNumber) {
                $parts = explode('-', $lastNumber);
                $nextSequence = ((int) end($parts)) + 1;
            }

            $padded = str_pad((string) $nextSequence, $company->quotation_number_padding ?? 4, '0', STR_PAD_LEFT);

            return str_replace(
                ['{PREFIX}', '{YEAR}', '{NUMBER}'],
                [$company->quotation_prefix, $year, $padded],
                $company->quotation_number_format
            );
        });
    }
}
