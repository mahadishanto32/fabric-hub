@extends('admin.layouts.app')

@section('title', 'Add Attribute')

@section('content')

  <!-- Content -->
  <div class="row">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Catalog / Attributes /</span> Add Attribute</h4>

    @if (session('error'))
      <div class="alert alert-danger alert-dismissible" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    <div class="col-xl-8 col-lg-10">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">New Attribute</h5>
          <a href="{{ route('admin.attributes.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bx bx-arrow-back me-1"></i> Back
          </a>
        </div>

        <div class="card-body">
          <form method="POST" action="{{ route('admin.attributes.store') }}" novalidate>
            @csrf

            <div class="mb-3">
              <label class="form-label" for="name">Name <span class="text-danger">*</span></label>
              <input type="text" id="name" name="name" value="{{ old('name') }}"
                class="form-control @error('name') is-invalid @enderror" placeholder="e.g. Color, Size" required />
              @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label class="form-label" for="slug">Slug</label>
              <input type="text" id="slug" name="slug" value="{{ old('slug') }}"
                class="form-control @error('slug') is-invalid @enderror" placeholder="Auto-generated from name if left blank" />
              @error('slug')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
              <div class="form-text">Lowercase letters, numbers and hyphens only.</div>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label" for="type">Type <span class="text-danger">*</span></label>
                <select id="type" name="type" class="form-select @error('type') is-invalid @enderror" required>
                  @foreach ($types as $type)
                    <option value="{{ $type }}" @selected(old('type', 'select') === $type)>{{ ucfirst($type) }}</option>
                  @endforeach
                </select>
                @error('type')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6 mb-3">
                <label class="form-label" for="sort_order">Sort Order</label>
                <input type="number" min="0" id="sort_order" name="sort_order" value="{{ old('sort_order', 0) }}"
                  class="form-control @error('sort_order') is-invalid @enderror" />
                @error('sort_order')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="mb-4">
              <div class="form-check form-switch">
                <input type="hidden" name="is_variant" value="0" />
                <input class="form-check-input" type="checkbox" role="switch" id="is_variant" name="is_variant"
                  value="1" @checked(old('is_variant', true)) />
                <label class="form-check-label" for="is_variant">Use as variant attribute</label>
              </div>
              <div class="form-text">Variant attributes are used to generate product variations (e.g. Size, Color).</div>
            </div>

            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-primary">Save Attribute</button>
              <a href="{{ route('admin.attributes.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
  <!-- / Content -->

@endsection