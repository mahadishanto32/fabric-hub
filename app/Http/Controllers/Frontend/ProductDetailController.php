<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductReview;
use App\Services\CartService;
use App\Services\WishlistService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ProductDetailController extends Controller
{
    public function __construct(
        private CartService $cart,
        private WishlistService $wishlist
    ) {}

    /** GET /product/{slug} */
    public function show(string $slug)
    {
        $product = Product::with(['category', 'material'])->where('slug', $slug)->firstOrFail();

        $variants = $product->variants()->active()->with('attributeOptions.attribute')->get();

        // Option groups (Color, GSM, Width...) built from the active variants only
        $attributeGroups = $variants
            ->flatMap(fn ($v) => $v->attributeOptions)
            ->unique('id')
            ->groupBy('attribute_id')
            ->map(fn ($opts) => [
                'attribute' => $opts->first()->attribute,
                'options' => $opts->sortBy('sort_order')->values(),
            ])
            ->filter(fn ($g) => $g['attribute'])
            ->sortBy(fn ($g) => $g['attribute']->sort_order)
            ->values();

        // Consumed by the page script to find the matching variant
        $variantData = $variants->map(fn ($v) => [
            'id' => $v->id,
            'sku' => $v->sku,
            'price' => (float) ($v->price > 0 ? $v->price : $product->sale_price),
            'quantity' => (int) $v->quantity,
            'image' => $v->image ? asset($v->image) : null,
            'options' => $v->attributeOptions->pluck('id', 'attribute_id')->all(),
        ])->values();

        $gallery = collect([$product->featured_image])
            ->merge($product->gallery_images ?? [])
            ->filter()->unique()->map(fn ($p) => asset($p))->values();

        $related = Product::with(['category:id,name,slug', 'material:id,name,slug'])
            ->where('id', '!=', $product->id)
            ->when($product->category_id, fn ($q) => $q->where('category_id', $product->category_id))
            ->latest('id')->take(4)->get();

        return view('frontend.products.product-details', [
            'product' => $product,
            'attributeGroups' => $attributeGroups,
            'variantData' => $variantData,
            'gallery' => $gallery,
            'related' => $related,
            'reviews' => $this->reviews($product),
            'isWishlisted' => $this->wishlist->has($product->id),
            'cartCount' => $this->cart->count(),
        ]);
    }

    /** POST /product/{slug}/cart  (intent = cart | buy_now) */
    public function addToCart(Request $request, string $slug)
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
            'variant_id' => ['nullable', 'integer'],
            'intent' => ['nullable', 'in:cart,buy_now'],
        ]);

        $product = Product::where('slug', $slug)->firstOrFail();
        $this->cart->add($product, $data['variant_id'] ?? null, (int) $data['quantity']);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Added to cart.',
                'cart_count' => $this->cart->count(),
                'redirect' => ($data['intent'] ?? 'cart') === 'buy_now' ? route('checkout.index') : null,
            ]);
        }

        if (($data['intent'] ?? 'cart') === 'buy_now') {
            return redirect()->route('checkout.index');
        }

        return back()->with('cart_added', $product->name.' was added to your cart.');
    }

    /**
     * POST /cart/add  - used by the "Add to Cart" buttons on the home and shop cards.
     * Products that need an option choice (variants) are sent to their detail page.
     */
    public function quickAdd(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'qty' => ['nullable', 'integer', 'min:1'],
        ]);

        $product = Product::findOrFail($data['product_id']);

        if ($product->stock_type === 'Out of Stock') {
            return response()->json([
                'success' => false,
                'message' => $product->name.' is currently out of stock.',
            ], 422);
        }

        if ($product->variants()->active()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Please choose your options first.',
                'redirect' => url('/product/'.$product->slug),
            ], 422);
        }

        $qty = (int) ($data['qty'] ?? max(1, (int) $product->minimum_order_quantity));

        try {
            $this->cart->add($product, null, $qty);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->validator->errors()->first(),
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => $product->name.' added to your cart.',
            'cart_count' => $this->cart->count(),
        ]);
    }

    /** GET /wishlist */
    public function wishlist()
    {
        $products = $this->wishlist->products();

        return view('frontend.shop.wishlist', [
            'products' => $products,
            'cartCount' => $this->cart->count(),
        ]);
    }

    /** POST /wishlist/toggle */
    public function toggleWishlist(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);

        $product = Product::findOrFail($data['product_id']);
        $added = $this->wishlist->toggle($data['product_id']);

        return response()->json([
            'success' => true,
            'added' => $added,
            'wishlist_count' => $this->wishlist->count(),
            'message' => $added
                ? $product->name.' was added to your wishlist.'
                : $product->name.' was removed from your wishlist.',
        ]);
    }

    /**
     * Aggregate approved reviews for a product.
     *
     * @return array{average: string, total: int, breakdown: array, items: array}
     */
    private function reviews(Product $product): array
    {
        $reviews = ProductReview::query()
            ->where('product_id', $product->id)
            ->approved()
            ->latest()
            ->get();

        $total = $reviews->count();

        $breakdown = collect([5, 4, 3, 2, 1])->mapWithKeys(
            fn (int $stars) => [$stars => $reviews->where('rating', $stars)->count()]
        )->all();

        $average = $total ? round($reviews->avg('rating'), 1) : '0.0';

        $items = $reviews->take(10)->map(fn (ProductReview $r) => [
            'name' => $r->name,
            'rating' => (int) $r->rating,
            'comment' => $r->comment,
            'date' => $r->created_at?->diffForHumans() ?? '',
        ])->all();

        return [
            'average' => number_format($average, 1),
            'total' => $total,
            'breakdown' => $breakdown,
            'items' => $items,
        ];
    }
}
