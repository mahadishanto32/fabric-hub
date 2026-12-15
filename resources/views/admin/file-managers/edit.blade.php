@extends('admin.layouts.app')

@section('title', 'Edit File')

@section('content')

  <!-- Content -->
  <div class="row">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">File Manager /</span> Edit</h4>

    <div class="col-xl-8 col-lg-10">
      <div class="card">
        <h5 class="card-header">Edit: {{ $file->file_original_name }}</h5>
        <div class="card-body">
          <form action="{{ route('admin.file-managers.update', $file) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Current file -->
            <div class="d-flex align-items-center gap-3 mb-4">
              @if ($file->type === 'image')
                <img src="{{ $file->url }}" alt="{{ $file->alt_text }}" class="rounded"
                  style="width:80px;height:80px;object-fit:cover;" />
              @else
                <div class="avatar avatar-xl">
                  <span class="avatar-initial rounded {{ $file->type === 'video' ? 'bg-label-warning' : 'bg-label-info' }}">
                    <i class="bx {{ $file->type === 'video' ? 'bx-video' : 'bx-file' }} fs-2"></i>
                  </span>
                </div>
              @endif
              <div>
                <div class="fw-semibold">{{ $file->file_original_name }}</div>
                <small class="text-muted">
                  {{ ucfirst($file->type) }} · {{ strtoupper($file->file_extension) }} · {{ $file->formatted_size }}
                </small><br />
                <a href="{{ $file->url }}" target="_blank" rel="noopener" class="small">Open current file</a>
              </div>
            </div>

            <div class="mb-3">
              <label for="file_original_name" class="form-label">File name <span class="text-danger">*</span></label>
              <input type="text" id="file_original_name" name="file_original_name"
                value="{{ old('file_original_name', $file->file_original_name) }}"
                class="form-control @error('file_original_name') is-invalid @enderror" maxlength="255" required />
              @error('file_original_name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="file" class="form-label">Replace file</label>
              <input type="file" id="file" name="file" class="form-control @error('file') is-invalid @enderror"
                accept=".{{ implode(',.', $allowedExtensions) }}" />
              @error('file')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
              <div class="form-text">
                Leave empty to keep the current file. Allowed: {{ strtoupper(implode(', ', $allowedExtensions)) }}.
                Max size {{ $maxMb }} MB. The old file is deleted when replaced.
              </div>
            </div>

            <div class="mb-3">
              <label for="alt_text" class="form-label">Alt text</label>
              <input type="text" id="alt_text" name="alt_text" value="{{ old('alt_text', $file->alt_text) }}"
                class="form-control @error('alt_text') is-invalid @enderror" maxlength="255" />
              @error('alt_text')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-4">
              <label for="storage_type" class="form-label">Storage type <span class="text-danger">*</span></label>
              <select id="storage_type" name="storage_type" class="form-select @error('storage_type') is-invalid @enderror"
                required>
                <option value="local" @selected(old('storage_type', $file->storage_type) === 'local')>Local</option>
                <option value="server" @selected(old('storage_type', $file->storage_type) === 'server')>Server</option>
              </select>
              @error('storage_type')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <button type="submit" class="btn btn-primary me-2">Save Changes</button>
            <a href="{{ route('admin.file-managers.index') }}" class="btn btn-outline-secondary">Cancel</a>
          </form>
        </div>
      </div>
    </div>
  </div>
  <!-- / Content -->

@endsection