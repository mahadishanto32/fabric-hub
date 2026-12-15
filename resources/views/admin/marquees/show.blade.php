@extends('admin.layouts.app')

@section('title', 'Marquee Details')

@section('content')
  <div class="row">
    <h4 class="fw-bold py-3 mb-4">
      <span class="text-muted fw-light">Website / Marquees /</span> {{ $marquee->name }}
    </h4>

    <div class="col-md-12">
      <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Details</h5>
          <div>
            <a href="{{ route('admin.marquees.edit', $marquee) }}" class="btn btn-sm btn-primary">
              <i class="bx bx-edit me-1"></i> Edit
            </a>
            <a href="{{ route('admin.marquees.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
          </div>
        </div>
        <div class="card-body">
          <dl class="row mb-0">
            <dt class="col-sm-3">Name</dt>
            <dd class="col-sm-9">{{ $marquee->name }}</dd>

            <dt class="col-sm-3">Text Color</dt>
            <dd class="col-sm-9">
              <span class="d-inline-block rounded border align-middle me-1"
                    style="width:18px;height:18px;background: {{ $marquee->text_color }}"></span>
              {{ $marquee->text_color }}
            </dd>

            <dt class="col-sm-3">Speed</dt>
            <dd class="col-sm-9">{{ $marquee->speed }}</dd>
          </dl>
        </div>
      </div>

      <div class="card mb-4">
        <div class="card-header"><h5 class="mb-0">Preview</h5></div>
        <div class="card-body">
          <marquee scrollamount="{{ $marquee->speed }}" style="color: {{ $marquee->text_color }}">
            @foreach ($marquee->items as $item)
              @if ($item->link)
                <a href="{{ $item->link }}" target="_blank" style="color: inherit">{{ $item->text }}</a>
              @else
                {{ $item->text }}
              @endif
              @if (! $loop->last) &nbsp;&bull;&nbsp; @endif
            @endforeach
          </marquee>
        </div>
      </div>

      <div class="card mb-4">
        <div class="card-header"><h5 class="mb-0">Items ({{ $marquee->items->count() }})</h5></div>
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead>
              <tr><th>#</th><th>Text</th><th>Link</th></tr>
            </thead>
            <tbody>
              @forelse ($marquee->items as $item)
                <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $item->text }}</td>
                  <td>
                    @if ($item->link)
                      <a href="{{ $item->link }}" target="_blank">{{ $item->link }}</a>
                    @else
                      <span class="text-muted">-</span>
                    @endif
                  </td>
                </tr>
              @empty
                <tr><td colspan="3" class="text-center text-muted py-4">No items.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
@endsection