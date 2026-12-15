@extends('admin.layouts.app')

@section('title', 'Edit Marquee')

@section('content')
  <div class="row">
    <h4 class="fw-bold py-3 mb-4">
      <span class="text-muted fw-light">Website / Marquees /</span> Edit
    </h4>

    <div class="col-md-12">
      <form action="{{ route('admin.marquees.update', $marquee) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.marquees._form', ['marquee' => $marquee])
      </form>
    </div>
  </div>
@endsection