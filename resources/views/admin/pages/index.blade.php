@extends('admin.layouts.app')

@section('title', 'Pages')

@section('content')

  <!-- Content -->
  <div class="row">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Content /</span> Pages</h4>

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
        <h5 class="mb-0">All Pages</h5>
        <a href="{{ route('admin.pages.create') }}" class="btn btn-primary">
          <i class="bx bx-plus me-1"></i> Add Page
        </a>
      </div>

      <!-- Filters -->
      <div class="card-body pt-0">
        <form method="GET" action="{{ route('admin.pages.index') }}" class="row g-2">
          <div class="col-md-6">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control"
              placeholder="Search by title or slug..." />
          </div>
          <div class="col-md-3">
            <select name="status" class="form-select">
              <option value="">All statuses</option>
              <option value="active" @selected(request('status') === 'active')>Active</option>
              <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
            </select>
          </div>
          <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-outline-primary">Filter</button>
            @if (request()->filled('search') || request()->filled('status'))
              <a href="{{ route('admin.pages.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
          </div>
        </form>
      </div>

      <div class="table-responsive text-nowrap">
        <table class="table">
          <thead>
            <tr class="text-nowrap">
              <th>#</th>
              <th>Title</th>
              <th>Slug</th>
              <th>Status</th>
              <th>Created</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($pages as $page)
              <tr>
                <th scope="row">{{ $pages->firstItem() + $loop->index }}</th>
                <td>
                  <strong>{{ $page->title }}</strong>
                  @if ($page->subtitle)
                    <br><small class="text-muted">{{ \Illuminate\Support\Str::limit($page->subtitle, 60) }}</small>
                  @endif
                </td>
                <td><code>{{ $page->slug }}</code></td>
                <td>
                  @if ($page->status === 'active')
                    <span class="badge bg-label-success">Active</span>
                  @else
                    <span class="badge bg-label-secondary">Inactive</span>
                  @endif
                </td>
                <td>{{ $page->created_at?->format('M d, Y') }}</td>
                <td class="text-end">
                  <a href="{{ route('admin.pages.show', $page) }}"
                    class="btn btn-sm btn-icon btn-outline-info" title="View"><i class="bx bx-show"></i></a>
                  <a href="{{ route('admin.pages.edit', $page) }}"
                    class="btn btn-sm btn-icon btn-outline-primary" title="Edit"><i class="bx bx-edit-alt"></i></a>
                  <form action="{{ route('admin.pages.destroy', $page) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Delete the page &quot;{{ e($page->title) }}&quot;? This cannot be undone.');">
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
                <td colspan="6" class="text-center text-muted py-4">No pages found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($pages->hasPages())
        <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
          <small class="text-muted">
            Showing {{ $pages->firstItem() }}–{{ $pages->lastItem() }} of {{ $pages->total() }}
          </small>
          {{ $pages->links() }}
        </div>
      @endif
    </div>
    <!--/ Responsive Table -->
  </div>
  <!-- / Content -->

@endsection