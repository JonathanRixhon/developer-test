<?php

namespace App\Models;

use App\Services\Discounts\DiscountManager;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['total', 'original_price', 'email', 'customer_id', 'discounts'])]
class Order extends Model
{
    use SoftDeletes;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'discounts' => 'array',
        ];
    }

    /**
     * Get the post that owns the comment.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Apply the discounts to the price and modify the disounts attribute to keep track of it
     */
    public function applyDiscounts(): self
    {
        return new DiscountManager($this)
            ->applyDiscounts()
            ->order;
    }
}
