@extends('frontend.layouts.app')

@section('title', ($activeCategory?->name ?? $activeMaterial?->name ?? 'Shop All Fabrics') . ' | PC Fabric Hub')
@section('meta_description', 'Browse wholesale knit fabrics by category, colour, GSM and price. Filter, sort and order by the kilogram.')

@section('content')

<section class="page-hero">
  <div class="container-xxl">
    <nav class="breadcrumb-pc" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <i class="bi bi-chevron-right"></i>
      <a href="{{ route('shop.index') }}">Shop</a>
      <i class="bi bi-chevron-right"></i>
      <span class="current">{{ $activeCategory?->name ?? $activeMaterial?->name ?? 'All Fabrics' }}</span>
    </nav>
    <h1>{{ $activeCategory?->name ?? $activeMaterial?->name ?? 'Shop All Fabrics' }}</h1>
    <p>
      @if($activeCategory?->description)
        {{ $activeCategory->description }}
      @elseif($activeMaterial)
        Browse our {{ $activeMaterial->name }} collection, priced per kilogram for wholesale orders.
      @else
        Wholesale knit fabrics supplied by the kilogram &mdash; plain knits, meshes, honeycomb and jacquards.
      @endif
    </p>
  </div>
</section>

<div class="container-xxl page-body">
  <div class="shop-layout">

    {{-- ============ FILTER SIDEBAR ============ --}}
    <aside class="shop-side d-none d-lg-block">
      <div class="filter-head">
        <h2 class="filter-title mb-0"><i class="bi bi-sliders"></i> Filters</h2>
        @if(request()->except('page'))
          <a href="{{ url()->current() }}" class="filter-clear">Reset all</a>
        @endif
      </div>
      @include('frontend.shop._filters')
    </aside>

    {{-- ============ PRODUCTS ============ --}}
    <div class="shop-main">

      {{-- Toolbar --}}
      <div class="shop-toolbar">
        <button type="button" class="btn-pc-outline btn-sm d-lg-none" data-bs-toggle="offcanvas"
                data-bs-target="#filterDrawer" aria-controls="filterDrawer">
          <i class="bi bi-sliders"></i> Filters
        </button>

        <form method="GET" action="{{ url()->current() }}" class="shop-search-form" role="search">
          @foreach(($keep ?? []) as $k => $v)
            @if($v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
          @endforeach
          <label class="visually-hidden" for="shopSearch">Search fabrics</label>
          <input type="search" id="shopSearch" name="q" value="{{ request('q') }}" placeholder="Search fabrics or SKU...">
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

      {{-- Active filter chips --}}
      @php
        $chips = [];
        if ($activeCategory)  $chips['Category'] = $activeCategory->name;
        if ($activeMaterial)  $chips['Material'] = $activeMaterial->name;
        if (request('colour')) $chips['Colour']  = request('colour');
        if (request('gsm'))    $chips['GSM']     = request('gsm') . ' GSM';
        if (request('min'))    $chips['Min price'] = 'BDT ' . request('min');
        if (request('max'))    $chips['Max price'] = 'BDT ' . request('max');
        if (request('q'))      $chips['Search']  = request('q');
      @endphp
      @if($chips)
        <div class="shop-chips">
          @foreach($chips as $label => $value)
            <span class="shop-chip active">
              {{ $value }}
              <a href="{{ request()->fullUrlWithQuery([array_key_first(array_filter($chips, fn ($v, $k) => $k === $label, ARRAY_FILTER_USE_BOTH)) => null, 'page' => null]) }}"
                 aria-label="Remove {{ $label }} filter"><i class="bi bi-x"></i></a>
            </span>
          @endforeach
          <a href="{{ url()->current() }}" class="shop-chip shop-chip-clear">Clear all</a>
        </div>
      @endif

      {{-- Grid --}}
      @if($products->count())
        <div class="product-grid">
          @foreach($products as $product)
            @include('frontend.shop._product-card', ['product' => $product])
          @endforeach
        </div>

        <div class="shop-pager">{{ $products->links('pagination::bootstrap-5') }}</div>
      @else
        <div class="empty-state">
          <span class="empty-state-icon"><i class="bi bi-search"></i></span>
          <h3>No fabrics match your filters</h3>
          <p>Try removing a filter or broadening your price range. Our full catalogue is just a click away.</p>
          <a href="{{ route('shop.index') }}" class="btn-pc">Clear all filters</a>
        </div>
      @endif

    </div>
  </div>
</div>

{{-- Mobile filter drawer --}}
<div class="offcanvas offcanvas-start" tabindex="-1" id="filterDrawer" aria-labelledby="filterDrawerLabel">
  <div class="offcanvas-header">
    <h2 class="offcanvas-title h5 mb-0" id="filterDrawerLabel">Filters</h2>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    @include('frontend.shop._filters')
  </div>
</div>

@endsection
