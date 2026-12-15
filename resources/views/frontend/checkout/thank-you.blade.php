@extends('frontend.layouts.app')

@section('title', 'Order Placed | PC Fabric Hub')

@php
  $price  = fn ($v) => rtrim(rtrim(number_format((float) $v, 2), '0'), '.');
  $methods = ['cod' => 'Cash on delivery', 'bkash' => 'bKash', 'nagad' => 'Nagad'];
@endphp

@push('styles')
<style>
  .ty-wrap{max-width:760px;margin:0 auto}
  .ty-head{text-align:center;margin-bottom:var(--pc-s-6)}
  .ty-check{
    width:84px;height:84px;border-radius:50%;margin:0 auto var(--pc-s-4);
    display:grid;place-items:center;font-size:2.6rem;color:#fff;
    background:var(--pc-success);box-shadow:0 10px 30px rgba(23,121,94,.3);
    animation:tyPop .5s var(--pc-ease);
  }
  @keyframes tyPop{0%{transform:scale(.6);opacity:0}60%{transform:scale(1.08)}100%{transform:scale(1);opacity:1}}
  .ty-no{
    display:inline-block;margin-top:.6rem;padding:.4rem 1.1rem;border-radius:var(--pc-r-pill);
    background:var(--pc-accent-soft);color:var(--pc-accent-600);font-weight:700;letter-spacing:.04em;
  }
  .ty-card{border:1px solid var(--pc-line-soft);border-radius:var(--pc-r-lg);padding:var(--pc-s-5);margin-bottom:var(--pc-s-4);background:var(--pc-surface)}
  .ty-card h2{font-size:var(--pc-fs-md);margin-bottom:var(--pc-s-4);display:flex;align-items:center;gap:.5rem}
  .ty-card h2 i{color:var(--pc-accent-600)}
  .ty-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:var(--pc-s-4)}
  .ty-grid dt{font-size:var(--pc-fs-xs);color:var(--pc-muted);font-weight:600;letter-spacing:.04em;text-transform:uppercase}
  .ty-grid dd{margin:.25rem 0 0;color:var(--pc-ink);font-weight:500}
  .ty-row{display:flex;justify-content:space-between;gap:var(--pc-s-3);padding:.65rem 0;border-bottom:1px solid var(--pc-line-soft)}
  .ty-row:last-of-type{border-bottom:0}
  .ty-row small{display:block;color:var(--pc-muted);font-size:var(--pc-fs-xs)}
  .ty-total{display:flex;justify-content:space-between;font-weight:700;font-size:var(--pc-fs-md);padding-top:.9rem;margin-top:.4rem;border-top:2px solid var(--pc-line)}
  .ty-actions{display:flex;gap:var(--pc-s-3);justify-content:center;flex-wrap:wrap;margin-top:var(--pc-s-6)}
</style>
@endpush

@section('content')
<div class="container-xxl page-body">
  <div class="ty-wrap">
    <div class="ty-head">
      <span class="ty-check"><i class="bi bi-check-lg"></i></span>
      <h1 class="section-title section-title-plain">Thank you, {{ $order->customer_name }}!</h1>
      <p style="color:var(--pc-muted)">Your order has been received. Our team will call you shortly to confirm it.</p>
      <span class="ty-no">{{ $order->order_number }}</span>
    </div>

    <section class="ty-card">
      <h2><i class="bi bi-truck"></i> Delivery &amp; payment</h2>
      <dl class="ty-grid">
        <div><dt>Mobile</dt><dd>{{ $order->customer_phone }}</dd></div>
        <div><dt>Payment method</dt><dd>{{ $methods[$order->payment_method] ?? $order->payment_method }}</dd></div>
        <div style="grid-column:1/-1"><dt>Delivery address</dt><dd>{{ $order->shipping_address }}</dd></div>
        @if($order->transaction_id)
          <div><dt>Transaction ID</dt><dd>{{ $order->transaction_id }}</dd></div>
          <div><dt>Account holder</dt><dd>{{ $order->payment_holder_name }}</dd></div>
        @endif
        <div style="grid-column:1/-1"><dt>Order status</dt><dd>{{ ucfirst($order->status) }}</dd></div>
        @if($order->notes)<div style="grid-column:1/-1"><dt>Your note</dt><dd>{{ $order->notes }}</dd></div>@endif
      </dl>
      @if($order->payment_method === 'cod')
        <p class="co-note" style="color:var(--pc-muted);margin:1rem 0 0">
          <i class="bi bi-info-circle"></i> Please keep the total ready to pay on delivery.
        </p>
      @else
        <p class="co-note" style="color:var(--pc-muted);margin:1rem 0 0">
          <i class="bi bi-info-circle"></i> We'll verify your payment and confirm the order shortly.
        </p>
      @endif
    </section>

    <section class="ty-card">
      <h2><i class="bi bi-receipt"></i> Order items</h2>
      @foreach($order->items as $item)
        <div class="ty-row">
          <div>
            {{ $item->product_name }}
            @if($item->variant_label)<small>{{ $item->variant_label }}</small>@endif
            <small>{{ $item->quantity }} Kg &times; BDT {{ $price($item->unit_price) }}</small>
          </div>
          <strong>BDT {{ $price($item->line_total) }}</strong>
        </div>
      @endforeach
      <div class="ty-total"><span>Total</span><span>BDT {{ $price($order->net_amount) }}</span></div>
    </section>

    <div class="ty-actions">
      <a href="{{ route('shop.index') }}" class="btn-pc"><i class="bi bi-grid-3x3-gap"></i> Continue shopping</a>
      <a href="{{ route('home') }}" class="btn-pc-outline"><i class="bi bi-house"></i> Back to home</a>
    </div>
  </div>
</div>
@endsection
