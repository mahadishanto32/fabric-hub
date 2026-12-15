@extends('frontend.layouts.app')

@section('title', 'PC Fabric Hub | Premium Knit Fabrics in Bangladesh')
@section('meta_description', 'Wholesale knit fabrics in Bangladesh - Plain Polyester, Mesh (Chinigura), Mesh (Birds Eye), PP Honeycomb and Jacquard. Bulk pricing, fast delivery nationwide.')

@php
  $price = fn ($v) => rtrim(rtrim(number_format((float) $v, 2), '0'), '.');
@endphp

@section('content')

{{-- ============ HERO ============ --}}
<section class="hero">
  <div class="swiper hero-swiper">
    <div class="swiper-wrapper">
      @forelse($slides as $slide)
        <div class="swiper-slide">
          <div class="hero-slide">
            <img class="hero-media" src="{{ asset($slide->media_path) }}"
                 alt="{{ $slide->alt_text ?: 'PC Fabric Hub premium knit fabrics' }}"
                 @if($loop->first) fetchpriority="high" @else loading="lazy" @endif>
            <span class="hero-overlay" aria-hidden="true"></span>
            <div class="hero-inner">
              <div class="container-xxl">
                <div class="hero-copy">
                  <span class="hero-eyebrow">
                    <i class="bi bi-stars"></i> Wholesale Fabric Supplier &middot; Dhaka, Bangladesh
                  </span>
                  <h1>Premium knit fabrics,<br><em>wholesale prices</em> for your factory.</h1>
                  <p>
                    Plain polyester, chinigura, birds eye, honeycomb and jacquard weaves &mdash;
                    supplied by the kilogram with flexible order quantities and transparent per-Kg pricing.
                  </p>
                  <div class="hero-actions">
                    <a href="{{ route('shop.index') }}" class="btn-pc btn-accent btn-lg">
                      <i class="bi bi-grid-3x3-gap"></i> Explore Fabrics
                    </a>
                    <a href="{{ route('quotation.create') }}" class="btn-pc btn-ghost btn-lg">
                      <i class="bi bi-file-earmark-text"></i> Request Bulk Quote
                    </a>
                  </div>
                  <div class="hero-stats">
                    <div class="hero-stat"><strong>{{ $categories->count() }}+</strong><span>Fabric Categories</span></div>
                    <div class="hero-stat"><strong>{{ $products->count() }}0+</strong><span>Active Variants</span></div>
                    <div class="hero-stat"><strong>100%</strong><span>Bulk Orders</span></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      @empty
        {{-- Fallback hero when no slider is configured in the admin panel --}}
        <div class="swiper-slide">
          <div class="hero-slide">
            <span class="hero-media" style="background:linear-gradient(120deg,#1f2a44,#0f1526)"></span>
            <span class="hero-overlay" aria-hidden="true"></span>
            <div class="hero-inner">
              <div class="container-xxl">
                <div class="hero-copy">
                  <span class="hero-eyebrow">
                    <i class="bi bi-stars"></i> Wholesale Fabric Supplier &middot; Dhaka, Bangladesh
                  </span>
                  <h1>Premium knit fabrics,<br><em>wholesale prices</em> for your factory.</h1>
                  <p>
                    Plain polyester, chinigura, birds eye, honeycomb and jacquard weaves &mdash;
                    supplied by the kilogram with flexible order quantities and transparent per-Kg pricing.
                  </p>
                  <div class="hero-actions">
                    <a href="{{ route('shop.index') }}" class="btn-pc btn-accent btn-lg">
                      <i class="bi bi-grid-3x3-gap"></i> Explore Fabrics
                    </a>
                    <a href="{{ route('quotation.create') }}" class="btn-pc btn-ghost btn-lg">
                      <i class="bi bi-file-earmark-text"></i> Request Bulk Quote
                    </a>
                  </div>
                  <div class="hero-stats">
                    <div class="hero-stat"><strong>{{ $categories->count() }}+</strong><span>Fabric Categories</span></div>
                    <div class="hero-stat"><strong>Kg</strong><span>Per Unit Pricing</span></div>
                    <div class="hero-stat"><strong>100%</strong><span>Bulk Orders</span></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      @endforelse
    </div>
    @if($slides->count() > 1)
      <div class="swiper-pagination"></div>
    @endif
  </div>
</section>

{{-- ============ TRUST STRIP ============ --}}
<div class="trust-strip">
  <div class="container-xxl">
    <span class="trust-item"><i class="bi bi-patch-check-fill"></i> Consistent GSM &amp; quality</span>
    <span class="trust-item"><i class="bi bi-truck"></i> Nationwide delivery</span>
    <span class="trust-item"><i class="bi bi-cash-coin"></i> Flexible MOQ</span>
    <span class="trust-item"><i class="bi bi-headset"></i> Dedicated support</span>
  </div>
