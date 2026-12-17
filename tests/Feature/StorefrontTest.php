<?php

use App\Models\Attribute;
use App\Models\AttributeOption;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\ProductVariant;
use Illuminate\Support\Str;

/*
|--------------------------------------------------------------------------
| Storefront browsing
|--------------------------------------------------------------------------
*/

it('renders the homepage', function () {
    $this->get('/')->assertOk();
});

it('renders the shop listing', function () {
    $this->get('/shop')->assertOk();
});

it('styles the shop listing from the shared stylesheet instead of inline blocks', function () {
    // The shop layout, filters and toolbar must be covered by pcfabric.css.
    // A page-local <style> block meant /shop rendered completely unstyled.
    $response = $this->get('/shop')->assertOk();

    expect($response->getContent())->not->toContain('<style>');
});

it('defines the shop listing styles in the shared stylesheet', function () {
    $css = file_get_contents(public_path('frontend/css/pcfabric.css'));

    foreach ([
        'shop-layout', 'shop-side', 'shop-main', 'shop-toolbar', 'shop-search-form',
        'shop-count', 'shop-sort', 'shop-chips', 'shop-chip', 'shop-pager',
        'filter-panel', 'filter-form', 'filter-head', 'filter-block', 'filter-title',
        'filter-list', 'filter-link', 'filter-count', 'filter-price', 'filter-swatches',
        'filter-swatch', 'filter-chip', 'filter-check', 'filter-clear',
    ] as $class) {
        expect($css)->toMatch('/\.'.$class.'(?![\w-])/');
    }
});

it('renders the shop filter panel with every filter group', function () {
    $response = $this->get('/shop')->assertOk();
    $html = $response->getContent();

    expect($html)->toContain('filter-panel');
    expect($html)->toContain('Fabric Category');
    expect($html)->toContain('Price Range');
    expect($html)->toContain('Colour');
    expect($html)->toContain('GSM (Weight)');
    expect($html)->toContain('Availability');
    expect($html)->toContain('id="minPrice"');
    expect($html)->toContain('id="maxPrice"');
});

it('renders the shop toolbar with search and sorting', function () {
    $response = $this->get('/shop')->assertOk();
    $html = $response->getContent();

    expect($html)->toContain('shop-search-form');
    expect($html)->toContain('id="shopSearch"');
    expect($html)->toContain('id="sortSelect"');
    expect($html)->toContain('shop-count');
});

it('renders a category page', function () {
    $category = Category::factory()->create(['name' => 'Polyester', 'slug' => 'polyester']);
    Product::factory()->create(['category_id' => $category->id]);

    $this->get("/category/{$category->slug}")->assertOk();
});

it('returns 404 for an unknown category', function () {
    $this->get('/category/does-not-exist')->assertNotFound();
});

it('renders a product detail page', function () {
    $product = Product::factory()->create();

    $this->get("/product/{$product->slug}")->assertOk()->assertSee($product->name);
});

it('returns 404 for an unknown product', function () {
    $this->get('/product/nope-nope-nope')->assertNotFound();
});

it('renders the about, contact and quotation pages', function () {
    $this->get('/about')->assertOk();
    $this->get('/contact')->assertOk();
    $this->get('/request-quote')->assertOk();
});

/*
|--------------------------------------------------------------------------
| Shop filtering and sorting
|--------------------------------------------------------------------------
*/

it('filters products by search term', function () {
    Product::factory()->create(['name' => 'Plain Polyester']);
    Product::factory()->create(['name' => 'Mesh Chinigura']);

    $this->get('/shop?q=Chinigura')
        ->assertOk()
        ->assertSee('Mesh Chinigura')
        ->assertDontSee('Plain Polyester');
});

it('filters products by price range', function () {
    Product::factory()->create(['name' => 'Cheap Fabric', 'sale_price' => 100]);
    Product::factory()->create(['name' => 'Expensive Fabric', 'sale_price' => 900]);

    $this->get('/shop?min=500')
        ->assertOk()
        ->assertSee('Expensive Fabric')
        ->assertDontSee('Cheap Fabric');
});

