@extends('admin.layouts.app')

@section('title', 'Add Order')

@section('content')
  <div class="row">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Sales / Orders /</span> Add Order</h4>

    @if ($errors->any())
      <div class="alert alert-danger">Please fix the highlighted fields.</div>
    @endif

    <form action="{{ route('admin.orders.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      @include('admin.orders._form')
      <div class="mt-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary">Create Order</button>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Cancel</a>
      </div>
    </form>
  </div>
@endsection