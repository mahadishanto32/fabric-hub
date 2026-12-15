<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\FileManager;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::withCount('products')->latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('active')) {
            $query->where('active', $request->input('active') == '1');
        }

        $categories = $query->paginate(20)->withQueryString();

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        Category::create($this->validatedCategory($request));

        return redirect()
            ->route('admin.categories.index')
            ->with('success', __('Category created successfully.'));
    }

    public function show(Category $category)
    {
        return view('admin.categories.show', compact('category'));
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $category->update($this->validatedCategory($request, $category));

        return redirect()
            ->route('admin.categories.index')
            ->with('success', __('Category updated successfully.'));
    }

    public function destroy(Category $category)
    {
        // products.category_id is RESTRICT as of the 2026_08_25 migration. It
        // used to CASCADE, which meant this button deleted every product in the
        // category and still reported success — silent data loss. Ask first.
        if ($category->products()->exists()) {
            return back()->with('error', __('":name" still has products and cannot be deleted. Move those products to another category first.', ['name' => $category->name]));
        }

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', __('Category deleted successfully.'));
    }

    private function validatedCategory(Request $request, ?Category $category = null): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => [
                'nullable', 'string', 'max:255',
                'unique:categories,slug'.($category ? ','.$category->id : ''),
            ],
            'description' => 'nullable|string',
            'active' => 'sometimes|boolean',
            'image_mode' => 'nullable|in:upload,picker',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif,svg|max:2048',
            'image' => [
                'nullable',
                function ($attribute, $value, $fail) use ($request) {
                    // Removing → ignore whatever the hidden field holds.
                    if ($request->boolean('remove_image')) {
                        return;
                    }
                    // Nothing picked → fine (upload mode, or untouched picker).
                    if ($value === null || $value === '') {
                        return;
                    }
                    if (! ctype_digit((string) $value) || ! FileManager::whereKey((int) $value)->exists()) {
                        $fail(__('The selected image is invalid.'));
                    }
                },
            ],
            'remove_image' => 'nullable|boolean',
        ]);

        // slug handling (unchanged)
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        } else {
            $data['slug'] = Str::slug($data['slug']);
        }
        $data['active'] = $request->boolean('active');

        // ---- Image handling ----
        $remove = $request->boolean('remove_image');
        $mode = $request->input('image_mode', 'upload');

        if ($remove) {
            $data['image'] = null;
        } elseif ($mode === 'upload' && $request->hasFile('image_file')) {
            $data['image'] = $this->storeUploadedImage($request->file('image_file'));
        } elseif ($mode === 'picker' && $request->filled('image')) {
            $data['image'] = (int) $request->input('image');
        } else {
            // Nothing changed — don't overwrite existing value
            unset($data['image']);
        }

        // Don't pass these helper fields to create()/update()
        unset($data['image_mode'], $data['image_file'], $data['remove_image']);

        return $data;
    }

    private function storeUploadedImage(UploadedFile $file): int
    {
        // ---- Capture metadata FIRST, while the temp file still exists ----
        $extension = strtolower($file->getClientOriginalExtension());
        $original = $file->getClientOriginalName();
        $size = $file->getSize();                  // must be BEFORE move()
        $filename = Str::random(20).'.'.$extension;
        $publicDir = 'uploads/file-managers';

        // ---- Now move it (temp file is consumed here) ----
        $file->move(public_path($publicDir), $filename);

        // ---- Persist to the file_managers table ----
        $record = FileManager::create([
            'file_original_name' => $original,
            'media_path' => $publicDir.'/'.$filename,
            'alt_text' => null,
            'file_size' => $size,
            'file_extension' => $extension,
            'type' => FileManager::TYPE_IMAGE,
            'storage_type' => FileManager::STORAGE_LOCAL,
            // created_by / last_updated_by auto-filled in booted()
        ]);

        return $record->id;
    }
}
