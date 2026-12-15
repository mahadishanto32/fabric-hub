<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attributes', function (Blueprint $table) {
            $table->id();

            $table->string('name');                       // Genders, Materials, GSM
            $table->string('slug')->unique();             // genders, materials, gsm

            $table->enum('type', ['select', 'text', 'number'])
                ->default('select');                    // UI render hint

            $table->boolean('is_variant')->default(true); // variant তৈরি করবে কি না

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            // Indexes
            $table->index('is_variant');
            $table->index('sort_order');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attributes');
    }
};