it('filters products by category', function () {
    $polyester = Category::factory()->create(['name' => 'Polyester', 'slug' => 'polyester']);
    $mesh = Category::factory()->create(['name' => 'Mesh', 'slug' => 'mesh']);

    Product::factory()->create(['name' => 'Polyester Knit', 'category_id' => $polyester->id]);
    Product::factory()->create(['name' => 'Mesh Knit', 'category_id' => $mesh->id]);

    $this->get('/shop?category=mesh')
        ->assertOk()
        ->assertSee('Mesh Knit')
        ->assertDontSee('Polyester Knit');
});

it('filters products by colour option', function () {
    $colour = Attribute::factory()->create(['name' => 'Colour', 'slug' => 'colour']);
    $red = AttributeOption::factory()->create(['attribute_id' => $colour->id, 'value' => 'Red']);

    $withRed = Product::factory()->create(['name' => 'Red Fabric']);
    $variant = ProductVariant::factory()->create(['product_id' => $withRed->id]);
    $variant->attributeOptions()->attach($red->id);

    Product::factory()->create(['name' => 'Plain Fabric']);

    $this->get('/shop?colour=Red')
        ->assertOk()
        ->assertSee('Red Fabric')
        ->assertDontSee('Plain Fabric');
});

it('excludes out of stock products when the stock filter is on', function () {
    Product::factory()->create(['name' => 'Available Fabric', 'stock_type' => 'In Stock']);
    Product::factory()->outOfStock()->create(['name' => 'Gone Fabric']);

    $this->get('/shop?in_stock=1')
        ->assertOk()
        ->assertSee('Available Fabric')
        ->assertDontSee('Gone Fabric');
});

it('sorts products by price ascending', function () {
    Product::factory()->create(['name' => 'Expensive Fabric', 'sale_price' => 900]);
    Product::factory()->create(['name' => 'Cheap Fabric', 'sale_price' => 100]);

    $response = $this->get('/shop?sort=price_asc')->assertOk();

    $cheapPosition = strpos($response->getContent(), 'Cheap Fabric');
    $expensivePosition = strpos($response->getContent(), 'Expensive Fabric');

    expect($cheapPosition)->toBeLessThan($expensivePosition);
});

/*
|--------------------------------------------------------------------------
| Cart
|--------------------------------------------------------------------------
*/

it('adds a product without variants to the cart from a listing card', function () {
    $product = Product::factory()->create(['minimum_order_quantity' => 5]);

    $response = $this->postJson('/cart/add', [
        'product_id' => $product->id,
        'qty' => 5,
    ]);

    $response->assertOk()
        ->assertJson(['success' => true]);

    expect($response->json('cart_count'))->toBe(5);
});

it('refuses to add an out of stock product to the cart', function () {
    $product = Product::factory()->outOfStock()->create();

    $this->postJson('/cart/add', ['product_id' => $product->id, 'qty' => 1])
        ->assertStatus(422)
        ->assertJson(['success' => false]);
});

it('sends a product with variants back to its detail page', function () {
    $product = Product::factory()->create();
    ProductVariant::factory()->create(['product_id' => $product->id]);

    expect($product->variants()->active()->count())->toBe(1);

    $this->postJson('/cart/add', ['product_id' => $product->id, 'qty' => 1])
        ->assertStatus(422)
        ->assertJson(['success' => false])
        ->assertJsonStructure(['redirect']);
});

it('adds a product to the cart from the product page', function () {
    $product = Product::factory()->create(['minimum_order_quantity' => 1]);

    $this->post("/product/{$product->slug}/cart", ['quantity' => 3, 'intent' => 'cart'])
        ->assertRedirect();

    expect(session('cart_added'))->not->toBeNull();
});

