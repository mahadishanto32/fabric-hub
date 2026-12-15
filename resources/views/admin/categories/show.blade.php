@extends('admin.layouts.app')

@section('title', $category->name)

@section('content')

  <!-- Content -->
  <div class="row">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Categories /</span> Details</h4>

    <div class="col-xl-8 col-lg-10">
      <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
          <h5 class="mb-0">{{ $category->name }} <small class="text-muted">/ {{ $category->slug }}</small></h5>
          @if ($category->active)
            <span class="badge bg-label-success">Active</span>
          @else
            <span class="badge bg-label-secondary">Inactive</span>
          @endif
        </div>

        <div class="card-body">
          <dl class="row mb-0">
            <dt class="col-sm-3">ID</dt>
            <dd class="col-sm-9">{{ $category->id }}</dd>

            <dt class="col-sm-3">Name</dt>
            <dd class="col-sm-9">{{ $category->name }}</dd>

            <dt class="col-sm-3">Slug</dt>
            <dd class="col-sm-9"><code>{{ $category->slug }}</code></dd>

            <dt class="col-sm-3">Description</dt>
            <dd class="col-sm-9">{!! nl2br(e($category->description)) ?: '—' !!}</dd>

            <dt class="col-sm-3">Image</dt>
            <dd class="col-sm-9">
              @if ($url = $category->image_url)
                <img src="{{ $url }}" alt="{{ $category->name }}"
                    style="max-width:160px;max-height:160px;object-fit:cover;" class="rounded border">
              @else
                <span class="text-muted">—</span>
              @endif
            </dd>

            <dt class="col-sm-3">Status</dt>
            <dd class="col-sm-9">{{ $category->active ? 'Active' : 'Inactive' }}</dd>

            <dt class="col-sm-3">Created</dt>
            <dd class="col-sm-9">{{ $category->created_at?->format('M d, Y h:i A') }}</dd>

            <dt class="col-sm-3">Last updated</dt>
            <dd class="col-sm-9">{{ $category->updated_at?->format('M d, Y h:i A') }}</dd>
          </dl>
        </div>

        <div class="card-footer d-flex flex-wrap gap-2">
          <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-primary">
            <i class="bx bx-edit-alt me-1"></i> Edit
          </a>
          <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Back to list</a>
          <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="ms-auto"
            onsubmit="return confirm('Delete the category &quot;{{ e($category->name) }}&quot;? This cannot be undone.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger">
              <i class="bx bx-trash me-1"></i> Delete
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
  <!-- / Content -->

@endsection