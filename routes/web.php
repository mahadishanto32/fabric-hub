<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\ProductDetailController;
use App\Http\Controllers\Frontend\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/category/{slug}', [ShopController::class, 'category'])->name('shop.category');
Route::get('/material/{slug}', [ShopController::class, 'material'])->name('shop.material');

Route::get('/product/{slug}', [ProductDetailController::class, 'show'])->name('product.show');
Route::post('/product/{slug}/cart', [ProductDetailController::class, 'addToCart'])->name('product.add-to-cart');
Route::post('/cart/add', [ProductDetailController::class, 'quickAdd'])->name('cart.add'); // home/shop card buttons
Route::post('/wishlist/toggle', [ProductDetailController::class, 'toggleWishlist'])->name('wishlist.toggle');
Route::get('/wishlist', [ProductDetailController::class, 'wishlist'])->name('wishlist.index');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::patch('/checkout/items/{item}', [CheckoutController::class, 'updateItem'])->name('checkout.items.update');
Route::delete('/checkout/items/{item}', [CheckoutController::class, 'removeItem'])->name('checkout.items.remove');
Route::get('/checkout/thank-you/{orderNumber}', [CheckoutController::class, 'thankYou'])->name('checkout.thank-you');

/*
|--------------------------------------------------------------------------
| Informational pages, quotation requests & newsletter
|--------------------------------------------------------------------------
*/

Route::get('/about', [PageController::class, 'about'])->name('about.index');
Route::get('/contact', [PageController::class, 'contact'])->name('contact.index');
Route::post('/contact', [PageController::class, 'submitContact'])->name('contact.store');
Route::get('/request-quote', [PageController::class, 'quotationCreate'])->name('quotation.create');
Route::post('/request-quote', [PageController::class, 'quotationStore'])->name('quotation.store');
Route::post('/newsletter', [PageController::class, 'newsletter'])->name('newsletter.store');

/*
|--------------------------------------------------------------------------
| Guest Routes (Login / Register / Password Reset)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/admin', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])->name('admin.login.submit');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('admin.forgot-password');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('admin.forgot-password.submit');

    // MUST be named "password.reset"
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('admin.password.update');
});

require __DIR__.'/admin.php';
