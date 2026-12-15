<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(2, true).' Fabric';

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name).'-'.Str::random(5),
            'sku' => strtoupper(Str::random(10)),
            'product_code' => 'PC-'.fake()->unique()->numberBetween(1000, 9999),
            'category_id' => Category::factory(),
            'created_by' => User::factory(),
            'sale_price' => fake()->randomFloat(2, 100, 900),
            'previous_price' => null,
            'purchase_price' => null,
            'quantity' => 100,
            'minimum_order_quantity' => 10,
            'maxium_order_quantity' => 500,
            'featured_image' => 'uploads/file-managers/test-product.jpg',
            'gallery_images' => [],
            'is_featured' => true,
            'stock_type' => 'In Stock',
            'short_description' => fake()->sentence(12),
            'description' => '<p>'.fake()->paragraph().'</p>',
            'serial' => (string) fake()->numberBetween(1, 999),
            'delivery_type' => 'paid',
        ];
    }

    public function outOfStock(): static
    {
        return $this->state(fn () => ['stock_type' => 'Out of Stock']);
    }

    public function withoutVariants(): static
    {
        return $this->state(fn () => ['minimum_order_quantity' => 1]);
    }
}
