<?php

use App\Services\Discounts\PremiumDiscount;
use App\Services\Discounts\TotalDiscount;

return [
    'max_percentage' => 0.8,
    'available' => [
        TotalDiscount::class,
        PremiumDiscount::class
    ],
];
