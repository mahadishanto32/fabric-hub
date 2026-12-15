<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class FileManager extends Model
{
    use HasFactory;

    public const TYPE_IMAGE = 'image';

    public const TYPE_VIDEO = 'video';

    public const TYPE_DOCUMENT = 'document';

    public const STORAGE_LOCAL = 'local';

    public const STORAGE_SERVER = 'server';

    protected $table = 'file_managers';

    protected $fillable = [
        'file_original_name',
        'media_path',
        'alt_text',
        'file_size',
        'file_extension',
        'type',
        'storage_type',
        'created_by',
        'last_updated_by',
    ];

    protected $casts = [
        'file_size' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $file) {
            $file->created_by ??= Auth::id();
            $file->last_updated_by ??= Auth::id();
        });

        static::updating(function (self $file) {
            $file->last_updated_by = Auth::id();
        });
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'last_updated_by');
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /** Public URL. Local files live under public/ (e.g. uploads/file-managers/x.jpg). */
    public function getUrlAttribute(): string
    {
        return filter_var($this->media_path, FILTER_VALIDATE_URL)
            ? $this->media_path
            : asset($this->media_path);
    }

    /** e.g. "1.25 MB" */
    public function getFormattedSizeAttribute(): string
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $i = $bytes > 0 ? (int) floor(log($bytes, 1024)) : 0;

        return round($bytes / (1024 ** $i), 2).' '.$units[$i];
    }
}
