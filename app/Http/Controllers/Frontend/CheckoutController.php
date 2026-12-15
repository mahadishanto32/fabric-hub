<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function __construct(private CartService $carts) {}

    /** GET /checkout */
    public function index()
    {
        $cart = $this->carts->cart();
        $items = $cart ? $this->carts->items($cart) : collect();

        return view('frontend.checkout.checkout', [
            'items' => $items,
            'subtotal' => (float) $items->sum('line_total'),
            'numbers' => [
                'bkash' => config('shop.bkash_number'),
                'nagad' => config('shop.nagad_number'),
            ],
        ]);
    }

    /** PATCH /checkout/items/{item} */
    public function updateItem(Request $request, CartItem $item)
    {
        $this->authorizeItem($item);
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1']]);

        [, $price, $available] = $this->carts->resolve($item->product, $item->product_variant_id);
        $this->carts->assertQuantity($item->product, (int) $data['quantity'], $available);

        $item->update(['quantity' => $data['quantity'], 'unit_price' => $price]);

        return back();
    }

    /** DELETE /checkout/items/{item} */
    public function removeItem(CartItem $item)
    {
        $this->authorizeItem($item);
        $item->delete();

        return back();
    }

    /** POST /checkout */
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_phone' => ['required', 'regex:/^(?:\+?88)?01[3-9]\d{8}$/'],
            'shipping_address' => ['required', 'string', 'max:500'],
            'payment_method' => ['required', Rule::in(['cod', 'bkash', 'nagad'])],
            'payment_holder_name' => ['required_unless:payment_method,cod', 'nullable', 'string', 'max:120'],
            'transaction_id' => ['required_unless:payment_method,cod', 'nullable', 'string', 'max:60'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'customer_phone.regex' => 'Enter a valid Bangladeshi mobile number (e.g. 01XXXXXXXXX).',
        ]);

        $cart = $this->carts->cart();
        if (! $cart || ! $cart->items()->exists()) {
            return redirect()->route('checkout.index')->withErrors(['cart' => 'Your cart is empty.']);
        }

        $order = DB::transaction(function () use ($cart, $data) {
            $items = $cart->items()->lockForUpdate()->get();
            $lines = [];
            $subtotal = 0;

            foreach ($items as $item) {
                $product = Product::lockForUpdate()->find($item->product_id);
                if (! $product) {
                    throw ValidationException::withMessages(['cart' => 'An item in your cart is no longer available.']);
                }

                // Re-check price and stock against the catalogue at the moment of ordering
                [$variant, $price, $available] = $this->carts->resolve($product, $item->product_variant_id);
                $this->carts->assertQuantity($product, (int) $item->quantity, $available);

                $lineTotal = round($item->quantity * $price, 2);
                $subtotal += $lineTotal;

                $lines[] = [
                    'product_id' => $product->id,
                    'product_variant_id' => $variant?->id,
                    'product_name' => $product->name,
                    'variant_label' => $variant?->label,
                    'sku' => $variant?->sku ?: $product->sku,
                    'quantity' => $item->quantity,
                    'unit_price' => $price,
                    'line_total' => $lineTotal,
                ];
            }

            $order = Order::create([
                'customer_id' => $this->carts->customerId(),
                'customer_name' => $data['customer_name'],
                'customer_phone' => $data['customer_phone'],
                'shipping_address' => $data['shipping_address'],
                'subtotal' => $subtotal,
                'discount_amount' => 0,
                'vat_amount' => 0,
                'net_amount' => $subtotal,
                'payment_method' => $data['payment_method'],
                'payment_holder_name' => $data['payment_holder_name'] ?? null,
                'transaction_id' => $data['transaction_id'] ?? null,
                'payment_status' => 'pending',
                'status' => 'pending',
                'notes' => $data['notes'] ?? null,
            ]);

            $order->items()->createMany($lines);
            $cart->update(['status' => $cart::STATUS_CONVERTED]);

            return $order;
        });

        session()->forget('cart_token');
        session(['placed_order' => $order->order_number]);

        return redirect()->route('checkout.thank-you', $order->order_number);
    }

    /** GET /checkout/thank-you/{orderNumber} - only for the order just placed in this session */
    public function thankYou(string $orderNumber)
    {
        abort_unless(session('placed_order') === $orderNumber, 404);

        $order = Order::with('items')->where('order_number', $orderNumber)->firstOrFail();

        return view('frontend.checkout.thank-you', [
            'order' => $order,
            'numbers' => [
                'bkash' => config('shop.bkash_number'),
                'nagad' => config('shop.nagad_number'),
            ],
        ]);
    }

    private function authorizeItem(CartItem $item): void
    {
        $cart = $this->carts->cart();
        abort_unless($cart && $item->cart_id === $cart->id, 404);
    }
}
