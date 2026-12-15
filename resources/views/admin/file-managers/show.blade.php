@extends('admin.layouts.app')

@section('title', $file->file_original_name)

@section('content')

  <!-- Content -->
  <div class="row">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">File Manager /</span> Details</h4>

    <div class="col-xl-8 col-lg-10">
      <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
          <h5 class="mb-0">{{ $file->file_original_name }}</h5>
          @php($typeColors = ['image' => 'primary', 'video' => 'warning', 'document' => 'info'])
          <span class="badge bg-label-{{ $typeColors[$file->type] ?? 'secondary' }}">{{ ucfirst($file->type) }}</span>
        </div>

        <div class="card-body">
          <!-- Preview -->
          <div class="text-center bg-lighter rounded p-3 mb-4">
            @if ($file->type === 'image')
              <img src="{{ $file->url }}" alt="{{ $file->alt_text }}" class="img-fluid rounded"
                style="max-height:400px;" />
            @elseif ($file->type === 'video')
              <video controls class="w-100 rounded" style="max-height:400px;">
                <source src="{{ $file->url }}" />
                Your browser does not support the video tag.
              </video>
            @else
              <i class="bx bx-file text-info" style="font-size:4rem;"></i>
              <div class="mt-2">
                <a href="{{ $file->url }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-info">
                  <i class="bx bx-link-external me-1"></i> Open document
                </a>
              </div>
            @endif
          </div>

          <dl class="row mb-0">
            <dt class="col-sm-3">ID</dt>
            <dd class="col-sm-9">{{ $file->id }}</dd>

            <dt class="col-sm-3">File name</dt>
            <dd class="col-sm-9">{{ $file->file_original_name }}</dd>

            <dt class="col-sm-3">Alt text</dt>
            <dd class="col-sm-9">{{ $file->alt_text ?: '—' }}</dd>

            <dt class="col-sm-3">Path</dt>
            <dd class="col-sm-9"><code>{{ $file->media_path }}</code></dd>

            <dt class="col-sm-3">URL</dt>
            <dd class="col-sm-9"><a href="{{ $file->url }}" target="_blank" rel="noopener">{{ $file->url }}</a></dd>

            <dt class="col-sm-3">Type</dt>
            <dd class="col-sm-9">{{ ucfirst($file->type) }}</dd>

            <dt class="col-sm-3">Extension</dt>
            <dd class="col-sm-9">{{ strtoupper($file->file_extension) }}</dd>

            <dt class="col-sm-3">Size</dt>
            <dd class="col-sm-9">{{ $file->formatted_size }} <span class="text-muted">({{ number_format($file->file_size) }} bytes)</span></dd>

            <dt class="col-sm-3">Storage</dt>
            <dd class="col-sm-9">{{ ucfirst($file->storage_type) }}</dd>

            <dt class="col-sm-3">Created by</dt>
            <dd class="col-sm-9">{{ $file->creator?->name ?? '—' }}</dd>

            <dt class="col-sm-3">Last updated by</dt>
            <dd class="col-sm-9">{{ $file->updater?->name ?? '—' }}</dd>

            <dt class="col-sm-3">Created</dt>
            <dd class="col-sm-9">{{ $file->created_at?->format('M d, Y h:i A') }}</dd>

            <dt class="col-sm-3">Last updated</dt>
            <dd class="col-sm-9">{{ $file->updated_at?->format('M d, Y h:i A') }}</dd>
          </dl>
        </div>

        <div class="card-footer d-flex flex-wrap gap-2">
          <a href="{{ route('admin.file-managers.edit', $file) }}" class="btn btn-primary">
            <i class="bx bx-edit-alt me-1"></i> Edit
          </a>
          <a href="{{ route('admin.file-managers.index') }}" class="btn btn-outline-secondary">Back to list</a>
          <form action="{{ route('admin.file-managers.destroy', $file) }}" method="POST" class="ms-auto"
            onsubmit="return confirm('Delete the file &quot;{{ e($file->file_original_name) }}&quot;? This cannot be undone.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger">
              <i class="bx bx-trash me-1"></i> Delete
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
  <!-- / Content -->

@endsection