it('rejects a quantity below the minimum order quantity', function () {
    $product = Product::factory()->create(['minimum_order_quantity' => 10]);

    $this->postJson('/cart/add', ['product_id' => $product->id, 'qty' => 2])
        ->assertStatus(422)
        ->assertJson(['success' => false]);
});

it('shows an empty state on the checkout page when the cart is empty', function () {
    $this->get('/checkout')->assertOk()->assertSee('Your cart is empty');
});

it('shows the cart quantity in the header badge after adding to the cart', function () {
    $product = Product::factory()->create(['minimum_order_quantity' => 1]);

    $this->postJson('/cart/add', ['product_id' => $product->id, 'qty' => 4])
        ->assertOk()
        ->assertJson(['success' => true, 'cart_count' => 4]);

    $response = $this->get('/shop')->assertOk();

    // The header badge must render the live cart quantity, not the default zero.
    $badge = $response->getContent();

    expect($badge)->toMatch('/data-cart-count[^>]*>\s*4\s*</');
});

/*
|--------------------------------------------------------------------------
| Checkout
|--------------------------------------------------------------------------
*/

it('creates an order and redirects to the thank you page', function () {
    $product = Product::factory()->create(['minimum_order_quantity' => 1]);

    $this->postJson('/cart/add', ['product_id' => $product->id, 'qty' => 2])->assertOk();

    $response = $this->post('/checkout', [
        'customer_name' => 'Rafiqul Islam',
        'customer_phone' => '01712345678',
        'shipping_address' => '123 Lalbagh Road, Dhaka 1207',
        'payment_method' => 'cod',
    ]);

    $response->assertRedirect();
    $response->assertSessionHasNoErrors();

    $order = Order::latest('id')->first();

    expect($order)->not->toBeNull();
    expect($order->customer_name)->toBe('Rafiqul Islam');
    expect($order->payment_method)->toBe('cod');
    expect($order->payment_status)->toBe('pending');
    expect($order->items()->count())->toBe(1);
});

it('accepts every mobile payment method offered at checkout', function (string $method) {
    $product = Product::factory()->create(['minimum_order_quantity' => 1]);

    // A converted cart is no longer active, so each case starts from a fresh session token.
    session(['cart_token' => (string) Str::uuid()]);

    $this->postJson('/cart/add', ['product_id' => $product->id, 'qty' => 2])->assertOk();

    $payload = [
        'customer_name' => 'Rafiqul Islam',
        'customer_phone' => '01712345678',
        'shipping_address' => '123 Lalbagh Road, Dhaka 1207',
        'payment_method' => $method,
        'payment_holder_name' => 'Rafiqul Islam',
        'transaction_id' => 'TXN123456',
    ];

    $this->post('/checkout', $payload)->assertSessionHasNoErrors();

    expect(Order::latest('id')->first()->payment_method)->toBe($method);
})->with(['bkash', 'nagad']);

it('rejects an unsupported payment method', function () {
    $product = Product::factory()->create(['minimum_order_quantity' => 1]);

    $this->postJson('/cart/add', ['product_id' => $product->id, 'qty' => 2])->assertOk();

    $this->post('/checkout', [
        'customer_name' => 'Rafiqul Islam',
        'customer_phone' => '01712345678',
        'shipping_address' => '123 Lalbagh Road, Dhaka 1207',
        'payment_method' => 'western_union',
    ])->assertSessionHasErrors('payment_method');
});

/*
|--------------------------------------------------------------------------
| Wishlist
|--------------------------------------------------------------------------
*/

it('toggles a product in and out of the wishlist', function () {
    $product = Product::factory()->create();

    $added = $this->postJson('/wishlist/toggle', ['product_id' => $product->id]);
    $added->assertOk()->assertJson(['added' => true]);

    $removed = $this->postJson('/wishlist/toggle', ['product_id' => $product->id]);
    $removed->assertOk()->assertJson(['added' => false]);
});

