<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The storefront offers bKash, Nagad and Cash on Delivery, while the admin panel
 * also records card payments and richer payment states (failed / refunded).
 * The seeded `orders` columns were too narrow, so every checkout with a mobile
 * payment or a non "paid" status was rejected by the database.
 *
 * The original create migration has been corrected as well; this migration brings
 * already-provisioned databases in line with it.
 */
return new class extends Migration
{
    private const PAYMENT_METHODS = ['cod', 'bkash', 'nagad', 'card'];

    private const PAYMENT_STATUSES = ['pending', 'paid', 'partial', 'failed', 'refunded'];

    private function driver(): string
    {
        return DB::connection()->getDriverName();
    }

    public function up(): void
    {
        if ($this->driver() === 'mysql') {
            DB::statement("ALTER TABLE `orders` MODIFY `payment_method` ENUM('cod','bkash','nagad','card') NOT NULL DEFAULT 'cod'");
            DB::statement("ALTER TABLE `orders` MODIFY `payment_status` ENUM('pending','paid','partial','failed','refunded') NOT NULL DEFAULT 'pending'");

            return;
        }

        // SQLite has no ALTER ... MODIFY, so the table is rebuilt with the wider enums.
        if (! Schema::hasTable('orders')) {
            return;
        }

        Schema::table('orders', function (Blueprint $table) {
            $table->enum('payment_method', self::PAYMENT_METHODS)->default('cod')->change();
            $table->enum('payment_status', self::PAYMENT_STATUSES)->default('pending')->change();
        });
    }

    public function down(): void
    {
        if ($this->driver() === 'mysql') {
            // Narrow back only when no row would be lost.
            DB::statement("UPDATE `orders` SET `payment_method` = 'cod' WHERE `payment_method` = 'nagad'");
            DB::statement("UPDATE `orders` SET `payment_status` = 'pending' WHERE `payment_status` IN ('failed','refunded')");
            DB::statement("ALTER TABLE `orders` MODIFY `payment_method` ENUM('cod','bkash','card') NOT NULL DEFAULT 'cod'");
            DB::statement("ALTER TABLE `orders` MODIFY `payment_status` ENUM('paid','partial','pending') NOT NULL DEFAULT 'paid'");

            return;
        }

        Schema::table('orders', function (Blueprint $table) {
            $table->enum('payment_method', ['cod', 'bkash', 'card'])->default('cod')->change();
            $table->enum('payment_status', ['paid', 'partial', 'pending'])->default('paid')->change();
        });
    }
};
