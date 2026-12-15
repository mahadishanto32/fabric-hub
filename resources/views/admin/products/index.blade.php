@extends('admin.layouts.app')

@section('title', 'Products')

@section('content')

  <!-- Content -->
  <div class="row">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Catalog /</span> Products</h4>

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
        <h5 class="mb-0">All Products</h5>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
          <i class="bx bx-plus me-1"></i> Add Product
        </a>
      </div>

      <!-- Filters -->
      <div class="card-body pt-0">
        <form method="GET" action="{{ route('admin.products.index') }}" class="row g-2">
          <div class="col-md-4">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control"
              placeholder="Search by name, SKU or product code..." />
          </div>
          <div class="col-md-2">
            <select name="category_id" class="form-select">
              <option value="">All categories</option>
              @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>
                  {{ $category->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-2">
            <select name="stock_type" class="form-select">
              <option value="">All stock</option>
              @foreach ($stockTypes as $stockType)
                <option value="{{ $stockType }}" @selected(request('stock_type') === $stockType)>{{ $stockType }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-2">
            <select name="is_featured" class="form-select">
              <option value="">Featured: any</option>
              <option value="1" @selected(request('is_featured') === '1')>Featured</option>
              <option value="0" @selected(request('is_featured') === '0')>Not featured</option>
            </select>
          </div>
          <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-outline-primary">Filter</button>
            @if (request()->filled('search') ||
                    request()->filled('category_id') ||
                    request()->filled('stock_type') ||
                    request()->filled('is_featured'))
              <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
          </div>
        </form>
      </div>

      <div class="table-responsive text-nowrap">
        <table class="table">
          <thead>
            <tr class="text-nowrap">
              <th>#</th>
              <th>Image</th>
              <th>Product</th>
              <th>Category</th>
              <th>Price</th>
              <th>Stock</th>
              <th>Featured</th>
              <th>Variants</th>
              <th>Created</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($products as $product)
              <tr>
                <th scope="row">{{ $products->firstItem() + $loop->index }}</th>
                <td>
                  @if ($product->featured_image)
                    <x-image-preview
                      :src="asset($product->featured_image)"
                      :caption="$product->name"
                      :size="48"
                      class="rounded"
                      style="width:48px;height:48px;object-fit:cover;cursor:zoom-in;" />
                  @else
                    <span class="text-muted">—</span>
                  @endif
                </td>
                <td>
                  <strong>{{ \Illuminate\Support\Str::limit($product->name, 40) }}</strong><br>
                  <small class="text-muted">SKU: <code>{{ $product->sku }}</code>
                    @if ($product->product_code)
                      · Code: {{ $product->product_code }}
                    @endif
                  </small>
                </td>
                <td>{{ $product->category?->name ?? '—' }}</td>
                <td>
                  <strong>{{ number_format($product->sale_price, 2) }}</strong>
                  @if ($product->previous_price)
                    <br><small class="text-muted text-decoration-line-through">{{ number_format($product->previous_price, 2) }}</small>
                  @endif
                </td>
                <td>
                  @php
                    $stockClass = match ($product->stock_type) {
                        'In Stock' => 'bg-label-success',
                        'Out of Stock' => 'bg-label-danger',
                        default => 'bg-label-warning',
                    };
                  @endphp
                  <span class="badge {{ $stockClass }}">{{ $product->stock_type }}</span>
                  @if (!is_null($product->quantity))
                    <br><small class="text-muted">Qty: {{ $product->quantity }}</small>
                  @endif
                </td>
                <td>
                  @if ($product->is_featured)
                    <span class="badge bg-label-success">Yes</span>
                  @else
                    <span class="badge bg-label-secondary">No</span>
                  @endif
                </td>
                <td><span class="badge bg-label-info">{{ $product->variants_count }}</span></td>
                <td>{{ $product->created_at?->format('M d, Y') }}</td>
                <td class="text-end">
                  <a href="{{ route('admin.products.show', $product) }}"
                    class="btn btn-sm btn-icon btn-outline-secondary" title="View"><i class="bx bx-show"></i></a>
                  <a href="{{ route('admin.products.edit', $product) }}"
                    class="btn btn-sm btn-icon btn-outline-primary" title="Edit"><i class="bx bx-edit-alt"></i></a>
                  <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Delete the product &quot;{{ e($product->name) }}&quot;? This cannot be undone.');">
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
                <td colspan="10" class="text-center text-muted py-4">No products found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($products->hasPages())
        <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
          <small class="text-muted">
            Showing {{ $products->firstItem() }}–{{ $products->lastItem() }} of {{ $products->total() }}
          </small>
          {{ $products->links() }}
        </div>
      @endif
    </div>
    <!--/ Responsive Table -->
  </div>
  <!-- / Content -->

@endsection