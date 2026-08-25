<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Quotation;
use App\Models\SalesOrder;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class InvoiceService
{
    public function __construct(private readonly DocumentNumberService $numberService)
    {
    }

    public function createFromSalesOrder(SalesOrder $salesOrder, User $user, ?string $dueDate = null): Invoice
    {
        $salesOrder->loadMissing('items');

        return $this->create(
            company: $salesOrder->company,
            customerId: $salesOrder->customer_id,
            salesOrderId: $salesOrder->id,
            quotationId: $salesOrder->quotation_id,
            totals: $salesOrder->only(['subtotal', 'discount_amount', 'tax_total', 'shipping', 'round_off', 'grand_total']),
            notes: $salesOrder->notes,
            items: $salesOrder->items,
            user: $user,
            dueDate: $dueDate,
        );
    }

    public function createFromQuotation(Quotation $quotation, User $user, ?string $dueDate = null): Invoice
    {
        $quotation->loadMissing('items');

        return $this->create(
            company: $quotation->company,
            customerId: $quotation->customer_id,
            salesOrderId: null,
            quotationId: $quotation->id,
            totals: $quotation->only(['subtotal', 'discount_amount', 'tax_total', 'shipping', 'round_off', 'grand_total']),
            notes: $quotation->notes,
            items: $quotation->items,
            user: $user,
            dueDate: $dueDate,
        );
    }

    private function create(
        \App\Models\Company $company,
        int $customerId,
        ?int $salesOrderId,
        ?int $quotationId,
        array $totals,
        ?string $notes,
        iterable $items,
        User $user,
        ?string $dueDate,
    ): Invoice {
        return DB::transaction(function () use ($company, $customerId, $salesOrderId, $quotationId, $totals, $notes, $items, $user, $dueDate) {
            $invoice = Invoice::create([
                'company_id' => $company->id,
                'sales_order_id' => $salesOrderId,
                'quotation_id' => $quotationId,
                'customer_id' => $customerId,
                'invoice_number' => $this->numberService->generate($company, 'invoices', 'invoice_number', 'INV'),
                'invoice_date' => now()->toDateString(),
                'due_date' => $dueDate ?? now()->addDays(15)->toDateString(),
                'status' => 'draft',
                'notes' => $notes,
                'created_by' => $user->id,
                'updated_by' => $user->id,
                ...$totals,
            ]);

            foreach ($items as $item) {
                $invoice->items()->create([
                    'item_id' => $item->item_id,
                    'name' => $item->name,
                    'description' => $item->description,
                    'quantity' => $item->quantity,
                    'unit' => $item->unit,
                    'unit_price' => $item->unit_price,
                    'discount_amount' => $item->discount_amount,
                    'tax_rate_id' => $item->tax_rate_id,
                    'tax_rate_snapshot' => $item->tax_rate_snapshot,
                    'tax_amount' => $item->tax_amount,
                    'total' => $item->total,
                    'sort_order' => $item->sort_order,
                ]);
            }

            return $invoice;
        });
    }
}
