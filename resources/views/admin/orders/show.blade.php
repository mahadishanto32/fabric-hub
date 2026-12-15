@extends('admin.layouts.app')

@section('title', 'Order ' . $order->order_number)

@section('content')
  @php
    $badge = ['pending' => 'warning', 'processing' => 'info', 'shipped' => 'primary', 'delivered' => 'success', 'cancelled' => 'danger',
              'paid' => 'success', 'failed' => 'danger', 'refunded' => 'secondary'];
    $design = $order->design;
  @endphp

  <div class="row">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Sales / Orders /</span> {{ $order->order_number }}</h4>

    @if (session('success'))
      <div class="alert alert-success alert-dismissible" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    <div class="col-lg-8">
      <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Order items</h5>
          <div class="d-flex gap-2">
            <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-sm btn-primary"><i class="bx bx-edit-alt me-1"></i> Edit</a>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
          </div>
        </div>
        <div class="table-responsive text-nowrap">
          <table class="table">
            <thead>
              <tr><th>Product</th><th>Variant</th><th>SKU</th><th class="text-end">Qty</th><th class="text-end">Unit</th><th class="text-end">Total</th></tr>
            </thead>
            <tbody>
              @foreach ($order->items as $item)
                <tr>
                  <td>{{ $item->product_name }}</td>
                  <td>{{ $item->variant_label }}</td>
                  <td>{{ $item->sku ?: '—' }}</td>
                  <td class="text-end">{{ $item->quantity }}</td>
                  <td class="text-end">৳{{ number_format($item->unit_price, 2) }}</td>
                  <td class="text-end">৳{{ number_format($item->line_total, 2) }}</td>
                </tr>
              @endforeach
            </tbody>
            <tfoot>
              <tr><td colspan="5" class="text-end">Subtotal</td><td class="text-end">৳{{ number_format($order->subtotal, 2) }}</td></tr>
              <tr><td colspan="5" class="text-end">Discount</td><td class="text-end">−৳{{ number_format($order->discount_amount, 2) }}</td></tr>
              <tr><td colspan="5" class="text-end">VAT</td><td class="text-end">৳{{ number_format($order->vat_amount, 2) }}</td></tr>
              <tr><td colspan="5" class="text-end fw-bold">Net total</td><td class="text-end fw-bold">৳{{ number_format($order->net_amount, 2) }}</td></tr>
            </tfoot>
          </table>
        </div>
      </div>

      <div class="card mb-4">
        <h5 class="card-header">Customer design</h5>
        <div class="card-body">
          @if ($design && ($design->front_preview || $design->back_preview))
            <div class="row g-3">
              @foreach (['front' => 'front_preview', 'back' => 'back_preview'] as $label => $field)
                @if ($design->$field)
                  <div class="col-md-6 text-center">
                    <a href="{{ asset($design->$field) }}" target="_blank">
                      <img src="{{ asset($design->$field) }}" alt="{{ $label }}" class="img-fluid rounded border" style="background:#f8f8f8">
                    </a>
                    <div class="mt-2">
                      <span class="text-capitalize fw-semibold">{{ $label }}</span>
                      <a href="{{ asset($design->$field) }}" download class="btn btn-sm btn-outline-primary ms-2"><i class="bx bx-download"></i></a>
                    </div>
                  </div>
                @endif
              @endforeach
            </div>
            @if ($design->color_name || $design->size_name)
              <p class="mt-3 mb-0 text-muted">
                Design record #{{ $design->id }}
                @if ($design->color_name) · Color: {{ $design->color_name }} @endif
                @if ($design->size_name) · Size: {{ $design->size_name }} @endif
              </p>
            @endif
          @else
            <p class="text-muted mb-0">No design attached to this order.</p>
          @endif
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card mb-4">
        <h5 class="card-header">Status</h5>
        <div class="card-body">
          <p class="mb-2">Order: <span class="badge bg-label-{{ $badge[$order->status] ?? 'secondary' }}">{{ ucfirst($order->status) }}</span></p>
          <p class="mb-0">Payment: <span class="badge bg-label-{{ $badge[$order->payment_status] ?? 'secondary' }}">{{ ucfirst($order->payment_status) }}</span></p>
        </div>
      </div>

      <div class="card mb-4">
        <h5 class="card-header">Customer</h5>
        <div class="card-body">
          <p class="mb-1"><strong>{{ $order->customer_name }}</strong></p>
          <p class="mb-1">{{ $order->customer_phone }}</p>
          <p class="mb-1 text-muted">{{ $order->customer?->email }}</p>
          <p class="mb-1">{{ $order->shipping_address }}</p>
          <small class="text-muted">{{ $order->customer_id ? 'Registered customer' : 'Guest order' }}</small>
        </div>
      </div>

      <div class="card mb-4">
        <h5 class="card-header">Payment</h5>
        <div class="card-body">
          <p class="mb-1">Method: <strong>{{ strtoupper($order->payment_method) }}</strong></p>
          <p class="mb-1">Holder: {{ $order->payment_holder_name ?: '—' }}</p>
          <p class="mb-0">Transaction ID: {{ $order->transaction_id ?: '—' }}</p>
        </div>
      </div>

      <div class="card mb-4">
        <h5 class="card-header">Notes &amp; log</h5>
        <div class="card-body">
          <p class="mb-2">{{ $order->notes ?: 'No customer notes.' }}</p>
          <hr>
          <pre class="small mb-0" style="white-space:pre-wrap">{{ $order->order_log_note }}</pre>
          <small class="text-muted d-block mt-2">Placed {{ $order->created_at?->format('M d, Y H:i') }}</small>
        </div>
      </div>
    </div>
  </div>
@endsection