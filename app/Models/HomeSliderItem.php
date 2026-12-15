<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HomeSliderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'home_slider_id',
        'type',
        'media_file',
        'file_link',
        'file_serial',
        'status',
    ];

    protected $casts = [
        'file_serial' => 'integer',
    ];

    public function slider(): BelongsTo
    {
        return $this->belongsTo(HomeSlider::class, 'home_slider_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function mediaFile(): BelongsTo
    {
        return $this->belongsTo(FileManager::class, 'media_file');
    }

    protected function mediaUrl(): Attribute
    {
        return Attribute::get(fn () => $this->mediaFile
            ? ($this->mediaFile->url ?? asset($this->mediaFile->media_path))
            : null);
    }
}
