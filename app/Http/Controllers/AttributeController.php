<?php

namespace App\Http\Controllers;

use App\Models\Attribute;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AttributeController extends Controller
{
    private const TYPES = ['select', 'text', 'number'];

    public function index(Request $request): View
    {
        $attributes = Attribute::query()
            ->withCount(['options', 'products'])
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%'.$request->string('search')->trim().'%';
                $q->where(fn ($w) => $w->where('name', 'like', $term)->orWhere('slug', 'like', $term));
            })
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->input('type')))
            ->when($request->filled('is_variant'), fn ($q) => $q->where('is_variant', $request->input('is_variant') === '1'))
            ->ordered()
            ->paginate(15)
            ->withQueryString();

        return view('admin.attribute.index', [
            'attributes' => $attributes,
            'types' => self::TYPES,
        ]);
    }

    public function create(): View
    {
        return view('admin.attribute.create', ['types' => self::TYPES]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['name']);

        Attribute::create($data);

        return redirect()->route('admin.attributes.index')
            ->with('success', 'Attribute created successfully.');
    }

    public function edit(Attribute $attribute): View
    {
        $attribute->loadCount(['options', 'products']);

        return view('admin.attribute.edit', [
            'attribute' => $attribute,
            'types' => self::TYPES,
        ]);
    }

    public function update(Request $request, Attribute $attribute): RedirectResponse
    {
        $data = $this->validated($request, $attribute);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['name'], $attribute->id);

        $attribute->update($data);

        return redirect()->route('admin.attributes.index')
            ->with('success', 'Attribute updated successfully.');
    }

    public function destroy(Attribute $attribute): RedirectResponse
    {
        if ($attribute->products()->exists()) {
            return redirect()->route('admin.attributes.index')
                ->with('error', "Cannot delete \"{$attribute->name}\" because it is used by products.");
        }

        $attribute->options()->reorder()->delete();
        $attribute->delete();

        return redirect()->route('admin.attributes.index')
            ->with('success', 'Attribute deleted successfully.');
    }

    /* ---------------------------------------------------------- */

    private function validated(Request $request, ?Attribute $attribute = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('attributes', 'slug')->ignore($attribute?->id),
            ],
            'type' => ['required', Rule::in(self::TYPES)],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['slug'] = $validated['slug'] ?? null;
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $validated['is_variant'] = $request->boolean('is_variant');

        return $validated;
    }

    private function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'attribute';
        $slug = $base;
        $i = 2;

        while (Attribute::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