</div>

<div class="container-xxl page-body">

  {{-- ============ SHOP BY CATEGORY ============ --}}
  @if($categories->count())
  <section class="section-tight pc-reveal" id="categories">
    <div class="section-head">
      <div>
        <span class="section-eyebrow">Shop by category</span>
        <h2 class="section-title">Our Fabric Categories</h2>
        <p class="section-sub">Every weave we stock, from plain knits to textured jacquards.</p>
      </div>
      <a href="{{ route('shop.index') }}" class="section-link">View All Fabrics <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="category-grid">
      @foreach($categories as $category)
        <a href="{{ route('shop.category', $category->slug) }}" class="category-card">
          <span class="category-img">
            @if($category->media_path)
              <img src="{{ asset($category->media_path) }}" alt="{{ $category->name }}" loading="lazy">
            @else
              <span class="img-placeholder"><i class="bi bi-grid"></i></span>
            @endif
          </span>
          <span class="category-body">
            <span class="category-name">{{ $category->name }}</span>
            <span class="category-count">{{ $category->product_count }} {{ \Illuminate\Support\Str::plural('fabric', $category->product_count) }}</span>
          </span>
        </a>
      @endforeach
    </div>
  </section>
  @endif

  {{-- ============ FEATURED COLLECTIONS ============ --}}
  @if($products->count())
  <section class="section-tight pc-reveal" id="premium-fabrics">
    <div class="section-head">
      <div>
        <span class="section-eyebrow">Handpicked</span>
        <h2 class="section-title">Featured Collections</h2>
        <p class="section-sub">Our most requested fabrics, ready for bulk dispatch across Bangladesh.</p>
      </div>
      <a href="{{ route('shop.index') }}" class="section-link">Shop All Fabrics <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="product-grid">
      @foreach($products->take(8) as $product)
        @include('frontend.shop._product-card', ['product' => $product])
      @endforeach
    </div>
  </section>
  @endif

  {{-- ============ PROMOTIONAL BANNERS ============ --}}
  <section class="section-tight pc-reveal">
    <div class="promo-grid">
      <article class="promo-card">
        <img src="{{ asset('frontend/images/banner-large-image.jpg') }}" alt="Wholesale knit fabric rolls" loading="lazy">
        <div class="promo-body">
          <h3>Wholesale Pricing</h3>
          <p>Per-Kg rates that reward volume. Ask for a tiered bulk quote.</p>
          <a href="{{ route('quotation.create') }}" class="section-link">Get a Quote <i class="bi bi-arrow-right"></i></a>
        </div>
      </article>
      <article class="promo-card">
        <img src="{{ asset('frontend/images/category-banner-1.jpg') }}" alt="Premium polyester fabric" loading="lazy">
        <div class="promo-body">
          <h3>New Arrivals</h3>
          <p>Fresh weaves added to the catalogue every month.</p>
          <a href="{{ route('shop.index', ['sort' => 'latest']) }}" class="section-link">Browse New <i class="bi bi-arrow-right"></i></a>
        </div>
      </article>
      <article class="promo-card">
        <img src="{{ asset('frontend/images/banner-large-image2.jpg') }}" alt="Fabric warehouse delivery" loading="lazy">
        <div class="promo-body">
          <h3>Fast Delivery</h3>
          <p>Dhaka next-day, nationwide in 2&ndash;4 working days.</p>
          <a href="{{ route('contact.index') }}" class="section-link">Contact Us <i class="bi bi-arrow-right"></i></a>
        </div>
      </article>
    </div>
  </section>

  {{-- ============ TRENDING / BEST SELLERS ============ --}}
  @if($bestSellers->count())
  <section class="section-tight pc-reveal" id="best-sellers">
    <div class="section-head">
      <div>
        <span class="section-eyebrow">Trending now</span>
        <h2 class="section-title">Best-Selling Fabrics</h2>
        <p class="section-sub">What garment factories across Dhaka keep coming back for.</p>
      </div>
      <a href="{{ route('shop.index', ['sort' => 'price_asc']) }}" class="section-link">See All <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="product-grid">
      @foreach($bestSellers->take(8) as $product)
        @include('frontend.shop._product-card', ['product' => $product])
      @endforeach
    </div>
  </section>
  @endif

  {{-- ============ SERVICES + WHY CHOOSE US ============ --}}
  <section class="section-tight pc-reveal">
    <div class="row g-5 align-items-stretch">
      <div class="col-lg-5" id="services">
        <span class="section-eyebrow">What we offer</span>
        <h2 class="section-title mb-4">Our Services</h2>
        <div class="service-grid">
          <div class="service-item">
            <span class="service-icon"><i class="bi bi-shield-fill-check"></i></span>
            <strong>Premium Quality</strong>
            <p>Checked GSM and weave before dispatch.</p>
          </div>
          <div class="service-item">
            <span class="service-icon"><i class="bi bi-currency-exchange"></i></span>
            <strong>Competitive Price</strong>
            <p>Wholesale per-Kg rates for bulk buyers.</p>
          </div>
          <div class="service-item">
            <span class="service-icon"><i class="bi bi-truck"></i></span>
            <strong>On-Time Delivery</strong>
            <p>Dhaka next-day, nationwide in 2&ndash;4 days.</p>
          </div>
          <div class="service-item">
            <span class="service-icon"><i class="bi bi-headset"></i></span>
            <strong>Dedicated Support</strong>
            <p>A real person on call before and after order.</p>
          </div>
        </div>
      </div>

      <div class="col-lg-7" id="why-us">
        <div class="why-box">
          <div class="why-content">
            <span class="section-eyebrow">Why choose us</span>
            <h2 class="section-title section-title-plain mb-4">Why Choose PC Fabric Hub?</h2>
            <ul class="why-list">
              <li><i class="bi bi-check-circle-fill"></i><span><strong>Verified GSM &amp; weave consistency</strong>Batch-to-batch quality your cutting room can plan around.</span></li>
              <li><i class="bi bi-check-circle-fill"></i><span><strong>Genuine wholesale pricing</strong>Direct mill pricing with no middle-man markup.</span></li>
              <li><i class="bi bi-check-circle-fill"></i><span><strong>Reliable supply &amp; on-time delivery</strong>Scheduled dispatch with SMS confirmation.</span></li>
              <li><i class="bi bi-check-circle-fill"></i><span><strong>Flexible order quantities</strong>Start with a test lot, scale to full container loads.</span></li>
              <li><i class="bi bi-check-circle-fill"></i><span><strong>Professional customer support</strong>Call, bKash, Nagad or COD &mdash; whichever suits you.</span></li>
            </ul>
          </div>
          <div class="why-image">
            <img src="{{ asset('frontend/images/category-banner-2.jpg') }}" alt="Fabric rolls in the PC Fabric Hub warehouse" loading="lazy">
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- ============ NEW ARRIVALS ============ --}}
  @if($newArrivals->count())
  <section class="section-tight pc-reveal" id="new-arrivals">
    <div class="section-head">
      <div>
        <span class="section-eyebrow">Just landed</span>
        <h2 class="section-title">New Arrivals</h2>
        <p class="section-sub">The latest additions to our wholesale catalogue.</p>
      </div>
      <a href="{{ route('shop.index', ['sort' => 'latest']) }}" class="section-link">All New Arrivals <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="product-grid">
      @foreach($newArrivals->take(4) as $product)
        @include('frontend.shop._product-card', ['product' => $product, 'isNew' => true])
      @endforeach
    </div>
  </section>
  @endif

  {{-- ============ QUICK QUOTATION ============ --}}
  <section class="section-tight pc-reveal" id="quotation">
    <div class="quote-band">
      <div class="quote-lead">
        <i class="bi bi-file-earmark-check quote-icon"></i>
        <h2>Get a Quick Quotation</h2>
        <p>Tell us the fabric, the quantity and your deadline &mdash; we reply with per-Kg pricing within one business day.</p>
        <ul class="quote-points">
          <li><i class="bi bi-check2"></i> No obligation</li>
          <li><i class="bi bi-check2"></i> Volume-tier pricing</li>
          <li><i class="bi bi-check2"></i> Reply within 24h</li>
        </ul>
      </div>
      <form class="quote-form" action="{{ route('quotation.store') }}" method="POST" data-validate>
        @csrf
        <div class="field">
          <label for="qName">Your Name <span class="req">*</span></label>
          <input type="text" id="qName" name="name" value="{{ old('name') }}" placeholder="e.g. Rafiqul Islam" required>
        </div>
        <div class="field">
          <label for="qPhone">Mobile Number <span class="req">*</span></label>
          <input type="tel" id="qPhone" name="phone" value="{{ old('phone') }}" placeholder="01XXXXXXXXX" inputmode="tel" required>
        </div>
        <div class="field-half">
          <label for="qFabric">Fabric Type</label>
          <select id="qFabric" name="category_id">
            <option value="">Select Fabric</option>
            @foreach($categories as $category)
              <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="field-half">
          <label for="qQty">Quantity <span class="req">*</span></label>
          <input type="number" id="qQty" name="quantity" value="{{ old('quantity') }}" min="1" step="0.5" placeholder="e.g. 500" required>
        </div>
        <button type="submit" class="btn-quote">
          Request Quote <i class="bi bi-arrow-right"></i>
        </button>
      </form>
    </div>
  </section>

  {{-- ============ TESTIMONIALS ============ --}}
  <section class="section-tight pc-reveal" id="testimonials">
    <div class="section-head">
      <div>
        <span class="section-eyebrow">Client stories</span>
        <h2 class="section-title">Trusted by Garment Buyers</h2>
        <p class="section-sub">Feedback from factories and traders who order from us every month.</p>
      </div>
    </div>
    <div class="testimonial-grid">
      <article class="testimonial-card">
        <span class="testimonial-stars" aria-label="5 out of 5 stars">
          <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
        </span>
        <blockquote>&ldquo;We order plain polyester every month. The GSM is consistent and delivery to Gazipur is always on time.&rdquo;</blockquote>
        <div class="testimonial-author">
          <span class="testimonial-avatar" aria-hidden="true">RA</span>
          <div><strong>Rafiqul Alam</strong><span>Production Manager, Gazipur</span></div>
        </div>
      </article>
      <article class="testimonial-card">
        <span class="testimonial-stars" aria-label="5 out of 5 stars">
          <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
        </span>
        <blockquote>&ldquo;The chinigura mesh quality is far better than what we get at market rates. Their team answers on WhatsApp within minutes.&rdquo;</blockquote>
        <div class="testimonial-author">
          <span class="testimonial-avatar" aria-hidden="true">SN</span>
          <div><strong>Shahin Newaz</strong><span>Owner, Fashion House Ltd.</span></div>
        </div>
      </article>
      <article class="testimonial-card">
        <span class="testimonial-stars" aria-label="5 out of 5 stars">
          <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
        </span>
        <blockquote>&ldquo;Requested a bulk quote for jacquard and got a tiered price the same day. Transparent pricing, no hidden charges.&rdquo;</blockquote>
        <div class="testimonial-author">
          <span class="testimonial-avatar" aria-hidden="true">TA</span>
          <div><strong>Tanvir Ahmed</strong><span>Wholesale Trader, Dhaka</span></div>
        </div>
      </article>
    </div>
  </section>

  {{-- ============ NEWSLETTER ============ --}}
  <section class="section-tight pc-reveal" id="newsletter">
    <div class="newsletter-band">
      <span class="section-eyebrow">Stay in the loop</span>
      <h2 class="section-title section-title-plain">Get new arrivals &amp; bulk offers first</h2>
      <p>One short email whenever we add new weaves or update wholesale pricing. No spam, unsubscribe anytime.</p>
      <form class="newsletter-form" action="{{ route('newsletter.store') }}" method="POST" data-validate>
        @csrf
        <label class="visually-hidden" for="nlEmail">Your email address</label>
        <input type="email" id="nlEmail" name="email" value="{{ old('email') }}" placeholder="you@company.com" required>
        <button type="submit"><i class="bi bi-send me-1"></i> Subscribe</button>
      </form>
      <p class="newsletter-note">Join fabric buyers across Bangladesh. We never share your address.</p>
    </div>
  </section>

  {{-- ============ GET IN TOUCH ============ --}}
  <section class="section-tight pc-reveal" id="contact">
    <div class="section-head">
      <div>
        <span class="section-eyebrow">We are here to help</span>
        <h2 class="section-title">Get in Touch</h2>
        <p class="section-sub">Have a question about GSM, pricing or delivery? Reach us however suits you.</p>
      </div>
    </div>
    <div class="touch-row">
      <a href="tel:{{ $site['phone_link'] }}" class="touch-item">
        <i class="bi bi-telephone-fill"></i>
        <span><strong>{{ $site['phone'] }}</strong><small>Call Us Anytime</small></span>
      </a>
      <a href="mailto:{{ $site['email'] }}" class="touch-item">
        <i class="bi bi-envelope-fill"></i>
        <span><strong>{{ $site['email'] }}</strong><small>Drop Us an Email</small></span>
      </a>
      <div class="touch-item">
        <i class="bi bi-geo-alt-fill"></i>
        <span><strong>{{ $site['address'] }}</strong><small>Our Location</small></span>
      </div>
      <div class="touch-cta">
        <a href="{{ route('contact.index') }}" class="btn-pc-outline">Contact Us <i class="bi bi-arrow-right"></i></a>
      </div>
    </div>
  </section>

</div>
@endsection
