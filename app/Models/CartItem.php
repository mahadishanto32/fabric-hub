<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'cart_id',
        'product_id',
        'product_variant_id',
        'quantity',
        'unit_price',
        'line_total',
        'item_details',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'line_total' => 'decimal:2',
        'item_details' => 'array',
    ];

    /**
     * Always keep line_total in sync with quantity * unit_price.
     */
    protected static function booted(): void
    {
        static::saving(function (CartItem $item) {
            // Jersey lines carry their own server-calculated total (price tiers + long-sleeve extra)
            if (($item->item_details['type'] ?? null) === 'jersey') {
                return;
            }

            $item->line_total = round($item->quantity * $item->unit_price, 2);
        });
    }

    /* ----------------------------- Relations ----------------------------- */

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }
}
