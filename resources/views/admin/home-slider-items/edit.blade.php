@extends('admin.layouts.app')

@section('title', 'Edit Slider Item')

@section('content')
  <div class="row">
    <h4 class="fw-bold py-3 mb-4">
      <span class="text-muted fw-light">Website / Home Sliders / {{ $slider->name }} /</span> Edit Item
    </h4>

    <div class="col-md-12">
      <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Edit Item</h5>
          <a href="{{ route('admin.home-sliders.show', $slider) }}" class="btn btn-sm btn-outline-secondary">
            <i class="bx bx-arrow-back me-1"></i> Back to slider
          </a>
        </div>

        <div class="card-body">
          <form action="{{ route('admin.home-slider-items.update', [$slider, $item]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('admin.home-slider-items._form')

            <div class="mt-4">
              <button type="submit" class="btn btn-primary">
                <i class="bx bx-save me-1"></i> Update Item
              </button>
              <a href="{{ route('admin.home-sliders.show', $slider) }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection