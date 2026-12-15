@extends('frontend.layouts.app')

@section('title', $category->name . ' Fabrics | PC Fabric Hub')
@section('meta_description', 'Shop ' . $category->name . ' fabrics wholesale by the kilogram in Bangladesh.')

@push('styles')
  @include('frontend.shop._styles')
@endpush

@section('content')

<section class="page-hero">
  <div class="container-xxl">
    <nav class="breadcrumb-pc" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <i class="bi bi-chevron-right"></i>
      <a href="{{ route('shop.index') }}">Shop</a>
      <i class="bi bi-chevron-right"></i>
      <span class="current">{{ $category->name }}</span>
    </nav>
    <h1>{{ $category->name }}</h1>
    <p>{{ $category->description ?: 'Browse our ' . $category->name . ' collection, priced per kilogram for wholesale orders.' }}</p>
  </div>
</section>

<div class="container-xxl page-body">
  <div class="shop-layout">

    <aside class="shop-side d-none d-lg-block">
      <div class="filter-head">
        <h2 class="filter-title mb-0"><i class="bi bi-sliders"></i> Filters</h2>
        @if(request()->except('page'))
          <a href="{{ url()->current() }}" class="filter-clear">Reset all</a>
        @endif
      </div>
      @include('frontend.shop._filters')
    </aside>

    <div class="shop-main">

      <div class="shop-toolbar">
        <button type="button" class="btn-pc-outline btn-sm d-lg-none" data-bs-toggle="offcanvas"
                data-bs-target="#filterDrawer" aria-controls="filterDrawer">
          <i class="bi bi-sliders"></i> Filters
        </button>

        <form method="GET" action="{{ url()->current() }}" class="shop-search-form" role="search">
          @foreach(($keep ?? []) as $k => $v)
            @if($v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
          @endforeach
          <label class="visually-hidden" for="catSearch">Search fabrics</label>
          <input type="search" id="catSearch" name="q" value="{{ request('q') }}" placeholder="Search in {{ $category->name }}...">
          <button type="submit" aria-label="Search"><i class="bi bi-search"></i></button>
        </form>

        <div class="shop-toolbar-right">
          <span class="shop-count">{{ $products->total() }} {{ \Illuminate\Support\Str::plural('fabric', $products->total()) }} found</span>
          <label class="visually-hidden" for="sortSelect">Sort products</label>
          <select id="sortSelect" name="sort" class="form-select-pc shop-sort" onchange="this.form.submit()">
            <option value="">Default order</option>
            <option value="latest"     @selected(request('sort') === 'latest')>Newest first</option>
            <option value="price_asc"  @selected(request('sort') === 'price_asc')>Price: low to high</option>
            <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: high to low</option>
            <option value="name_asc"   @selected(request('sort') === 'name_asc')>Name: A to Z</option>
            <option value="name_desc"  @selected(request('sort') === 'name_desc')>Name: Z to A</option>
          </select>
          <noscript><button type="submit" class="btn-pc-outline btn-sm">Sort</button></noscript>
        </div>
      </div>

      @if($products->count())
        <div class="product-grid">
          @foreach($products as $product)
            @include('frontend.shop._product-card', ['product' => $product])
          @endforeach
        </div>
        <div class="shop-pager">{{ $products->links('pagination::bootstrap-5') }}</div>
      @else
        <div class="empty-state">
          <span class="empty-state-icon"><i class="bi bi-inbox"></i></span>
          <h3>No {{ $category->name }} fabrics yet</h3>
          <p>We are adding stock to this category. Browse other categories or see everything we carry.</p>
          <a href="{{ route('shop.index') }}" class="btn-pc">View all fabrics</a>
        </div>
      @endif

    </div>
  </div>
</div>

<div class="offcanvas offcanvas-start" tabindex="-1" id="filterDrawer" aria-labelledby="filterDrawerLabel">
  <div class="offcanvas-header">
    <h2 class="offcanvas-title h5 mb-0" id="filterDrawerLabel">Filters</h2>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    @include('frontend.shop._filters')
  </div>
</div>

{{-- Other categories --}}
@if($categories->count() > 1)
<section class="section-tight">
  <div class="section-head">
    <div>
      <span class="section-eyebrow">Explore more</span>
      <h2 class="section-title">Other Fabric Categories</h2>
    </div>
  </div>
  <div class="category-grid">
    @foreach($categories->where('id', '!=', $category->id) as $other)
      <a href="{{ route('shop.category', $other->slug) }}" class="category-card">
        <span class="category-img">
          @if($other->media_path)
            <img src="{{ asset($other->media_path) }}" alt="{{ $other->name }}" loading="lazy">
          @else
            <span class="img-placeholder"><i class="bi bi-grid"></i></span>
          @endif
        </span>
        <span class="category-body">
          <span class="category-name">{{ $other->name }}</span>
          <span class="category-count">{{ $other->product_count ?? 0 }} {{ \Illuminate\Support\Str::plural('fabric', $other->product_count ?? 0) }}</span>
        </span>
      </a>
    @endforeach
  </div>
</section>
@endif

@endsection
