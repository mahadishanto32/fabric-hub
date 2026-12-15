<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * Wishlist scoped to the signed-in customer, or to the browser session for guests.
 *
 * Guests are keyed by a dedicated session token (not the raw session id) so the
 * wishlist survives session regeneration between requests.
 */
class WishlistService
{
    public function customerId(): ?int
    {
        $guard = config('auth.guards.customer');

        return $guard && Auth::guard($guard)->check() ? Auth::guard($guard)->id() : null;
    }

    /** Stable per-browser identifier for guest wishlists. */
    private function sessionKey(): string
    {
        $token = session('wishlist_token');

        if (! $token) {
            $token = (string) Str::uuid();
            session(['wishlist_token' => $token]);
        }

        return $token;
    }

    /** @return Builder */
    private function scope()
    {
        return Wishlist::query()
            ->where(fn ($q) => $this->customerId()
                ? $q->where('customer_id', $this->customerId())
                : $q->where('session_id', $this->sessionKey()));
    }

    /** @return array<int> product ids */
    public function productIds(): array
    {
        return $this->scope()->pluck('product_id')->all();
    }

    /**
     * The wishlisted products, newest first, with their category and material loaded.
     *
     * @return Collection<int, Product>
     */
    public function products()
    {
        $ids = $this->scope()->latest('id')->pluck('product_id')->all();

        if ($ids === []) {
            return collect();
        }

        return Product::with(['category:id,name,slug', 'material:id,name,slug'])
            ->whereIn('id', $ids)
            ->get()
            ->sortBy(fn (Product $product) => array_search($product->id, $ids, true))
            ->values();
    }

    public function count(): int
    {
        return $this->scope()->count();
    }

    public function has(int $productId): bool
    {
        return $this->scope()->where('product_id', $productId)->exists();
    }

    /**
     * Toggle a product in the wishlist.
     *
     * @return bool true when the product is now wishlisted, false when it was removed
     */
    public function toggle(int $productId): bool
    {
        $existing = $this->scope()->where('product_id', $productId)->first();

        if ($existing) {
            $existing->delete();

            return false;
        }

        $customerId = $this->customerId();

        Wishlist::create([
            'customer_id' => $customerId,
            'session_id' => $customerId ? null : $this->sessionKey(),
            'product_id' => $productId,
        ]);

        return true;
    }
}
