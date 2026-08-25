<?php

namespace App\Services;

use App\Models\Item;

class PricingService
{
    /**
     * Resolve the unit price for an item at a given quantity, using tier
     * pricing (item_prices) when defined, falling back to the base price.
     */
    public function resolvePrice(Item $item, float $qty): float
    {
        $tier = $item->prices
            ->first(fn ($price) => $qty >= $price->min_qty && ($price->max_qty === null || $qty <= $price->max_qty));

        return (float) ($tier?->price ?? $item->base_price);
    }
}
