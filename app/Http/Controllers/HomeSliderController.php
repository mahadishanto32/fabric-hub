<?php

namespace App\Http\Controllers;

use App\Models\HomeSlider;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class HomeSliderController extends Controller
{
    public function index()
    {
        $sliders = HomeSlider::withCount('items')->orderBy('serial')->paginate(15);

        return view('admin.home-sliders.index', compact('sliders'));
    }

    public function create()
    {
        return view('admin.home-sliders.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->makeSlug($data['slug'] ?? null, $data['name']);

        HomeSlider::create($data);

        return redirect()->route('admin.home-sliders.index')->with('success', 'Home slider created.');
    }

    public function show(HomeSlider $homeSlider)
    {
        $homeSlider->load('items.mediaFile');

        return view('admin.home-sliders.show', ['slider' => $homeSlider]);
    }

    public function edit(HomeSlider $homeSlider)
    {
        return view('admin.home-sliders.edit', ['slider' => $homeSlider]);
    }

    public function update(Request $request, HomeSlider $homeSlider)
    {
        $data = $this->validated($request, $homeSlider->id);
        $data['slug'] = $this->makeSlug($data['slug'] ?? null, $data['name'], $homeSlider->id);

        $homeSlider->update($data);

        return redirect()->route('admin.home-sliders.index')->with('success', 'Home slider updated.');
    }

    public function destroy(HomeSlider $homeSlider)
    {
        $homeSlider->delete(); // items are removed by cascade; files in File Manager are kept

        return redirect()->route('admin.home-sliders.index')->with('success', 'Home slider deleted.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('home_sliders', 'slug')->ignore($ignoreId)],
            'description' => ['nullable', 'string'],
            'serial' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]) + ['serial' => 0];
    }

    private function makeSlug(?string $slug, string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($slug ?: $name);
        $slug = $base;
        $i = 1;
        while (HomeSlider::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
