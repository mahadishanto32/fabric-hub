<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'customer_id',
        'customer_name',
        'customer_phone',
        'shipping_address',
        'subtotal',
        'discount_amount',
        'vat_amount',
        'net_amount',
        'payment_method',
        'payment_holder_name',
        'transaction_id',
        'payment_status',
        'status',
        'order_log_note',
        'notes',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'vat_amount' => 'decimal:2',
        'net_amount' => 'decimal:2',
    ];

    protected $attributes = [
        'payment_method' => 'cod',
        'payment_status' => 'paid',
        'status' => 'pending',
    ];

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            if (empty($order->order_number)) {
                $order->order_number = self::generateOrderNumber();
            }
        });
    }

    /**
     * Generate a number like INV-20261103-0001 (sequence resets daily).
     */
    public static function generateOrderNumber(): string
    {
        return DB::transaction(function () {
            $prefix = 'INV-'.now()->format('Ymd').'-';

            $last = self::where('order_number', 'like', $prefix.'%')
                ->lockForUpdate()
                ->orderByDesc('order_number')
                ->value('order_number');

            $next = $last ? ((int) substr($last, -4)) + 1 : 1;

            return $prefix.str_pad($next, 4, '0', STR_PAD_LEFT);
        });
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function design()
    {
        return $this->hasOne(CustomerDesign::class, 'order_id');
    }
}
