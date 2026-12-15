<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class AttributeProduct extends Pivot
{
    protected $table = 'attribute_products';

    protected $fillable = [
        'product_id',
        'attribute_id',
    ];

    // Pivot-এ timestamps থাকলে এটা দরকার
    public $timestamps = true;
}
