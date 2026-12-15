@php
  use App\Models\FileManager;

  $fmModalId     = $fmModalId     ?? ($modalId     ?? 'fileManagerModal');
  $inputId       = $inputId       ?? 'image';
  $previewId     = $previewId     ?? 'image-preview';
  $placeholderId = $placeholderId ?? preg_replace('/-preview$/', '-placeholder', $previewId);
  $fmType        = $fmType        ?? FileManager::TYPE_IMAGE;
  $fmValueMode   = $fmValueMode   ?? 'path';
  $fmAccept      = $fmAccept      ?? 'image/*';

  $files = FileManager::query()
      ->when($fmType, fn ($q) => $q->where('type', $fmType))
      ->latest('id')
      ->limit(300)
      ->get();

  $fmKey     = 'fm_' . preg_replace('/[^a-zA-Z0-9_]/', '_', $fmModalId);
  $uploadUrl = route('admin.file-managers.upload-multiple');
@endphp

<div class="modal fade" id="{{ $fmModalId }}" tabindex="-1" aria-hidden="true"
  data-fm-key="{{ $fmKey }}"
  data-input-id="{{ $inputId }}"
  data-preview-id="{{ $previewId }}"
  data-placeholder-id="{{ $placeholderId }}"
  data-value-mode="{{ $fmValueMode }}"
  data-upload-url="{{ $uploadUrl }}"
  data-fm-type="{{ $fmType }}">
  <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">File Manager</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">

        {{-- Upload + Search bar --}}
        <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
          <input type="text" class="form-control fm-search flex-grow-1"
            placeholder="Search by file name..." style="min-width:200px;">

          {{-- multiple --}}
          <input type="file" class="d-none fm-file-input" accept="{{ $fmAccept }}" multiple>

          <button type="button" class="btn btn-primary fm-upload-btn">
            <i class="bx bx-upload me-1"></i> Upload
          </button>
        </div>

        <div class="fm-upload-status d-none mb-3">
          <div class="progress" style="height:6px;">
            <div class="progress-bar fm-progress" role="progressbar" style="width:0%"></div>
          </div>
          <small class="text-muted fm-upload-text mt-1 d-block"></small>
        </div>

        {{-- Grid --}}
        <div class="fm-grid row g-3">
          @foreach ($files as $file)
            @php
              $url   = $file->url;
              $isImg = $file->type === FileManager::TYPE_IMAGE;
              $val   = $fmValueMode === 'id' ? $file->id : $file->media_path;
              $searchKey = strtolower($file->file_original_name . ' ' . $file->media_path);
            @endphp

            <div class="col-6 col-sm-4 col-md-3 col-lg-2 fm-item" data-search="{{ $searchKey }}">
              <button type="button"
                class="btn p-0 border rounded w-100 fm-tile text-start position-relative"
                data-value="{{ $val }}" data-url="{{ $url }}"
                title="{{ $file->file_original_name }}">
                <div class="ratio ratio-1x1 bg-light rounded overflow-hidden">
                  @if ($isImg)
                    <img src="{{ $url }}" alt="{{ $file->alt_text ?: $file->file_original_name }}"
                      style="object-fit:cover;">
                  @else
                    <div class="d-flex flex-column align-items-center justify-content-center text-muted">
                      <i class="bx
                        @if ($file->type === FileManager::TYPE_VIDEO) bx-video
                        @elseif ($file->type === FileManager::TYPE_DOCUMENT) bx-file
                        @else bx-file-blank @endif"
                        style="font-size:2rem;"></i>
                      <small class="text-uppercase mt-1">{{ $file->file_extension }}</small>
                    </div>
                  @endif
                </div>
                <div class="p-2">
                  <div class="small text-truncate" title="{{ $file->file_original_name }}">
                    {{ $file->file_original_name }}
                  </div>
                  <div class="small text-muted">{{ $file->formatted_size }}</div>
                </div>
              </button>
            </div>
          @endforeach
        </div>

        <div class="fm-empty text-center text-muted py-5 {{ $files->isEmpty() ? '' : 'd-none' }}">
          <i class="bx bx-folder-open" style="font-size:2.5rem;"></i>
          <p class="mt-2 mb-0">No files yet. Use <strong>Upload</strong> to add one.</p>
        </div>

        <div class="fm-no-results text-center text-muted py-4 d-none">
          No files match your search.
        </div>
      </div>

      <div class="modal-footer d-flex justify-content-between">
        <small class="text-muted">
          {{ $files->count() }} file{{ $files->count() === 1 ? '' : 's' }} •
          Stored under <code>public/uploads/file-managers</code>
        </small>
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>

