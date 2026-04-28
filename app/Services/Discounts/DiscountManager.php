<?php

namespace App\Services\Discounts;

use App\Models\Order;

class DiscountManager
{
    public Order $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    /**
     * Get the discount that are available to use
     */
    public function availableDiscounts(): array
    {
        return config('discount.available');
    }

    /**
     * Get the discounts that will be applied
     */
    public function applicableDiscounts(): array
    {
        return array_reduce(
            $this->availableDiscounts(),
            function (array $discounts, string $discountClass) {
                if ($discountClass::shouldBeApplied($this->order)) {
                    $discounts[] = $discountClass;
                }

                return $discounts;
            }, []);
    }
    
    /**
     * Apply the discounts to the order
     */
    public function applyDiscounts(): self
    {
        $this->order->discounts = $this->applicableDiscounts();

        foreach ($this->applicableDiscounts() as $discount) {
            $this->order = $discount::apply($this->order);
        }

        return $this;
    }
}
