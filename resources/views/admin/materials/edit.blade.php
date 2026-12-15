@extends('admin.layouts.app')

@section('title', 'Edit Material')

@section('content')

  <!-- Content -->
  <div class="row">
    <h4 class="fw-bold py-3 mb-4">
      <span class="text-muted fw-light">Catalog / Materials /</span> Edit
    </h4>

    <div class="col-md-12">
      <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Edit Material: {{ $material->name }}</h5>
          <a href="{{ route('admin.materials.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bx bx-arrow-back me-1"></i> Back to list
          </a>
        </div>

        <div class="card-body">
          <form action="{{ route('admin.materials.update', $material) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('admin.materials._form')

            <div class="mt-4">
              <button type="submit" class="btn btn-primary">
                <i class="bx bx-save me-1"></i> Update Material
              </button>
              <a href="{{ route('admin.materials.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
  <!-- / Content -->

@endsection