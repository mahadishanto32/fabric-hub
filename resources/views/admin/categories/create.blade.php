@extends('admin.layouts.app')

@section('title', 'Create Category')

@section('content')

  <!-- Content -->
  <div class="row">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Categories /</span> Create</h4>

    <div class="col-xl-8 col-lg-10">
      <div class="card">
        <h5 class="card-header">New Category</h5>
        <div class="card-body">
          <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
              <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
              <input type="text" id="name" name="name" value="{{ old('name') }}"
                class="form-control @error('name') is-invalid @enderror" placeholder="Category name" maxlength="255"
                required autofocus />
              @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="slug" class="form-label">Slug</label>
              <input type="text" id="slug" name="slug" value="{{ old('slug') }}"
                class="form-control @error('slug') is-invalid @enderror"
                placeholder="auto-generated from name" maxlength="255" />
              <div class="form-text">URL-friendly identifier. Leave blank to auto-generate from the name.</div>
              @error('slug')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="description" class="form-label">Description</label>
              <textarea id="description" name="description" rows="4"
                class="form-control @error('description') is-invalid @enderror"
                placeholder="Optional description">{{ old('description') }}</textarea>
              @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            @php
              $current    = $category ?? null;
              $pickedId   = old('image', $current?->image);
              $imageFile  = $pickedId ? \App\Models\FileManager::find($pickedId) : null;
              $previewUrl = $imageFile?->url ?? ($imageFile ? asset($imageFile->media_path) : null);
              $mode       = old('image_mode', 'upload');
            @endphp

            <div class="mb-3">
              <label class="form-label d-block">Image</label>

              <div class="btn-group mb-3" role="group">
                <input type="radio" class="btn-check" name="image_mode" id="mode-upload" value="upload" @checked($mode === 'upload')>
                <label class="btn btn-sm btn-outline-primary" for="mode-upload">
                  <i class="bx bx-upload me-1"></i> Upload Image
                </label>
                <input type="radio" class="btn-check" name="image_mode" id="mode-picker" value="picker" @checked($mode === 'picker')>
                <label class="btn btn-sm btn-outline-primary" for="mode-picker">
                  <i class="bx bx-folder-open me-1"></i> File Manager
                </label>
              </div>

              <div class="d-flex align-items-start gap-3">
                <div class="border rounded d-flex align-items-center justify-content-center bg-light flex-shrink-0"
                    style="width:80px;height:80px;overflow:hidden;">
                  <img id="image-preview" src="{{ $previewUrl }}"
                      class="{{ $previewUrl ? '' : 'd-none' }}"
                      style="width:100%;height:100%;object-fit:cover;">
                  <i id="image-placeholder" class="bx bx-image-alt text-muted {{ $previewUrl ? 'd-none' : '' }}"
                    style="font-size:2rem;"></i>
                </div>

                <div class="flex-grow-1">
                  {{-- Upload --}}
                  <div id="pane-upload" class="{{ $mode === 'upload' ? '' : 'd-none' }}">
                    <input type="file" id="image_file" name="image_file" accept="image/*"
                          class="form-control @error('image_file') is-invalid @enderror">
                    @error('image_file')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">jpg, png, webp, gif. Max 2 MB. Also saved in File Manager.</div>
                  </div>

                  {{-- File manager --}}
                  <div id="pane-picker" class="{{ $mode === 'picker' ? '' : 'd-none' }}">
                    <input type="hidden" id="image" name="image" value="{{ $pickedId }}">
                    <button type="button" class="btn btn-sm btn-outline-primary"
                            data-bs-toggle="modal" data-bs-target="#fileManagerModal">
                      <i class="bx bx-folder-open me-1"></i> Browse File Manager
                    </button>
                    @error('image')
                      <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                  </div>

                  <input type="hidden" id="remove_image" name="remove_image" value="0">
                  <button type="button" class="btn btn-sm btn-outline-danger mt-2" id="btn-clear-image">
                    <i class="bx bx-x me-1"></i> Remove
                  </button>
                </div>
              </div>
            </div>

            <div class="mb-4">
              <div class="form-check form-switch">
                <input type="hidden" name="active" value="0" />
                <input class="form-check-input" type="checkbox" role="switch" id="active" name="active" value="1"
                  @checked(old('active', true)) />
                <label class="form-check-label" for="active">Active</label>
              </div>
              @error('active')
                <div class="text-danger small mt-1">{{ $message }}</div>
              @enderror
            </div>

            <button type="submit" class="btn btn-primary me-2">Create Category</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Cancel</a>
          </form>
          @include('admin.file-managers._modal', [ 'inputId'     => 'image', 'previewId'   => 'image-preview', 'fmValueMode' => 'id', ])
        </div>
      </div>
    </div>
  </div>
  <!-- / Content -->

@endsection

@push('scripts')
<script>
  (function () {
    const nameInput = document.getElementById('name');
    const slugInput = document.getElementById('slug');
    if (!nameInput || !slugInput) return;

    // Only auto-fill while the user hasn't manually edited the slug
    let slugTouched = slugInput.value.trim() !== '';

    const toSlug = (str) =>
      str
        .toString()
        .toLowerCase()
        .trim()
        .replace(/[^\w\s-]/g, '')   // remove non-word chars (except spaces/hyphens)
        .replace(/[\s_-]+/g, '-')   // collapse spaces/underscores/hyphens
        .replace(/^-+|-+$/g, '');   // trim leading/trailing hyphens

    nameInput.addEventListener('input', () => {
      if (!slugTouched) slugInput.value = toSlug(nameInput.value);
    });

    slugInput.addEventListener('input', () => {
      // If user clears the field, resume auto-fill
      slugTouched = slugInput.value.trim() !== '';
      if (slugTouched) slugInput.value = toSlug(slugInput.value);
    });
  })();
</script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const $ = id => document.getElementById(id);
    const preview = $('image-preview'), ph = $('image-placeholder');
    const fileInput = $('image_file'), pickedInput = $('image'), removeFlag = $('remove_image');

    function showPreview(src) {
      if (src) { preview.src = src; preview.classList.remove('d-none'); ph.classList.add('d-none'); }
      else     { preview.removeAttribute('src'); preview.classList.add('d-none'); ph.classList.remove('d-none'); }
    }

    document.querySelectorAll('input[name="image_mode"]').forEach(r => r.addEventListener('change', function () {
      $('pane-upload').classList.toggle('d-none', this.value !== 'upload');
      $('pane-picker').classList.toggle('d-none', this.value !== 'picker');
    }));

    fileInput?.addEventListener('change', function () {
      if (!this.files[0]) return;
      pickedInput.value = '';
      removeFlag.value = '0';
      const reader = new FileReader();
      reader.onload = e => showPreview(e.target.result);
      reader.readAsDataURL(this.files[0]);
    });

    const modal = $('fileManagerModal');
    modal?.addEventListener('hidden.bs.modal', function () {
      if (pickedInput.value) {
        fileInput.value = '';
        removeFlag.value = '0';
        if (preview.getAttribute('src')) showPreview(preview.getAttribute('src'));
      }
    });

    $('btn-clear-image').addEventListener('click', function () {
      fileInput.value = '';
      pickedInput.value = '';
      removeFlag.value = '1';
      showPreview(null);
    });
  });
</script>
@endpush