<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Receipt;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class PosService
{
    public function __construct(
        private readonly QuotationCalculationService $calculationService,
        private readonly DocumentNumberService $numberService,
    ) {
    }

    /**
     * Record a walk-in / counter sale as a fully-formed invoice (optionally
     * with an immediate payment + receipt), bypassing the quotation/sales
     * order flow entirely for point-of-sale style checkouts.
     */
    public function sell(array $data, User $user): Invoice
    {
        return DB::transaction(function () use ($data, $user) {
            $selectedCustomer = isset($data['customer_id']) ? Customer::findOrFail($data['customer_id']) : null;
            $company = $user->company ?? $selectedCustomer?->company ?? Company::query()->orderBy('id')->firstOrFail();

            $customer = $selectedCustomer ?? $this->createCustomer($data, $company, $user);

            $calculated = $this->calculationService->recalculate(
                $data['items'],
                Arr::only($data, ['discount_type', 'discount_value', 'shipping'])
            );

            $paidAmount = min(max((float) $data['amount_paid'], 0), $calculated['grand_total']);
            $status = match (true) {
                $paidAmount >= $calculated['grand_total'] - 0.01 => 'paid',
                $paidAmount > 0 => 'partially_paid',
                default => 'sent',
            };

            $invoice = Invoice::create([
                'company_id' => $company->id,
                'sales_order_id' => null,
                'quotation_id' => null,
                'customer_id' => $customer->id,
                'invoice_number' => $this->numberService->generate($company, 'invoices', 'invoice_number', 'INV'),
                'invoice_date' => now()->toDateString(),
                'due_date' => now()->toDateString(),
                'status' => $status,
                'paid_amount' => $paidAmount,
                'notes' => $data['notes'] ?? null,
                'created_by' => $user->id,
                'updated_by' => $user->id,
                'subtotal' => $calculated['subtotal'],
                'discount_amount' => $calculated['discount_amount'],
                'tax_total' => $calculated['tax_total'],
                'shipping' => $calculated['shipping'],
                'round_off' => $calculated['round_off'],
                'grand_total' => $calculated['grand_total'],
            ]);

            foreach ($calculated['items'] as $line) {
                $invoice->items()->create($line);
            }

            $sync = [];
            foreach (array_values($data['term_ids'] ?? []) as $index => $termId) {
                $sync[$termId] = ['sort_order' => $index];
            }
            $invoice->terms()->sync($sync);

            if ($paidAmount > 0) {
                $payment = Payment::create([
                    'company_id' => $company->id,
                    'invoice_id' => $invoice->id,
                    'customer_id' => $customer->id,
                    'amount' => $paidAmount,
                    'payment_date' => now()->toDateString(),
                    'payment_method' => $data['payment_method'],
                    'status' => 'completed',
                    'created_by' => $user->id,
                ]);

                Receipt::create([
                    'company_id' => $company->id,
                    'payment_id' => $payment->id,
                    'customer_id' => $customer->id,
                    'invoice_id' => $invoice->id,
                    'receipt_number' => $this->numberService->generate($company, 'receipts', 'receipt_number', 'REC'),
                    'issued_date' => now()->toDateString(),
                ]);
            }

            return $invoice;
        });
    }

    private function createCustomer(array $data, Company $company, User $user): Customer
    {
        return Customer::create([
            'company_id' => $company->id,
            'customer_type' => 'individual',
            'name' => $data['customer_name'],
            'phone' => $data['customer_phone'] ?? null,
            'status' => true,
            'created_by' => $user->id,
            'updated_by' => $user->id,
        ]);
    }
}
