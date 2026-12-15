@php
  $current    = $item ?? null;
  $type       = old('type', $current->type ?? 'image');
  $pickedId   = old('media_file', $current?->media_file);
  $mediaFile  = $pickedId ? \App\Models\FileManager::find($pickedId) : null;
  $previewUrl = $mediaFile ? ($mediaFile->url ?? asset($mediaFile->media_path)) : null;
  $mode       = old('media_mode', 'upload');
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
    <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
    <select id="type" name="type" class="form-select @error('type') is-invalid @enderror" required>
      <option value="image" @selected($type === 'image')>Image</option>
      <option value="video" @selected($type === 'video')>Video</option>
    </select>
    @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-6">
    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
      <option value="active" @selected(old('status', $current->status ?? 'active') === 'active')>Active</option>
      <option value="inactive" @selected(old('status', $current->status ?? 'active') === 'inactive')>Inactive</option>
    </select>
    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  {{-- MEDIA — Upload OR File Manager --}}
  <div class="col-md-6">
    <label class="form-label d-block">Media File</label>

    <div class="btn-group mb-3" role="group" aria-label="Media source">
      <input type="radio" class="btn-check" name="media_mode" id="mode-upload" value="upload" @checked($mode === 'upload')>
      <label class="btn btn-sm btn-outline-primary" for="mode-upload">
        <i class="bx bx-upload me-1"></i> Upload
      </label>

      <input type="radio" class="btn-check" name="media_mode" id="mode-picker" value="picker" @checked($mode === 'picker')>
      <label class="btn btn-sm btn-outline-primary" for="mode-picker">
        <i class="bx bx-folder-open me-1"></i> Choose from File Manager
      </label>
    </div>

    <div class="d-flex align-items-start gap-3">
      <div class="border rounded d-flex align-items-center justify-content-center bg-light flex-shrink-0"
           style="width:120px;height:80px;overflow:hidden;">
        <img id="media-preview" alt="preview" class="d-none" style="width:100%;height:100%;object-fit:cover;">
        <video id="media-video-preview" class="d-none" muted controls style="width:100%;height:100%;object-fit:cover;"></video>
        <i id="media-placeholder" class="bx bx-image-alt text-muted" style="font-size:2rem;"></i>
      </div>

      <div class="flex-grow-1">
        {{-- Option 1: upload --}}
        <div id="pane-upload" class="{{ $mode === 'upload' ? '' : 'd-none' }}">
          <input type="file" id="media_upload" name="media_upload"
                 accept="{{ $type === 'video' ? 'video/*' : 'image/*' }}"
                 class="form-control @error('media_upload') is-invalid @enderror">
          @error('media_upload') <div class="invalid-feedback">{{ $message }}</div> @enderror
          <div class="form-text" id="upload-help">
            {{ $type === 'video' ? 'mp4, webm, ogg or mov. Max 50 MB.' : 'jpg, png, webp, gif or svg. Max 10 MB.' }}
            It will also be saved in the File Manager.
          </div>
        </div>

        {{-- Option 2: file manager --}}
        <div id="pane-picker" class="{{ $mode === 'picker' ? '' : 'd-none' }}">
          <input type="hidden" id="media_file" name="media_file" value="{{ $pickedId }}">
          <button type="button" class="btn btn-sm btn-outline-primary"
                  data-bs-toggle="modal" data-bs-target="#fileManagerModal">
            <i class="bx bx-folder-open me-1"></i> Browse File Manager
          </button>
          @error('media_file') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <input type="hidden" id="remove_media" name="remove_media" value="0">
        <button type="button" class="btn btn-sm btn-outline-danger mt-2" id="btn-clear-media">
          <i class="bx bx-x me-1"></i> Remove
        </button>
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <label for="file_link" class="form-label">File Link</label>
    <input type="text" id="file_link" name="file_link"
      class="form-control @error('file_link') is-invalid @enderror"
      value="{{ old('file_link', $current->file_link ?? '') }}"
      placeholder="https://... (optional click-through or external video URL)" />
    @error('file_link') <div class="invalid-feedback">{{ $message }}</div> @enderror

    <label for="file_serial" class="form-label mt-3">Serial</label>
    <input type="number" min="0" id="file_serial" name="file_serial"
      class="form-control @error('file_serial') is-invalid @enderror"
      value="{{ old('file_serial', $current->file_serial ?? 0) }}" />
    @error('file_serial') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>
</div>

{{-- File Manager Modal --}}
@include('admin.file-managers._modal', ['inputId' => 'media_file', 'previewId' => 'media-preview'])

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const $ = id => document.getElementById(id);
    const img = $('media-preview'), vid = $('media-video-preview'), ph = $('media-placeholder');
    const typeSel = $('type'), fileInput = $('media_upload');
    const pickedInput = $('media_file'), removeFlag = $('remove_media');
    const isVideoUrl = u => /\.(mp4|webm|ogg|mov)(\?|$)/i.test(u || '');

    function showPreview(src, forceVideo) {
      img.classList.add('d-none'); vid.classList.add('d-none'); ph.classList.add('d-none');
      if (!src) { img.removeAttribute('src'); vid.removeAttribute('src'); ph.classList.remove('d-none'); return; }
      if (forceVideo || isVideoUrl(src)) { vid.src = src; vid.classList.remove('d-none'); img.removeAttribute('src'); }
      else { img.src = src; img.classList.remove('d-none'); vid.removeAttribute('src'); }
    }

    // initial preview (edit / old input)
    showPreview(@json($previewUrl));

    // type switch → accepted file types + help text
    typeSel.addEventListener('change', function () {
      const v = this.value === 'video';
      fileInput.accept = v ? 'video/*' : 'image/*';
      $('upload-help').textContent = (v ? 'mp4, webm, ogg or mov. Max 50 MB.' : 'jpg, png, webp, gif or svg. Max 10 MB.')
        + ' It will also be saved in the File Manager.';
    });

    // switch upload / picker
    document.querySelectorAll('input[name="media_mode"]').forEach(r => r.addEventListener('change', function () {
      $('pane-upload').classList.toggle('d-none', this.value !== 'upload');
      $('pane-picker').classList.toggle('d-none', this.value !== 'picker');
    }));

    // Option 1: local preview
    fileInput.addEventListener('change', function () {
      const f = this.files[0];
      if (!f) return;
      pickedInput.value = '';
      removeFlag.value = '0';
      showPreview(URL.createObjectURL(f), f.type.startsWith('video/'));
    });

    // Option 2: sync preview after the modal closes
    $('fileManagerModal')?.addEventListener('hidden.bs.modal', function () {
      if (pickedInput.value) {
        fileInput.value = '';
        removeFlag.value = '0';
        const src = img.getAttribute('src');
        if (src) showPreview(src);
      }
    });

    // Remove
    $('btn-clear-media').addEventListener('click', function () {
      fileInput.value = '';
      pickedInput.value = '';
      removeFlag.value = '1';
      showPreview(null);
    });
  });
</script>
@endpush