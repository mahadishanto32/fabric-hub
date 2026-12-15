@php
  $navFabrics = $navCategories->take(8);
@endphp

<div class="topbar">
  <div class="container-xxl">
    <div class="topbar-list">
      <span class="topbar-item"><i class="bi bi-geo-alt-fill"></i> {{ $site['address'] }}</span>
      <span class="topbar-sep d-none d-sm-inline-block"></span>
      <a class="topbar-item d-none d-sm-inline-flex" href="mailto:{{ $site['email'] }}">
        <i class="bi bi-envelope-fill"></i> {{ $site['email'] }}
      </a>
    </div>
    <div class="topbar-list d-none d-md-flex">
      <a class="topbar-item" href="{{ route('contact.index') }}"><i class="bi bi-headset"></i> Quick Support</a>
      <span class="topbar-sep"></span>
      <a class="topbar-item" href="{{ route('quotation.create') }}"><i class="bi bi-file-earmark-text-fill"></i> Request a Quote</a>
    </div>
  </div>
</div>

<header class="site-header" id="siteHeader">
  <nav class="navbar navbar-expand-lg" aria-label="Main navigation">
    <div class="container-xxl">

      <a class="navbar-brand brand" href="{{ route('home') }}">
        <span class="brand-mark" aria-hidden="true">PC</span>
        <span class="brand-text">
          <strong>{{ $site['name'] }}</strong>
          <small>{{ $site['tagline'] }}</small>
        </span>
      </a>

      <div class="d-flex align-items-center gap-1 order-lg-3">
        <a href="{{ route('quotation.create') }}" class="header-icon d-lg-none" aria-label="Request a quote">
          <i class="bi bi-file-earmark-text"></i>
        </a>
        <a href="{{ route('checkout.index') }}" class="header-icon position-relative" aria-label="Shopping cart">
          <i class="bi bi-bag"></i>
          <span class="cart-badge" data-cart-count @if(!$cartCount) style="display:none" @endif>{{ $cartCount }}</span>
        </a>
        <a href="{{ route('wishlist.index') }}" class="header-icon position-relative" aria-label="Wishlist">
          <i class="bi bi-heart"></i>
          <span class="cart-badge" data-wishlist-count @if(!$wishlistCount) style="display:none" @endif>{{ $wishlistCount }}</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
      </div>

      <div class="collapse navbar-collapse order-lg-2" id="mainNav">
        <ul class="navbar-nav mx-lg-auto gap-lg-1 py-3 py-lg-0">
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
          </li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle {{ request()->routeIs('shop.*') ? 'active' : '' }}" href="{{ route('shop.index') }}"
               role="button" data-bs-toggle="dropdown" aria-expanded="false">Fabrics</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ route('shop.index') }}"><i class="bi bi-grid me-2"></i>All Fabrics</a></li>
              @if($navFabrics->isNotEmpty())
                <li><hr class="dropdown-divider"></li>
                @foreach($navFabrics as $cat)
                  <li>
                    <a class="dropdown-item {{ request('category') === $cat->slug ? 'active' : '' }}"
                       href="{{ route('shop.category', $cat->slug) }}">{{ $cat->name }}</a>
                  </li>
                @endforeach
              @endif
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="{{ route('shop.index', ['sort' => 'latest']) }}"><i class="bi bi-stars me-2"></i>New Arrivals</a></li>
            </ul>
          </li>

          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('about.index') ? 'active' : '' }}" href="{{ route('about.index') }}">About</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('contact.*') ? 'active' : '' }}" href="{{ route('contact.index') }}">Contact</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('quotation.*') ? 'active' : '' }}" href="{{ route('quotation.create') }}">Request Quote</a>
          </li>
        </ul>

        <form class="header-search ms-lg-3" role="search" action="{{ route('shop.index') }}" method="GET">
          <label class="visually-hidden" for="globalSearch">Search fabrics</label>
          <input type="search" id="globalSearch" name="q" value="{{ request('q') }}"
                 placeholder="Search fabrics, GSM, SKU..." aria-label="Search fabrics">
          <button type="submit" aria-label="Search"><i class="bi bi-search"></i></button>
        </form>
      </div>

    </div>
  </nav>
</header>
