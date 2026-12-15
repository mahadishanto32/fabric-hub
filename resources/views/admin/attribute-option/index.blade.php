@extends('admin.layouts.app')

@section('title', 'Attribute Options')

@section('content')

  <!-- Content -->
  <div class="row">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Catalog /</span> Attribute Options</h4>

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
        <h5 class="mb-0">All Attribute Options</h5>
        <a href="{{ route('admin.attribute-options.create', request()->filled('attribute_id') ? ['attribute_id' => request('attribute_id')] : []) }}"
          class="btn btn-primary">
          <i class="bx bx-plus me-1"></i> Add Option
        </a>
      </div>

      <!-- Filters -->
      <div class="card-body pt-0">
        <form method="GET" action="{{ route('admin.attribute-options.index') }}" class="row g-2">
          <div class="col-md-5">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control"
              placeholder="Search by value..." />
          </div>
          <div class="col-md-4">
            <select name="attribute_id" class="form-select">
              <option value="">All attributes</option>
              @foreach ($attributes as $attr)
                <option value="{{ $attr->id }}" @selected((string) request('attribute_id') === (string) $attr->id)>{{ $attr->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-outline-primary">Filter</button>
            @if (request()->filled('search') || request()->filled('attribute_id'))
              <a href="{{ route('admin.attribute-options.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
          </div>
        </form>
      </div>

      <div class="table-responsive text-nowrap">
        <table class="table">
          <thead>
            <tr class="text-nowrap">
              <th>#</th>
              <th>Attribute</th>
              <th>Value</th>
              <th>Meta</th>
              <th>Variants</th>
              <th>Sort</th>
              <th>Created</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($options as $option)
              @php
                $meta  = $option->meta ?? [];
                $hex   = $meta['hex'] ?? null;
                $extra = collect($meta)->except('hex');
              @endphp
              <tr>
                <th scope="row">{{ $options->firstItem() + $loop->index }}</th>
                <td><span class="badge bg-label-primary">{{ $option->attribute?->name ?? '—' }}</span></td>
                <td>
                  @if ($hex)
                    <span class="d-inline-block align-middle rounded-circle border me-2"
                      style="width:16px;height:16px;background-color: {{ $hex }};"></span>
                  @endif
                  <strong>{{ $option->value }}</strong>
                </td>
                <td>
                  @if ($hex)
                    <code>{{ $hex }}</code>
                  @endif
                  @if ($extra->isNotEmpty())
                    <small class="text-muted" title="{{ json_encode($extra) }}">
                      {{ \Illuminate\Support\Str::limit(json_encode($extra, JSON_UNESCAPED_UNICODE), 40) }}
                    </small>
                  @endif
                  @if (! $hex && $extra->isEmpty())
                    —
                  @endif
                </td>
                <td><span class="badge bg-label-info">{{ $option->variants_count ?? 0 }}</span></td>
                <td>{{ $option->sort_order }}</td>
                <td>{{ $option->created_at?->format('M d, Y') }}</td>
                <td class="text-end">
                  <a href="{{ route('admin.attribute-options.edit', $option) }}"
                    class="btn btn-sm btn-icon btn-outline-primary" title="Edit"><i class="bx bx-edit-alt"></i></a>
                  <form action="{{ route('admin.attribute-options.destroy', $option) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Delete the option &quot;{{ e($option->value) }}&quot;? This cannot be undone.');">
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
                <td colspan="8" class="text-center text-muted py-4">No attribute options found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($options->hasPages())
        <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
          <small class="text-muted">
            Showing {{ $options->firstItem() }}–{{ $options->lastItem() }} of {{ $options->total() }}
          </small>
          {{ $options->links() }}
        </div>
      @endif
    </div>
    <!--/ Responsive Table -->
  </div>
  <!-- / Content -->

@endsection