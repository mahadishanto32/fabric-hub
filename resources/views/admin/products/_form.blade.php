{{--
  Shared form for create + edit.
  Expects: $product, $categories, $allAttributes, $selectedAttributeIds,
           $variantData, $optionImages, $stockTypes, $deliveryTypes, $submitLabel
--}}
@php
  $hasOld = count(old()) > 0;

  $checkedIds = $hasOld
      ? array_map('intval', (array) old('attribute_ids', []))
      : array_map('intval', $selectedAttributeIds);

  $variantAttributes = $allAttributes->where('is_variant', true)->values();

  $variantAttrJson = $variantAttributes
      ->map(fn($a) => [
          'id' => $a->id,
          'name' => $a->name,
          'options' => $a->options->map(fn($o) => ['id' => $o->id, 'value' => $o->value])->values(),
      ])
      ->values();

  // Rows to render: re-submitted rows after a validation error, otherwise the saved variants.
  $variantsById = collect($variantData)->keyBy('id');
  $initialVariants =
      $hasOld && old('variants')
          ? collect(old('variants'))
              ->map(
                  fn($r) => [
                      'id' => $r['id'] ?? null,
                      'sku' => $r['sku'] ?? '',
                      'quantity' => $r['quantity'] ?? '',
                      'price' => $r['price'] ?? '',
                      'active' => (string) ($r['active'] ?? '1'),
                      'options' => $r['options'] ?? [],
                      'image_url' => $variantsById->get($r['id'] ?? 0)['image_url'] ?? null,
                  ],
              )
              ->values()
              ->all()
          : $variantData;

  // Options the admin has picked: explicit picks + options already used by variants or having an image.
  $pickedIds = collect($hasOld ? (array) old('picked_options', []) : [])
      ->merge(collect($initialVariants)->flatMap(fn($v) => array_values((array) ($v['options'] ?? []))))
      ->merge(array_keys($optionImages))
      ->filter()
      ->map(fn($i) => (int) $i)
      ->unique()
      ->values()
      ->all();

  $isFeatured = $hasOld ? (bool) old('is_featured') : (bool) $product->is_featured;
  $skuTouched = $product->exists || filled(old('sku'));
@endphp

