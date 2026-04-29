<?php

namespace App\Services\Discounts\Concerns;

trait HasPercentage
{
    /**
     * The amount of percentage that this discont remove 
     * ex: 10%
     * returns 10
     */
    abstract public static function percentage(): int;
}
