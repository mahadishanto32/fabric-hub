<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'product_variant_id',
        'product_name',
        'variant_label',
        'sku',
        'quantity',
        'returned_quantity',
        'stock_held',
        'inventory_deducted',
        'unit_price',
        'line_total',
        'jersey_design_id',
        'design_snapshot',
        'production_status',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'returned_quantity' => 'integer',
        'stock_held' => 'integer',
        'inventory_deducted' => 'integer',
        'unit_price' => 'decimal:2',
        'line_total' => 'decimal:2',
        'design_snapshot' => 'array',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    public function jerseyDesign()
    {
        return $this->belongsTo(JerseyDesign::class);
    }
}
