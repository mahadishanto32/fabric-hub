<?php

namespace App\View\Composers;

use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FrontendComposer
{
    public function compose(View $view): void
    {
        $view->with('site', config('pcfabric'));
        $view->with('navCategories', $this->categories());
        $view->with('cartCount', $this->cartCount());
        $view->with('wishlistCount', $this->wishlistCount());
    }

    protected function categories()
    {
        try {
            return DB::table('categories')
                ->where('active', 1)
                ->orderBy('id')
                ->get(['id', 'name', 'slug']);
        } catch (\Throwable $e) {
            return collect();
        }
    }

    protected function cartCount(): int
    {
        try {
            $customerGuard = config('auth.guards.customer') ? Auth::guard('customer') : null;

            $cart = DB::table('carts')->where('status', 'active');

            if ($customerGuard && $customerGuard->check()) {
                $cart->where('customer_id', $customerGuard->id());
            } else {
                // Guest carts are keyed by the session cart token, not the PHP session id.
                $token = session('cart_token');

                if (! $token) {
                    return 0;
                }

                $cart->where('session_id', $token);
            }

            $cartId = $cart->value('id');

            return $cartId
                ? (int) DB::table('cart_items')->where('cart_id', $cartId)->sum('quantity')
                : 0;
        } catch (\Throwable $e) {
            return 0;
        }
    }

    protected function wishlistCount(): int
    {
        try {
            $customerGuard = config('auth.guards.customer') ? Auth::guard('customer') : null;

            if ($customerGuard && $customerGuard->check()) {
                return Wishlist::where('customer_id', $customerGuard->id())->count();
            }

            $token = session('wishlist_token');

            return $token ? Wishlist::where('session_id', $token)->count() : 0;
        } catch (\Throwable $e) {
            return 0;
        }
    }
}