it('shows an empty state on the wishlist page when nothing is saved', function () {
    $this->get('/wishlist')
        ->assertOk()
        ->assertSee('Your wishlist is empty')
        ->assertSee('Explore fabrics');
});

it('lists saved products on the wishlist page', function () {
    $product = Product::factory()->create(['name' => 'Chinigura Mesh']);

    $this->postJson('/wishlist/toggle', ['product_id' => $product->id])->assertOk();

    $this->get('/wishlist')
        ->assertOk()
        ->assertSee('Chinigura Mesh')
        ->assertDontSee('Your wishlist is empty');
});

it('styles the wishlist page from the shared stylesheet', function () {
    $css = file_get_contents(public_path('frontend/css/pcfabric.css'));

    foreach (['page-title', 'page-lead', 'empty-icon', 'empty-title', 'empty-text', 'wishlist-footer'] as $class) {
        expect($css)->toMatch('/\.'.$class.'(?![\w-])/');
    }
});

it('keeps a guest wishlist across requests', function () {
    $product = Product::factory()->create(['name' => 'Leaf Jacquard']);

    $this->postJson('/wishlist/toggle', ['product_id' => $product->id])->assertOk();

    $this->get('/wishlist')
        ->assertOk()
        ->assertSee('Leaf Jacquard');
});

/*
|--------------------------------------------------------------------------
| Quotation, contact and newsletter
|--------------------------------------------------------------------------
*/

it('stores a quotation request', function () {
    $this->post('/request-quote', [
        'name' => 'Rafiqul Islam',
        'phone' => '01712345678',
        'quantity' => 500,
        'unit' => 'kg',
    ])->assertRedirect(route('quotation.create'));

    $this->assertDatabaseHas('quotation_requests', [
        'name' => 'Rafiqul Islam',
        'phone' => '01712345678',
        'quantity' => 500,
    ]);
});

it('rejects a quotation request with an invalid phone number', function () {
    $this->post('/request-quote', [
        'name' => 'Rafiqul Islam',
        'phone' => '12345',
        'quantity' => 500,
        'unit' => 'kg',
    ])->assertSessionHasErrors('phone');

    $this->assertDatabaseCount('quotation_requests', 0);
});

it('stores a contact message', function () {
    $this->post('/contact', [
        'name' => 'Shahin Newaz',
        'phone' => '01812345678',
        'subject' => 'Bulk Order Inquiry',
        'message' => 'I need 1000 Kg of plain polyester.',
    ])->assertRedirect();

    $this->assertDatabaseHas('contact_messages', [
        'name' => 'Shahin Newaz',
        'subject' => 'Bulk Order Inquiry',
    ]);
});

it('subscribes an email to the newsletter', function () {
    $this->post('/newsletter', ['email' => 'buyer@example.com'])->assertRedirect();

    $this->assertDatabaseHas('newsletter_subscribers', ['email' => 'buyer@example.com']);
});

it('does not duplicate a newsletter subscriber', function () {
    $this->post('/newsletter', ['email' => 'buyer@example.com'])->assertRedirect();
    $this->post('/newsletter', ['email' => 'buyer@example.com'])->assertRedirect();

    $this->assertDatabaseCount('newsletter_subscribers', 1);
});

/*
|--------------------------------------------------------------------------
| Reviews
|--------------------------------------------------------------------------
*/

it('shows the average rating of approved reviews on the product page', function () {
    $product = Product::factory()->create();

    ProductReview::create([
        'product_id' => $product->id,
        'name' => 'Buyer One',
        'rating' => 5,
        'comment' => 'Excellent quality.',
        'is_approved' => true,
    ]);

    ProductReview::create([
        'product_id' => $product->id,
        'name' => 'Buyer Two',
        'rating' => 3,
        'comment' => 'Good but not great.',
        'is_approved' => true,
    ]);

    $this->get("/product/{$product->slug}")
        ->assertOk()
        ->assertSee('Excellent quality.')
        ->assertSee('4.0');
});
