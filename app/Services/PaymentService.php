<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Receipt;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentService
{
    public function __construct(private readonly DocumentNumberService $numberService)
    {
    }

    /**
     * Record a payment against an invoice, update the invoice's paid amount
     * and status, and issue a receipt. Server-recalculates the invoice
     * status from the ledger rather than trusting client input.
     */
    public function record(Invoice $invoice, array $data, User $user): Payment
    {
        return DB::transaction(function () use ($invoice, $data, $user) {
            $invoice = Invoice::whereKey($invoice->id)->lockForUpdate()->firstOrFail();

            $amount = (float) $data['amount'];
            $balance = $invoice->balanceDue();

            if ($amount > $balance + 0.01) {
                throw ValidationException::withMessages([
                    'amount' => "Payment amount cannot exceed the outstanding balance of ".number_format($balance, 2).".",
                ]);
            }

            $payment = Payment::create([
                'company_id' => $invoice->company_id,
                'invoice_id' => $invoice->id,
                'customer_id' => $invoice->customer_id,
                'amount' => $amount,
                'payment_date' => $data['payment_date'],
                'payment_method' => $data['payment_method'],
                'transaction_id' => $data['transaction_id'] ?? null,
                'notes' => $data['notes'] ?? null,
                'status' => 'completed',
                'created_by' => $user->id,
            ]);

            $newPaidAmount = $invoice->paid_amount + $amount;
            $invoice->update([
                'paid_amount' => $newPaidAmount,
                'status' => $newPaidAmount >= $invoice->grand_total - 0.01 ? 'paid' : 'partially_paid',
                'updated_by' => $user->id,
            ]);

            Receipt::create([
                'company_id' => $invoice->company_id,
                'payment_id' => $payment->id,
                'customer_id' => $invoice->customer_id,
                'invoice_id' => $invoice->id,
                'receipt_number' => $this->numberService->generate($invoice->company, 'receipts', 'receipt_number', 'REC'),
                'issued_date' => now()->toDateString(),
            ]);

            return $payment;
        });
    }
}
