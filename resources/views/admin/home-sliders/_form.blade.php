@php
  $current = $slider ?? null;
@endphp

@if ($errors->any())
  <div class="alert alert-danger alert-dismissible" role="alert">
    <strong>Please fix the following errors:</strong>
    <ul class="mb-0 mt-1">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<div class="row g-3">
  <div class="col-md-6">
    <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
    <input type="text" id="name" name="name"
      class="form-control @error('name') is-invalid @enderror"
      value="{{ old('name', $current->name ?? '') }}" placeholder="e.g. Main Banner" required />
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-6">
    <label for="slug" class="form-label">Slug</label>
    <input type="text" id="slug" name="slug"
      class="form-control @error('slug') is-invalid @enderror"
      value="{{ old('slug', $current->slug ?? '') }}" placeholder="Leave blank to auto-generate from name" />
    @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
    <div class="form-text">Leave blank to auto-generate.</div>
  </div>

  <div class="col-md-12">
    <label for="description" class="form-label">Description</label>
    <textarea id="description" name="description" rows="3"
      class="form-control @error('description') is-invalid @enderror">{{ old('description', $current->description ?? '') }}</textarea>
    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-6">
    <label for="serial" class="form-label">Serial</label>
    <input type="number" min="0" id="serial" name="serial"
      class="form-control @error('serial') is-invalid @enderror"
      value="{{ old('serial', $current->serial ?? 0) }}" />
    @error('serial') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-6">
    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
      <option value="active" @selected(old('status', $current->status ?? 'active') === 'active')>Active</option>
      <option value="inactive" @selected(old('status', $current->status ?? 'active') === 'inactive')>Inactive</option>
    </select>
    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>
</div>