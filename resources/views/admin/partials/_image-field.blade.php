{{-- resources/views/admin/partials/_image-field.blade.php --}}
@php
  $field      = $field      ?? 'image';
  $fieldFile  = $field.'_file';
  $fieldMode  = $field.'_mode';
  $fieldClear = 'remove_'.$field;

  $current    = $current ?? null;
  $pickedId   = old($field, $current?->{$field});
  $imageFile  = $pickedId ? \App\Models\FileManager::find($pickedId) : null;
  $previewUrl = $imageFile ? ($imageFile->url ?? asset($imageFile->media_path)) : null;
  $mode       = old($fieldMode, 'upload');
@endphp

<div class="col-md-6">
  <label class="form-label d-block">Image</label>

  <div class="btn-group mb-3" role="group">
    <input type="radio" class="btn-check" name="{{ $fieldMode }}" id="mode-upload-{{ $field }}" value="upload" @checked($mode === 'upload')>
    <label class="btn btn-sm btn-outline-primary" for="mode-upload-{{ $field }}">
      <i class="bx bx-upload me-1"></i> Upload Image
    </label>

    <input type="radio" class="btn-check" name="{{ $fieldMode }}" id="mode-picker-{{ $field }}" value="picker" @checked($mode === 'picker')>
    <label class="btn btn-sm btn-outline-primary" for="mode-picker-{{ $field }}">
      <i class="bx bx-folder-open me-1"></i> Choose from File Manager
    </label>
  </div>

  <div class="d-flex align-items-start gap-3">
    <div class="border rounded d-flex align-items-center justify-content-center bg-light flex-shrink-0"
         style="width:80px;height:80px;overflow:hidden;">
      <img id="{{ $field }}-preview" src="{{ $previewUrl }}" alt="preview"
           class="{{ $previewUrl ? '' : 'd-none' }}"
           style="width:100%;height:100%;object-fit:cover;">
      <i id="{{ $field }}-placeholder" class="bx bx-image-alt text-muted {{ $previewUrl ? 'd-none' : '' }}"
         style="font-size:2rem;"></i>
    </div>

    <div class="flex-grow-1">
      <div id="pane-upload-{{ $field }}" class="{{ $mode === 'upload' ? '' : 'd-none' }}">
        <input type="file" id="{{ $fieldFile }}" name="{{ $fieldFile }}" accept="image/*"
               class="form-control @error($fieldFile) is-invalid @enderror">
        @error($fieldFile)<div class="invalid-feedback">{{ $message }}</div>@enderror
        <div class="form-text">jpg, png, webp, gif or svg. Max 2 MB. Also saved in the File Manager.</div>
      </div>

      <div id="pane-picker-{{ $field }}" class="{{ $mode === 'picker' ? '' : 'd-none' }}">
        <input type="hidden" id="{{ $field }}" name="{{ $field }}" value="{{ $pickedId }}">
        <button type="button" class="btn btn-sm btn-outline-primary"
                data-bs-toggle="modal" data-bs-target="#fileManagerModal-{{ $field }}">
          <i class="bx bx-folder-open me-1"></i> Browse File Manager
        </button>
        @error($field)<div class="text-danger small mt-1">{{ $message }}</div>@enderror
      </div>

      <input type="hidden" id="remove-{{ $field }}" name="{{ $fieldClear }}" value="0">
      <button type="button" class="btn btn-sm btn-outline-danger mt-2" id="btn-clear-{{ $field }}">
        <i class="bx bx-x me-1"></i> Remove
      </button>
    </div>
  </div>
</div>

@include('admin.file-managers._modal', [
  'inputId'       => $field,
  'previewId'     => $field.'-preview',
  'placeholderId' => $field.'-placeholder',
  'fmValueMode'   => 'id',
  'fmModalId'     => 'fileManagerModal-'.$field,
])

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const field = @json($field);
    const $id = id => document.getElementById(id);

    const preview    = $id(field + '-preview');
    const ph         = $id(field + '-placeholder');
    const fileInput  = $id(field + '_file');
    const pickedInput= $id(field);
    const removeFlag = $id('remove-' + field);
    const clearBtn   = $id('btn-clear-' + field);
    const modal      = $id('fileManagerModal-' + field);

    // Guard: if the partial's core elements aren't on the page, bail out quietly.
    if (!preview || !ph || !fileInput || !pickedInput || !removeFlag) {
      return;
    }

    function showPreview(src) {
      if (!preview || !ph) return;
      if (src) {
        preview.src = src;
        preview.classList.remove('d-none');
        ph.classList.add('d-none');
      } else {
        preview.removeAttribute('src');
        preview.classList.add('d-none');
        ph.classList.remove('d-none');
      }
    }

    // Mode toggle (upload vs. picker)
    document.querySelectorAll('input[name="' + field + '_mode"]').forEach(function (r) {
      r.addEventListener('change', function () {
        const uploadPane = $id('pane-upload-' + field);
        const pickerPane = $id('pane-picker-' + field);
        if (uploadPane) uploadPane.classList.toggle('d-none', this.value !== 'upload');
        if (pickerPane) pickerPane.classList.toggle('d-none', this.value !== 'picker');
      });
    });

    // New file selected
    fileInput.addEventListener('change', function () {
      if (!this.files || !this.files[0]) return;
      pickedInput.value = '';
      removeFlag.value = '0';
      const reader = new FileReader();
      reader.onload = e => showPreview(e.target.result);
      reader.readAsDataURL(this.files[0]);
    });

    // File manager modal closed
    if (modal) {
      modal.addEventListener('hidden.bs.modal', function () {
        if (pickedInput.value) {
          fileInput.value = '';
          removeFlag.value = '0';
          const currentSrc = preview.getAttribute('src');
          if (currentSrc) showPreview(currentSrc);
        }
      });
    }

    // Remove button
    if (clearBtn) {
      clearBtn.addEventListener('click', function () {
        fileInput.value = '';
        pickedInput.value = '';
        removeFlag.value = '1';
        showPreview(null);
      });
    }
  });
</script>
@endpush