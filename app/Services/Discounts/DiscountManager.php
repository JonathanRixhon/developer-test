<?php

namespace App\Services\Discounts;

use App\Models\Order;
use App\Services\Discounts\Concerns\HasPercentage;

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
        $percentages = 0;
        $this->order->discounts = [];

        foreach ($this->applicableDiscounts() as $discount) {
            $this->order = $discount::apply($this->order);

            if (in_array(HasPercentage::class, class_uses($discount))) {
                $percentages += $discount::percentage();
            }

            $this->order->discounts = [...$this->order->discounts, $discount];
        }

        $this->applyPercentages($percentages);

        return $this;
    }

    public function applyPercentages(int $percentages)
    {
        if ($percentages >= 20) {
            $percentages = 20;
        }

        $this->order->total *= (100 - $percentages) / 100;
    }
}
