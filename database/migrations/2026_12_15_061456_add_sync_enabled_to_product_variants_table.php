<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('product_variants') || Schema::hasColumn('product_variants', 'sync_enabled')) {
            return;
        }

        // Whether this variant's stock is kept in sync with the catalogue.
        Schema::table('product_variants', function (Blueprint $table) {
            $table->boolean('sync_enabled')->default(false)->after('active');
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('product_variants') || ! Schema::hasColumn('product_variants', 'sync_enabled')) {
            return;
        }

        Schema::table('product_variants', function (Blueprint $table) {
            $table->dropColumn('sync_enabled');
        });
    }
};
