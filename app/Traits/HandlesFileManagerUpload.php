<?php

namespace App\Traits;

use App\Models\FileManager;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

trait HandlesFileManagerUpload
{
    /**
     * Move the file to public/uploads/file-managers and create a file_managers record.
     */
    protected function storeToFileManager(UploadedFile $file): FileManager
    {
        $dir = public_path('uploads/file-managers');

        if (! File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        // Read metadata BEFORE moving the file
        $mime = $file->getMimeType() ?? $file->getClientMimeType();
        $size = $file->getSize();
        $original = $file->getClientOriginalName();
        $ext = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension());
        $filename = Str::uuid().'.'.$ext;

        $file->move($dir, $filename);

        $type = match (true) {
            str_starts_with((string) $mime, 'image/') => FileManager::TYPE_IMAGE,
            str_starts_with((string) $mime, 'video/') => FileManager::TYPE_VIDEO,
            default => FileManager::TYPE_DOCUMENT,
        };

        return FileManager::create([
            'file_original_name' => $original,
            'media_path' => 'uploads/file-managers/'.$filename,
            'alt_text' => pathinfo($original, PATHINFO_FILENAME),
            'file_size' => $size,
            'file_extension' => $ext,
            'type' => $type,
            'storage_type' => FileManager::STORAGE_LOCAL,
        ]);
    }

    /**
     * Decide the final file_managers id for the "image" column.
     * Priority: new upload > remove flag > picked from file manager > keep current.
     */
    protected function resolveImageId(Request $request, ?int $current = null, string $field = 'image'): ?int
    {
        if ($request->hasFile($field.'_file')) {
            return $this->storeToFileManager($request->file($field.'_file'))->id;
        }

        if ($request->input('remove_'.$field) === '1') {
            return null;
        }

        if ($request->filled($field)) {
            return (int) $request->input($field);
        }

        return $current;
    }

    protected function uniqueSlug(string $modelClass, string $text, ?int $ignoreId = null): string
    {
        $base = Str::slug($text) ?: Str::lower(Str::random(8));
        $slug = $base;
        $i = 2;

        while (
            $modelClass::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
