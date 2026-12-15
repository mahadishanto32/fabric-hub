<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('file_managers', function (Blueprint $table) {
            $table->id();
            $table->string('file_original_name');
            $table->string('media_path');
            $table->string('alt_text')->nullable();
            $table->unsignedBigInteger('file_size')->default(0)->comment('Size in bytes');
            $table->string('file_extension', 20);
            $table->enum('type', ['image', 'video', 'document'])->index();
            $table->enum('storage_type', ['local', 'server'])->default('local');

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('last_updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('file_managers');
    }
};
