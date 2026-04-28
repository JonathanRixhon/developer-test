<?php

namespace App\Services\Discounts;

use App\Models\Order;

class TotalDiscount extends Discount
{
    /**
     * The rule that says if the discount should be applied.
     */
    public static function shouldBeApplied(Order $order): bool
    {
        return $order->original_price >= 100;
    }

    /**
     * Apply the actual discount
     */
    public static function apply(Order $order): Order
    {
        $order->total = $order->total * 0.9;

        return $order;
    }
}
