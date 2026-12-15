<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('wishlists') || ! Schema::hasColumn('wishlists', 'customer_id')) {
            return;
        }

        // Guest wishlists are keyed by session_id, so customer_id must allow NULL.
        Schema::table('wishlists', function (Blueprint $table) {
            $table->unsignedBigInteger('customer_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('wishlists') || ! Schema::hasColumn('wishlists', 'customer_id')) {
            return;
        }

        Schema::table('wishlists', function (Blueprint $table) {
            $table->unsignedBigInteger('customer_id')->nullable(false)->change();
        });
    }
};
