@extends('admin.layouts.app')

@section('title', 'Categories')

@section('content')

  <!-- Content -->
  <div class="row">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Catalog /</span> Categories</h4>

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

    <!-- Responsive Table -->
    <div class="card">
      <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h5 class="mb-0">All Categories</h5>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
          <i class="bx bx-plus me-1"></i> Add Category
        </a>
      </div>

      <!-- Filters -->
      <div class="card-body pt-0">
        <form method="GET" action="{{ route('admin.categories.index') }}" class="row g-2">
          <div class="col-md-6">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control"
              placeholder="Search by name or description..." />
          </div>
          <div class="col-md-3">
            <select name="active" class="form-select">
              <option value="">All statuses</option>
              <option value="1" @selected(request('active') === '1')>Active</option>
              <option value="0" @selected(request('active') === '0')>Inactive</option>
            </select>
          </div>
          <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-outline-primary">Filter</button>
            @if (request()->filled('search') || request()->filled('active'))
              <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
          </div>
        </form>
      </div>

      <div class="table-responsive text-nowrap">
        <table class="table">
          <thead>
            <tr class="text-nowrap">
              <th>#</th>
              <th>Name</th>
              <th>Slug</th>
              <th>Description</th>
              <th>Products</th>
              <th>Status</th>
              <th>Created</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($categories as $category)
              <tr>
                <th scope="row">{{ $categories->firstItem() + $loop->index }}</th>
                <td><strong>{{ $category->name }}</strong></td>
                <td><code class="text-muted">{{ $category->slug }}</code></td>
                <td>{{ \Illuminate\Support\Str::limit($category->description, 50) ?: '—' }}</td>
                <td><span class="badge bg-label-info">{{ $category->products_count ?? 0 }}</span></td>
                <td>
                  @if ($category->active)
                    <span class="badge bg-label-success">Active</span>
                  @else
                    <span class="badge bg-label-secondary">Inactive</span>
                  @endif
                </td>
                <td>{{ $category->created_at?->format('M d, Y') }}</td>
                <td class="text-end">
                  <a href="{{ route('admin.categories.show', $category) }}" class="btn btn-sm btn-icon btn-outline-secondary"
                    title="View"><i class="bx bx-show"></i></a>
                  <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-icon btn-outline-primary"
                    title="Edit"><i class="bx bx-edit-alt"></i></a>
                  <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Delete the category &quot;{{ e($category->name) }}&quot;? This cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-icon btn-outline-danger" title="Delete">
                      <i class="bx bx-trash"></i>
                    </button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="text-center text-muted py-4">No categories found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($categories->hasPages())
        <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
          <small class="text-muted">
            Showing {{ $categories->firstItem() }}–{{ $categories->lastItem() }} of {{ $categories->total() }}
          </small>
          {{ $categories->links() }}
        </div>
      @endif
    </div>
    <!--/ Responsive Table -->
  </div>
  <!-- / Content -->

@endsection