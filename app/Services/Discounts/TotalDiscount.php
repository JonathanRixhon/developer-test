<?php

namespace App\Services\Discounts;

use App\Models\Order;
use App\Services\Discounts\Concerns\HasPercentage;

class TotalDiscount extends Discount
{
    use HasPercentage;
    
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
        return $order;
    }

    /**
     * The amount of percentage that this discont remove 
     * ex: 10% -> 10
     */
    public static function percentage(): int {
        return 10;
    }
}
