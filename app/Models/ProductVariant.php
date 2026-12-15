<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'sku',
        'quantity',
        'price',
        'image',
        'active',
        'sync_enabled',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'quantity' => 'integer',
        'active' => 'boolean',
        'sync_enabled' => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function attributeOptions(): BelongsToMany
    {
        return $this->belongsToMany(
            AttributeOption::class,
            'attribute_option_product_variants',
            'product_variant_id',
            'attribute_option_id'
        )->withTimestamps();
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function getLabelAttribute(): string
    {
        return $this->attributeOptions
            ->sortBy(fn ($o) => $o->attribute->sort_order ?? 0)
            ->map(fn ($o) => $o->value)
            ->filter()
            ->implode(' / ');
    }

    public function getAttributeMapAttribute(): array
    {
        $map = [];
        foreach ($this->attributeOptions as $opt) {
            if ($opt->attribute) {
                $map[$opt->attribute->name] = $opt->value;
            }
        }

        return $map;
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class, 'product_variant_id');
    }
}
