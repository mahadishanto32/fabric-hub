@extends('frontend.layouts.app')

@section('title', 'My Wishlist')
@section('meta_description', 'The fabrics you have saved for later.')

@section('content')
  <section class="page-hero">
    <div class="container-xxl">
      <nav aria-label="Breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Wishlist</li>
        </ol>
      </nav>
      <h1 class="page-title">Your wishlist</h1>
      <p class="page-lead">
        @if($products->isNotEmpty())
          {{ $products->count() }} {{ Str::plural('fabric', $products->count()) }} saved for later.
        @else
          Save the fabrics you love and come back to them whenever you are ready to order.
        @endif
      </p>
    </div>
  </section>

  <section class="section section-tight">
    <div class="container-xxl">
      @if($products->isEmpty())
        <div class="empty-state">
          <span class="empty-icon"><i class="bi bi-heart"></i></span>
          <h2 class="empty-title">Your wishlist is empty</h2>
          <p class="empty-text">
            Browse our wholesale range and tap the heart on any fabric to save it here.
          </p>
          <a href="{{ route('shop.index') }}" class="btn-pc btn-lg">
            <i class="bi bi-grid"></i> Explore fabrics
          </a>
        </div>
      @else
        <div class="product-grid">
          @foreach($products as $product)
            @include('frontend.shop._product-card', ['product' => $product])
          @endforeach
        </div>

        <div class="wishlist-footer">
          <a href="{{ route('shop.index') }}" class="btn-pc btn-outline">
            <i class="bi bi-arrow-left"></i> Continue shopping
          </a>
          <a href="{{ route('checkout.index') }}" class="btn-pc">
            <i class="bi bi-bag"></i> Go to cart ({{ $cartCount }})
          </a>
        </div>
      @endif
    </div>
  </section>
@endsection
