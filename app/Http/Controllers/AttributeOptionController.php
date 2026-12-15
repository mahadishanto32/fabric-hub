<?php

namespace App\Http\Controllers;

use App\Models\Attribute;
use App\Models\AttributeOption;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AttributeOptionController extends Controller
{
    public function index(Request $request): View
    {
        $options = AttributeOption::query()
            ->with('attribute:id,name,slug')
            ->withCount('variants')
            ->when($request->filled('search'), fn ($q) => $q->where('value', 'like', '%'.trim($request->input('search')).'%'))
            ->when($request->filled('attribute_id'), fn ($q) => $q->where('attribute_id', $request->input('attribute_id')))
            ->orderBy('attribute_id')
            ->ordered()
            ->paginate(15)
            ->withQueryString();

        return view('admin.attribute-option.index', [
            'options' => $options,
            'attributes' => Attribute::ordered()->get(['id', 'name']),
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.attribute-option.create', [
            'attributes' => Attribute::ordered()->get(['id', 'name']),
            'selectedAttribute' => $request->integer('attribute_id') ?: null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        AttributeOption::create($data);

        return redirect()->route('admin.attribute-options.index', ['attribute_id' => $data['attribute_id']])
            ->with('success', 'Attribute option created successfully.');
    }

    public function edit(AttributeOption $attributeOption): View
    {
        $attributeOption->loadCount('variants');

        $meta = $attributeOption->meta ?? [];
        $hex = $meta['hex'] ?? null;
        unset($meta['hex']);

        return view('admin.attribute-option.edit', [
            'option' => $attributeOption,
            'attributes' => Attribute::ordered()->get(['id', 'name']),
            'hex' => $hex,
            'extraMeta' => $meta ? json_encode($meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : '',
        ]);
    }

    public function update(Request $request, AttributeOption $attributeOption): RedirectResponse
    {
        $data = $this->validated($request, $attributeOption);

        $attributeOption->update($data);

        return redirect()->route('admin.attribute-options.index', ['attribute_id' => $attributeOption->attribute_id])
            ->with('success', 'Attribute option updated successfully.');
    }

    public function destroy(AttributeOption $attributeOption): RedirectResponse
    {
        $attributeId = $attributeOption->attribute_id;

        if ($attributeOption->variants()->exists()) {
            return redirect()->route('admin.attribute-options.index', ['attribute_id' => $attributeId])
                ->with('error', "Cannot delete \"{$attributeOption->value}\" because it is used by product variants.");
        }

        $attributeOption->delete();

        return redirect()->route('admin.attribute-options.index', ['attribute_id' => $attributeId])
            ->with('success', 'Attribute option deleted successfully.');
    }

    /* ---------------------------------------------------------- */

    private function validated(Request $request, ?AttributeOption $option = null): array
    {
        $validated = $request->validate([
            'attribute_id' => ['required', 'integer', 'exists:attributes,id'],
            'value' => [
                'required', 'string', 'max:255',
                Rule::unique('attribute_options', 'value')
                    ->where('attribute_id', $request->input('attribute_id'))
                    ->ignore($option?->id),
            ],
            'hex' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'meta_json' => ['nullable', 'string', function ($attr, $value, $fail) {
                if (trim((string) $value) === '') {
                    return;
                }
                $decoded = json_decode($value, true);
                if (json_last_error() !== JSON_ERROR_NONE || ! is_array($decoded)) {
                    $fail('Extra meta must be a valid JSON object, e.g. {"label": "Navy"}.');
                }
            }],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ], [
            'value.unique' => 'This attribute already has an option with that value.',
            'hex.regex' => 'Color must be a hex value like #FF5733.',
        ]);

        $meta = trim((string) ($validated['meta_json'] ?? '')) !== ''
            ? json_decode($validated['meta_json'], true)
            : [];

        if (! empty($validated['hex'])) {
            $meta['hex'] = strtolower($validated['hex']);
        }

        return [
            'attribute_id' => $validated['attribute_id'],
            'value' => $validated['value'],
            'meta' => $meta ?: null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ];
    }
}
