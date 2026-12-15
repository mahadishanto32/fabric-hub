<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Attribute extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'type',
        'is_variant',
        'sort_order',
    ];

    protected $casts = [
        'is_variant' => 'boolean',
        'sort_order' => 'integer',
    ];

    /* -----------------------------------------------------------
     | Boot: name থেকে slug auto-generate
     ----------------------------------------------------------- */
    protected static function booted(): void
    {
        static::creating(function (Attribute $attr) {
            if (empty($attr->slug)) {
                $attr->slug = Str::slug($attr->name);
            }
        });

        static::updating(function (Attribute $attr) {
            if ($attr->isDirty('name') && empty($attr->slug)) {
                $attr->slug = Str::slug($attr->name);
            }
        });
    }

    /* -----------------------------------------------------------
     | Relations
     ----------------------------------------------------------- */

    // একটা attribute-এর অনেক option
    public function options(): HasMany
    {
        return $this->hasMany(AttributeOption::class)
            ->orderBy('sort_order');
    }

    // কোন কোন product-এ এই attribute ব্যবহার হচ্ছে
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'attribute_products');
    }

    /* -----------------------------------------------------------
     | Scopes
     ----------------------------------------------------------- */

    public function scopeVariantable($query)
    {
        return $query->where('is_variant', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    /* -----------------------------------------------------------
     | Helpers
     ----------------------------------------------------------- */

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
