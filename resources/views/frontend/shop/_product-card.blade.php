{{--
  Product card used across the homepage, shop listing, category and material pages.

  Expects:
    $product  - App\Models\Product
    $isNew    - optional bool, renders a "New" badge
--}}
@php
  $price = fn ($v) => rtrim(rtrim(number_format((float) $v, 2), '0'), '.');
  $out   = $product->stock_type === 'Out of Stock';
  $pre   = $product->stock_type === 'Pre Order';
  $save  = ($product->previous_price && (float) $product->previous_price > (float) $product->sale_price)
            ? round(((float) $product->previous_price - (float) $product->sale_price) / (float) $product->previous_price * 100)
            : 0;
  $url   = route('product.show', $product->slug);
@endphp

<article class="product-card">
  <a href="{{ $url }}" class="product-media" aria-label="{{ $product->name }}">
    @if($product->featured_image)
      <img src="{{ asset($product->featured_image) }}" alt="{{ $product->name }}" loading="lazy">
    @else
      <span class="img-placeholder"><i class="bi bi-image"></i></span>
    @endif
  </a>

  <div class="product-badges">
    @if($save > 0)<span class="badge-pill badge-sale">-{{ $save }}%</span>@endif
    @if($out)<span class="badge-pill badge-out">Out of Stock</span>
    @elseif($pre)<span class="badge-pill badge-pre">Pre Order</span>@endif
    @if(! $out && ($isNew ?? false))<span class="badge-pill badge-new">New</span>@endif
  </div>

  <div class="product-actions">
    <button type="button" class="product-action js-wishlist" data-product-id="{{ $product->id }}"
            data-url="{{ route('wishlist.toggle') }}"
            aria-label="Add {{ $product->name }} to wishlist" title="Add to wishlist">
      <i class="bi bi-heart"></i>
    </button>
    <a href="{{ $url }}" class="product-action" aria-label="View {{ $product->name }}" title="View details">
      <i class="bi bi-eye"></i>
    </a>
  </div>

  <div class="product-body">
    @if($product->category)
      <span class="product-eyebrow">{{ $product->category->name ?? 'Fabric' }}</span>
    @endif

    <h3 class="product-name"><a href="{{ $url }}">{{ $product->name }}</a></h3>

    @if($product->material || $product->sku)
      <div class="product-meta">
        @if($product->material)
          <span><i class="bi bi-layers"></i> {{ $product->material->name }}</span>
        @endif
        @if($product->sku)
          <span><i class="bi bi-upc-scan"></i> {{ $product->sku }}</span>
        @endif
      </div>
    @endif

    <div class="product-price">
      <strong>BDT {{ $price($product->sale_price) }}</strong>
      <small>/ Kg</small>
      @if($save > 0)
        <del>BDT {{ $price($product->previous_price) }}</del>
      @endif
    </div>

    <div class="product-cta">
      <button type="button" class="btn-pc btn-sm btn-block js-add-to-cart"
              data-url="{{ route('cart.add') }}"
              data-product-id="{{ $product->id }}"
              data-qty="{{ max(1, (int) ($product->minimum_order_quantity ?: 1)) }}"
              @disabled($out)>
        <i class="bi bi-bag-plus"></i> {{ $out ? 'Out of Stock' : 'Add to Cart' }}
      </button>
    </div>
  </div>
</article>
