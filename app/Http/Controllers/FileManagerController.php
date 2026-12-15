<?php

namespace App\Http\Controllers;

use App\Models\FileManager;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class FileManagerController extends Controller
{
    /** Files are saved directly under public/ (not the storage disk). */
    private const UPLOAD_DIR = 'uploads/file-managers';

    /** Max upload size in kilobytes (50 MB). Keep php.ini upload_max_filesize / post_max_size >= this. */
    private const MAX_KB = 51200;

    private const EXTENSIONS = [
        // images
        'jpg', 'jpeg', 'png', 'gif', 'webp',
        // videos
        'mp4', 'mov', 'avi', 'webm', 'mkv',
        // documents
        'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'csv',
    ];

    public function index(Request $request)
    {
        $query = FileManager::with('creator')->latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('file_original_name', 'like', "%{$search}%")
                    ->orWhere('alt_text', 'like', "%{$search}%");
            });
        }

        if (in_array($request->input('type'), $this->types(), true)) {
            $query->where('type', $request->input('type'));
        }

        if (in_array($request->input('storage_type'), $this->storageTypes(), true)) {
            $query->where('storage_type', $request->input('storage_type'));
        }

        $files = $query->paginate(20)->withQueryString();

        return view('admin.file-managers.index', compact('files'));
    }

    public function create()
    {
        return view('admin.file-managers.create', $this->formData());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'file' => $this->fileRules(required: true),
            'alt_text' => ['nullable', 'string', 'max:255'],
            'storage_type' => ['required', Rule::in($this->storageTypes())],
        ]);

        FileManager::create($this->storeUpload($request->file('file')) + [
            'alt_text' => $data['alt_text'] ?? null,
            'storage_type' => $data['storage_type'],
        ]);

        return redirect()
            ->route('admin.file-managers.index')
            ->with('success', __('File uploaded successfully.'));
    }

    public function show(FileManager $fileManager)
    {
        $fileManager->load(['creator', 'updater']);

        return view('admin.file-managers.show', ['file' => $fileManager]);
    }

    public function edit(FileManager $fileManager)
    {
        return view('admin.file-managers.edit', ['file' => $fileManager] + $this->formData());
    }

    public function update(Request $request, FileManager $fileManager)
    {
        $data = $request->validate([
            'file_original_name' => ['required', 'string', 'max:255'],
            'file' => $this->fileRules(required: false),
            'alt_text' => ['nullable', 'string', 'max:255'],
            'storage_type' => ['required', Rule::in($this->storageTypes())],
        ]);

        $attributes = [
            'file_original_name' => $data['file_original_name'],
            'alt_text' => $data['alt_text'] ?? null,
            'storage_type' => $data['storage_type'],
        ];

        $oldPath = null;

        if ($request->hasFile('file')) {
            $meta = $this->storeUpload($request->file('file'));

            // Keep a name the user typed; otherwise use the new file's name.
            if ($data['file_original_name'] !== $fileManager->file_original_name) {
                $meta['file_original_name'] = $data['file_original_name'];
            }

            $attributes = array_merge($attributes, $meta);
            $oldPath = $fileManager->media_path;
        }

        $fileManager->update($attributes);

        if ($oldPath) {
            $this->deletePhysicalFile($oldPath);
        }

        return redirect()
            ->route('admin.file-managers.index')
            ->with('success', __('File updated successfully.'));
    }

    public function destroy(FileManager $fileManager)
    {
        $path = $fileManager->media_path;

        $fileManager->delete();
        $this->deletePhysicalFile($path);

        return redirect()
            ->route('admin.file-managers.index')
            ->with('success', __('File deleted successfully.'));
    }

    /* ------------------------------------------------------------------ */

    private function types(): array
    {
        return [FileManager::TYPE_IMAGE, FileManager::TYPE_VIDEO, FileManager::TYPE_DOCUMENT];
    }

    private function storageTypes(): array
    {
        return [FileManager::STORAGE_LOCAL, FileManager::STORAGE_SERVER];
    }

    private function formData(): array
    {
        return [
            'allowedExtensions' => self::EXTENSIONS,
            'maxMb' => self::MAX_KB / 1024,
        ];
    }

    private function fileRules(bool $required): array
    {
        return [
            $required ? 'required' : 'nullable',
            'file',
            'mimes:'.implode(',', self::EXTENSIONS),
            'max:'.self::MAX_KB,
        ];
    }

    /** Moves the upload into public/uploads/file-managers and returns the DB attributes. */
    private function storeUpload(UploadedFile $file): array
    {
        // Read everything BEFORE move(); the temp file is gone afterwards.
        $extension = strtolower($file->getClientOriginalExtension());
        $originalName = $file->getClientOriginalName();
        $size = $file->getSize();
        $mime = (string) $file->getMimeType();

        $filename = Str::uuid().'.'.$extension;
        $file->move(public_path(self::UPLOAD_DIR), $filename);

        return [
            'file_original_name' => $originalName,
            'media_path' => self::UPLOAD_DIR.'/'.$filename,
            'file_size' => $size,
            'file_extension' => $extension,
            'type' => match (true) {
                str_starts_with($mime, 'image/') => FileManager::TYPE_IMAGE,
                str_starts_with($mime, 'video/') => FileManager::TYPE_VIDEO,
                default => FileManager::TYPE_DOCUMENT,
            },
        ];
    }

    private function deletePhysicalFile(?string $path): void
    {
        // Only ever delete inside our own upload folder.
        if ($path && str_starts_with($path, self::UPLOAD_DIR.'/') && ! str_contains($path, '..')) {
            File::delete(public_path($path));
        }
    }

    /**
     * AJAX upload used by the reusable <x-file-manager-modal>.
     * Mirrors store() but returns JSON so the picker can insert
     * the new tile without a page reload.
     */
    public function upload(Request $request)
    {
        $data = $request->validate([
            'file' => $this->fileRules(required: true),
            'alt_text' => ['nullable', 'string', 'max:255'],
            'storage_type' => ['nullable', Rule::in($this->storageTypes())],
        ]);

        $fm = FileManager::create(
            $this->storeUpload($request->file('file')) + [
                'alt_text' => $data['alt_text'] ?? null,
                'storage_type' => $data['storage_type'] ?? FileManager::STORAGE_LOCAL,
            ]
        );

        return response()->json([
            'success' => true,
            'file' => [
                'id' => $fm->id,
                'media_path' => $fm->media_path,
                'url' => $fm->url,
                'original_name' => $fm->file_original_name,
                'size' => $fm->formatted_size,
                'extension' => $fm->file_extension,
                'type' => $fm->type,
            ],
        ]);
    }

    /**
     * AJAX bulk upload used by the reusable file-manager modal.
     * Accepts files[] and returns one entry per saved file.
     */
    public function uploadMultiple(Request $request)
    {
        $request->validate([
            'files' => ['required', 'array', 'min:1', 'max:20'],
            'files.*' => $this->fileRules(required: true),
            'alt_text' => ['nullable', 'string', 'max:255'],
            'storage_type' => ['nullable', Rule::in($this->storageTypes())],
        ]);

        $storageType = $request->input('storage_type', FileManager::STORAGE_LOCAL);
        $altText = $request->input('alt_text');

        $saved = [];
        $failed = [];

        foreach ($request->file('files') as $index => $uploaded) {
            try {
                $meta = $this->storeUpload($uploaded);

                $fm = FileManager::create($meta + [
                    'alt_text' => $altText ?: $meta['file_original_name'],
                    'storage_type' => $storageType,
                ]);

                $saved[] = [
                    'id' => $fm->id,
                    'media_path' => $fm->media_path,
                    'url' => $fm->url,
                    'original_name' => $fm->file_original_name,
                    'size' => $fm->formatted_size,
                    'extension' => $fm->file_extension,
                    'type' => $fm->type,
                ];
            } catch (\Throwable $e) {
                $failed[] = [
                    'name' => $uploaded->getClientOriginalName(),
                    'error' => $e->getMessage(),
                ];
            }
        }

        return response()->json([
            'success' => count($saved) > 0,
            'files' => $saved,
            'failed' => $failed,
            'message' => count($saved).' file(s) uploaded'
                .(count($failed) ? ', '.count($failed).' failed' : ''),
        ]);
    }
}
