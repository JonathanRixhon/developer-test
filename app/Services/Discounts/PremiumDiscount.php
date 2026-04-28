<?php

namespace App\Services\Discounts;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class PremiumDiscount extends Discount
{
    /**
     * The rule that says if the discount should be applied.
     */
    public static function shouldBeApplied(Order $order): bool
    {
        return Auth::check();
    }

    /**
     * Apply the actual discount
     */
    public static function apply(Order $order): Order
    {
        $order->total = $order->total * 0.95;

        return $order;
    }
}
