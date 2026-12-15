@extends('admin.layouts.app')

@section('title', 'File Manager')

@section('content')

  <!-- Content -->
  <div class="row">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Media /</span> File Manager</h4>

    @if (session('success'))
      <div class="alert alert-success alert-dismissible" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    @if (session('error'))
      <div class="alert alert-danger alert-dismissible" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    <!-- Responsive Table -->
    <div class="card">
      <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h5 class="mb-0">All Files</h5>
        <a href="{{ route('admin.file-managers.create') }}" class="btn btn-primary">
          <i class="bx bx-upload me-1"></i> Upload File
        </a>
      </div>

      <!-- Filters -->
      <div class="card-body pt-0">
        <form method="GET" action="{{ route('admin.file-managers.index') }}" class="row g-2">
          <div class="col-md-5">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control"
              placeholder="Search by file name or alt text..." />
          </div>
          <div class="col-md-2">
            <select name="type" class="form-select">
              <option value="">All types</option>
              <option value="image" @selected(request('type') === 'image')>Image</option>
              <option value="video" @selected(request('type') === 'video')>Video</option>
              <option value="document" @selected(request('type') === 'document')>Document</option>
            </select>
          </div>
          <div class="col-md-2">
            <select name="storage_type" class="form-select">
              <option value="">All storage</option>
              <option value="local" @selected(request('storage_type') === 'local')>Local</option>
              <option value="server" @selected(request('storage_type') === 'server')>Server</option>
            </select>
          </div>
          <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-outline-primary">Filter</button>
            @if (request()->filled('search') || request()->filled('type') || request()->filled('storage_type'))
              <a href="{{ route('admin.file-managers.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
          </div>
        </form>
      </div>

      <div class="table-responsive text-nowrap">
        <table class="table">
          <thead>
            <tr class="text-nowrap">
              <th>#</th>
              <th>Preview</th>
              <th>Name</th>
              <th>Type</th>
              <th>Extension</th>
              <th>Size</th>
              <th>Storage</th>
              <th>Uploaded by</th>
              <th>Created</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($files as $file)
              <tr>
                <th scope="row">{{ $files->firstItem() + $loop->index }}</th>
                <td>
                  @if ($file->type === 'image')
                    <x-image-preview
                      :src="$file->url"
                      :caption="$file->alt_text ?: $file->file_original_name"
                      group="file-manager"
                      :size="44"
                      class="rounded"
                      style="width:44px;height:44px;object-fit:cover;cursor:zoom-in;" />
                  @else
                    <div class="avatar">
                      <span class="avatar-initial rounded {{ $file->type === 'video' ? 'bg-label-warning' : 'bg-label-info' }}">
                        <i class="bx {{ $file->type === 'video' ? 'bx-video' : 'bx-file' }}"></i>
                      </span>
                    </div>
                  @endif
                </td>
                <td><strong>{{ \Illuminate\Support\Str::limit($file->file_original_name, 40) }}</strong></td>
                <td>
                  @php($typeColors = ['image' => 'primary', 'video' => 'warning', 'document' => 'info'])
                  <span class="badge bg-label-{{ $typeColors[$file->type] ?? 'secondary' }}">{{ ucfirst($file->type) }}</span>
                </td>
                <td>{{ strtoupper($file->file_extension) }}</td>
                <td>{{ $file->formatted_size }}</td>
                <td>
                  <span class="badge bg-label-{{ $file->storage_type === 'local' ? 'success' : 'secondary' }}">
                    {{ ucfirst($file->storage_type) }}
                  </span>
                </td>
                <td>{{ $file->creator?->name ?? '—' }}</td>
                <td>{{ $file->created_at?->format('M d, Y') }}</td>
                <td class="text-end">
                  <a href="{{ route('admin.file-managers.show', $file) }}" class="btn btn-sm btn-icon btn-outline-secondary"
                    title="View"><i class="bx bx-show"></i></a>
                  <a href="{{ route('admin.file-managers.edit', $file) }}" class="btn btn-sm btn-icon btn-outline-primary"
                    title="Edit"><i class="bx bx-edit-alt"></i></a>
                  <form action="{{ route('admin.file-managers.destroy', $file) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Delete the file &quot;{{ e($file->file_original_name) }}&quot;? This cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-icon btn-outline-danger" title="Delete">
                      <i class="bx bx-trash"></i>
                    </button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="10" class="text-center text-muted py-4">No files found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($files->hasPages())
        <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
          <small class="text-muted">
            Showing {{ $files->firstItem() }}–{{ $files->lastItem() }} of {{ $files->total() }}
          </small>
          {{ $files->links() }}
        </div>
      @endif
    </div>
    <!--/ Responsive Table -->
  </div>
  <!-- / Content -->

@endsection