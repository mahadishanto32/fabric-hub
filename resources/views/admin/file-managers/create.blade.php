@extends('admin.layouts.app')

@section('title', 'Upload File')

@section('content')

  <!-- Content -->
  <div class="row">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">File Manager /</span> Upload</h4>

    <div class="col-xl-8 col-lg-10">
      <div class="card">
        <h5 class="card-header">New File</h5>
        <div class="card-body">
          <form action="{{ route('admin.file-managers.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
              <label for="file" class="form-label">File <span class="text-danger">*</span></label>
              <input type="file" id="file" name="file" class="form-control @error('file') is-invalid @enderror"
                accept=".{{ implode(',.', $allowedExtensions) }}" required />
              @error('file')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
              <div class="form-text">
                Allowed: {{ strtoupper(implode(', ', $allowedExtensions)) }}. Max size {{ $maxMb }} MB.
                The type (image / video / document), size and extension are detected automatically.
              </div>
            </div>

            <div class="mb-3">
              <label for="alt_text" class="form-label">Alt text</label>
              <input type="text" id="alt_text" name="alt_text" value="{{ old('alt_text') }}"
                class="form-control @error('alt_text') is-invalid @enderror" maxlength="255"
                placeholder="Short description of the file (useful for images)" />
              @error('alt_text')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-4">
              <label for="storage_type" class="form-label">Storage type <span class="text-danger">*</span></label>
              <select id="storage_type" name="storage_type" class="form-select @error('storage_type') is-invalid @enderror"
                required>
                <option value="local" @selected(old('storage_type', 'local') === 'local')>Local</option>
                <option value="server" @selected(old('storage_type') === 'server')>Server</option>
              </select>
              @error('storage_type')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <button type="submit" class="btn btn-primary me-2">Upload</button>
            <a href="{{ route('admin.file-managers.index') }}" class="btn btn-outline-secondary">Cancel</a>
          </form>
        </div>
      </div>
    </div>
  </div>
  <!-- / Content -->

@endsection