@extends('admin.layouts.app')

@section('title', 'Marquees')

@section('content')
  <div class="row">
    <h4 class="fw-bold py-3 mb-4">
      <span class="text-muted fw-light">Website /</span> Marquees
    </h4>

    <div class="col-md-12">
      @if (session('success'))
        <div class="alert alert-success alert-dismissible" role="alert">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">All Marquees</h5>
          <a href="{{ route('admin.marquees.create') }}" class="btn btn-sm btn-primary">
            <i class="bx bx-plus me-1"></i> New Marquee
          </a>
        </div>

        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead>
              <tr>
                <th>#</th>
                <th>Name</th>
                <th>Text Color</th>
                <th>Speed</th>
                <th>Items</th>
                <th class="text-end">Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($marquees as $marquee)
                <tr>
                  <td>{{ $marquees->firstItem() + $loop->index }}</td>
                  <td class="fw-semibold">{{ $marquee->name }}</td>
                  <td>
                    <span class="d-inline-block rounded border align-middle me-1"
                          style="width:18px;height:18px;background: {{ $marquee->text_color }}"></span>
                    {{ $marquee->text_color }}
                  </td>
                  <td>{{ $marquee->speed }}</td>
                  <td><span class="badge bg-label-info">{{ $marquee->items_count }}</span></td>
                  <td class="text-end">
                    <a href="{{ route('admin.marquees.show', $marquee) }}" class="btn btn-sm btn-outline-info">
                      <i class="bx bx-show"></i>
                    </a>
                    <a href="{{ route('admin.marquees.edit', $marquee) }}" class="btn btn-sm btn-outline-primary">
                      <i class="bx bx-edit"></i>
                    </a>
                    <form action="{{ route('admin.marquees.destroy', $marquee) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Delete this marquee and all its items?')">
                      @csrf
                      @method('DELETE')
                      <button class="btn btn-sm btn-outline-danger"><i class="bx bx-trash"></i></button>
                    </form>
                  </td>
                </tr>
              @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No marquees found.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>

        @if ($marquees->hasPages())
          <div class="card-footer">{{ $marquees->links() }}</div>
        @endif
      </div>
    </div>
  </div>
@endsection