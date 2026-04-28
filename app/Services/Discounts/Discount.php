<?php

namespace App\Services\Discounts;

use App\Models\Order;

abstract class Discount
{
    /**
     * The rule that says if the discount should be applied.
     */
    abstract public static function shouldBeApplied(Order $order): bool;

    /**
     * Apply the actual discount
     */
    abstract public static function apply(Order $order): Order;
}
