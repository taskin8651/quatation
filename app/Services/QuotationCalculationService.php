<?php

namespace App\Services;

use App\Models\TaxRate;

class QuotationCalculationService
{
    /**
     * The single source of truth for quotation totals. Client-submitted
     * prices/discounts/totals are never trusted directly for money fields —
     * only quantity/price/discount *inputs* are read here and every amount
     * (line discount, line tax, subtotal, quotation discount, tax, grand
     * total) is recomputed from scratch on the server.
     *
     * @param  array<int, array{item_id?: ?int, name: string, description?: ?string, quantity: float, unit: ?string, unit_price: float, discount_type: string, discount_value: float, tax_rate_id: ?int, sort_order?: int}>  $items
     * @param  array{discount_type: string, discount_value: float, shipping: float}  $meta
     */
    public function recalculate(array $items, array $meta): array
    {
        $taxRateIds = collect($items)->pluck('tax_rate_id')->filter()->unique()->values();
        $taxRates = TaxRate::whereIn('id', $taxRateIds)->get()->keyBy('id');

        $lines = [];
        $subtotal = 0.0;
        $itemDiscountTotal = 0.0;

        foreach ($items as $index => $item) {
            $qty = max(0, (float) ($item['quantity'] ?? 0));
            $unitPrice = max(0, (float) ($item['unit_price'] ?? 0));
            $gross = round($qty * $unitPrice, 2);

            $discountAmount = $this->computeDiscount(
                $gross,
                $item['discount_type'] ?? 'fixed',
                (float) ($item['discount_value'] ?? 0)
            );

            $net = max(0, $gross - $discountAmount);

            $subtotal += $gross;
            $itemDiscountTotal += $discountAmount;

            $lines[$index] = [
                'item_id' => $item['item_id'] ?? null,
                'name' => $item['name'] ?? '',
                'description' => $item['description'] ?? null,
                'quantity' => $qty,
                'unit' => $item['unit'] ?? 'unit',
                'unit_price' => round($unitPrice, 2),
                'discount_type' => $item['discount_type'] ?? 'fixed',
                'discount_value' => (float) ($item['discount_value'] ?? 0),
                'discount_amount' => round($discountAmount, 2),
                'gross' => $gross,
                'net' => $net,
                'tax_rate_id' => $item['tax_rate_id'] ?? null,
                'tax_rate_snapshot' => (float) ($taxRates[$item['tax_rate_id'] ?? null]->rate ?? 0),
                'sort_order' => $item['sort_order'] ?? $index,
            ];
        }

        $netAfterItemDiscount = max(0, $subtotal - $itemDiscountTotal);

        $quotationDiscountAmount = $this->computeDiscount(
            $netAfterItemDiscount,
            $meta['discount_type'] ?? 'fixed',
            (float) ($meta['discount_value'] ?? 0)
        );
        $quotationDiscountAmount = min($quotationDiscountAmount, $netAfterItemDiscount);

        $taxTotal = 0.0;

        foreach ($lines as $index => $line) {
            $share = $netAfterItemDiscount > 0 ? $line['net'] / $netAfterItemDiscount : 0;
            $taxableBase = max(0, $line['net'] - ($quotationDiscountAmount * $share));
            $taxAmount = round($taxableBase * ($line['tax_rate_snapshot'] / 100), 2);
            $total = round($taxableBase + $taxAmount, 2);

            $taxTotal += $taxAmount;

            unset($lines[$index]['gross'], $lines[$index]['net']);
            $lines[$index]['tax_amount'] = $taxAmount;
            $lines[$index]['total'] = $total;
        }

        $shipping = max(0, (float) ($meta['shipping'] ?? 0));
        $discountAmountTotal = round($itemDiscountTotal + $quotationDiscountAmount, 2);
        $taxTotal = round($taxTotal, 2);

        $rawGrandTotal = $subtotal - $discountAmountTotal + $taxTotal + $shipping;
        $grandTotal = round($rawGrandTotal);
        $roundOff = round($grandTotal - $rawGrandTotal, 2);

        return [
            'items' => array_values($lines),
            'subtotal' => round($subtotal, 2),
            'discount_type' => $meta['discount_type'] ?? 'fixed',
            'discount_value' => (float) ($meta['discount_value'] ?? 0),
            'discount_amount' => $discountAmountTotal,
            'tax_total' => $taxTotal,
            'shipping' => round($shipping, 2),
            'round_off' => $roundOff,
            'grand_total' => round($grandTotal, 2),
        ];
    }

    private function computeDiscount(float $base, string $type, float $value): float
    {
        if ($value <= 0) {
            return 0.0;
        }

        $amount = $type === 'percentage' ? $base * ($value / 100) : $value;

        return min(max($amount, 0), $base);
    }
}
