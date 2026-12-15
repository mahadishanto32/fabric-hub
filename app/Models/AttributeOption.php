<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttributeOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'attribute_id',
        'value',
        'meta',
        'sort_order',
    ];

    protected $casts = [
        'meta' => 'array',   // JSON → PHP array
        'sort_order' => 'integer',
    ];

    /* -----------------------------------------------------------
     | Relations
     ----------------------------------------------------------- */

    // এই option কোন attribute-এর
    public function attribute(): BelongsTo
    {
        return $this->belongsTo(Attribute::class);
    }

    // কোন কোন variant এই option ব্যবহার করে
    public function variants()
    {
        return $this->belongsToMany(
            ProductVariant::class,
            'attribute_option_product_variants',
            'attribute_option_id',
            'product_variant_id'
        )->withTimestamps();
    }

    /* -----------------------------------------------------------
     | Scopes
     ----------------------------------------------------------- */

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('value');
    }

    /* -----------------------------------------------------------
     | Helpers
     ----------------------------------------------------------- */

    // color attribute-এর hex সহজে পাওয়ার জন্য
    public function getColorHexAttribute(): ?string
    {
        return $this->meta['hex'] ?? null;
    }
}
