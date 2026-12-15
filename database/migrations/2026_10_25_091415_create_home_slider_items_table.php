<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_slider_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('home_slider_id')
                ->constrained('home_sliders')
                ->cascadeOnDelete();
            $table->enum('type', ['image', 'video'])->default('image');
            $table->foreignId('media_file')->nullable()->constrained('file_managers')->nullOnDelete();
            $table->string('file_link')->nullable();
            $table->unsignedInteger('file_serial')->default(0);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_slider_items');
    }
};
