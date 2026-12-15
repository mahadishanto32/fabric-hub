@extends('admin.layouts.app')

@section('title', 'Edit Customer')

@section('content')

  <!-- Content -->
  <div class="row">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Customers /</span> Edit Customer</h4>

    @if ($errors->any())
      <div class="alert alert-danger alert-dismissible" role="alert">
        Please fix the errors below and try again.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ $customer->name }}</h5>
        <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">
          <i class="bx bx-arrow-back me-1"></i> Back
        </a>
      </div>

      <div class="card-body">
        <form action="{{ route('admin.customers.update', $customer) }}" method="POST">
          @csrf
          @method('PUT')
          @include('admin.customers._form')

          <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
  <!-- / Content -->

@endsection