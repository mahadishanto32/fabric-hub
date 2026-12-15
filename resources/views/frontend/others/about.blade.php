@extends('frontend.layouts.app')

@section('title', 'About PC Fabric Hub | Wholesale Fabric Supplier in Bangladesh')
@section('meta_description', 'Learn about PC Fabric Hub - a Dhaka-based wholesale knit fabric supplier serving garment factories and traders across Bangladesh.')

@section('content')

<section class="page-hero">
  <div class="container-xxl">
    <nav class="breadcrumb-pc" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <i class="bi bi-chevron-right"></i>
      <span class="current">About</span>
    </nav>
    <h1>Built on quality, priced for wholesale</h1>
    <p>PC Fabric Hub supplies knit fabrics to garment factories, traders and wholesalers across Bangladesh &mdash; with honest per-Kg pricing and delivery you can plan around.</p>
  </div>
</section>

<div class="container-xxl page-body">

  {{-- ============ STORY ============ --}}
  <section class="section-tight">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6">
        <span class="section-eyebrow">Our story</span>
        <h2 class="section-title mb-4">A local mill partner, not a middleman</h2>
        <p class="pd-short">
          We started with a simple frustration: garment buyers in Dhaka were paying
          inflated rates for ordinary knit fabrics, with no way to verify the GSM they
          were paying for. PC Fabric Hub went straight to the mills.
        </p>
        <p class="pd-short">
          Today we stock plain polyester, chinigura and birds eye mesh, PP honeycomb and
          a full range of jacquard weaves &mdash; each batch checked for weight and
          consistency before it leaves our Dhaka warehouse.
        </p>
        <ul class="why-list" style="color:var(--pc-body)">
          <li><i class="bi bi-check-circle-fill" style="color:var(--pc-accent-600)"></i><span><strong style="color:var(--pc-ink)">Direct from the mill</strong>No broker margin built into your price.</span></li>
          <li><i class="bi bi-check-circle-fill" style="color:var(--pc-accent-600)"></i><span><strong style="color:var(--pc-ink)">Checked before dispatch</strong>Weight and weave verified on every lot.</span></li>
          <li><i class="bi bi-check-circle-fill" style="color:var(--pc-accent-600)"></i><span><strong style="color:var(--pc-ink)">Built for repeat orders</strong>One lot then a standing monthly schedule.</span></li>
        </ul>
      </div>
      <div class="col-lg-6">
        <div class="why-box" style="grid-template-columns:1fr">
          <div class="why-image" style="min-height:400px">
            <img src="{{ asset('frontend/images/category-banner-3.jpg') }}" alt="Fabric rolls in the PC Fabric Hub warehouse" loading="lazy">
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- ============ STATS ============ --}}
  <section class="section-tight">
    <div class="promo-grid">
      <div class="promo-card" style="min-height:150px;align-items:center;justify-content:center;text-align:center">
        <div class="promo-body">
          <h3 style="font-size:2.6rem;font-family:var(--pc-font-display)">{{ $stats['fabrics'] }}</h3>
          <p style="margin:0">Fabrics in our catalogue</p>
        </div>
      </div>
      <div class="promo-card" style="min-height:150px;align-items:center;justify-content:center;text-align:center">
        <div class="promo-body">
          <h3 style="font-size:2.6rem;font-family:var(--pc-font-display)">{{ $stats['categories'] }}</h3>
          <p style="margin:0">Fabric categories</p>
        </div>
      </div>
      <div class="promo-card" style="min-height:150px;align-items:center;justify-content:center;text-align:center">
        <div class="promo-body">
          <h3 style="font-size:2.6rem;font-family:var(--pc-font-display)">{{ $stats['variants'] }}</h3>
          <p style="margin:0">Colour &amp; GSM combinations</p>
        </div>
      </div>
    </div>
  </section>

  {{-- ============ VALUES ============ --}}
  <section class="section-tight">
    <div class="section-head">
      <div>
        <span class="section-eyebrow">How we work</span>
        <h2 class="section-title">What you can count on</h2>
      </div>
    </div>
    <div class="service-grid">
      <div class="service-item">
        <span class="service-icon"><i class="bi bi-shield-fill-check"></i></span>
        <strong>Quality Control</strong>
        <p>Every batch is weighed and checked for GSM and weave consistency.</p>
      </div>
      <div class="service-item">
        <span class="service-icon"><i class="bi bi-currency-exchange"></i></span>
        <strong>Fair Pricing</strong>
        <p>Mill-direct rates that reward volume, quoted in writing.</p>
      </div>
      <div class="service-item">
        <span class="service-icon"><i class="bi bi-truck"></i></span>
        <strong>Reliable Delivery</strong>
        <p>Dhaka next working day, nationwide in 2&ndash;4 working days.</p>
      </div>
      <div class="service-item">
        <span class="service-icon"><i class="bi bi-headset"></i></span>
        <strong>Real Support</strong>
        <p>A named contact who answers before, during and after your order.</p>
      </div>
    </div>
  </section>

  {{-- ============ CATEGORIES ============ --}}
  @if($categories->count())
  <section class="section-tight">
    <div class="section-head">
      <div>
        <span class="section-eyebrow">Our range</span>
        <h2 class="section-title">Fabric Categories We Supply</h2>
      </div>
      <a href="{{ route('shop.index') }}" class="section-link">Shop All <i class="bi bi-arrow-right"></i></a>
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
            <span class="category-count">{{ $category->product_count ?? 0 }} {{ \Illuminate\Support\Str::plural('fabric', $category->product_count ?? 0) }}</span>
          </span>
        </a>
      @endforeach
    </div>
  </section>
  @endif

  {{-- ============ CTA ============ --}}
  <section class="section-tight">
    <div class="quote-band">
      <div class="quote-lead">
        <i class="bi bi-chat-quote quote-icon"></i>
        <h2>Let us quote your next order</h2>
        <p>Send us the fabric, quantity and deadline. We reply with per-Kg pricing within one business day.</p>
        <ul class="quote-points">
          <li><i class="bi bi-check2"></i> No obligation</li>
          <li><i class="bi bi-check2"></i> Volume-tier pricing</li>
          <li><i class="bi bi-check2"></i> Reply within 24h</li>
        </ul>
      </div>
      <div class="quote-lead" style="display:flex;gap:.75rem;flex-wrap:wrap;justify-content:flex-end">
        <a href="{{ route('quotation.create') }}" class="btn-pc btn-accent btn-lg">
          <i class="bi bi-file-earmark-text"></i> Request a Quote
        </a>
        <a href="{{ route('contact.index') }}" class="btn-pc btn-ghost btn-lg">
          <i class="bi bi-telephone"></i> Talk to Us
        </a>
      </div>
    </div>
  </section>

</div>
@endsection
