<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attribute_options', function (Blueprint $table) {
            $table->id();

            $table->foreignId('attribute_id')
                ->constrained('attributes')
                ->cascadeOnDelete();

            $table->string('value');                      // Mens, Cotton, 50, Red, M
            $table->json('meta')->nullable();             // {"hex":"#FF0000"}
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            // একটি attribute-এ একই value দুইবার নয়
            $table->unique(['attribute_id', 'value'], 'uq_attribute_value');

            $table->index('sort_order');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attribute_options');
    }
};
