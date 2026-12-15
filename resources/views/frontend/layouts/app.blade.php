<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="format-detection" content="telephone=no">
  <title>@yield('title', 'PC Fabric Hub | Premium Knit Fabrics in Bangladesh')</title>
  <meta name="description" content="@yield('meta_description', 'PC Fabric Hub - high-quality knit fabrics for wholesale and bulk orders in Bangladesh.')">
  <meta name="keywords" content="@yield('meta_keywords', 'fabric,knit fabric,polyester,mesh,jacquard,wholesale fabric,Bangladesh')">
  <meta name="author" content="PC Fabric Hub">
  <meta name="theme-color" content="#1f2a44">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('frontend/css/pcfabric.css') }}">
  @stack('styles')
</head>
<body>
  <a class="skip-link" href="#main-content">Skip to main content</a>

  @include('frontend.partials.header')

  <main id="main-content" class="page-enter">
    @yield('content')
  </main>

  @include('frontend.partials.footer')

  <div class="toast-stack" id="toastStack" role="status" aria-live="polite" aria-atomic="true"></div>

  <script>
    window.APP = {
      wishlistUrl: @json(route('wishlist.toggle')),
      cartAddUrl: @json(route('cart.add'))
    };
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script src="{{ asset('frontend/js/pcfabric.js') }}"></script>
  @stack('scripts')
</body>
</html>
