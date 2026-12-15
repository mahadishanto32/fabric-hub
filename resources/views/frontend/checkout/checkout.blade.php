@extends('frontend.layouts.app')

@section('title', 'Checkout | PC Fabric Hub')

@php $price = fn ($v) => rtrim(rtrim(number_format((float) $v, 2), '0'), '.'); @endphp

@push('styles')
<style>
  .co-wrap{display:grid;grid-template-columns:minmax(0,1.25fr) minmax(0,.85fr);gap:var(--pc-s-6);align-items:start}
  .co-card{background:var(--pc-surface);border:1px solid var(--pc-line-soft);border-radius:var(--pc-r-lg);padding:var(--pc-s-5)}
  .co-card h2{font-size:var(--pc-fs-md);margin-bottom:var(--pc-s-4);display:flex;align-items:center;gap:.5rem}
  .co-card h2 i{color:var(--pc-accent-600)}
  .co-section+.co-section{margin-top:var(--pc-s-5);padding-top:var(--pc-s-5);border-top:1px solid var(--pc-line-soft)}

  .co-pay{display:grid;gap:.55rem}
  .co-pay label{display:flex;gap:.7rem;align-items:center;padding:.8rem 1rem;border:1px solid var(--pc-line);border-radius:var(--pc-r-md);cursor:pointer;transition:var(--pc-t-fast)}
  .co-pay label:hover{border-color:var(--pc-brand);background:var(--pc-surface-alt)}
  .co-pay input{width:17px;height:17px;accent-color:var(--pc-brand);flex:0 0 auto}
  .co-pay input:checked+span{font-weight:600;color:var(--pc-brand)}
  .co-pay span small{display:block;font-weight:400;color:var(--pc-muted);font-size:var(--pc-fs-xs)}

  .co-mobile{display:none;padding:var(--pc-s-4);border-radius:var(--pc-r-md);background:var(--pc-surface-alt);margin-top:var(--pc-s-3)}
  .co-mobile.show{display:block}
  .co-note{font-size:var(--pc-fs-xs);color:var(--pc-muted)}
  .co-note strong{color:var(--pc-ink)}

  .co-item{display:grid;grid-template-columns:72px minmax(0,1fr) auto;gap:var(--pc-s-3);padding:var(--pc-s-4) 0;border-bottom:1px solid var(--pc-line-soft)}
  .co-item:last-of-type{border-bottom:0}
  .co-item img{width:72px;height:72px;object-fit:cover;border-radius:var(--pc-r-sm);background:var(--pc-surface-alt)}
  .co-item h3{font-size:var(--pc-fs-sm);margin:0 0 .15rem}
  .co-item h3 a:hover{color:var(--pc-brand)}
  .co-item .var{font-size:var(--pc-fs-xs);color:var(--pc-muted)}
  .co-item .qty-form{display:inline-flex;align-items:center;gap:.4rem;margin-top:.4rem}
  .co-item .qty-form input{width:66px;padding:.3rem .45rem;border:1px solid var(--pc-line);border-radius:var(--pc-r-sm);font-size:var(--pc-fs-xs);text-align:center}
  .co-item .qty-form button{border:1px solid var(--pc-line);background:var(--pc-surface);border-radius:var(--pc-r-sm);padding:.25rem .6rem;font-size:var(--pc-fs-xs);cursor:pointer;transition:var(--pc-t-fast)}
  .co-item .qty-form button:hover{background:var(--pc-brand);color:#fff;border-color:var(--pc-brand)}
  .co-remove{border:0;background:none;padding:0;color:var(--pc-danger);font-size:var(--pc-fs-xs);cursor:pointer;margin-top:.35rem;display:inline-flex;align-items:center;gap:.25rem}
  .co-remove:hover{text-decoration:underline}
  .co-line-total{font-weight:700;color:var(--pc-ink);white-space:nowrap;align-self:center}

  .co-total{display:flex;justify-content:space-between;padding:.5rem 0;font-size:var(--pc-fs-sm);color:var(--pc-body)}
  .co-total.grand{font-weight:700;font-size:var(--pc-fs-md);color:var(--pc-ink);border-top:1px solid var(--pc-line);margin-top:.5rem;padding-top:.9rem}
  .co-summary{position:sticky;top:calc(var(--pc-header-h) + 20px)}
  .co-empty{text-align:center;padding:var(--pc-s-9) var(--pc-s-4)}
  .co-empty .empty-state-icon{background:var(--pc-accent-soft);color:var(--pc-accent-600)}

  @media (max-width:991.98px){
    .co-wrap{grid-template-columns:1fr}
    .co-summary{position:static}
  }
  @media (max-width:575.98px){
    .co-item{grid-template-columns:56px minmax(0,1fr)}
    .co-item img{width:56px;height:56px}
    .co-line-total{grid-column:2;text-align:right}
  }
</style>
@endpush

@section('content')
<div class="container-xxl page-body">
  <div class="section-head">
    <div>
      <span class="section-eyebrow">Secure checkout</span>
      <h1 class="section-title section-title-plain">Checkout</h1>
    </div>
  </div>

  @if($errors->has('cart') || $errors->has('quantity') || $errors->has('variant_id'))
    <div class="alert-pc alert-danger"><i class="bi bi-exclamation-triangle-fill"></i><div>
      @foreach(['cart', 'quantity', 'variant_id'] as $k)@foreach($errors->get($k) as $e)<div>{{ $e }}</div>@endforeach @endforeach
    </div></div>
  @endif

  @if($items->isEmpty())
    <div class="empty-state co-empty">
      <span class="empty-state-icon"><i class="bi bi-bag"></i></span>
      <h3>Your cart is empty</h3>
      <p>Browse our wholesale fabric catalogue and add the weaves you need &mdash; we quote per kilogram.</p>
      <a href="{{ route('shop.index') }}" class="btn-pc btn-lg"><i class="bi bi-grid-3x3-gap"></i> Browse Fabrics</a>
    </div>
  @else
  <div class="co-wrap">

    {{-- ============ DELIVERY + PAYMENT FORM ============ --}}
    <form method="POST" action="{{ route('checkout.store') }}" id="checkout-form" class="co-card" novalidate data-validate>
      @csrf

      <section class="co-section">
        <h2><i class="bi bi-truck"></i> Delivery details</h2>

        <div class="form-field">
          <label for="customer_name">Full name <span class="req">*</span></label>
          <input id="customer_name" name="customer_name" value="{{ old('customer_name') }}" class="form-control-pc @error('customer_name') is-invalid @enderror" autocomplete="name" required>
          @error('customer_name')<div class="form-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror
        </div>

        <div class="form-field">
          <label for="customer_phone">Mobile number <span class="req">*</span></label>
          <input id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}" class="form-control-pc @error('customer_phone') is-invalid @enderror" inputmode="tel" autocomplete="tel" placeholder="01XXXXXXXXX" required>
          @error('customer_phone')<div class="form-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror
        </div>

        <div class="form-field">
          <label for="shipping_address">Delivery address <span class="req">*</span></label>
          <textarea id="shipping_address" name="shipping_address" rows="3" class="form-control-pc @error('shipping_address') is-invalid @enderror" autocomplete="street-address" placeholder="House, road, area, city" required>{{ old('shipping_address') }}</textarea>
          @error('shipping_address')<div class="form-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror
        </div>

        <div class="form-field mb-0">
          <label for="notes">Order note <span class="co-note">(optional)</span></label>
          <textarea id="notes" name="notes" rows="2" class="form-control-pc" placeholder="Preferred delivery time, colour preference, anything else...">{{ old('notes') }}</textarea>
        </div>
      </section>

      <section class="co-section">
        <h2><i class="bi bi-credit-card"></i> Payment method</h2>
        @php $method = old('payment_method', 'cod'); @endphp
        <div class="co-pay">
          <label>
            <input type="radio" name="payment_method" value="cod" @checked($method === 'cod')>
            <span>Cash on delivery<small>Pay the driver when your fabric arrives</small></span>
          </label>
          <label>
            <input type="radio" name="payment_method" value="bkash" @checked($method === 'bkash')>
            <span>bKash<small>Send to our bKash number, then enter the transaction ID</small></span>
          </label>
          <label>
            <input type="radio" name="payment_method" value="nagad" @checked($method === 'nagad')>
            <span>Nagad<small>Send to our Nagad number, then enter the transaction ID</small></span>
          </label>
        </div>
        @error('payment_method')<div class="form-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror

        <div class="co-mobile" id="mobilePay">
          <p class="co-note" id="mobileInstruction"></p>
          <div class="form-field">
            <label for="payment_holder_name">Account holder name</label>
            <input id="payment_holder_name" name="payment_holder_name" value="{{ old('payment_holder_name') }}" class="form-control-pc @error('payment_holder_name') is-invalid @enderror">
            @error('payment_holder_name')<div class="form-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror
          </div>
          <div class="form-field mb-0">
            <label for="transaction_id">Transaction ID</label>
            <input id="transaction_id" name="transaction_id" value="{{ old('transaction_id') }}" class="form-control-pc @error('transaction_id') is-invalid @enderror">
            @error('transaction_id')<div class="form-error"><i class="bi bi-exclamation-circle"></i>{{ $message }}</div>@enderror
          </div>
        </div>
      </section>
    </form>

    {{-- ============ ORDER SUMMARY ============ --}}
    <aside class="co-card co-summary">
      <h2><i class="bi bi-receipt"></i> Order summary</h2>

      @foreach($items as $item)
        <div class="co-item">
          @if($item->variant?->image || $item->product->featured_image)
            <img src="{{ asset($item->variant?->image ?: $item->product->featured_image) }}" alt="{{ $item->product->name }}" loading="lazy">
          @else
            <span class="img-placeholder" style="width:72px;height:72px;border-radius:8px"></span>
          @endif
          <div>
            <h3><a href="{{ route('product.show', $item->product->slug) }}">{{ $item->product->name }}</a></h3>
            @if($item->variant)<div class="var">{{ $item->variant->label }}</div>@endif
            <div class="var">BDT {{ $price($item->unit_price) }} / Kg</div>

            <form method="POST" action="{{ route('checkout.items.update', $item) }}" class="qty-form">
              @csrf @method('PATCH')
              <input type="number" name="quantity" value="{{ $item->quantity }}"
                     min="{{ max(1, (int) $item->product->minimum_order_quantity) }}" aria-label="Quantity in Kg for {{ $item->product->name }}">
              <span class="var">Kg</span>
              <button type="submit">Update</button>
            </form>
            <form method="POST" action="{{ route('checkout.items.remove', $item) }}">
              @csrf @method('DELETE')
              <button type="submit" class="co-remove"><i class="bi bi-trash3"></i> Remove</button>
            </form>
          </div>
          <strong class="co-line-total">BDT {{ $price($item->line_total) }}</strong>
        </div>
      @endforeach

      <div class="co-total" style="margin-top:.75rem"><span>Subtotal</span><span>BDT {{ $price($subtotal) }}</span></div>
      <div class="co-total"><span>Delivery</span><span>Confirmed by our team</span></div>
      <div class="co-total grand"><span>Total</span><span>BDT {{ $price($subtotal) }}</span></div>
      <p class="co-note">Delivery charge, if any, will be confirmed by our team over the phone.</p>

      <button type="submit" form="checkout-form" class="btn-pc btn-lg btn-block mt-3">
        <i class="bi bi-bag-check"></i> Place Order
      </button>
      <p class="co-note" style="text-align:center;margin-top:.75rem">
        <a href="{{ route('shop.index') }}">Continue shopping</a>
      </p>
    </aside>
  </div>
  @endif
</div>
@endsection

@push('scripts')
<script>
(function () {
  const numbers = @json($numbers);
  const box = document.getElementById('mobilePay');
  const text = document.getElementById('mobileInstruction');
  if (!box) return;

  function sync() {
    const m = (document.querySelector('input[name="payment_method"]:checked') || {}).value;
    const mobile = m === 'bkash' || m === 'nagad';
    box.classList.toggle('show', mobile);
    if (!mobile) return;
    const name = m === 'bkash' ? 'bKash' : 'Nagad';
    text.textContent = numbers[m]
      ? 'Send the total amount to our ' + name + ' number ' + numbers[m] + ', then enter the details below.'
      : 'Send the total amount via ' + name + ', then enter the payment details below. Our team will confirm the number by phone.';
  }
  document.querySelectorAll('input[name="payment_method"]').forEach((r) => r.addEventListener('change', sync));
  sync();
})();
</script>
@endpush
