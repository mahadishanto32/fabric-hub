<?php

namespace App\Http\Controllers;

use App\Models\Marquee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MarqueeController extends Controller
{
    public function index()
    {
        $marquees = Marquee::withCount('items')->latest()->paginate(10);

        return view('admin.marquees.index', compact('marquees'));
    }

    public function create()
    {
        return view('admin.marquees.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($data) {
            $marquee = Marquee::create([
                'name' => $data['name'],
                'text_color' => $data['text_color'],
                'speed' => $data['speed'],
            ]);

            $marquee->items()->createMany($data['items']);
        });

        return redirect()->route('admin.marquees.index')
            ->with('success', 'Marquee created successfully.');
    }

    public function show(Marquee $marquee)
    {
        $marquee->load('items');

        return view('admin.marquees.show', compact('marquee'));
    }

    public function edit(Marquee $marquee)
    {
        $marquee->load('items');

        return view('admin.marquees.edit', compact('marquee'));
    }

    public function update(Request $request, Marquee $marquee): RedirectResponse
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($marquee, $data) {
            $marquee->update([
                'name' => $data['name'],
                'text_color' => $data['text_color'],
                'speed' => $data['speed'],
            ]);

            // Replace items with the submitted set
            $marquee->items()->delete();
            $marquee->items()->createMany($data['items']);
        });

        return redirect()->route('admin.marquees.index')
            ->with('success', 'Marquee updated successfully.');
    }

    public function destroy(Marquee $marquee): RedirectResponse
    {
        $marquee->delete(); // items removed by cascadeOnDelete

        return redirect()->route('admin.marquees.index')
            ->with('success', 'Marquee deleted successfully.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'text_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'speed' => ['required', 'integer', 'min:1', 'max:100'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.text' => ['required', 'string', 'max:255'],
            'items.*.link' => ['nullable', 'url', 'max:2048'],
        ]);

        // Re-index and keep only the item columns
        $data['items'] = collect($data['items'])
            ->map(fn ($item) => [
                'text' => $item['text'],
                'link' => $item['link'] ?? null,
            ])
            ->values()
            ->all();

        return $data;
    }
}
