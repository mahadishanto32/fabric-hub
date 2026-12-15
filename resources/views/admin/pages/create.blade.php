@extends('admin.layouts.app')

@section('title', 'Add Page')

@section('content')

  <!-- Content -->
  <div class="row">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Content / Pages /</span> Add Page</h4>

    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">New Page</h5>
        <a href="{{ route('admin.pages.index') }}" class="btn btn-outline-secondary">
          <i class="bx bx-arrow-back me-1"></i> Back
        </a>
      </div>

      <div class="card-body">
        <form action="{{ route('admin.pages.store') }}" method="POST">
          @csrf
          @include('admin.pages._form', ['submitLabel' => 'Create Page'])
        </form>
      </div>
    </div>
  </div>
  <!-- / Content -->

@endsection