<div class="row g-4">

  {{-- ===================== LEFT COLUMN ===================== --}}
  <div class="col-lg-8">

    <!-- Basic information -->
    <div class="card mb-4">
      <div class="card-header">
        <h5 class="mb-0">Basic information</h5>
      </div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label" for="name">Product name <span class="text-danger">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}"
              class="form-control @error('name') is-invalid @enderror" placeholder="e.g. Cotton T-Shirt" />
            @error('name')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-md-6">
            <label class="form-label" for="sku">SKU</label>
            <input type="text" id="sku" name="sku" value="{{ old('sku', $product->sku) }}"
              class="form-control @error('sku') is-invalid @enderror" autocomplete="off" />
            @error('sku')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="text-muted">Generated from the product name (e.g. CTS-01). You can edit it.</small>
          </div>

          <div class="col-md-6">
            <label class="form-label" for="product_code">Product code</label>
            <input type="text" id="product_code" name="product_code"
              value="{{ old('product_code', $product->product_code) }}"
              class="form-control @error('product_code') is-invalid @enderror" />
            @error('product_code')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-md-4">
            <label class="form-label" for="category_id">Category <span class="text-danger">*</span></label>
            <select id="category_id" name="category_id"
              class="form-select @error('category_id') is-invalid @enderror">
              <option value="">Select a category</option>
              @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>
                  {{ $category->name }}</option>
              @endforeach
            </select>
            @error('category_id')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-md-4">
            <label class="form-label" for="material_id">Material</label>
            <select id="material_id" name="material_id" class="form-select @error('material_id') is-invalid @enderror">
              <option value="">No material</option>
              @foreach ($materials as $material)
                <option value="{{ $material->id }}" @selected((string) old('material_id', $product->material_id) === (string) $material->id)>
                  {{ $material->name }}</option>
              @endforeach
            </select>
            @error('material_id')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-md-4">
            <label class="form-label" for="serial">Serial</label>
            <input type="text" id="serial" name="serial" value="{{ old('serial', $product->serial) }}"
              class="form-control @error('serial') is-invalid @enderror" />
            @error('serial')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-12">
            <label class="form-label" for="short_description">Short description</label>
            <textarea id="short_description" name="short_description" rows="3"
              class="form-control @error('short_description') is-invalid @enderror">{{ old('short_description', $product->short_description) }}</textarea>
            @error('short_description')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-12">
            <label class="form-label" for="description">Description</label>
            <textarea id="description" name="description" class="@error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
            @error('description')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-12">
            <label class="form-label" for="size_chart">Size chart</label>
            <textarea id="size_chart" name="size_chart" class="@error('size_chart') is-invalid @enderror">{{ old('size_chart', $product->size_chart) }}</textarea>
            @error('size_chart')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
          </div>
        </div>
      </div>
    </div>

    <!-- Pricing & inventory -->
    <div class="card mb-4">
      <div class="card-header">
        <h5 class="mb-0">Pricing &amp; inventory</h5>
      </div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label" for="sale_price">Sale price <span class="text-danger">*</span></label>
            <input type="number" step="0.01" min="0" id="sale_price" name="sale_price"
              value="{{ old('sale_price', $product->sale_price) }}"
              class="form-control @error('sale_price') is-invalid @enderror" />
            @error('sale_price')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <div class="col-md-4">
            <label class="form-label" for="previous_price">Previous price</label>
            <input type="number" step="0.01" min="0" id="previous_price" name="previous_price"
              value="{{ old('previous_price', $product->previous_price) }}"
              class="form-control @error('previous_price') is-invalid @enderror" />
            @error('previous_price')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <div class="col-md-4">
            <label class="form-label" for="purchase_price">Purchase price</label>
            <input type="number" step="0.01" min="0" id="purchase_price" name="purchase_price"
              value="{{ old('purchase_price', $product->purchase_price) }}"
              class="form-control @error('purchase_price') is-invalid @enderror" />
            @error('purchase_price')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-md-4">
            <label class="form-label" for="quantity">Quantity</label>
            <input type="number" min="0" id="quantity" name="quantity"
              value="{{ old('quantity', $product->quantity) }}"
              class="form-control @error('quantity') is-invalid @enderror" />
            @error('quantity')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small id="quantity-hint" class="text-muted d-none">Total of all variant quantities. Edit the quantity on each variant.</small>
          </div>
          <div class="col-md-4">
            <label class="form-label" for="minimum_order_quantity">Minimum order quantity</label>
            <input type="number" min="1" id="minimum_order_quantity" name="minimum_order_quantity"
              value="{{ old('minimum_order_quantity', $product->minimum_order_quantity) }}"
              class="form-control @error('minimum_order_quantity') is-invalid @enderror" />
            @error('minimum_order_quantity')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <div class="col-md-4">
            <label class="form-label" for="maxium_order_quantity">Maximum order quantity</label>
            <input type="number" min="1" id="maxium_order_quantity" name="maxium_order_quantity"
              value="{{ old('maxium_order_quantity', $product->maxium_order_quantity) }}"
              class="form-control @error('maxium_order_quantity') is-invalid @enderror" />
            @error('maxium_order_quantity')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>
      </div>
    </div>

    <!-- Attributes & variants -->
    <div class="card mb-4">
      <div class="card-header">
        <h5 class="mb-0">Attributes &amp; variants</h5>
        <small class="text-muted">Pick the attributes this product uses, choose which options apply, then list its variants (e.g. each size and colour).</small>
      </div>
      <div class="card-body">
        @if ($allAttributes->isEmpty())
          <p class="text-muted mb-0">
            No attributes yet.
            <a href="{{ route('admin.attributes.create') }}">Create an attribute</a> to add variants.
          </p>
        @else
          <label class="form-label">Attributes used by this product</label>
          <div class="d-flex flex-wrap gap-3 mb-4">
            @foreach ($allAttributes as $attr)
              <div class="form-check">
                <input class="form-check-input attribute-checkbox" type="checkbox" name="attribute_ids[]"
                  value="{{ $attr->id }}" id="attr_{{ $attr->id }}" @checked(in_array($attr->id, $checkedIds, true)) />
                <label class="form-check-label" for="attr_{{ $attr->id }}">
                  {{ $attr->name }}
                  @if ($attr->is_variant)
                    <span class="badge bg-label-primary ms-1">variant</span>
                  @endif
                </label>
              </div>
            @endforeach
          </div>

          @if ($variantAttributes->isEmpty())
            <p class="text-muted small mb-0">
              None of your attributes are marked as “variant”, so variants are not available. Mark an attribute
              as a variant attribute to build size or colour combinations.
            </p>
          @else
            {{-- One panel per variant attribute: pick options + upload an image for each picked option --}}
            @foreach ($variantAttributes as $attr)
              <div class="option-panel border rounded p-3 mb-3 {{ in_array($attr->id, $checkedIds, true) ? '' : 'd-none' }}"
                data-attr="{{ $attr->id }}">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <h6 class="mb-0">{{ $attr->name }} options</h6>
                  <div class="small">
                    <a href="#" class="opt-select-all" data-attr="{{ $attr->id }}">Select all</a>
                    <span class="text-muted mx-1">|</span>
                    <a href="#" class="opt-clear" data-attr="{{ $attr->id }}">Clear</a>
                  </div>
                </div>

                @if ($attr->options->isEmpty())
                  <div class="text-muted small">This attribute has no options yet.</div>
                @else
                  <div class="d-flex flex-wrap gap-3 mb-3">
                    @foreach ($attr->options as $opt)
                      <div class="form-check">
                        <input class="form-check-input option-picker" type="checkbox" name="picked_options[]"
                          value="{{ $opt->id }}" id="pick_{{ $opt->id }}" data-attr="{{ $attr->id }}"
                          @checked(in_array($opt->id, $pickedIds, true)) />
                        <label class="form-check-label" for="pick_{{ $opt->id }}">
                          @if ($opt->color_hex)
                            <span class="d-inline-block rounded-circle border me-1 align-middle"
                              style="width:12px;height:12px;background:{{ $opt->color_hex }};"></span>
                          @endif
                          {{ $opt->value }}
                        </label>
                      </div>
                    @endforeach
                  </div>

                  <div class="border-top pt-3">
                    <div class="fw-semibold mb-1">{{ $attr->name }} images <span class="text-muted fw-normal">(optional)</span></div>
                    <small class="text-muted d-block mb-3">Upload one image for each selected option.</small>

                    <div class="row g-3">
                      @foreach ($attr->options as $opt)
                        @php
                          $picked = in_array($opt->id, $pickedIds, true);
                          $imgs   = $optionImages[$opt->id] ?? [];
                        @endphp
                        <div class="col-12 option-tile {{ $picked ? '' : 'd-none' }}" data-option="{{ $opt->id }}">
                          <div class="border rounded p-2">
                            <div class="fw-semibold small mb-2">{{ $opt->value }}</div>
                            <div class="row g-2">
                              @foreach (['front_image' => 'Front image', 'back_image' => 'Back image'] as $field => $label)
                                @php
                                  $current = $imgs[$field] ?? null;
                                  $inputId = "optimg_{$opt->id}_{$field}";
                                @endphp
                                <div class="col-md-6 option-slot">
                                  <div class="d-flex gap-3 align-items-center">
                                    <div class="rounded border d-flex align-items-center justify-content-center flex-shrink-0 overflow-hidden"
                                      style="width:64px;height:64px;">
                                      <img src="{{ $current ? asset($current) : '' }}" alt="{{ $opt->value }} {{ $label }}"
                                        class="option-thumb {{ $current ? '' : 'd-none' }}"
                                        style="width:100%;height:100%;object-fit:cover;">
                                      <i class="bx bx-image-add fs-2 text-muted option-icon {{ $current ? 'd-none' : '' }}"></i>
                                    </div>
                                    <div class="flex-grow-1" style="min-width:0;">
                                      <label class="form-label small mb-1" for="{{ $inputId }}">{{ $label }}</label>
                                      <input type="file" id="{{ $inputId }}"
                                        class="form-control form-control-sm option-file"
                                        name="option_images[{{ $opt->id }}][{{ $field }}]" accept="image/*"
                                        {{ $picked ? '' : 'disabled' }} />
                                      @error("option_images.{$opt->id}.{$field}")
                                        <div class="text-danger small">{{ $message }}</div>
                                      @enderror
                                      @if ($current)
                                        <div class="form-check mt-1">
                                          <input class="form-check-input option-remove" type="checkbox"
                                            name="remove_option_images[{{ $opt->id }}][{{ $field }}]" value="1"
                                            id="roi_{{ $opt->id }}_{{ $field }}" />
                                          <label class="form-check-label small text-danger"
                                            for="roi_{{ $opt->id }}_{{ $field }}">Remove current image</label>
                                        </div>
                                      @endif
                                    </div>
                                  </div>
                                </div>
                              @endforeach
                            </div>
                          </div>
                        </div>
                      @endforeach
                    </div>
                  </div>
                @endif
              </div>
            @endforeach

            {{-- Variant builder --}}
            <div id="variant-builder">
              <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                <h6 class="mb-0">Variants</h6>
                <div class="d-flex gap-2">
                  <button type="button" id="btn-generate" class="btn btn-sm btn-outline-primary">
                    <i class="bx bx-refresh me-1"></i> Generate combinations
                  </button>
                  <button type="button" id="btn-add-variant" class="btn btn-sm btn-primary">
                    <i class="bx bx-plus me-1"></i> Add variant
                  </button>
                </div>
              </div>

              <div class="table-responsive">
                <table class="table table-sm align-middle" id="variant-table">
                  <thead>
                    <tr>
                      @foreach ($variantAttributes as $attr)
                        <th class="attr-cell attr-cell-{{ $attr->id }} {{ in_array($attr->id, $checkedIds, true) ? '' : 'd-none' }}"
                          style="min-width:120px">{{ $attr->name }}</th>
                      @endforeach
                      <th style="min-width:150px">SKU</th>
                      <th style="min-width:110px">Quantity</th>
                      <th style="min-width:100px">Price</th>
                      <th style="min-width:180px">Image</th>
                      <th>Active</th>
                      <th></th>
                    </tr>
                  </thead>
                  <tbody id="variant-rows"></tbody>
                </table>
              </div>

              <p id="variant-empty" class="text-muted small mb-0">
                No variants yet. Tick the attributes and options above, then generate combinations or add variants one by one.
              </p>
            </div>
          @endif
        @endif
      </div>
    </div>
  </div>

  {{-- ===================== RIGHT COLUMN ===================== --}}
  <div class="col-lg-4">

    <!-- Status -->
    <div class="card mb-4">
      <div class="card-header">
        <h5 class="mb-0">Status</h5>
      </div>
      <div class="card-body">
        <div class="mb-3">
          <label class="form-label" for="stock_type">Stock status <span class="text-danger">*</span></label>
          <select id="stock_type" name="stock_type" class="form-select @error('stock_type') is-invalid @enderror">
            @foreach ($stockTypes as $stockType)
              <option value="{{ $stockType }}" @selected(old('stock_type', $product->stock_type) === $stockType)>{{ $stockType }}</option>
            @endforeach
          </select>
          @error('stock_type')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label class="form-label" for="delivery_type">Delivery <span class="text-danger">*</span></label>
          <select id="delivery_type" name="delivery_type"
            class="form-select @error('delivery_type') is-invalid @enderror">
            @foreach ($deliveryTypes as $deliveryType)
              <option value="{{ $deliveryType }}" @selected(old('delivery_type', $product->delivery_type) === $deliveryType)>{{ ucfirst($deliveryType) }}</option>
            @endforeach
          </select>
          @error('delivery_type')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="form-check form-switch mb-0">
          <input type="hidden" name="is_featured" value="0" />
          <input class="form-check-input" type="checkbox" role="switch" id="is_featured" name="is_featured"
            value="1" @checked($isFeatured) />
          <label class="form-check-label" for="is_featured">Featured product</label>
        </div>
      </div>
    </div>

    <!-- Featured image -->
    <div class="card mb-4">
      <div class="card-header">
        <h5 class="mb-0">Featured image
          @unless ($product->exists)
            <span class="text-danger">*</span>
          @endunless
        </h5>
      </div>
      <div class="card-body">
        <input type="file" id="featured_image" name="featured_image" accept="image/*"
          class="form-control @error('featured_image') is-invalid @enderror" />
        @error('featured_image')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <small class="text-muted d-block mt-1">JPG, PNG, WEBP or GIF, up to 4 MB.</small>

        <img id="featured_preview" src="{{ $product->featured_image ? asset($product->featured_image) : '' }}"
          alt="Featured image preview"
          class="img-fluid rounded mt-3 {{ $product->featured_image ? '' : 'd-none' }}"
          style="max-height:240px;width:100%;object-fit:cover;">
      </div>
    </div>

    <!-- Gallery -->
    <div class="card mb-4">
      <div class="card-header">
        <h5 class="mb-0">Gallery images</h5>
      </div>
      <div class="card-body">
        @if (!empty($product->gallery_images))
          <label class="form-label">Current images</label>
          <div class="row g-2 mb-3">
            @foreach ($product->gallery_images as $path)
              <div class="col-4">
                <div class="border rounded p-1 text-center">
                  <img src="{{ asset($path) }}" alt="Gallery image {{ $loop->iteration }}" class="rounded"
                    style="height:70px;width:100%;object-fit:cover;">
                  <div class="form-check d-flex justify-content-center mt-1 mb-0">
                    <input class="form-check-input me-1" type="checkbox" name="remove_gallery[]"
                      value="{{ $path }}" id="rg_{{ $loop->index }}" @checked(in_array($path, (array) old('remove_gallery', []), true)) />
                    <label class="form-check-label small text-danger" for="rg_{{ $loop->index }}">Remove</label>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        @endif

        <label class="form-label" for="gallery_images">Add images</label>
        <input type="file" id="gallery_images" name="gallery_images[]" accept="image/*" multiple
          class="form-control @error('gallery_images') is-invalid @enderror @error('gallery_images.*') is-invalid @enderror" />
        @error('gallery_images')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        @error('gallery_images.*')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div id="gallery_preview" class="row g-2 mt-1"></div>
      </div>
    </div>
  </div>

  {{-- ===================== ACTIONS ===================== --}}
  <div class="col-12 d-flex justify-content-end gap-2 mb-4">
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Cancel</a>
    <button type="submit" class="btn btn-primary">{{ $submitLabel ?? 'Save' }}</button>
  </div>
