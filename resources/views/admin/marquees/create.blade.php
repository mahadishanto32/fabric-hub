@extends('admin.layouts.app')

@section('title', 'New Marquee')

@section('content')
  <div class="row">
    <h4 class="fw-bold py-3 mb-4">
      <span class="text-muted fw-light">Website / Marquees /</span> New
    </h4>

    <div class="col-md-12">
      <form action="{{ route('admin.marquees.store') }}" method="POST">
        @csrf
        @include('admin.marquees._form', ['marquee' => null])
      </form>
    </div>
  </div>
@endsection