<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarqueeItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'text',
        'link',
        'marquee_id',
    ];

    public function marquee()
    {
        return $this->belongsTo(Marquee::class);
    }
}
