@extends('admin.layouts.app')

@section('title', 'Home Sliders')

@section('content')
  <div class="row">
    <h4 class="fw-bold py-3 mb-4">
      <span class="text-muted fw-light">Website /</span> Home Sliders
    </h4>

    <div class="col-md-12">
      @if (session('success'))
        <div class="alert alert-success alert-dismissible" role="alert">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">All Sliders</h5>
          <a href="{{ route('admin.home-sliders.create') }}" class="btn btn-sm btn-primary">
            <i class="bx bx-plus me-1"></i> New Slider
          </a>
        </div>

        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead>
              <tr>
                <th>#</th>
                <th>Name</th>
                <th>Slug</th>
                <th>Items</th>
                <th>Serial</th>
                <th>Status</th>
                <th class="text-end">Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($sliders as $slider)
                <tr>
                  <td>{{ $sliders->firstItem() + $loop->index }}</td>
                  <td class="fw-semibold">{{ $slider->name }}</td>
                  <td>{{ $slider->slug }}</td>
                  <td><span class="badge bg-label-info">{{ $slider->items_count }}</span></td>
                  <td>{{ $slider->serial }}</td>
                  <td>
                    <span class="badge bg-label-{{ $slider->status === 'active' ? 'success' : 'secondary' }}">
                      {{ ucfirst($slider->status) }}
                    </span>
                  </td>
                  <td class="text-end">
                    <a href="{{ route('admin.home-sliders.show', $slider) }}" class="btn btn-sm btn-outline-info">
                      <i class="bx bx-show"></i>
                    </a>
                    <a href="{{ route('admin.home-sliders.edit', $slider) }}" class="btn btn-sm btn-outline-primary">
                      <i class="bx bx-edit"></i>
                    </a>
                    <form action="{{ route('admin.home-sliders.destroy', $slider) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Delete this slider and all its items?')">
                      @csrf
                      @method('DELETE')
                      <button class="btn btn-sm btn-outline-danger"><i class="bx bx-trash"></i></button>
                    </form>
                  </td>
                </tr>
              @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No sliders found.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>

        @if ($sliders->hasPages())
          <div class="card-footer">{{ $sliders->links() }}</div>
        @endif
      </div>
    </div>
  </div>
@endsection