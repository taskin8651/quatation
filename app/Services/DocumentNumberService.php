<?php

namespace App\Services;

use App\Models\Company;
use Illuminate\Support\Facades\DB;

class DocumentNumberService
{
    /**
     * Generate the next sequential number for a document type (sales order,
     * invoice, receipt), scoped per company, guarding against duplicates
     * under concurrent requests via a row lock on the company.
     */
    public function generate(Company $company, string $table, string $numberColumn, string $prefix): string
    {
        return DB::transaction(function () use ($company, $table, $numberColumn, $prefix) {
            DB::table('companies')->where('id', $company->id)->lockForUpdate()->first();

            $year = now()->year;
            $pattern = "{$prefix}-{$year}-%";

            $lastNumber = DB::table($table)
                ->where('company_id', $company->id)
                ->where($numberColumn, 'like', $pattern)
                ->lockForUpdate()
                ->orderByDesc('id')
                ->value($numberColumn);

            $nextSequence = 1;

            if ($lastNumber) {
                $parts = explode('-', $lastNumber);
                $nextSequence = ((int) end($parts)) + 1;
            }

            $padded = str_pad((string) $nextSequence, 4, '0', STR_PAD_LEFT);

            return "{$prefix}-{$year}-{$padded}";
        });
    }
}
