@if ($errors->any())
  <div class="alert alert-danger" role="alert">
    Please fix the highlighted fields and try again.
  </div>
@endif

<div class="row g-3">
  <div class="col-md-6">
    <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
    <input type="text" id="title" name="title" value="{{ old('title', $page->title) }}"
      class="form-control @error('title') is-invalid @enderror" placeholder="About Us" required>
    @error('title')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="col-md-6">
    <label for="slug" class="form-label">Slug</label>
    <input type="text" id="slug" name="slug" value="{{ old('slug', $page->slug) }}"
      class="form-control @error('slug') is-invalid @enderror" placeholder="about-us">
    @error('slug')
      <div class="invalid-feedback">{{ $message }}</div>
    @else
      <div class="form-text">Leave blank to generate it from the title.</div>
    @enderror
  </div>

  <div class="col-md-9">
    <label for="subtitle" class="form-label">Subtitle</label>
    <input type="text" id="subtitle" name="subtitle" value="{{ old('subtitle', $page->subtitle) }}"
      class="form-control @error('subtitle') is-invalid @enderror" placeholder="Optional short line under the title">
    @error('subtitle')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="col-md-3">
    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
    @php($currentStatus = old('status', $page->status ?: 'active'))
    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
      <option value="active" @selected($currentStatus === 'active')>Active</option>
      <option value="inactive" @selected($currentStatus === 'inactive')>Inactive</option>
    </select>
    @error('status')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="col-12">
    <label for="content" class="form-label">Content <span class="text-danger">*</span></label>
    <textarea id="content" name="content" rows="12"
      class="form-control @error('content') is-invalid @enderror">{{ old('content', $page->content) }}</textarea>
    @error('content')
      <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror
  </div>
</div>

<div class="mt-4 d-flex gap-2">
  <button type="submit" class="btn btn-primary">{{ $submitLabel ?? 'Save' }}</button>
  <a href="{{ route('admin.pages.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>

<style>
  .ck-editor__editable_inline { min-height: 320px; }
</style>

{{-- CKEditor 5 (classic build, pinned) --}}
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    ClassicEditor
      .create(document.querySelector('#content'), {
        toolbar: [
          'heading', '|', 'bold', 'italic', 'link', '|',
          'bulletedList', 'numberedList', 'blockQuote', 'insertTable', '|',
          'undo', 'redo'
        ],
      })
      .catch(function (error) { console.error(error); });
  });
</script>