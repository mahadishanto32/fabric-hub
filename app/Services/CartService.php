<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Guest (session based) cart used by the product page and checkout.
 */
class CartService
{
    /** Wire this to your customer guard if customers can log in on the frontend. */
    public function customerId(): ?int
    {
        return null;
    }

    public function cart(bool $create = false): ?Cart
    {
        $token = session('cart_token');

        if (! $token) {
            if (! $create) {
                return null;
            }
            $token = (string) Str::uuid();
            session(['cart_token' => $token]);
        }

        $cart = Cart::active()->where('session_id', $token)->first();

        if (! $cart && $create) {
            $cart = Cart::create(['session_id' => $token, 'customer_id' => $this->customerId()]);
        }

        return $cart;
    }

    public function count(): int
    {
        $cart = $this->cart();

        return $cart ? (int) $cart->items()->sum('quantity') : 0;
    }

    /**
     * Work out which variant is being bought, its current unit price and available stock.
     *
     * @return array{0: ?ProductVariant, 1: float, 2: int}
     */
    public function resolve(Product $product, $variantId): array
    {
        $variants = $product->variants()->active()->with('attributeOptions.attribute')->get();
        $variant = null;

        if ($variants->isNotEmpty()) {
            $variant = $variants->firstWhere('id', (int) $variantId);

            if (! $variant) {
                throw ValidationException::withMessages([
                    'variant_id' => 'Please select all options for this fabric.',
                ]);
            }
        }

        $price = $variant && (float) $variant->price > 0
            ? (float) $variant->price
            : (float) $product->sale_price;

        $available = (int) ($variant ? $variant->quantity : $product->quantity);

        return [$variant, $price, $available];
    }

    public function assertQuantity(Product $product, int $qty, int $available): void
    {
        $min = max(1, (int) $product->minimum_order_quantity);
        $max = (int) $product->maxium_order_quantity;
        $key = 'quantity';

        if ($product->stock_type === 'Out of Stock') {
            throw ValidationException::withMessages([$key => "{$product->name} is out of stock."]);
        }
        if ($qty < $min) {
            throw ValidationException::withMessages([$key => "Minimum order for {$product->name} is {$min} Kg."]);
        }
        if ($max > 0 && $qty > $max) {
            throw ValidationException::withMessages([$key => "Maximum order for {$product->name} is {$max} Kg."]);
        }
        if ($product->stock_type === 'In Stock' && $qty > $available) {
            throw ValidationException::withMessages([$key => "Only {$available} Kg of {$product->name} is available."]);
        }
    }

    public function add(Product $product, $variantId, int $qty): CartItem
    {
        [$variant, $price, $available] = $this->resolve($product, $variantId);

        $cart = $this->cart(true);
        $item = $cart->items()
            ->where('product_id', $product->id)
            ->where('product_variant_id', $variant?->id)
            ->first();

        $newQty = ($item?->quantity ?? 0) + $qty;
        $this->assertQuantity($product, $newQty, $available);

        if ($item) {
            $item->update(['quantity' => $newQty, 'unit_price' => $price]);

            return $item;
        }

        return $cart->items()->create([
            'product_id' => $product->id,
            'product_variant_id' => $variant?->id,
            'quantity' => $newQty,
            'unit_price' => $price,
        ]);
    }

    /**
     * Load items for display: drops items that no longer exist / are inactive
     * and re-syncs prices with the current catalogue.
     */
    public function items(Cart $cart)
    {
        $items = $cart->items()->with(['product', 'variant.attributeOptions.attribute'])->get();

        foreach ($items as $item) {
            $variantGone = $item->product_variant_id && (! $item->variant || ! $item->variant->active);

            if (! $item->product || $variantGone) {
                $item->delete();

                continue;
            }

            $price = $item->variant && (float) $item->variant->price > 0
                ? (float) $item->variant->price
                : (float) $item->product->sale_price;

            if (round((float) $item->unit_price, 2) !== round($price, 2)) {
                $item->update(['unit_price' => $price]);
            }
        }

        return $cart->items()->with(['product', 'variant.attributeOptions.attribute'])->get();
    }
}
