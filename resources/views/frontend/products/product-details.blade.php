@extends('frontend.layouts.app')

@section('title', $product->name . ' | PC Fabric Hub')
@section('meta_description', $product->short_description ?: 'Buy ' . $product->name . ' wholesale by the kilogram. ' . config('pcfabric.tagline'))

@php
  $price  = fn ($v) => rtrim(rtrim(number_format((float) $v, 2), '0'), '.');
  $out    = $product->stock_type === 'Out of Stock';
  $pre    = $product->stock_type === 'Pre Order';
  $minQty = max(1, (int) ($product->minimum_order_quantity ?: 1));
  $maxQty = (int) ($product->maxium_order_quantity ?: 0);
  $save   = ($product->previous_price && (float) $product->previous_price > (float) $product->sale_price)
            ? round(((float) $product->previous_price - (float) $product->sale_price) / (float) $product->previous_price * 100)
            : 0;
@endphp

@push('styles')
<style>
  .pd-crumbs{font-size:.8125rem;margin-bottom:var(--pc-s-4);color:var(--pc-muted)}
  .pd-wrap{display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,.95fr);gap:var(--pc-s-7);align-items:start}

  /* Gallery */
  .pd-gallery{position:sticky;top:calc(var(--pc-header-h) + 20px)}
  .pd-main{
    position:relative;aspect-ratio:1/1;border-radius:var(--pc-r-xl);overflow:hidden;
    background:var(--pc-surface-alt);border:1px solid var(--pc-line-soft);
  }
  .pd-main img{width:100%;height:100%;object-fit:cover;transition:transform .6s var(--pc-ease)}
  .pd-main:hover img{transform:scale(1.06)}
  .pd-main .img-placeholder{font-size:3rem}
  .pd-zoom-hint{
    position:absolute;right:var(--pc-s-3);bottom:var(--pc-s-3);z-index:2;
    background:rgba(255,255,255,.92);border-radius:var(--pc-r-pill);padding:.35rem .8rem;
    font-size:var(--pc-fs-xs);color:var(--pc-ink);display:inline-flex;align-items:center;gap:.35rem;
    box-shadow:var(--pc-shadow-sm);pointer-events:none;
  }
  .pd-thumbs{display:flex;gap:.6rem;margin-top:var(--pc-s-3);flex-wrap:wrap}
  .pd-thumb{
    width:74px;height:74px;border:2px solid var(--pc-line);border-radius:var(--pc-r-md);
    overflow:hidden;padding:0;background:var(--pc-surface-alt);cursor:pointer;transition:var(--pc-t-fast);
  }
  .pd-thumb img{width:100%;height:100%;object-fit:cover}
  .pd-thumb:hover{border-color:var(--pc-accent)}
  .pd-thumb.active{border-color:var(--pc-brand);box-shadow:0 0 0 3px rgba(31,42,68,.1)}

  /* Info */
  .pd-eyebrow{font-size:var(--pc-fs-xs);font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--pc-accent-600);margin-bottom:.4rem}
  .pd-title{font-size:var(--pc-fs-2xl);margin:0 0 var(--pc-s-3)}
  .pd-tags{display:flex;gap:.5rem;flex-wrap:wrap;margin-bottom:var(--pc-s-4)}
  .pd-tag{padding:.3rem .8rem;border-radius:var(--pc-r-pill);background:var(--pc-surface-alt);font-size:var(--pc-fs-xs);color:var(--pc-body);transition:var(--pc-t-fast)}
  .pd-tag:hover{background:var(--pc-brand);color:#fff}

  .pd-price{display:flex;align-items:baseline;gap:.6rem;flex-wrap:wrap;margin-bottom:var(--pc-s-3)}
  .pd-price strong{font-size:var(--pc-fs-xl);font-weight:700;color:var(--pc-ink)}
  .pd-price small{font-size:var(--pc-fs-sm);color:var(--pc-muted)}
  .pd-price del{font-size:var(--pc-fs-base);color:var(--pc-muted)}
  .pd-save{font-size:var(--pc-fs-xs);font-weight:700;color:var(--pc-success);background:var(--pc-success-bg);padding:.15rem .5rem;border-radius:var(--pc-r-sm)}

  .pd-stock{display:inline-flex;align-items:center;gap:.4rem;font-size:var(--pc-fs-xs);font-weight:600;padding:.3rem .8rem;border-radius:var(--pc-r-pill);background:var(--pc-success-bg);color:var(--pc-success)}
  .pd-stock.out{background:var(--pc-danger-bg);color:var(--pc-danger)}
  .pd-stock.pre{background:var(--pc-warning-bg);color:var(--pc-warning)}
  .pd-stock.neutral{background:var(--pc-surface-alt);color:var(--pc-muted)}

  .pd-meta{font-size:var(--pc-fs-xs);color:var(--pc-muted);margin:var(--pc-s-3) 0 var(--pc-s-4);display:flex;flex-wrap:wrap;gap:.35rem .9rem}
  .pd-short{color:var(--pc-body);margin-bottom:var(--pc-s-4)}
  .pd-divider{height:1px;background:var(--pc-line-soft);margin:var(--pc-s-5) 0}

  /* Option groups */
  .pd-group{margin-bottom:var(--pc-s-4);border:0;padding:0}
  .pd-group h3{font-size:var(--pc-fs-sm);margin-bottom:.55rem;display:flex;align-items:center;gap:.4rem}
  .pd-chosen{color:var(--pc-accent-600);font-weight:600}
  .pd-opts{display:flex;flex-wrap:wrap;gap:.5rem}
  .pd-opt input{position:absolute;opacity:0;pointer-events:none}
  .pd-opt span{
    display:inline-flex;align-items:center;gap:.45rem;padding:.45rem .9rem;
    border:1px solid var(--pc-line);border-radius:var(--pc-r-pill);cursor:pointer;
    font-size:var(--pc-fs-sm);transition:var(--pc-t-fast);background:var(--pc-surface);
  }
  .pd-opt span:hover{border-color:var(--pc-brand)}
  .pd-opt input:checked + span{border-color:var(--pc-brand);background:var(--pc-brand);color:#fff;font-weight:600;box-shadow:0 4px 12px rgba(31,42,68,.2)}
  .pd-opt input:focus-visible + span{outline:2px solid var(--pc-brand-600);outline-offset:2px}
  .pd-dot{width:14px;height:14px;border-radius:50%;border:1px solid rgba(0,0,0,.2);flex:0 0 auto}

  /* Quantity + actions */
  .pd-qty{display:flex;align-items:center;gap:var(--pc-s-3);margin-bottom:var(--pc-s-4);flex-wrap:wrap}
  .pd-qty-box{display:inline-flex;border:1px solid var(--pc-line);border-radius:var(--pc-r-pill);overflow:hidden;background:var(--pc-surface)}
  .pd-qty-box button{width:42px;height:42px;border:0;background:var(--pc-surface-alt);font-size:1.1rem;color:var(--pc-ink);transition:var(--pc-t-fast)}
  .pd-qty-box button:hover{background:var(--pc-brand);color:#fff}
  .pd-qty-box input{width:78px;text-align:center;border:0;background:transparent;font-weight:600;color:var(--pc-ink);outline:0}
  .pd-qty-hint{font-size:var(--pc-fs-xs);color:var(--pc-muted)}

  .pd-actions{display:flex;gap:var(--pc-s-3);flex-wrap:wrap}
  .pd-actions button,.pd-actions a{flex:1 1 180px;padding:.85rem 1.2rem}
  .pd-actions button:disabled,.pd-actions a.disabled{opacity:.5;cursor:not-allowed;transform:none}

  .pd-usp{list-style:none;margin:var(--pc-s-5) 0 0;display:grid;gap:.7rem;padding-top:var(--pc-s-4);border-top:1px solid var(--pc-line-soft)}
  .pd-usp li{display:flex;gap:.6rem;align-items:flex-start;font-size:var(--pc-fs-sm);color:var(--pc-body)}
  .pd-usp i{color:var(--pc-accent-600);font-size:1.05rem;flex:0 0 auto}

  /* Description */
  .pd-desc{margin-top:var(--pc-s-8);max-width:82ch}
  .pd-desc h2{font-size:var(--pc-fs-lg);margin-bottom:var(--pc-s-3)}
  .pd-desc img{max-width:100%;border-radius:var(--pc-r-md)}
  .pd-desc table{width:100%;border-collapse:collapse}
  .pd-desc table td,.pd-desc table th{border:1px solid var(--pc-line);padding:.5rem .75rem;font-size:var(--pc-fs-sm)}

  /* Reviews */
  .pd-reviews{margin-top:var(--pc-s-8)}
  .review-summary{display:flex;align-items:center;gap:var(--pc-s-6);flex-wrap:wrap;padding:var(--pc-s-4);background:var(--pc-surface-alt);border-radius:var(--pc-r-lg);margin-bottom:var(--pc-s-5)}
  .review-score{font-family:var(--pc-font-display);font-size:3rem;color:var(--pc-ink);line-height:1}
  .review-stars{color:var(--pc-accent);letter-spacing:.1em}
  .review-item{padding:var(--pc-s-4) 0;border-bottom:1px solid var(--pc-line-soft)}
  .review-item:last-child{border-bottom:0}
  .review-head{display:flex;align-items:center;gap:.7rem;margin-bottom:.5rem;flex-wrap:wrap}
  .review-avatar{width:38px;height:38px;border-radius:50%;background:var(--pc-accent-soft);color:var(--pc-accent-600);display:grid;place-items:center;font-weight:700;font-size:var(--pc-fs-sm)}
  .review-head strong{color:var(--pc-ink);font-size:var(--pc-fs-sm)}
  .review-head time{font-size:var(--pc-fs-xs);color:var(--pc-muted);margin-left:auto}
  .review-item p{margin:0;color:var(--pc-body);font-size:var(--pc-fs-sm)}

  @media (max-width:991.98px){
    .pd-wrap{grid-template-columns:1fr;gap:var(--pc-s-5)}
    .pd-gallery{position:static}
  }
</style>
@endpush

@section('content')
<div class="container-xxl page-body">

  <nav class="breadcrumb-pc pd-crumbs" aria-label="Breadcrumb">
    <a href="{{ route('home') }}">Home</a>
    <i class="bi bi-chevron-right"></i>
    <a href="{{ route('shop.index') }}">Shop</a>
    @if($product->category)
      <i class="bi bi-chevron-right"></i>
      <a href="{{ route('shop.category', $product->category->slug) }}">{{ $product->category->name }}</a>
    @endif
    <i class="bi bi-chevron-right"></i>
    <span class="current">{{ $product->name }}</span>
  </nav>

  @if(session('cart_added'))
    <div class="alert-pc alert-success"><i class="bi bi-check-circle-fill"></i><div>{{ session('cart_added') }}</div></div>
  @endif
  @if($errors->any())
    <div class="alert-pc alert-danger"><i class="bi bi-exclamation-triangle-fill"></i><div>
      @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
    </div></div>
  @endif

  <div class="pd-wrap">
    {{-- ============ GALLERY ============ --}}
    <div class="pd-gallery">
      <div class="pd-main">
        @if($gallery->count())
          <img id="pdMainImg" src="{{ $gallery->first() }}" alt="{{ $product->name }}">
          <span class="pd-zoom-hint"><i class="bi bi-zoom-in"></i> Hover to zoom</span>
        @else
          <span class="img-placeholder"><i class="bi bi-image"></i></span>
        @endif
      </div>
      @if($gallery->count() > 1)
        <div class="pd-thumbs" role="group" aria-label="Product images">
          @foreach($gallery as $src)
            <button type="button" class="pd-thumb {{ $loop->first ? 'active' : '' }}" data-src="{{ $src }}"
                    aria-label="Show image {{ $loop->iteration }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
              <img src="{{ $src }}" alt="" loading="lazy">
            </button>
          @endforeach
        </div>
      @endif
    </div>

    {{-- ============ INFO + BUY BOX ============ --}}
    <div>
      @if($product->category)
        <span class="pd-eyebrow">{{ $product->category->name }}</span>
      @endif
      <h1 class="pd-title">{{ $product->name }}</h1>

      <div class="pd-tags">
        @if($product->category)
          <a class="pd-tag" href="{{ route('shop.category', $product->category->slug) }}">{{ $product->category->name }}</a>
        @endif
        @if($product->material)
          <a class="pd-tag" href="{{ route('shop.material', $product->material->slug) }}">{{ $product->material->name }}</a>
        @endif
        @if($pre)<span class="pd-tag">Pre Order</span>@endif
      </div>

      <div class="pd-price">
        <strong>BDT <span id="pdPrice">{{ $price($product->sale_price) }}</span></strong>
        <small>per Kg</small>
        @if($save > 0)
          <del id="pdOldPrice">BDT {{ $price($product->previous_price) }}</del>
          <span class="pd-save">Save {{ $save }}%</span>
        @endif
      </div>

      <span id="pdStock" class="pd-stock {{ $out ? 'out' : ($pre ? 'pre' : '') }}">
        <i class="bi {{ $out ? 'bi-x-circle-fill' : ($pre ? 'bi-clock-fill' : 'bi-check-circle-fill') }}"></i>
        <span id="pdStockText">{{ $out ? 'Out of Stock' : $product->stock_type }}</span>
      </span>

      <div class="pd-meta">
        <span>SKU: <strong id="pdSku">{{ $product->sku ?: '-' }}</strong></span>
        @if($product->product_code)<span>Code: {{ $product->product_code }}</span>@endif
        <span>Min order: {{ $minQty }} Kg</span>
        @if($maxQty > 0)<span>Max order: {{ $maxQty }} Kg</span>@endif
      </div>

      @if($product->short_description)
        <p class="pd-short">{{ $product->short_description }}</p>
      @endif

      <form method="POST" action="{{ route('product.add-to-cart', $product->slug) }}" id="buyForm">
        @csrf
        <input type="hidden" name="variant_id" id="variantId" value="">

        @foreach($attributeGroups as $group)
          <fieldset class="pd-group">
            <h3>
              {{ $group['attribute']->name }}:
              <span class="pd-chosen" data-for="{{ $group['attribute']->id }}">Select</span>
            </h3>
            <div class="pd-opts">
              @foreach($group['options'] as $opt)
                <label class="pd-opt">
                  <input type="radio" name="opt[{{ $group['attribute']->id }}]" value="{{ $opt->id }}"
                         data-attr="{{ $group['attribute']->id }}" data-label="{{ $opt->value }}">
                  <span>
                    @if($opt->color_hex)<i class="pd-dot" style="background:{{ $opt->color_hex }}"></i>@endif
                    {{ $opt->value }}
                  </span>
                </label>
              @endforeach
            </div>
          </fieldset>
        @endforeach

        <div class="pd-qty">
          <label for="pdQty"><strong>Quantity (Kg)</strong></label>
          <div class="pd-qty-box">
            <button type="button" id="qtyMinus" aria-label="Decrease quantity"><i class="bi bi-dash-lg"></i></button>
            <input type="number" id="pdQty" name="quantity" value="{{ $minQty }}" min="{{ $minQty }}"
                   @if($maxQty > 0) max="{{ $maxQty }}" @endif step="1" required
                   aria-describedby="pdQtyHint">
            <button type="button" id="qtyPlus" aria-label="Increase quantity"><i class="bi bi-plus-lg"></i></button>
          </div>
          <span class="pd-qty-hint" id="pdQtyHint">Sold per kilogram &middot; Minimum {{ $minQty }} Kg</span>
        </div>

        <div class="pd-actions">
          <button type="submit" name="intent" value="cart" class="btn-pc-outline pd-buy" @disabled($out)>
            <i class="bi bi-bag-plus"></i> Add to Cart
          </button>
          <button type="submit" name="intent" value="buy_now" class="btn-pc pd-buy" @disabled($out)>
            <i class="bi bi-lightning-charge"></i> Buy Now
          </button>
        </div>
      </form>

      <ul class="pd-usp">
        <li><i class="bi bi-shield-check"></i><span>Consistent GSM and weave quality on every batch</span></li>
        <li><i class="bi bi-truck"></i><span>Delivery across Bangladesh &mdash; Dhaka next working day</span></li>
        <li><i class="bi bi-cash-coin"></i><span>bKash, Nagad and Cash on Delivery accepted</span></li>
        <li><i class="bi bi-headset"></i><span>Call or WhatsApp for bulk pricing and custom orders</span></li>
      </ul>
    </div>
  </div>

  {{-- ============ DESCRIPTION ============ --}}
  @if($product->description || $product->size_chart)
    <section class="pd-desc">
      <h2>Fabric Details</h2>
      @if($product->description)
        <div>{!! $product->description !!}</div>
      @endif
      @if($product->size_chart)
        <h2 class="mt-4">Size Chart</h2>
        @if(preg_match('/\.(jpe?g|png|webp|gif)$/i', $product->size_chart))
          <img src="{{ asset($product->size_chart) }}" alt="Size chart for {{ $product->name }}" loading="lazy">
        @else
          <div>{!! nl2br(e($product->size_chart)) !!}</div>
        @endif
      @endif
    </section>
  @endif

  {{-- ============ REVIEWS ============ --}}
  <section class="pd-reviews" id="reviews">
    <div class="section-head">
      <div>
        <span class="section-eyebrow">Verified buyers</span>
        <h2 class="section-title">Customer Reviews</h2>
      </div>
    </div>

    <div class="review-summary">
      <div class="text-center">
        <div class="review-score">{{ $reviews['average'] }}</div>
        <div class="review-stars" aria-label="Average rating {{ $reviews['average'] }} out of 5">
          @for($i = 1; $i <= 5; $i++)
            <i class="bi {{ $i <= round($reviews['average']) ? 'bi-star-fill' : 'bi-star' }}"></i>
          @endfor
        </div>
        <div class="pd-qty-hint mt-1">{{ $reviews['total'] }} {{ \Illuminate\Support\Str::plural('review', $reviews['total']) }}</div>
      </div>
      <div style="flex:1;min-width:220px">
        @foreach($reviews['breakdown'] as $stars => $count)
          @php $pct = $reviews['total'] ? round($count / $reviews['total'] * 100) : 0; @endphp
          <div class="d-flex align-items-center gap-2 mb-1">
            <span class="pd-qty-hint" style="width:44px">{{ $stars }} star</span>
            <div style="flex:1;height:7px;background:var(--pc-line-soft);border-radius:999px;overflow:hidden">
              <div style="width:{{ $pct }}%;height:100%;background:var(--pc-accent)"></div>
            </div>
            <span class="pd-qty-hint" style="width:28px;text-align:right">{{ $count }}</span>
          </div>
        @endforeach
      </div>
    </div>

    @forelse($reviews['items'] as $review)
      <article class="review-item">
        <div class="review-head">
          <span class="review-avatar" aria-hidden="true">{{ mb_substr($review['name'], 0, 1) }}</span>
          <strong>{{ $review['name'] }}</strong>
          <span class="review-stars" aria-label="{{ $review['rating'] }} out of 5 stars">
            @for($i = 1; $i <= 5; $i++)
              <i class="bi {{ $i <= $review['rating'] ? 'bi-star-fill' : 'bi-star' }}"></i>
            @endfor
          </span>
          <time>{{ $review['date'] }}</time>
        </div>
        <p>{{ $review['comment'] }}</p>
      </article>
    @empty
      <div class="empty-state">
        <span class="empty-state-icon"><i class="bi bi-chat-square-text"></i></span>
        <h3>No reviews yet</h3>
        <p>Be the first to share how this fabric performed in your production line.</p>
      </div>
    @endforelse
  </section>

  {{-- ============ RELATED ============ --}}
  @if($related->count())
    <section class="section">
      <div class="section-head">
        <div>
          <span class="section-eyebrow">You may also like</span>
          <h2 class="section-title">Related Fabrics</h2>
        </div>
        <a href="{{ $product->category ? route('shop.category', $product->category->slug) : route('shop.index') }}"
           class="section-link">More {{ $product->category?->name ?? 'fabrics' }} <i class="bi bi-arrow-right"></i></a>
      </div>
      <div class="product-grid">
        @foreach($related as $item)
          @include('frontend.shop._product-card', ['product' => $item])
        @endforeach
      </div>
    </section>
  @endif
</div>
@endsection

@push('scripts')
<script>
(function () {
  const variants = @json($variantData);
  const groups   = {{ $attributeGroups->count() }};
  const baseOut  = @json($out);
  const stockType = @json($product->stock_type);
  const base = { price: @json((float) $product->sale_price), sku: @json($product->sku) };

  const $ = (s) => document.querySelector(s);
  const fmt = (n) => Number(n).toLocaleString('en-US', { maximumFractionDigits: 2 });
  const qty = $('#pdQty');
  const min = parseInt(qty.min, 10) || 1;
  const max = qty.max ? parseInt(qty.max, 10) : Infinity;
  const buttons = document.querySelectorAll('.pd-buy');

  // gallery
  const mainImg = $('#pdMainImg');
  const setImage = (src) => { if (mainImg && src) mainImg.src = src; };
  document.querySelectorAll('.pd-thumb').forEach((t) => t.addEventListener('click', () => {
    document.querySelectorAll('.pd-thumb').forEach((x) => {
      x.classList.remove('active');
      x.setAttribute('aria-pressed', 'false');
    });
    t.classList.add('active');
    t.setAttribute('aria-pressed', 'true');
    setImage(t.dataset.src);
  }));

  // quantity stepper
  const clamp = () => {
    let v = parseInt(qty.value, 10) || min;
    qty.value = Math.min(max, Math.max(min, v));
  };
  $('#qtyMinus').addEventListener('click', () => { qty.value = (parseInt(qty.value, 10) || min) - 1; clamp(); });
  $('#qtyPlus').addEventListener('click',  () => { qty.value = (parseInt(qty.value, 10) || min) + 1; clamp(); });
  qty.addEventListener('change', clamp);

  function setStock(label, cls, canBuy) {
    const el = $('#pdStock');
    const text = $('#pdStockText');
    if (text) text.textContent = label; else el.textContent = label;
    el.className = 'pd-stock ' + cls;
    buttons.forEach((b) => (b.disabled = !canBuy));
  }

  function update() {
    if (!groups) return; // simple product: server values already rendered
    const picked = {};
    document.querySelectorAll('.pd-opt input:checked').forEach((i) => {
      picked[i.dataset.attr] = parseInt(i.value, 10);
      document.querySelector('.pd-chosen[data-for="' + i.dataset.attr + '"]').textContent = i.dataset.label;
    });

    const complete = Object.keys(picked).length === groups;
    const v = complete ? variants.find((x) => Object.keys(picked).every((a) => x.options[a] === picked[a])) : null;
    $('#variantId').value = v ? v.id : '';

    if (!complete) { setStock('Select options', 'neutral', false); return; }
    if (!v)        { setStock('Combination unavailable', 'out', false); return; }

    $('#pdPrice').textContent = fmt(v.price);
    $('#pdSku').textContent = v.sku || '-';
    const old = $('#pdOldPrice'); if (old) old.style.display = 'none';
    setImage(v.image);

    if (baseOut || (stockType === 'In Stock' && v.quantity <= 0)) setStock('Out of Stock', 'out', false);
    else if (stockType === 'Pre Order') setStock('Pre Order', 'pre', true);
    else setStock('In Stock (' + v.quantity + ' Kg available)', '', true);
  }

  document.querySelectorAll('.pd-opt input').forEach((i) => i.addEventListener('change', update));
  if (groups) setStock('Select options', 'neutral', false);
})();
</script>
@endpush
