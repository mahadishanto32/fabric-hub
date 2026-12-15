<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_attribute_option_images', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            $table->foreignId('attribute_id')
                ->constrained('attributes')
                ->cascadeOnDelete();

            $table->foreignId('attribute_option_id')
                ->constrained('attribute_options')
                ->cascadeOnDelete();

            $table->string('image');

            $table->timestamps();

            // একই প্রোডাক্টের একই অপশনের জন্য ডুপ্লিকেট রো আটকাতে চাইলে
            // (একাধিক ইমেজ দিতে চাইলে এই লাইনটি বাদ দিন)
            $table->unique(['product_id', 'attribute_option_id'], 'product_attr_option_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_attribute_option_images');
    }
};
