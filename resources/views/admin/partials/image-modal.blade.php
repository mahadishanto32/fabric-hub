{{-- Global image preview modal. Include once in admin/layouts/app.blade.php, after the Bootstrap JS. --}}
<div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="imagePreviewTitle">Preview</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-0 position-relative" style="background:#f5f5f9">
        <button type="button" id="imagePreviewPrev" class="btn btn-icon btn-dark rounded-circle position-absolute top-50 start-0 translate-middle-y ms-2 d-none" style="z-index:2" aria-label="Previous"><i class="bx bx-chevron-left"></i></button>
        <button type="button" id="imagePreviewNext" class="btn btn-icon btn-dark rounded-circle position-absolute top-50 end-0 translate-middle-y me-2 d-none" style="z-index:2" aria-label="Next"><i class="bx bx-chevron-right"></i></button>
        <div id="imagePreviewScroll" class="text-center p-2" style="max-height:75vh;overflow:auto">
          <img id="imagePreviewImg" src="" alt="" style="max-width:100%;max-height:70vh;object-fit:contain;cursor:zoom-in">
        </div>
      </div>
      <div class="modal-footer justify-content-between">
        <small class="text-muted" id="imagePreviewCounter"></small>
        <div class="d-flex gap-2">
          <a id="imagePreviewOpen" href="#" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary"><i class="bx bx-link-external me-1"></i>Open</a>
          <a id="imagePreviewDownload" href="#" download class="btn btn-sm btn-outline-primary"><i class="bx bx-download me-1"></i>Download</a>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  (function () {
    const el = document.getElementById('imagePreviewModal');
    const img = document.getElementById('imagePreviewImg');
    const title = document.getElementById('imagePreviewTitle');
    const counter = document.getElementById('imagePreviewCounter');
    const prev = document.getElementById('imagePreviewPrev');
    const next = document.getElementById('imagePreviewNext');
    const openLink = document.getElementById('imagePreviewOpen');
    const dlLink = document.getElementById('imagePreviewDownload');
    let modal = null, items = [], index = 0;

    const srcOf = n => n.dataset.full || n.getAttribute('src') || n.getAttribute('href');

    function show(i) {
      index = (i + items.length) % items.length;
      const n = items[index];
      const src = srcOf(n);
      img.src = src;
      img.alt = n.dataset.caption || n.getAttribute('alt') || '';
      img.style.maxWidth = '100%'; img.style.maxHeight = '70vh'; img.style.cursor = 'zoom-in';
      title.textContent = n.dataset.caption || n.getAttribute('alt') || 'Preview';
      openLink.href = src;
      dlLink.href = src;
      const many = items.length > 1;
      prev.classList.toggle('d-none', !many);
      next.classList.toggle('d-none', !many);
      counter.textContent = many ? `${index + 1} / ${items.length}` : '';
    }

    document.addEventListener('click', e => {
      const t = e.target.closest('[data-image-preview]');
      if (!t) return;
      e.preventDefault();
      const group = t.dataset.previewGroup;
      items = group
        ? Array.from(document.querySelectorAll('[data-image-preview][data-preview-group="' + CSS.escape(group) + '"]'))
        : [t];
      modal = modal || new bootstrap.Modal(el);
      show(items.indexOf(t));
      modal.show();
    });

    prev.addEventListener('click', () => show(index - 1));
    next.addEventListener('click', () => show(index + 1));

    // click image: toggle fit <-> actual size
    img.addEventListener('click', () => {
      const zoomed = img.style.maxWidth === 'none';
      img.style.maxWidth = zoomed ? '100%' : 'none';
      img.style.maxHeight = zoomed ? '70vh' : 'none';
      img.style.cursor = zoomed ? 'zoom-in' : 'zoom-out';
    });

    el.addEventListener('keydown', e => {
      if (items.length < 2) return;
      if (e.key === 'ArrowLeft') show(index - 1);
      if (e.key === 'ArrowRight') show(index + 1);
    });
    el.addEventListener('hidden.bs.modal', () => { img.src = ''; });
  })();
</script>