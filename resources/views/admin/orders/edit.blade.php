@extends('admin.layouts.app')

@section('title', 'Edit Order')

@section('content')
  <div class="row">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Sales / Orders /</span> Edit {{ $order->order_number }}</h4>

    @if ($errors->any())
      <div class="alert alert-danger">Please fix the highlighted fields.</div>
    @endif

    <form action="{{ route('admin.orders.update', $order) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      @include('admin.orders._form')
      <div class="mt-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline-secondary">Cancel</a>
      </div>
    </form>
  </div>
@endsection