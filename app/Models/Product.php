<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'slug',
        'sku',
        'product_code',
        'category_id',
        'material_id',
        'sale_price',
        'previous_price',
        'purchase_price',
        'quantity',
        'minimum_order_quantity',
        'maxium_order_quantity',
        'featured_image',
        'gallery_images',
        'is_featured',
        'stock_type',
        'size_chart',
        'short_description',
        'description',
        'serial',
        'delivery_type',
        'created_by',
        'last_updated_by',
        'customizer_type',
        'customizer_settings',
    ];

    /**
     * Attribute casting.
     */
    protected $casts = [
        'gallery_images' => 'array',
        'is_featured' => 'boolean',
        'sale_price' => 'decimal:2',
        'previous_price' => 'decimal:2',
        'purchase_price' => 'decimal:2',
        'quantity' => 'integer',
        'minimum_order_quantity' => 'integer',
        'maxium_order_quantity' => 'integer',
        'category_id' => 'integer',
        'brand_id' => 'integer',
        'material_id' => 'integer',
        'customizer_settings' => 'array',
    ];

    /**
     * Default attribute values.
     */
    protected $attributes = [
        'is_featured' => 1,
        'stock_type' => 'In Stock',
        'delivery_type' => 'paid',
    ];

    /**
     * Boot function - auto-generate slug if not provided.
     */
    protected static function booted(): void
    {
        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name).'-'.Str::random(5);
            }
        });
    }

    /* -----------------------------------------------------------
     | Relations
     ----------------------------------------------------------- */

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'last_updated_by');
    }

    /**
     * Named productAttributes() because "attributes" clashes with
     * Eloquent's internal $attributes property.
     */
    public function productAttributes(): BelongsToMany
    {
        return $this->belongsToMany(Attribute::class, 'attribute_products')
            ->withTimestamps()
            ->orderBy('attributes.sort_order');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function optionImages(): HasMany
    {
        return $this->hasMany(ProductAttributeOptionImage::class);
    }

    /* -----------------------------------------------------------
     | Accessors
     ----------------------------------------------------------- */

    /** Full URL of the featured image (stored under public/uploads/file-managers). */
    public function getFeaturedImageUrlAttribute(): ?string
    {
        return $this->featured_image ? asset($this->featured_image) : null;
    }

    /** Full URLs of the gallery images. */
    public function getGalleryImageUrlsAttribute(): array
    {
        return collect($this->gallery_images ?? [])->map(fn ($p) => asset($p))->all();
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }
}
