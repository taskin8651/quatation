<?php

namespace App\Services;

use App\Models\Quotation;
use App\Models\SalesOrder;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SalesOrderService
{
    public function __construct(private readonly DocumentNumberService $numberService)
    {
    }

    /**
     * Create a Sales Order from an accepted Quotation. Line items are copied
     * as an immutable snapshot — later edits to the quotation (which
     * shouldn't happen post-acceptance anyway) never affect the order.
     */
    public function createFromQuotation(Quotation $quotation, User $user): SalesOrder
    {
        return DB::transaction(function () use ($quotation, $user) {
            $quotation->loadMissing('items');

            $salesOrder = SalesOrder::create([
                'company_id' => $quotation->company_id,
                'quotation_id' => $quotation->id,
                'customer_id' => $quotation->customer_id,
                'sales_order_number' => $this->numberService->generate($quotation->company, 'sales_orders', 'sales_order_number', 'SO'),
                'order_date' => now()->toDateString(),
                'status' => 'draft',
                'subtotal' => $quotation->subtotal,
                'discount_amount' => $quotation->discount_amount,
                'tax_total' => $quotation->tax_total,
                'shipping' => $quotation->shipping,
                'round_off' => $quotation->round_off,
                'grand_total' => $quotation->grand_total,
                'notes' => $quotation->notes,
                'created_by' => $user->id,
                'updated_by' => $user->id,
            ]);

            foreach ($quotation->items as $item) {
                $salesOrder->items()->create([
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

            return $salesOrder;
        });
    }
}