@once
  @push('scripts')
    <script>
      (function () {
        const CSRF = document.querySelector('meta[name="csrf-token"]')?.content
          || '{{ csrf_token() }}';

        function wireModal(modalEl) {
          const inputId       = modalEl.dataset.inputId;
          const previewId     = modalEl.dataset.previewId;
          const placeholderId = modalEl.dataset.placeholderId;
          const valueMode     = modalEl.dataset.valueMode || 'path';
          const uploadUrl     = modalEl.dataset.uploadUrl;
          const fmType        = modalEl.dataset.fmType;

          const grid      = modalEl.querySelector('.fm-grid');
          const empty     = modalEl.querySelector('.fm-empty');
          const search    = modalEl.querySelector('.fm-search');
          const noRes     = modalEl.querySelector('.fm-no-results');
          const fileInput = modalEl.querySelector('.fm-file-input');
          const uploadBtn = modalEl.querySelector('.fm-upload-btn');
          const status    = modalEl.querySelector('.fm-upload-status');
          const progress  = modalEl.querySelector('.fm-progress');
          const statusTxt = modalEl.querySelector('.fm-upload-text');

          // ----- Search -----
          if (search) {
            search.addEventListener('input', function () {
              const q = this.value.toLowerCase().trim();
              let visible = 0;
              modalEl.querySelectorAll('.fm-item').forEach(function (item) {
                const match = !q || item.dataset.search.includes(q);
                item.classList.toggle('d-none', !match);
                if (match) visible++;
              });
              noRes?.classList.toggle('d-none', visible > 0);
            });
          }

          // ----- Select -----
          grid?.addEventListener('click', function (e) {
            const tile = e.target.closest('.fm-tile');
            if (!tile) return;

            const hidden = document.getElementById(inputId);
            if (hidden) {
              hidden.value = tile.dataset.value;
              hidden.dispatchEvent(new Event('change', { bubbles: true }));
            }
            const preview = document.getElementById(previewId);
            if (preview && tile.dataset.url) {
              preview.src = tile.dataset.url;
              preview.classList.remove('d-none');
            }
            document.getElementById(placeholderId)?.classList.add('d-none');

            bootstrap.Modal.getInstance(modalEl)?.hide();
          });

          // ----- Upload (multiple) -----
          uploadBtn?.addEventListener('click', () => fileInput?.click());

          fileInput?.addEventListener('change', function () {
            const files = Array.from(this.files || []);
            if (!files.length) return;

            const form = new FormData();
            files.forEach(f => form.append('files[]', f));
            form.append('storage_type', 'local');
            if (fmType) form.append('type', fmType);

            status?.classList.remove('d-none');
            progress.style.width = '0%';
            statusTxt.textContent = 'Uploading ' + files.length + ' file(s)...';
            uploadBtn.disabled = true;

            const xhr = new XMLHttpRequest();
            xhr.open('POST', uploadUrl, true);
            xhr.setRequestHeader('X-CSRF-TOKEN', CSRF);
            xhr.setRequestHeader('Accept', 'application/json');

            xhr.upload.onprogress = function (e) {
              if (e.lengthComputable) {
                progress.style.width = Math.round((e.loaded / e.total) * 100) + '%';
              }
            };

            xhr.onload = function () {
              uploadBtn.disabled = false;
              let data = {};
              try { data = JSON.parse(xhr.responseText); } catch (_) {}

              if (xhr.status >= 200 && xhr.status < 300 && data.success) {
                progress.style.width = '100%';
                statusTxt.textContent = data.message || 'Uploaded ✓';

                // Insert all new tiles
                const firstTiles = [];
                (data.files || []).forEach(function (file) {
                  const tileEl = buildTile(file, valueMode);
                  grid?.prepend(tileEl);
                  firstTiles.push(tileEl);
                });
                empty?.classList.add('d-none');

                if (search) { search.value = ''; search.dispatchEvent(new Event('input')); }

                // Auto-select the first uploaded file
                if (firstTiles.length) {
                  firstTiles[0].querySelector('.fm-tile')?.click();
                }

                setTimeout(() => status?.classList.add('d-none'), 1500);
              } else {
                progress.style.width = '0%';
                const msg = data.message
                  || (data.errors && Object.values(data.errors).flat().join(' '))
                  || (xhr.status + ' ' + xhr.statusText);
                statusTxt.textContent = 'Upload failed: ' + msg;
              }
              fileInput.value = '';
            };

            xhr.onerror = function () {
              uploadBtn.disabled = false;
              progress.style.width = '0%';
              statusTxt.textContent = 'Upload failed (network error).';
              fileInput.value = '';
            };

            xhr.send(form);
          });

          function buildTile(file, valueMode) {
            const val   = valueMode === 'id' ? file.id : file.media_path;
            const isImg = file.type === 'image';
            const icon  = file.type === 'video' ? 'bx-video'
                        : file.type === 'document' ? 'bx-file' : 'bx-file-blank';

            const wrap = document.createElement('div');
            wrap.className = 'col-6 col-sm-4 col-md-3 col-lg-2 fm-item';
            wrap.dataset.search = (file.original_name + ' ' + file.media_path).toLowerCase();
            wrap.innerHTML = `
              <button type="button"
                class="btn p-0 border rounded w-100 fm-tile text-start position-relative"
                data-value="${val}" data-url="${file.url}"
                title="${escapeHtml(file.original_name)}">
                <div class="ratio ratio-1x1 bg-light rounded overflow-hidden">
                  ${isImg
                    ? `<img src="${file.url}" alt="${escapeHtml(file.original_name)}" style="object-fit:cover;">`
                    : `<div class="d-flex flex-column align-items-center justify-content-center text-muted">
                         <i class="bx ${icon}" style="font-size:2rem;"></i>
                         <small class="text-uppercase mt-1">${escapeHtml(file.extension)}</small>
                       </div>`}
                </div>
                <div class="p-2">
                  <div class="small text-truncate" title="${escapeHtml(file.original_name)}">
                    ${escapeHtml(file.original_name)}
                  </div>
                  <div class="small text-muted">${escapeHtml(file.size)}</div>
                </div>
              </button>`;
            return wrap;
          }

          function escapeHtml(s) {
            return String(s || '').replace(/[&<>"']/g, c => ({
              '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'
            }[c]));
          }
        }

        document.addEventListener('DOMContentLoaded', function () {
          document.querySelectorAll('.modal[data-fm-key]').forEach(wireModal);
        });
      })();
    </script>
  @endpush
@endonce