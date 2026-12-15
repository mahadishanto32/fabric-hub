@extends('admin.layouts.app')

@section('title', 'Customer Details')

@section('content')

  <!-- Content -->
  <div class="row">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Customers /</span> Customer Details</h4>

    @if (session('success'))
      <div class="alert alert-success alert-dismissible" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    <div class="card">
      <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center">
          <div class="avatar me-3">
            <span class="avatar-initial rounded-circle bg-label-primary">
              {{ strtoupper(\Illuminate\Support\Str::substr($customer->name, 0, 1)) }}
            </span>
          </div>
          <div>
            <h5 class="mb-0">{{ $customer->name }}</h5>
            <small class="text-muted">{{ $customer->email }}</small>
          </div>
        </div>
        <div class="d-flex gap-2">
          <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-primary">
            <i class="bx bx-edit-alt me-1"></i> Edit
          </a>
          <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">
            <i class="bx bx-arrow-back me-1"></i> Back
          </a>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table mb-0">
          <tbody>
            <tr>
              <th style="width:220px;">ID</th>
              <td>{{ $customer->id }}</td>
            </tr>
            <tr>
              <th>Name</th>
              <td>{{ $customer->name }}</td>
            </tr>
            <tr>
              <th>Email</th>
              <td>{{ $customer->email }}</td>
            </tr>
            <tr>
              <th>Phone</th>
              <td>{{ $customer->phone ?: '—' }}</td>
            </tr>
            <tr>
              <th>Status</th>
              <td>
                <span class="badge bg-label-{{ $customer->status === 'active' ? 'success' : 'danger' }}">
                  {{ ucfirst($customer->status) }}
                </span>
              </td>
            </tr>
            <tr>
              <th>Email verified</th>
              <td>
                @if ($customer->email_verified_at)
                  <span class="badge bg-label-success">Verified</span>
                  <small class="text-muted ms-1">{{ $customer->email_verified_at->format('M d, Y h:i A') }}</small>
                @else
                  <span class="badge bg-label-secondary">Unverified</span>
                @endif
              </td>
            </tr>
            <tr>
              <th>Joined</th>
              <td>{{ $customer->created_at?->format('M d, Y h:i A') }}</td>
            </tr>
            <tr>
              <th>Last updated</th>
              <td>{{ $customer->updated_at?->format('M d, Y h:i A') }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <!-- / Content -->

@endsection