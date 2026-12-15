<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // The customer_designs table ships with the base SQL schema rather than
        // a create migration, so guard against the table being absent.
        if (! Schema::hasTable('customer_designs')) {
            return;
        }

        Schema::table('customer_designs', function (Blueprint $table) {
            // Links a design to the order it was placed with
            if (! Schema::hasColumn('customer_designs', 'order_id')) {
                $table->foreignId('order_id')
                    ->nullable()
                    ->after('customer_id')
                    ->constrained('orders')
                    ->nullOnDelete();
            }

            // Guest orders have no customer, so this must allow NULL
            $table->unsignedBigInteger('customer_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('customer_designs') || ! Schema::hasColumn('customer_designs', 'order_id')) {
            return;
        }

        Schema::table('customer_designs', function (Blueprint $table) {
            $table->dropConstrainedForeignId('order_id');
        });
    }
};
