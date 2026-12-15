@php
  $current = $material ?? null;
@endphp

@if ($errors->any())
  <div class="alert alert-danger alert-dismissible" role="alert">
    <strong>Please fix the following errors:</strong>
    <ul class="mb-0 mt-1">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<div class="row g-3">
  <div class="col-md-6">
    <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
    <input type="text" id="name" name="name"
      class="form-control @error('name') is-invalid @enderror"
      value="{{ old('name', $current->name ?? '') }}"
      placeholder="e.g. Cotton" required />
    @error('name')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="col-md-6">
    <label for="slug" class="form-label">Slug</label>
    <input type="text" id="slug" name="slug"
      class="form-control @error('slug') is-invalid @enderror"
      value="{{ old('slug', $current->slug ?? '') }}"
      placeholder="Leave blank to auto-generate from name" />
    @error('slug')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    <div class="form-text">Leave blank to auto-generate.</div>
  </div>

  <div class="col-md-6">
    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
    <select id="status" name="status"
      class="form-select @error('status') is-invalid @enderror" required>
      <option value="active"
        @selected(old('status', $current->status ?? 'active') === 'active')>Active</option>
      <option value="inactive"
        @selected(old('status', $current->status ?? 'active') === 'inactive')>Inactive</option>
    </select>
    @error('status')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  {{-- =================================================================== --}}
  {{-- OPTIONAL IMAGE BLOCK — uncomment after adding `image` to the table --}}
  {{-- =================================================================== --}}
  <div class="col-md-6">
    @php
      $imagePath  = old('image', $current->image ?? '');
      $previewUrl = $imagePath
        ? (filter_var($imagePath, FILTER_VALIDATE_URL) ? $imagePath : asset($imagePath))
        : null;
    @endphp

    <label class="form-label">Image</label>
    <input type="hidden" id="image" name="image"
      value="{{ $imagePath }}" data-bs-toggle="modal" data-bs-target="#fileManagerModal">

    <div class="d-flex align-items-center gap-3">
      <div class="border rounded d-flex align-items-center justify-content-center bg-light"
        style="width:80px;height:80px;overflow:hidden;">
        @if ($previewUrl)
          <img id="image-preview" src="{{ $previewUrl }}" alt="preview"
            style="width:100%;height:100%;object-fit:cover;">
        @else
          <img id="image-preview" src="" alt="" class="d-none"
            style="width:100%;height:100%;object-fit:cover;">
          <i id="image-placeholder" class="bx bx-image-alt text-muted" style="font-size:2rem;"></i>
        @endif
      </div>
      <div class="d-flex flex-column gap-2">
        <button type="button" class="btn btn-sm btn-outline-primary"
          data-bs-toggle="modal" data-bs-target="#fileManagerModal">
          <i class="bx bx-folder-open me-1"></i> Choose from File Manager
        </button>
        <button type="button" class="btn btn-sm btn-outline-danger" id="btn-clear-image">
          <i class="bx bx-x me-1"></i> Remove
        </button>
      </div>
    </div>
    @error('image')
      <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror
    <div class="form-text">Pick an image already uploaded under <code>public/uploads/file-manager</code>.</div>
  </div>

  @include('admin.file-managers._modal', ['inputId' => 'image', 'previewId' => 'image-preview'])
</div>

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    // Clear image (only active if the image block is uncommented)
    document.getElementById('btn-clear-image')?.addEventListener('click', function () {
      const hidden = document.getElementById('image');
      if (!hidden) return;
      hidden.value = '';
      const preview = document.getElementById('image-preview');
      const ph = document.getElementById('image-placeholder');
      if (preview) { preview.src = ''; preview.classList.add('d-none'); }
      if (ph) ph.classList.remove('d-none');
    });
  });
</script>
@endpush