@extends('admin.layouts.app')

@section('title', 'Customers')

@section('content')

  <!-- Content -->
  <div class="row">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Users /</span> Customers</h4>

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
        <h5 class="mb-0">All Customers</h5>
        <a href="{{ route('admin.customers.create') }}" class="btn btn-primary">
          <i class="bx bx-plus me-1"></i> Add Customer
        </a>
      </div>

      <!-- Filters -->
      <div class="card-body pt-0">
        <form method="GET" action="{{ route('admin.customers.index') }}" class="row g-2">
          <div class="col-md-6">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control"
              placeholder="Search by name, email or phone..." />
          </div>
          <div class="col-md-3">
            <select name="status" class="form-select">
              <option value="">All statuses</option>
              <option value="active" @selected(request('status') === 'active')>Active</option>
              <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
            </select>
          </div>
          <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-outline-primary">Filter</button>
            @if (request()->filled('search') || request()->filled('status'))
              <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
          </div>
        </form>
      </div>

      <div class="table-responsive text-nowrap">
        <table class="table">
          <thead>
            <tr class="text-nowrap">
              <th>#</th>
              <th>Name</th>
              <th>Email</th>
              <th>Phone</th>
              <th>Verified</th>
              <th>Status</th>
              <th>Joined</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($customers as $customer)
              <tr>
                <th scope="row">{{ $customers->firstItem() + $loop->index }}</th>
                <td>
                  <div class="d-flex align-items-center">
                    <div class="avatar avatar-sm me-2">
                      <span class="avatar-initial rounded-circle bg-label-primary">
                        {{ strtoupper(\Illuminate\Support\Str::substr($customer->name, 0, 1)) }}
                      </span>
                    </div>
                    <strong>{{ \Illuminate\Support\Str::limit($customer->name, 30) }}</strong>
                  </div>
                </td>
                <td>{{ $customer->email }}</td>
                <td>{{ $customer->phone ?: '—' }}</td>
                <td>
                  <span class="badge bg-label-{{ $customer->email_verified_at ? 'success' : 'secondary' }}">
                    {{ $customer->email_verified_at ? 'Verified' : 'Unverified' }}
                  </span>
                </td>
                <td>
                  <span class="badge bg-label-{{ $customer->status === 'active' ? 'success' : 'danger' }}">
                    {{ ucfirst($customer->status) }}
                  </span>
                </td>
                <td>{{ $customer->created_at?->format('M d, Y') }}</td>
                <td class="text-end">
                  <a href="{{ route('admin.customers.show', $customer) }}"
                    class="btn btn-sm btn-icon btn-outline-secondary" title="View"><i class="bx bx-show"></i></a>
                  <a href="{{ route('admin.customers.edit', $customer) }}"
                    class="btn btn-sm btn-icon btn-outline-primary" title="Edit"><i class="bx bx-edit-alt"></i></a>
                  <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Delete the customer &quot;{{ e($customer->name) }}&quot;? This cannot be undone.');">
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
                <td colspan="8" class="text-center text-muted py-4">No customers found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($customers->hasPages())
        <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
          <small class="text-muted">
            Showing {{ $customers->firstItem() }}–{{ $customers->lastItem() }} of {{ $customers->total() }}
          </small>
          {{ $customers->links() }}
        </div>
      @endif
    </div>
    <!--/ Responsive Table -->
  </div>
  <!-- / Content -->

@endsection