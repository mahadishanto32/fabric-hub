@extends('admin.layouts.app')

@section('title', $product->name)

@section('content')

  <!-- Content -->
  <div class="row">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Catalog / Products /</span> {{ $product->name }}</h4>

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

    @php
      $stockClass = match ($product->stock_type) {
          'In Stock' => 'bg-label-success',
          'Out of Stock' => 'bg-label-danger',
          default => 'bg-label-warning',
      };
    @endphp

    <div class="row g-4">
      {{-- ================= LEFT ================= --}}
      <div class="col-lg-8">

        <!-- Overview -->
        <div class="card mb-4">
          <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
              <h5 class="mb-1">{{ $product->name }}</h5>
              <span class="badge {{ $stockClass }}">{{ $product->stock_type }}</span>
              @if ($product->is_featured)
                <span class="badge bg-label-primary">Featured</span>
              @endif
              <span class="badge bg-label-info">{{ $product->delivery_type === 'free' ? 'Free delivery' : 'Paid delivery' }}</span>
            </div>
            <div class="d-flex gap-2">
              <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Back</a>
              <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-primary">
                <i class="bx bx-edit-alt me-1"></i> Edit
              </a>
              <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline"
                onsubmit="return confirm('Delete the product &quot;{{ e($product->name) }}&quot;? This cannot be undone.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger"><i class="bx bx-trash me-1"></i> Delete</button>
              </form>
            </div>
          </div>
          <div class="card-body">
            <dl class="row mb-0">
              <dt class="col-sm-4">Category</dt>
              <dd class="col-sm-8">{{ $product->category?->name ?? '—' }}</dd>

              <dt class="col-sm-4">Material</dt>
              <dd class="col-sm-8">{{ $product->material?->name ?? '—' }}</dd>

              <dt class="col-sm-4">SKU</dt>
              <dd class="col-sm-8"><code>{{ $product->sku }}</code></dd>

              <dt class="col-sm-4">Product Code</dt>
              <dd class="col-sm-8">{{ $product->product_code ?: '—' }}</dd>

              <dt class="col-sm-4">Serial</dt>
              <dd class="col-sm-8">{{ $product->serial ?: '—' }}</dd>

              <dt class="col-sm-4">Slug</dt>
              <dd class="col-sm-8"><code>{{ $product->slug }}</code></dd>

              <dt class="col-sm-4">Sale price</dt>
              <dd class="col-sm-8"><strong>{{ number_format($product->sale_price, 2) }}</strong></dd>

              <dt class="col-sm-4">Previous price</dt>
              <dd class="col-sm-8">
                {{ $product->previous_price ? number_format($product->previous_price, 2) : '—' }}</dd>

              <dt class="col-sm-4">Purchase price</dt>
              <dd class="col-sm-8">
                {{ $product->purchase_price ? number_format($product->purchase_price, 2) : '—' }}</dd>

              <dt class="col-sm-4">Quantity</dt>
              <dd class="col-sm-8">{{ $product->quantity ?? '—' }}</dd>

              <dt class="col-sm-4">Minimum order</dt>
              <dd class="col-sm-8">{{ $product->minimum_order_quantity ?? '—' }}</dd>

              <dt class="col-sm-4">Maximum order</dt>
              <dd class="col-sm-8">{{ $product->maxium_order_quantity ?? '—' }}</dd>

              <dt class="col-sm-4">Created</dt>
              <dd class="col-sm-8">
                {{ $product->created_at?->format('M d, Y h:i A') }}
                @if ($product->creator)
                  by {{ $product->creator->name }}
                @endif
              </dd>

              <dt class="col-sm-4">Last updated</dt>
              <dd class="col-sm-8 mb-0">
                {{ $product->updated_at?->format('M d, Y h:i A') }}
                @if ($product->updater)
                  by {{ $product->updater->name }}
                @endif
              </dd>
            </dl>
          </div>
        </div>

        <!-- Descriptions -->
        @if ($product->short_description || $product->description)
          <div class="card mb-4">
            <div class="card-header">
              <h5 class="mb-0">Description</h5>
            </div>
            <div class="card-body">
              @if ($product->short_description)
                <p class="text-muted">{{ $product->short_description }}</p>
              @endif
              @if ($product->description)
                {{-- Admin-authored HTML from CKEditor --}}
                <div class="product-description">{!! $product->description !!}</div>
              @endif
            </div>
          </div>
        @endif

        @if ($product->size_chart)
          <div class="card mb-4">
            <div class="card-header">
              <h5 class="mb-0">Size chart</h5>
            </div>
            <div class="card-body">
              <div class="table-responsive">{!! $product->size_chart !!}</div>
            </div>
          </div>
        @endif

        <!-- Attributes -->
        <div class="card mb-4">
          <div class="card-header">
            <h5 class="mb-0">Attributes</h5>
          </div>
          <div class="card-body">
            @forelse ($product->productAttributes as $attribute)
              <span class="badge {{ $attribute->is_variant ? 'bg-label-primary' : 'bg-label-secondary' }} me-1 mb-1">
                {{ $attribute->name }}
              </span>
            @empty
              <span class="text-muted">No attributes assigned.</span>
            @endforelse

            @if ($product->optionImages->isNotEmpty())
              <hr>
              <h6 class="mb-3">Option images</h6>
              <div class="d-flex flex-wrap gap-3">
                @foreach ($product->optionImages as $optionImage)
                  <div class="text-center">
                    <img src="{{ asset($optionImage->image) }}" alt="{{ $optionImage->attributeOption?->value }}"
                      class="rounded" style="width:64px;height:64px;object-fit:cover;">
                    <div class="small text-muted mt-1">{{ $optionImage->attributeOption?->value }}</div>
                  </div>
                @endforeach
              </div>
            @endif
          </div>
        </div>

        <!-- Variants -->
        <div class="card mb-4">
          <div class="card-header">
            <h5 class="mb-0">Variants</h5>
          </div>
          <div class="table-responsive text-nowrap">
            <table class="table">
              <thead>
                <tr>
                  <th>Image</th>
                  <th>Variant</th>
                  <th>SKU</th>
                  <th>Quantity</th>
                  <th>Price</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($product->variants as $variant)
                  <tr>
                    <td>
                      @if ($variant->image)
                        <img src="{{ asset($variant->image) }}" alt="{{ $variant->sku }}" class="rounded"
                          style="width:40px;height:40px;object-fit:cover;">
                      @else
                        <span class="text-muted">—</span>
                      @endif
                    </td>
                    <td>{{ $variant->label ?: '—' }}</td>
                    <td><code>{{ $variant->sku }}</code></td>
                    <td>{{ $variant->quantity ?? '—' }}</td>
                    <td>{{ number_format($variant->price, 2) }}</td>
                    <td>
                      @if ($variant->active)
                        <span class="badge bg-label-success">Active</span>
                      @else
                        <span class="badge bg-label-secondary">Inactive</span>
                      @endif
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="6" class="text-center text-muted py-4">This product has no variants.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>

      {{-- ================= RIGHT ================= --}}
      <div class="col-lg-4">
        <div class="card mb-4">
          <div class="card-header">
            <h5 class="mb-0">Featured image</h5>
          </div>
          <div class="card-body">
            @if ($product->featured_image)
              <img src="{{ asset($product->featured_image) }}" alt="{{ $product->name }}" class="img-fluid rounded"
                style="width:100%;max-height:320px;object-fit:cover;">
            @else
              <span class="text-muted">No image.</span>
            @endif
          </div>
        </div>

        <div class="card mb-4">
          <div class="card-header">
            <h5 class="mb-0">Gallery</h5>
          </div>
          <div class="card-body">
            @if (!empty($product->gallery_images))
              <div class="row g-2">
                @foreach ($product->gallery_images as $path)
                  <div class="col-4">
                    <a href="{{ asset($path) }}" target="_blank" rel="noopener">
                      <img src="{{ asset($path) }}" alt="Gallery image {{ $loop->iteration }}" class="rounded"
                        style="height:80px;width:100%;object-fit:cover;">
                    </a>
                  </div>
                @endforeach
              </div>
            @else
              <span class="text-muted">No gallery images.</span>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- / Content -->

@endsection