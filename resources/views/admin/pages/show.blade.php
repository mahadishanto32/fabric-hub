@extends('admin.layouts.app')

@section('title', $page->title)

@section('content')

  <!-- Content -->
  <div class="row">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Content / Pages /</span> View Page</h4>

    @if (session('success'))
      <div class="alert alert-success alert-dismissible" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    <div class="card">
      <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h5 class="mb-0">{{ $page->title }}</h5>
        <div class="d-flex gap-2">
          <a href="{{ route('admin.pages.index') }}" class="btn btn-outline-secondary">
            <i class="bx bx-arrow-back me-1"></i> Back
          </a>
          <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-primary">
            <i class="bx bx-edit-alt me-1"></i> Edit
          </a>
          <form action="{{ route('admin.pages.destroy', $page) }}" method="POST" class="d-inline"
            onsubmit="return confirm('Delete the page &quot;{{ e($page->title) }}&quot;? This cannot be undone.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger">
              <i class="bx bx-trash me-1"></i> Delete
            </button>
          </form>
        </div>
      </div>

      <div class="card-body">
        <dl class="row mb-4">
          <dt class="col-sm-3">Title</dt>
          <dd class="col-sm-9">{{ $page->title }}</dd>

          <dt class="col-sm-3">Slug</dt>
          <dd class="col-sm-9"><code>{{ $page->slug }}</code></dd>

          <dt class="col-sm-3">Subtitle</dt>
          <dd class="col-sm-9">{{ $page->subtitle ?: '—' }}</dd>

          <dt class="col-sm-3">Status</dt>
          <dd class="col-sm-9">
            @if ($page->status === 'active')
              <span class="badge bg-label-success">Active</span>
            @else
              <span class="badge bg-label-secondary">Inactive</span>
            @endif
          </dd>

          <dt class="col-sm-3">Created</dt>
          <dd class="col-sm-9">{{ $page->created_at?->format('M d, Y h:i A') }}</dd>

          <dt class="col-sm-3">Last updated</dt>
          <dd class="col-sm-9">{{ $page->updated_at?->format('M d, Y h:i A') }}</dd>
        </dl>

        <h6 class="fw-bold">Content</h6>
        <div class="border rounded p-3">
          {!! $page->content !!}
        </div>
      </div>
    </div>
  </div>
  <!-- / Content -->

@endsection