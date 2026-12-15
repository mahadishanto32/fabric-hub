<?php

namespace App\Http\Controllers;

use App\Models\FileManager;
use App\Models\HomeSlider;
use App\Models\HomeSliderItem;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class HomeSliderItemController extends Controller
{
    public function create(HomeSlider $homeSlider)
    {
        return view('admin.home-slider-items.create', ['slider' => $homeSlider]);
    }

    public function store(Request $request, HomeSlider $homeSlider)
    {
        $data = $this->validated($request);
        $mediaId = $this->resolveMedia($request);

        if (! $mediaId && empty($data['file_link'])) {
            return back()->withInput()->withErrors(['media_upload' => 'Please upload or choose a file (or provide a link).']);
        }

        $homeSlider->items()->create($data + ['media_file' => $mediaId]);

        return redirect()->route('admin.home-sliders.show', $homeSlider)->with('success', 'Slider item added.');
    }

    public function edit(HomeSlider $homeSlider, HomeSliderItem $item)
    {
        abort_unless($item->home_slider_id === $homeSlider->id, 404);

        return view('admin.home-slider-items.edit', ['slider' => $homeSlider, 'item' => $item]);
    }

    public function update(Request $request, HomeSlider $homeSlider, HomeSliderItem $item)
    {
        abort_unless($item->home_slider_id === $homeSlider->id, 404);

        $data = $this->validated($request);
        $mediaId = $this->resolveMedia($request, $item);

        if (! $mediaId && empty($data['file_link'])) {
            return back()->withInput()->withErrors(['media_upload' => 'Please upload or choose a file (or provide a link).']);
        }

        $item->update($data + ['media_file' => $mediaId]);

        return redirect()->route('admin.home-sliders.show', $homeSlider)->with('success', 'Slider item updated.');
    }

    public function destroy(HomeSlider $homeSlider, HomeSliderItem $item)
    {
        abort_unless($item->home_slider_id === $homeSlider->id, 404);
        $item->delete(); // the file stays in the File Manager

        return back()->with('success', 'Slider item deleted.');
    }

    private function validated(Request $request): array
    {
        $isVideo = $request->input('type') === 'video';

        $request->validate([
            'media_upload' => ['nullable', 'file', $isVideo ? 'mimetypes:video/mp4,video/webm,video/ogg,video/quicktime' : 'image', $isVideo ? 'max:51200' : 'max:10240'],
            'media_file' => ['nullable', 'string', 'max:10240'],   // was: integer|exists
        ]);

        $data = $request->validate([
            'type' => ['required', Rule::in(['image', 'video'])],
            'file_link' => ['nullable', 'string', 'max:10240'],
            'file_serial' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $data['file_serial'] = $data['file_serial'] ?? 0;

        return $data;
    }

    /** Upload > File Manager pick > existing value. Remove flag clears it. */
    private function resolveMedia(Request $request, ?HomeSliderItem $item = null): ?int
    {
        if ($request->hasFile('media_upload')) {
            return $this->storeInFileManager($request->file('media_upload'))->id;
        }

        if ($request->filled('media_file')) {
            $value = trim($request->input('media_file'));

            if (ctype_digit($value)) {
                $file = FileManager::find((int) $value);
            } else {
                // URL or path → normalise to "uploads/file-managers/xxx.ext"
                $path = ltrim(parse_url($value, PHP_URL_PATH) ?: $value, '/');
                $file = FileManager::where('media_path', $path)->first();
            }

            if ($file) {
                return $file->id;
            }
        }

        if ($request->input('remove_media') === '1') {
            return null;
        }

        return $item?->media_file;
    }

    /**
     * Saves to public/uploads/file-managers and creates a file_managers row.
     * ADJUST the column names to match your FileManager model/table.
     */
    private function storeInFileManager(UploadedFile $file): FileManager
    {
        $dir = public_path('uploads/file-managers');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $originalName = $file->getClientOriginalName();
        $original = pathinfo($originalName, PATHINFO_FILENAME);
        $extension = strtolower($file->getClientOriginalExtension());
        $mime = $file->getClientMimeType();
        $size = $file->getSize();

        $name = Str::slug($original).'-'.Str::random(8).'.'.$extension;

        $file->move($dir, $name);

        // Determine type from mime
        if (Str::startsWith($mime, 'image/')) {
            $type = FileManager::TYPE_IMAGE;
        } elseif (Str::startsWith($mime, 'video/')) {
            $type = FileManager::TYPE_VIDEO;
        } else {
            $type = FileManager::TYPE_DOCUMENT;
        }

        return FileManager::create([
            'file_original_name' => $originalName,          // full original name, incl. extension
            'media_path' => 'uploads/file-managers/'.$name,
            'file_size' => $size,
            'file_extension' => $extension,
            'type' => $type,
            'storage_type' => FileManager::STORAGE_LOCAL,
            // created_by / last_updated_by set automatically in booted()
        ]);
    }
}
