<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HomeSlider extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'serial',
        'status',
    ];

    protected $casts = [
        'serial' => 'integer',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(HomeSliderItem::class)->orderBy('file_serial');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
