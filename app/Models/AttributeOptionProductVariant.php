<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class AttributeOptionProductVariant extends Pivot
{
    protected $table = 'attribute_option_product_variants';

    protected $fillable = [
        'product_variant_id',
        'attribute_option_id',
    ];

    public $timestamps = true;
}