</div>

@push('scripts')
  <style>
    .ck-editor__editable_inline {
      min-height: 260px;
    }
  </style>
  <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      /* ---------- CKEditor 5 (uploads go to public/uploads/file-managers) ---------- */
      const editorConfig = {
        simpleUpload: {
          uploadUrl: @json(route('admin.products.editor-upload')),
          headers: {
            'X-CSRF-TOKEN': @json(csrf_token()),
            'Accept': 'application/json'
          }
        }
      };
      ['#description', '#size_chart'].forEach(function(selector) {
        const el = document.querySelector(selector);
        if (el) {
          ClassicEditor.create(el, editorConfig).catch(function(error) {
            console.error(error);
          });
        }
      });

      /* ---------- Auto SKU (CTS-01, CTS-02 ...) ---------- */
      const nameInput = document.getElementById('name');
      const skuInput = document.getElementById('sku');
      let skuTouched = @json($skuTouched);
      let skuTimer = null;

      skuInput.addEventListener('input', function() {
        // Typing takes over; clearing the field hands control back to auto-generation.
        skuTouched = skuInput.value.trim() !== '';
      });

      nameInput.addEventListener('input', function() {
        if (skuTouched) return;
        clearTimeout(skuTimer);
        skuTimer = setTimeout(fetchSku, 350);
      });

      function fetchSku() {
        const name = nameInput.value.trim();
        if (!name) {
          if (!skuTouched) skuInput.value = '';
          return;
        }
        const url = @json(route('admin.products.next-sku')) + '?name=' + encodeURIComponent(name) +
          '&exclude=' + @json($product->id ?? 0);
        fetch(url, {
            headers: {
              'Accept': 'application/json'
            }
          })
          .then(r => r.ok ? r.json() : null)
          .then(d => {
            if (d && d.sku && !skuTouched) skuInput.value = d.sku;
          })
          .catch(console.error);
      }

      /* ---------- Image previews ---------- */
      const featuredInput = document.getElementById('featured_image');
      const featuredPreview = document.getElementById('featured_preview');
      featuredInput.addEventListener('change', function() {
        const file = this.files && this.files[0];
        if (file) {
          featuredPreview.src = URL.createObjectURL(file);
          featuredPreview.classList.remove('d-none');
        }
      });

      const galleryInput = document.getElementById('gallery_images');
      const galleryPreview = document.getElementById('gallery_preview');
      galleryInput.addEventListener('change', function() {
        galleryPreview.innerHTML = '';
        Array.from(this.files).forEach(function(file) {
          const col = document.createElement('div');
          col.className = 'col-4';
          const img = document.createElement('img');
          img.src = URL.createObjectURL(file);
          img.className = 'rounded';
          img.style.cssText = 'height:70px;width:100%;object-fit:cover;';
          col.appendChild(img);
          galleryPreview.appendChild(col);
        });
      });

      /* ---------- Variants ---------- */
      const tbody = document.getElementById('variant-rows');
      if (!tbody) return;

      const attrs = @json($variantAttrJson);
      const initial = @json($initialVariants);
      const pickedSet = new Set(@json($pickedIds).map(Number));
      const emptyMsg = document.getElementById('variant-empty');
      const qtyInput = document.getElementById('quantity');
      const qtyHint = document.getElementById('quantity-hint');
      let counter = 0;

      const checkedAttrIds = () =>
        Array.from(document.querySelectorAll('.attribute-checkbox:checked')).map(c => parseInt(c.value, 10));

      const pickedFor = attr => attr.options.filter(o => pickedSet.has(o.id));

      function esc(value) {
        const d = document.createElement('div');
        d.textContent = value === null || value === undefined ? '' : value;
        return d.innerHTML.replace(/"/g, '&quot;');
      }

      function optionsHtml(attr, selected) {
        return '<option value="">Select</option>' + pickedFor(attr).map(o =>
          `<option value="${o.id}" ${String(selected) === String(o.id) ? 'selected' : ''}>${esc(o.value)}</option>`
        ).join('');
      }

      function selectCell(idx, attr, selected) {
        const on = checkedAttrIds().includes(attr.id);
        return `<td class="attr-cell attr-cell-${attr.id} ${on ? '' : 'd-none'}">
          <select name="variants[${idx}][options][${attr.id}]" data-attr="${attr.id}"
            class="form-select form-select-sm variant-opt" ${on ? '' : 'disabled'}>
            ${optionsHtml(attr, selected)}
          </select></td>`;
      }

      function addRow(v) {
        v = v || {};
        const idx = counter++;
        const opts = v.options || {};
        const qty = (v.quantity === undefined || v.quantity === null || v.quantity === '') ? 0 : v.quantity;
        const tr = document.createElement('tr');
        tr.className = 'variant-row';

        const imageNote = v.image_url ?
          `<div class="d-flex align-items-center gap-2 mb-1">
              <img src="${esc(v.image_url)}" alt="" class="rounded" style="width:36px;height:36px;object-fit:cover;">
              <div class="form-check mb-0">
                <input class="form-check-input" type="checkbox" name="variants[${idx}][remove_image]" value="1" id="vri_${idx}">
                <label class="form-check-label small text-danger" for="vri_${idx}">Remove</label>
              </div>
           </div>` : '';

        tr.innerHTML = attrs.map(a => selectCell(idx, a, opts[a.id])).join('') + `
          <td>
            <input type="hidden" name="variants[${idx}][id]" value="${esc(v.id)}">
            <input type="text" name="variants[${idx}][sku]" class="form-control form-control-sm" value="${esc(v.sku)}" placeholder="SKU">
          </td>
          <td><input type="number" min="0" step="1" name="variants[${idx}][quantity]" class="form-control form-control-sm variant-qty" value="${esc(qty)}"></td>
          <td><input type="number" step="0.01" min="0" name="variants[${idx}][price]" class="form-control form-control-sm" value="${esc(v.price)}"></td>
          <td>${imageNote}<input type="file" accept="image/*" name="variants[${idx}][image]" class="form-control form-control-sm"></td>
          <td>
            <input type="hidden" name="variants[${idx}][active]" value="0">
            <div class="form-check form-switch mb-0">
              <input class="form-check-input" type="checkbox" name="variants[${idx}][active]" value="1" ${String(v.active === undefined ? '1' : v.active) === '1' ? 'checked' : ''}>
            </div>
          </td>
          <td class="text-end">
            <button type="button" class="btn btn-sm btn-icon btn-outline-danger btn-remove-variant" title="Remove variant">
              <i class="bx bx-trash"></i>
            </button>
          </td>`;
        tbody.appendChild(tr);
        afterRowsChanged();
        return tr;
      }

      const categorySelect = document.getElementById('category_id');

      /* Main quantity = sum of variant quantities (read-only while variants exist) */
      function recalcQuantity() {
        const rows = tbody.querySelectorAll('tr.variant-row');
        if (rows.length) {
          let sum = 0;
          rows.forEach(tr => {
            sum += parseInt(tr.querySelector('.variant-qty').value, 10) || 0;
          });
          qtyInput.value = sum;
          qtyInput.readOnly = true;
          qtyHint.classList.remove('d-none');
        } else {
          qtyInput.readOnly = false;
          qtyHint.classList.add('d-none');
        }
      }

      function afterRowsChanged() {
        emptyMsg.classList.toggle('d-none', tbody.children.length > 0);
        recalcQuantity();
      }

      tbody.addEventListener('input', function(e) {
        if (e.target.classList.contains('variant-qty')) recalcQuantity();
      });

      tbody.addEventListener('click', function(e) {
        const btn = e.target.closest('.btn-remove-variant');
        if (btn) {
          btn.closest('tr').remove();
          afterRowsChanged();
        }
      });

      /* Attribute ticked / un-ticked */
      function syncAttributeVisibility() {
        const ids = checkedAttrIds();
        attrs.forEach(function(a) {
          const on = ids.includes(a.id);
          document.querySelectorAll('.attr-cell-' + a.id).forEach(c => c.classList.toggle('d-none', !on));
          document.querySelectorAll('select[data-attr="' + a.id + '"]').forEach(s => {
            s.disabled = !on;
          });
          const panel = document.querySelector('.option-panel[data-attr="' + a.id + '"]');
          if (panel) panel.classList.toggle('d-none', !on);
        });
      }
      document.querySelectorAll('.attribute-checkbox').forEach(cb => cb.addEventListener('change', syncAttributeVisibility));

      /* Option picking: only picked options appear in variant dropdowns, image tiles and combinations */
      function usedCount(attrId, optionId) {
        return Array.from(tbody.querySelectorAll('select[data-attr="' + attrId + '"]'))
          .filter(s => s.value === String(optionId)).length;
      }

      function refreshSelects(attrId) {
        const attr = attrs.find(a => a.id === attrId);
        if (!attr) return;
        tbody.querySelectorAll('select[data-attr="' + attrId + '"]').forEach(function(s) {
          const current = s.value;
          s.innerHTML = optionsHtml(attr, pickedSet.has(parseInt(current, 10)) ? current : '');
        });
      }

      function toggleTile(optionId, on) {
        const tile = document.querySelector('.option-tile[data-option="' + optionId + '"]');
        if (!tile) return;
        tile.classList.toggle('d-none', !on);
        tile.querySelectorAll('.option-file').forEach(f => f.disabled = !on);
        // Un-picking an option that has saved images removes them on save.
        tile.querySelectorAll('.option-remove').forEach(rm => rm.checked = !on);
      }

      function applyPick(cb, on) {
        const id = parseInt(cb.value, 10);
        cb.checked = on;
        if (on) pickedSet.add(id);
        else pickedSet.delete(id);
        toggleTile(id, on);
      }

      document.querySelectorAll('.option-picker').forEach(function(cb) {
        cb.addEventListener('change', function() {
          const id = parseInt(this.value, 10);
          const attrId = parseInt(this.dataset.attr, 10);
          if (!this.checked && usedCount(attrId, id) > 0 &&
            !confirm('Variants use this option. Their selection will be cleared. Continue?')) {
            this.checked = true;
            return;
          }
          applyPick(this, this.checked);
          refreshSelects(attrId);
        });
      });

      document.querySelectorAll('.opt-select-all').forEach(function(a) {
        a.addEventListener('click', function(e) {
          e.preventDefault();
          const attrId = parseInt(this.dataset.attr, 10);
          document.querySelectorAll('.option-picker[data-attr="' + attrId + '"]').forEach(cb => applyPick(cb, true));
          refreshSelects(attrId);
        });
      });

      document.querySelectorAll('.opt-clear').forEach(function(a) {
        a.addEventListener('click', function(e) {
          e.preventDefault();
          const attrId = parseInt(this.dataset.attr, 10);
          const used = tbody.querySelectorAll('select[data-attr="' + attrId + '"]');
          if (Array.from(used).some(s => s.value !== '') &&
            !confirm('Variants use these options. Their selection will be cleared. Continue?')) return;
          document.querySelectorAll('.option-picker[data-attr="' + attrId + '"]').forEach(cb => applyPick(cb, false));
          refreshSelects(attrId);
        });
      });

      /* Live preview for option images */
      document.querySelectorAll('.option-file').forEach(function(input) {
        input.addEventListener('change', function() {
          const slot = this.closest('.option-slot');
          const file = this.files && this.files[0];
          if (!file || !slot) return;
          const img = slot.querySelector('.option-thumb');
          img.src = URL.createObjectURL(file);
          img.classList.remove('d-none');
          slot.querySelector('.option-icon').classList.add('d-none');
          const rm = slot.querySelector('.option-remove');
          if (rm) rm.checked = false;
        });
      });

      document.getElementById('btn-add-variant').addEventListener('click', function() {
        addRow({
          price: document.getElementById('sale_price').value,
          quantity: 0
        });
      });

      document.getElementById('btn-generate').addEventListener('click', function() {
        const ids = checkedAttrIds();
        const selected = attrs.filter(a => ids.includes(a.id) && pickedFor(a).length);
        if (!selected.length) {
          alert('Tick at least one variant attribute and select some of its options first.');
          return;
        }

        let combos = [
          []
        ];
        selected.forEach(function(a) {
          const next = [];
          combos.forEach(c => pickedFor(a).forEach(o => next.push(c.concat([{
            attr: a,
            opt: o
          }]))));
          combos = next;
        });

        if (combos.length > 100 && !confirm('This will add ' + combos.length + ' variants. Continue?')) return;

        const existing = new Set(Array.from(tbody.querySelectorAll('tr.variant-row')).map(tr =>
          selected.map(a => tr.querySelector('select[data-attr="' + a.id + '"]').value).join('-')));

        const baseSku = (skuInput.value || 'SKU').toUpperCase().replace(/\s+/g, '-');
        const price = document.getElementById('sale_price').value;

        combos.forEach(function(combo) {
          const key = combo.map(c => c.opt.id).join('-');
          if (existing.has(key)) return;

          const options = {};
          combo.forEach(c => options[c.attr.id] = c.opt.id);
          const suffix = combo.map(c => c.opt.value.toUpperCase().replace(/[^A-Z0-9]+/g, '') || c.opt.id).join('-');

          addRow({
            options: options,
            sku: baseSku + '-' + suffix,
            price: price,
            quantity: 0
          });
        });
      });

      initial.forEach(addRow);
      afterRowsChanged();
    });
  </script>
@endpush