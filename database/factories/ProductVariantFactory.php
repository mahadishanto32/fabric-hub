<?php

namespace Database\Factories;

use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductVariantFactory extends Factory
{
    protected $model = ProductVariant::class;

    public function definition(): array
    {
        return [
            'sku' => strtoupper(Str::random(12)),
            'quantity' => 25,
            'price' => fake()->randomFloat(2, 100, 900),
            'image' => null,
            'active' => true,
            'sync_enabled' => false,
        ];
    }
}
