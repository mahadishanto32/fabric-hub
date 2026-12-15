<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Material extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'slug',
        'image',
        'status',
    ];

    /**
     * Default attribute values.
     */
    protected $attributes = [
        'status' => 'active',
    ];

    /**
     * Boot the model.
     */
    protected static function booted(): void
    {
        static::creating(function (Material $material) {
            if (empty($material->slug)) {
                $material->slug = Str::slug($material->name);
            }
        });

        static::updating(function (Material $material) {
            if ($material->isDirty('name') && ! $material->isDirty('slug')) {
                $material->slug = Str::slug($material->name);
            }
        });
    }

    /**
     * Scope: only active materials.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
