@extends('admin.layouts.app')

@section('title', 'Edit Option')

@section('content')

  <!-- Content -->
  <div class="row">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Catalog / Attribute Options /</span> Edit Option</h4>

    @if (session('error'))
      <div class="alert alert-danger alert-dismissible" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    <div class="col-xl-8 col-lg-10">
      <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
          <h5 class="mb-0">Edit: {{ $option->value }} <span class="badge bg-label-info ms-2">{{ $option->variants_count }} variants</span></h5>
          <a href="{{ route('admin.attribute-options.index', ['attribute_id' => $option->attribute_id]) }}" class="btn btn-outline-secondary btn-sm">
            <i class="bx bx-arrow-back me-1"></i> Back
          </a>
        </div>

        <div class="card-body">
          <form method="POST" action="{{ route('admin.attribute-options.update', $option) }}" novalidate>
            @csrf
            @method('PUT')

            <div class="mb-3">
              <label class="form-label" for="attribute_id">Attribute <span class="text-danger">*</span></label>
              <select id="attribute_id" name="attribute_id" class="form-select @error('attribute_id') is-invalid @enderror" required>
                <option value="">Select attribute...</option>
                @foreach ($attributes as $attr)
                  <option value="{{ $attr->id }}" @selected((string) old('attribute_id', $option->attribute_id) === (string) $attr->id)>{{ $attr->name }}</option>
                @endforeach
              </select>
              @error('attribute_id')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label class="form-label" for="value">Value <span class="text-danger">*</span></label>
              <input type="text" id="value" name="value" value="{{ old('value', $option->value) }}"
                class="form-control @error('value') is-invalid @enderror" placeholder="e.g. Red, XL, Cotton" required />
              @error('value')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label" for="hex">Color (hex)</label>
                <div class="input-group">
                  <input type="color" id="hex_picker" class="form-control form-control-color" style="max-width:3.5rem"
                    value="{{ preg_match('/^#[0-9a-fA-F]{6}$/', (string) old('hex', $hex)) ? old('hex', $hex) : '#000000' }}" title="Pick a color" />
                  <input type="text" id="hex" name="hex" value="{{ old('hex', $hex) }}" maxlength="7"
                    class="form-control @error('hex') is-invalid @enderror" placeholder="#FF5733" />
                  @error('hex')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
                <div class="form-text">Optional. Stored as <code>meta.hex</code> (used for color swatches).</div>
              </div>

              <div class="col-md-6 mb-3">
                <label class="form-label" for="sort_order">Sort Order</label>
                <input type="number" min="0" id="sort_order" name="sort_order" value="{{ old('sort_order', $option->sort_order) }}"
                  class="form-control @error('sort_order') is-invalid @enderror" />
                @error('sort_order')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="mb-4">
              <label class="form-label" for="meta_json">Extra Meta (JSON)</label>
              <textarea id="meta_json" name="meta_json" rows="4"
                class="form-control font-monospace @error('meta_json') is-invalid @enderror"
                placeholder='{"label": "Navy Blue"}'>{{ old('meta_json', $extraMeta) }}</textarea>
              @error('meta_json')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
              <div class="form-text">Optional. Must be a JSON object. Leave blank for none.</div>
            </div>

            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-primary">Update Option</button>
              <a href="{{ route('admin.attribute-options.index', ['attribute_id' => $option->attribute_id]) }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
  <!-- / Content -->

  <script>
    (function () {
      var picker = document.getElementById('hex_picker');
      var text = document.getElementById('hex');
      if (!picker || !text) return;
      picker.addEventListener('input', function () { text.value = picker.value.toUpperCase(); });
      text.addEventListener('input', function () {
        if (/^#[0-9a-fA-F]{6}$/.test(text.value)) picker.value = text.value;
      });
    })();
  </script>

@endsection