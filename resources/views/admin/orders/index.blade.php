@extends('admin.layouts.app')

@section('title', 'Orders')

@section('content')
  @php
    $badge = ['pending' => 'warning', 'processing' => 'info', 'shipped' => 'primary', 'delivered' => 'success', 'cancelled' => 'danger',
              'paid' => 'success', 'failed' => 'danger', 'refunded' => 'secondary'];
  @endphp

  <div class="row">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Sales /</span> Orders</h4>

    @if (session('success'))
      <div class="alert alert-success alert-dismissible" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif
    @if (session('error'))
      <div class="alert alert-danger alert-dismissible" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    <div class="card">
      <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h5 class="mb-0">All Orders</h5>
        <a href="{{ route('admin.orders.create') }}" class="btn btn-primary">
          <i class="bx bx-plus me-1"></i> Add Order
        </a>
      </div>

      <div class="card-body pt-0">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="row g-2">
          <div class="col-md-5">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control"
              placeholder="Search by order no, name or phone..." />
          </div>
          <div class="col-md-2">
            <select name="status" class="form-select">
              <option value="">All statuses</option>
              @foreach ($statuses as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-2">
            <select name="payment_status" class="form-select">
              <option value="">All payments</option>
              @foreach ($paymentStatuses as $s)
                <option value="{{ $s }}" @selected(request('payment_status') === $s)>{{ ucfirst($s) }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-outline-primary">Filter</button>
            @if (request()->filled('search') || request()->filled('status') || request()->filled('payment_status'))
              <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
          </div>
        </form>
      </div>

      <div class="table-responsive text-nowrap">
        <table class="table">
          <thead>
            <tr class="text-nowrap">
              <th>#</th>
              <th>Order No</th>
              <th>Customer</th>
              <th>Design</th>
              <th>Items</th>
              <th>Total</th>
              <th>Payment</th>
              <th>Status</th>
              <th>Date</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($orders as $order)
              <tr>
                <th scope="row">{{ $orders->firstItem() + $loop->index }}</th>
                <td><strong>{{ $order->order_number }}</strong></td>
                <td>
                  {{ \Illuminate\Support\Str::limit($order->customer_name, 25) }}<br>
                  <small class="text-muted">{{ $order->customer_phone }}</small>
                </td>
                <td>
                @if ($order->design?->front_preview || $order->design?->back_preview)
                    <div class="d-flex gap-1">
                    @foreach (['front_preview' => 'Front', 'back_preview' => 'Back'] as $f => $label)
                        @if ($order->design->$f)
                        <x-image-preview
                            :src="asset($order->design->$f)"
                            :caption="$order->order_number . ' — ' . $label"
                            :group="'order-' . $order->id" />
                        @endif
                    @endforeach
                    </div>
                @else
                    <span class="text-muted">—</span>
                @endif
                </td>
                <td>{{ $order->items_count }}</td>
                <td>৳{{ number_format($order->net_amount, 2) }}</td>
                <td>
                  <span class="badge bg-label-secondary">{{ strtoupper($order->payment_method) }}</span>
                  <span class="badge bg-label-{{ $badge[$order->payment_status] ?? 'secondary' }}">{{ ucfirst($order->payment_status) }}</span>
                </td>
                <td><span class="badge bg-label-{{ $badge[$order->status] ?? 'secondary' }}">{{ ucfirst($order->status) }}</span></td>
                <td>{{ $order->created_at?->format('M d, Y') }}</td>
                <td class="text-end">
                  <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-icon btn-outline-secondary" title="View"><i class="bx bx-show"></i></a>
                  <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-sm btn-icon btn-outline-primary" title="Edit"><i class="bx bx-edit-alt"></i></a>
                  <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Delete order {{ e($order->order_number) }}? Stock will be restored. This cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-icon btn-outline-danger" title="Delete"><i class="bx bx-trash"></i></button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="10" class="text-center text-muted py-4">No orders found.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($orders->hasPages())
        <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
          <small class="text-muted">Showing {{ $orders->firstItem() }}–{{ $orders->lastItem() }} of {{ $orders->total() }}</small>
          {{ $orders->links() }}
        </div>
      @endif
    </div>
  </div>
@endsection