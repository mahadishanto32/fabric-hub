<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attribute_option_product_variants', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_variant_id')
                ->constrained('product_variants')
                ->cascadeOnDelete();

            $table->foreignId('attribute_option_id')
                ->constrained('attribute_options')
                ->cascadeOnDelete();

            $table->timestamps();

            // একই variant-এ একই option দুইবার নয়
            $table->unique(
                ['product_variant_id', 'attribute_option_id'],
                'uq_variant_option'
            );

            // Option দিয়ে filter করার জন্য আলাদা index
            $table->index('attribute_option_id', 'idx_option');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attribute_option_product_variants');
    }
};
