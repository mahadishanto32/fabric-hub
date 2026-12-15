@extends('admin.layouts.app')

@section('title', 'Attributes')

@section('content')

  <!-- Content -->
  <div class="row">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Catalog /</span> Attributes</h4>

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
        <h5 class="mb-0">All Attributes</h5>
        <a href="{{ route('admin.attributes.create') }}" class="btn btn-primary">
          <i class="bx bx-plus me-1"></i> Add Attribute
        </a>
      </div>

      <!-- Filters -->
      <div class="card-body pt-0">
        <form method="GET" action="{{ route('admin.attributes.index') }}" class="row g-2">
          <div class="col-md-5">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control"
              placeholder="Search by name or slug..." />
          </div>
          <div class="col-md-2">
            <select name="type" class="form-select">
              <option value="">All types</option>
              @foreach ($types as $type)
                <option value="{{ $type }}" @selected(request('type') === $type)>{{ ucfirst($type) }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-2">
            <select name="is_variant" class="form-select">
              <option value="">Variant: any</option>
              <option value="1" @selected(request('is_variant') === '1')>Variant</option>
              <option value="0" @selected(request('is_variant') === '0')>Non-variant</option>
            </select>
          </div>
          <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-outline-primary">Filter</button>
            @if (request()->filled('search') || request()->filled('type') || request()->filled('is_variant'))
              <a href="{{ route('admin.attributes.index') }}" class="btn btn-outline-secondary">Reset</a>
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
              <th>Type</th>
              <th>Variant</th>
              <th>Options</th>
              <th>Products</th>
              <th>Sort</th>
              <th>Created</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($attributes as $attribute)
              <tr>
                <th scope="row">{{ $attributes->firstItem() + $loop->index }}</th>
                <td><strong>{{ $attribute->name }}</strong></td>
                <td><code>{{ $attribute->slug }}</code></td>
                <td><span class="badge bg-label-primary">{{ ucfirst($attribute->type) }}</span></td>
                <td>
                  @if ($attribute->is_variant)
                    <span class="badge bg-label-success">Yes</span>
                  @else
                    <span class="badge bg-label-secondary">No</span>
                  @endif
                </td>
                <td><span class="badge bg-label-info">{{ $attribute->options_count ?? 0 }}</span></td>
                <td><span class="badge bg-label-info">{{ $attribute->products_count ?? 0 }}</span></td>
                <td>{{ $attribute->sort_order }}</td>
                <td>{{ $attribute->created_at?->format('M d, Y') }}</td>
                <td class="text-end">
                  <a href="{{ route('admin.attribute-options.index', ['attribute_id' => $attribute->id]) }}"
                    class="btn btn-sm btn-icon btn-outline-secondary" title="Manage options"><i class="bx bx-list-ul"></i></a>
                  <a href="{{ route('admin.attributes.edit', $attribute) }}"
                    class="btn btn-sm btn-icon btn-outline-primary" title="Edit"><i class="bx bx-edit-alt"></i></a>
                  <form action="{{ route('admin.attributes.destroy', $attribute) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Delete the attribute &quot;{{ e($attribute->name) }}&quot;? This cannot be undone.');">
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
                <td colspan="10" class="text-center text-muted py-4">No attributes found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($attributes->hasPages())
        <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
          <small class="text-muted">
            Showing {{ $attributes->firstItem() }}–{{ $attributes->lastItem() }} of {{ $attributes->total() }}
          </small>
          {{ $attributes->links() }}
        </div>
      @endif
    </div>
    <!--/ Responsive Table -->
  </div>
  <!-- / Content -->

@endsection