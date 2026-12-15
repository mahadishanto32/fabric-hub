@php
  $items = old('items', $marquee
      ? $marquee->items->map(fn ($i) => ['text' => $i->text, 'link' => $i->link])->all()
      : [['text' => '', 'link' => '']]);
@endphp

<div class="card mb-4">
  <div class="card-header"><h5 class="mb-0">Marquee Details</h5></div>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label" for="name">Name</label>
        <input type="text" id="name" name="name"
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $marquee->name ?? '') }}" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="col-md-3">
        <label class="form-label" for="text_color">Text Color</label>
        <input type="color" id="text_color" name="text_color"
               class="form-control form-control-color w-100 @error('text_color') is-invalid @enderror"
               value="{{ old('text_color', $marquee->text_color ?? '#000000') }}">
        @error('text_color') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="col-md-3">
        <label class="form-label" for="speed">Speed (1-100)</label>
        <input type="number" id="speed" name="speed" min="1" max="100"
               class="form-control @error('speed') is-invalid @enderror"
               value="{{ old('speed', $marquee->speed ?? 5) }}" required>
        @error('speed') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>
    </div>
  </div>
</div>

<div class="card mb-4">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Marquee Items</h5>
    <button type="button" class="btn btn-sm btn-outline-primary" id="add-item">
      <i class="bx bx-plus me-1"></i> Add Item
    </button>
  </div>
  <div class="card-body">
    @error('items') <div class="text-danger mb-2">{{ $message }}</div> @enderror

    <div id="items-wrapper">
      @foreach ($items as $i => $item)
        <div class="row g-2 mb-3 item-row">
          <div class="col-md-5">
            <input type="text" name="items[{{ $i }}][text]" placeholder="Text"
                   class="form-control @error("items.$i.text") is-invalid @enderror"
                   value="{{ $item['text'] ?? '' }}" required>
            @error("items.$i.text") <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div class="col-md-6">
            <input type="url" name="items[{{ $i }}][link]" placeholder="Link (optional)"
                   class="form-control @error("items.$i.link") is-invalid @enderror"
                   value="{{ $item['link'] ?? '' }}">
            @error("items.$i.link") <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div class="col-md-1 text-end">
            <button type="button" class="btn btn-outline-danger remove-item"><i class="bx bx-trash"></i></button>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</div>

<div class="d-flex gap-2">
  <button type="submit" class="btn btn-primary">{{ $marquee ? 'Update' : 'Create' }}</button>
  <a href="{{ route('admin.marquees.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>

<template id="item-template">
  <div class="row g-2 mb-3 item-row">
    <div class="col-md-5">
      <input type="text" name="items[__INDEX__][text]" placeholder="Text" class="form-control" required>
    </div>
    <div class="col-md-6">
      <input type="url" name="items[__INDEX__][link]" placeholder="Link (optional)" class="form-control">
    </div>
    <div class="col-md-1 text-end">
      <button type="button" class="btn btn-outline-danger remove-item"><i class="bx bx-trash"></i></button>
    </div>
  </div>
</template>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const wrapper = document.getElementById('items-wrapper');
    const template = document.getElementById('item-template').innerHTML;
    let index = {{ count($items) }};

    document.getElementById('add-item').addEventListener('click', function () {
      wrapper.insertAdjacentHTML('beforeend', template.replaceAll('__INDEX__', index++));
    });

    wrapper.addEventListener('click', function (e) {
      const btn = e.target.closest('.remove-item');
      if (!btn) return;
      if (wrapper.querySelectorAll('.item-row').length > 1) {
        btn.closest('.item-row').remove();
      } else {
        alert('A marquee needs at least one item.');
      }
    });
  });
</script>