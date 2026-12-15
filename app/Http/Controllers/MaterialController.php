<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MaterialController extends Controller
{
    public function index(Request $request)
    {
        $materials = Material::query()
            ->when($request->filled('search'), function ($q) use ($request) {
                $s = $request->input('search');
                $q->where(fn ($w) => $w->where('name', 'like', "%{$s}%")
                    ->orWhere('slug', 'like', "%{$s}%"));
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status'))
            )
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.materials.index', compact('materials'));
    }

    public function create()
    {
        return view('admin.materials.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateRequest($request);
        $validated['slug'] = $validated['slug'] ?: Str::slug($validated['name']);

        // Normalize image path if a full URL was submitted
        if (! empty($validated['image'])) {
            $validated['image'] = $this->normalizeImagePath($validated['image']);
        }

        Material::create($validated);

        return redirect()
            ->route('admin.materials.index')
            ->with('success', 'Material created successfully.');
    }

    public function edit(Material $material)
    {
        return view('admin.materials.edit', compact('material'));
    }

    public function update(Request $request, Material $material)
    {
        $validated = $this->validateRequest($request, $material);
        $validated['slug'] = $validated['slug'] ?: Str::slug($validated['name']);

        // Normalize image path if a full URL was submitted
        if (array_key_exists('image', $validated)) {
            $validated['image'] = $validated['image']
                ? $this->normalizeImagePath($validated['image'])
                : null;
        }

        $material->update($validated);

        return redirect()
            ->route('admin.materials.index')
            ->with('success', 'Material updated successfully.');
    }

    public function destroy(Material $material)
    {
        $material->delete();

        return redirect()
            ->route('admin.materials.index')
            ->with('success', 'Material deleted successfully.');
    }

    protected function validateRequest(Request $request, ?Material $material = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable', 'string', 'max:255',
                Rule::unique('materials', 'slug')->ignore($material?->id),
            ],
            'image' => ['nullable', 'string', 'max:10240'], // path from File Manager
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);
    }

    /**
     * Convert a full URL or absolute path into the relative path
     * that is stored in the `image` column
     * (e.g. "uploads/file-managers/xxx.jpg")
     */
    private function normalizeImagePath(string $value): string
    {
        $path = ltrim(parse_url($value, PHP_URL_PATH) ?: $value, '/');

        // Prefer the standard relative path used by File Manager
        if (Str::startsWith($path, 'uploads/file-managers/')) {
            return $path;
        }

        // Fallback – keep whatever was submitted
        return $path;
    }
}
