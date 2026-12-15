@extends('admin.layouts.app')

@section('title', $slider->name)

@section('content')
  <div class="row">
    <h4 class="fw-bold py-3 mb-4">
      <span class="text-muted fw-light">Website / Home Sliders /</span> {{ $slider->name }}
    </h4>

    <div class="col-md-12">
      @if (session('success'))
        <div class="alert alert-success alert-dismissible" role="alert">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      {{-- Slider details --}}
      <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Slider Details</h5>
          <div>
            <a href="{{ route('admin.home-sliders.edit', $slider) }}" class="btn btn-sm btn-outline-primary">
              <i class="bx bx-edit me-1"></i> Edit
            </a>
            <a href="{{ route('admin.home-sliders.index') }}" class="btn btn-sm btn-outline-secondary">
              <i class="bx bx-arrow-back me-1"></i> Back to list
            </a>
          </div>
        </div>
        <div class="card-body">
          <dl class="row mb-0">
            <dt class="col-sm-2">Name</dt><dd class="col-sm-10">{{ $slider->name }}</dd>
            <dt class="col-sm-2">Slug</dt><dd class="col-sm-10">{{ $slider->slug }}</dd>
            <dt class="col-sm-2">Description</dt><dd class="col-sm-10">{{ $slider->description ?: '—' }}</dd>
            <dt class="col-sm-2">Serial</dt><dd class="col-sm-10">{{ $slider->serial }}</dd>
            <dt class="col-sm-2">Status</dt>
            <dd class="col-sm-10">
              <span class="badge bg-label-{{ $slider->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst($slider->status) }}</span>
            </dd>
          </dl>
        </div>
      </div>

      {{-- Items --}}
      <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Slider Items</h5>
          <a href="{{ route('admin.home-slider-items.create', $slider) }}" class="btn btn-sm btn-primary">
            <i class="bx bx-plus me-1"></i> Add Item
          </a>
        </div>

        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead>
              <tr>
                <th>Serial</th>
                <th>Preview</th>
                <th>Type</th>
                <th>Link</th>
                <th>Status</th>
                <th class="text-end">Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($slider->items as $item)
                <tr>
                  <td>{{ $item->file_serial }}</td>
                  <td>
                    <div class="border rounded bg-light d-flex align-items-center justify-content-center"
                         style="width:70px;height:50px;overflow:hidden;">
                      @if ($item->media_url && $item->type === 'image')
                        <x-image-preview :src="asset($item->media_url)" style="width:100%;height:100%;object-fit:cover;" :caption="$item->name" />
                      @elseif ($item->media_url && $item->type === 'video')
                        <video src="{{ $item->media_url }}" style="width:100%;height:100%;object-fit:cover;" muted></video>
                      @else
                        <i class="bx bx-image-alt text-muted"></i>
                      @endif
                    </div>
                  </td>
                  <td><span class="badge bg-label-primary">{{ ucfirst($item->type) }}</span></td>
                  <td>
                    @if ($item->file_link)
                      <a href="{{ $item->file_link }}" target="_blank" rel="noopener">{{ Str::limit($item->file_link, 40) }}</a>
                    @else — @endif
                  </td>
                  <td>
                    <span class="badge bg-label-{{ $item->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst($item->status) }}</span>
                  </td>
                  <td class="text-end">
                    <a href="{{ route('admin.home-slider-items.edit', [$slider, $item]) }}" class="btn btn-sm btn-outline-primary">
                      <i class="bx bx-edit"></i>
                    </a>
                    <form action="{{ route('admin.home-slider-items.destroy', [$slider, $item]) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Delete this item?')">
                      @csrf
                      @method('DELETE')
                      <button class="btn btn-sm btn-outline-danger"><i class="bx bx-trash"></i></button>
                    </form>
                  </td>
                </tr>
              @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No items yet.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
@endsection