<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // Basic info
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('sku')->unique();
            $table->string('product_code')->nullable();

            // Category relation
            $table->foreignId('category_id')
                ->constrained('categories')
                ->onDelete('cascade');

            // Pricing
            $table->decimal('sale_price', 10, 2);
            $table->decimal('previous_price', 10, 2)->nullable();
            $table->decimal('purchase_price', 10, 2)->nullable();

            // Quantity
            $table->integer('quantity')->nullable();
            $table->integer('minimum_order_quantity')->nullable();
            $table->integer('maxium_order_quantity')->nullable();

            // Media
            $table->string('featured_image');
            $table->json('gallery_images')->nullable();

            // Flags & status
            $table->boolean('is_featured')->default(true);
            $table->enum('stock_type', ['In Stock', 'Out of Stock', 'Pre Order'])
                ->default('In Stock');

            // Extra details
            $table->longText('size_chart')->nullable();
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();

            // Serial
            $table->string('serial')->nullable();

            // Delivery
            $table->enum('delivery_type', ['paid', 'free'])->default('paid');

            // User relations
            $table->foreignId('created_by')
                ->constrained('users')
                ->onDelete('cascade');
            $table->foreignId('last_updated_by')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
