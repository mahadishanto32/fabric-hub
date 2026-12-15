<?php

namespace App\Http\Controllers;

use App\Models\Attribute;
use App\Models\AttributeOption;
use App\Models\Category;
use App\Models\FileManager;
use App\Models\Material;
use App\Models\Product;
use App\Models\ProductAttributeOptionImage;
use App\Models\ProductVariant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class ProductController extends Controller
{
    /** Relative to public/ — every image of this module lives here. */
    private const UPLOAD_DIR = 'uploads/file-managers';

    private const STOCK_TYPES = ['In Stock', 'Out of Stock', 'Pre Order'];

    private const DELIVERY_TYPES = ['paid', 'free'];

    private const IMAGE_RULES = ['image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'];

    /** Files written during this request (cleaned up if saving fails). */
    private array $createdPaths = [];

    /** Files that are no longer used (removed after a successful save). */
    private array $obsoletePaths = [];

    /* -----------------------------------------------------------
     | Index
     ----------------------------------------------------------- */
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search'));

        $products = Product::with(['category', 'material'])
            ->withCount('variants')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%")
                        ->orWhere('product_code', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('category_id'), fn ($q) => $q->where('category_id', $request->category_id))
            ->when($request->filled('material_id'), fn ($q) => $q->where('material_id', $request->material_id))
            ->when($request->filled('stock_type'), fn ($q) => $q->where('stock_type', $request->stock_type))
            ->when($request->filled('is_featured'), fn ($q) => $q->where('is_featured', (bool) $request->is_featured))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(['id', 'name']),
            'materials' => Material::orderBy('name')->get(['id', 'name']),
            'stockTypes' => self::STOCK_TYPES,
        ]);
    }

    /* -----------------------------------------------------------
     | Create / Store
     ----------------------------------------------------------- */
    public function create(): View
    {
        return view('admin.products.create', $this->formData(new Product));
    }

    public function store(Request $request): RedirectResponse
    {
        return $this->persist($request, new Product);
    }

    /* -----------------------------------------------------------
     | Show
     ----------------------------------------------------------- */
    public function show(Product $product): View
    {
        $product->load([
            'category',
            'material',
            'creator',
            'updater',
            'productAttributes.options',
            'variants.attributeOptions.attribute',
            'optionImages.attributeOption',
            'optionImages.attribute',
        ]);

        return view('admin.products.show', compact('product'));
    }

    /* -----------------------------------------------------------
     | Edit / Update
     ----------------------------------------------------------- */
    public function edit(Product $product): View
    {
        return view('admin.products.edit', $this->formData($product));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        return $this->persist($request, $product);
    }

    /* -----------------------------------------------------------
     | Destroy
     ----------------------------------------------------------- */
    public function destroy(Product $product): RedirectResponse
    {
        $product->load(['variants', 'optionImages']);

        $paths = array_filter(array_merge(
            [$product->featured_image],
            $product->gallery_images ?? [],
            $product->variants->pluck('image')->all(),
            $product->optionImages->pluck('front_image')->all(),
            $product->optionImages->pluck('back_image')->all(),
        ));

        try {
            DB::transaction(function () use ($product) {
                foreach ($product->variants as $variant) {
                    $variant->attributeOptions()->detach();
                    $variant->delete();
                }
                $product->optionImages()->delete();
                $product->productAttributes()->detach();
                $product->delete();
            });
        } catch (Throwable $e) {
            report($e);

            return redirect()->route('admin.products.index')
                ->with('error', 'This product could not be deleted. It may be used by orders or other records.');
        }

        foreach (array_unique($paths) as $path) {
            $this->deleteImage($path);
        }

        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
    }

    /* -----------------------------------------------------------
     | Next SKU suggestion (used by the form while typing the name)
     ----------------------------------------------------------- */
    public function nextSku(Request $request): JsonResponse
    {
        $sku = $this->generateSku(
            (string) $request->query('name', ''),
            $request->integer('exclude') ?: null
        );

        return response()->json(['sku' => $sku]);
    }

    /* -----------------------------------------------------------
     | CKEditor 5 image upload (SimpleUploadAdapter)
     ----------------------------------------------------------- */
    public function editorUpload(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'upload' => array_merge(['required'], self::IMAGE_RULES),
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => ['message' => $validator->errors()->first('upload')]], 422);
        }

        $path = $this->storeImage($request->file('upload'));

        return response()->json(['url' => asset($path)]);
    }

    /* ===========================================================
     | Internals
     =========================================================== */

    /**
     * "Cotton T-Shirt" -> CTS-01, next product with the same initials -> CTS-02.
     * Initials come from the words of the name (ASCII transliteration, max 5 letters).
     */
    private function generateSku(string $name, ?int $ignoreId = null): string
    {
        $words = preg_split('/[^A-Za-z0-9]+/', Str::ascii($name), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $prefix = collect($words)
            ->map(fn ($w) => strtoupper($w[0]))
            ->take(5)
            ->implode('') ?: 'PRD';

        $pattern = '/^'.preg_quote($prefix, '/').'-(\d+)$/';

        $max = Product::where('sku', 'like', $prefix.'-%')
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->pluck('sku')
            ->map(fn ($sku) => preg_match($pattern, $sku, $m) ? (int) $m[1] : 0)
            ->max() ?? 0;

        return sprintf('%s-%02d', $prefix, $max + 1);
    }

    private function formData(Product $product): array
    {
        $allAttributes = Attribute::with('options')->ordered()->get();

        $variantData = $product->exists
            ? $product->variants()->with('attributeOptions')->orderBy('id')->get()->map(fn ($v) => [
                'id' => $v->id,
                'sku' => $v->sku,
                'quantity' => $v->quantity,
                'price' => $v->price,
                'active' => $v->active ? '1' : '0',
                'image_url' => $v->image ? asset($v->image) : null,
                // attribute_id => option_id
                'options' => $v->attributeOptions->pluck('id', 'attribute_id')->all(),
            ])->values()->all()
            : [];

        return [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(['id', 'name']),
            'materials' => Material::orderBy('name')->get(['id', 'name']),
            'allAttributes' => $allAttributes,
            'selectedAttributeIds' => $product->exists
                ? $product->productAttributes()->pluck('attributes.id')->all()
                : [],
            'variantData' => $variantData,
            'optionImages' => $product->exists
                ? $product->optionImages()->get()->mapWithKeys(fn ($r) => [
                    $r->attribute_option_id => [
                        'front_image' => $r->front_image,
                        'back_image' => $r->back_image,
                    ],
                ])->all()
                : [],
            'stockTypes' => self::STOCK_TYPES,
            'deliveryTypes' => self::DELIVERY_TYPES,
        ];
    }

    private function validateRequest(Request $request, Product $product): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            // Optional: generated from the name when left blank.
            'sku' => ['nullable', 'string', 'max:255', Rule::unique('products', 'sku')->ignore($product->id)],
            'product_code' => ['nullable', 'string', 'max:255'],
            'serial' => ['nullable', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'material_id' => ['nullable', 'exists:materials,id'],
            'sale_price' => ['required', 'numeric', 'min:0'],
            'previous_price' => ['nullable', 'numeric', 'min:0'],
            'purchase_price' => ['nullable', 'numeric', 'min:0'],
            'quantity' => ['nullable', 'integer', 'min:0'],
            'minimum_order_quantity' => ['nullable', 'integer', 'min:1'],
            'maxium_order_quantity' => ['nullable', 'integer', 'min:1'],
            'stock_type' => ['required', Rule::in(self::STOCK_TYPES)],
            'delivery_type' => ['required', Rule::in(self::DELIVERY_TYPES)],
            'is_featured' => ['nullable', 'boolean'],
            'short_description' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'size_chart' => ['nullable', 'string'],

            'featured_image' => array_merge([$product->exists ? 'nullable' : 'required'], self::IMAGE_RULES),
            'gallery_images' => ['nullable', 'array'],
            'gallery_images.*' => self::IMAGE_RULES,
            'remove_gallery' => ['nullable', 'array'],
            'remove_gallery.*' => ['string'],

            'attribute_ids' => ['nullable', 'array'],
            'attribute_ids.*' => ['integer', 'exists:attributes,id'],

            'option_images' => ['nullable', 'array'],
            'option_images.*' => ['nullable', 'array'],
            'option_images.*.front_image' => array_merge(['nullable'], self::IMAGE_RULES),
            'option_images.*.back_image' => array_merge(['nullable'], self::IMAGE_RULES),
            'remove_option_images' => ['nullable', 'array'],

            'variants' => ['nullable', 'array'],
            'variants.*.id' => ['nullable', 'integer'],
            'variants.*.sku' => ['required', 'string', 'max:255'],
            'variants.*.quantity' => ['nullable', 'integer', 'min:0'],
            'variants.*.price' => ['required', 'numeric', 'min:0'],
            'variants.*.active' => ['nullable', 'boolean'],
            'variants.*.options' => ['nullable', 'array'],
            'variants.*.options.*' => ['nullable', 'integer', 'exists:attribute_options,id'],
            'variants.*.image' => self::IMAGE_RULES,
            'variants.*.remove_image' => ['nullable', 'boolean'],
        ];

        $messages = [
            'variants.*.sku.required' => 'Each variant needs a SKU.',
            'variants.*.price.required' => 'Each variant needs a price.',
        ];

        $data = $request->validate($rules, $messages);

        $min = $data['minimum_order_quantity'] ?? null;
        $max = $data['maxium_order_quantity'] ?? null;
        if ($min !== null && $max !== null && (int) $max < (int) $min) {
            throw ValidationException::withMessages([
                'maxium_order_quantity' => 'Maximum order quantity must be greater than or equal to the minimum.',
            ]);
        }

        // Blank SKU -> generate one (CTS-01 style).
        if (blank($data['sku'] ?? null)) {
            $data['sku'] = $this->generateSku($data['name'], $product->id);
        }

        return $data;
    }

    /** Variant SKUs must be unique inside the form and in the database. */
    private function validateVariantSkus(Request $request): void
    {
        $seen = [];
        foreach ($request->input('variants', []) as $i => $row) {
            $sku = strtoupper(trim($row['sku'] ?? ''));

            if (isset($seen[$sku])) {
                throw ValidationException::withMessages(["variants.$i.sku" => "Variant SKU {$sku} is used more than once."]);
            }
            $seen[$sku] = true;

            $taken = ProductVariant::where('sku', $sku)
                ->when(! empty($row['id']), fn ($q) => $q->where('id', '!=', (int) $row['id']))
                ->exists();

            if ($taken) {
                throw ValidationException::withMessages(["variants.$i.sku" => "Variant SKU {$sku} already exists."]);
            }
        }
    }

    private function persist(Request $request, Product $product): RedirectResponse
    {
        $isNew = ! $product->exists;

        $data = $this->validateRequest($request, $product);
        $this->validateVariantSkus($request);

        try {
            DB::transaction(function () use ($request, $product, $data, $isNew) {
                $product->fill(Arr::only($data, [
                    'name', 'sku', 'product_code', 'serial',
                    'category_id', 'material_id',
                    'sale_price', 'previous_price', 'purchase_price',
                    'quantity', 'minimum_order_quantity', 'maxium_order_quantity',
                    'stock_type', 'delivery_type',
                    'short_description', 'description', 'size_chart',
                ]));
                $product->is_featured = $request->boolean('is_featured');

                if ($isNew) {
                    $product->created_by = auth()->id();
                }
                $product->last_updated_by = auth()->id();

                // Featured image
                if ($request->hasFile('featured_image')) {
                    $this->obsoletePaths[] = $product->featured_image;
                    $product->featured_image = $this->storeImage($request->file('featured_image'), $product->name);
                }

                // Gallery
                $gallery = $product->gallery_images ?? [];
                $remove = array_values(array_intersect($request->input('remove_gallery', []), $gallery));
                $gallery = array_values(array_diff($gallery, $remove));
                array_push($this->obsoletePaths, ...$remove);

                foreach ($request->file('gallery_images', []) as $file) {
                    $gallery[] = $this->storeImage($file, $product->name);
                }
                $product->gallery_images = $gallery ?: null;

                $product->save();

                $attributeIds = array_map('intval', $request->input('attribute_ids', []));
                $product->productAttributes()->sync($attributeIds);

                $this->syncOptionImages($request, $product, $attributeIds);
                $this->syncVariants($request, $product, $attributeIds);

                // With variants, the product quantity is always the sum of the variant quantities.
                if ($product->variants()->exists()) {
                    $product->quantity = (int) $product->variants()->sum('quantity');
                    $product->save();
                }
            });
        } catch (Throwable $e) {
            report($e);
            $this->cleanupCreated();

            return back()->withInput()->with('error', 'The product could not be saved: '.$e->getMessage());
        }

        foreach (array_unique(array_filter($this->obsoletePaths)) as $path) {
            $this->deleteImage($path);
        }

        return redirect()->route('admin.products.show', $product)
            ->with('success', $isNew ? 'Product created successfully.' : 'Product updated successfully.');
    }

    /** Images per attribute option (e.g. a photo for each colour). */
    private const OPTION_IMAGE_FIELDS = [
        'front_image' => 'front',
        'back_image' => 'back',
    ];

    /** Front + back image per attribute option (e.g. a photo of each colour). */
    private function syncOptionImages(Request $request, Product $product, array $attributeIds): void
    {
        $options = AttributeOption::whereIn('attribute_id', $attributeIds)->get()->keyBy('id');

        // Attributes that were un-ticked: drop their images.
        $stale = ProductAttributeOptionImage::where('product_id', $product->id)
            ->whereNotIn('attribute_id', $attributeIds ?: [0])
            ->get();
        foreach ($stale as $row) {
            $this->obsoletePaths[] = $row->front_image;
            $this->obsoletePaths[] = $row->back_image;
            $row->delete();
        }

        $uploads = $request->file('option_images', []);
        $removals = $request->input('remove_option_images', []);

        $optionIds = array_unique(array_map('intval', array_merge(
            array_keys($uploads),
            array_keys($removals)
        )));

        foreach ($optionIds as $optionId) {
            $option = $options->get($optionId);
            if (! $option) {
                continue;
            }

            $row = ProductAttributeOptionImage::firstOrNew([
                'product_id' => $product->id,
                'attribute_option_id' => $option->id,
            ]);
            $row->attribute_id = $option->attribute_id;

            foreach (self::OPTION_IMAGE_FIELDS as $field => $label) {
                $file = $uploads[$optionId][$field] ?? null;

                if ($file instanceof UploadedFile) {
                    if ($row->{$field}) {
                        $this->obsoletePaths[] = $row->{$field};
                    }
                    $row->{$field} = $this->storeImage($file, "{$product->name} {$option->value} {$label}");
                } elseif (! empty($removals[$optionId][$field]) && $row->{$field}) {
                    $this->obsoletePaths[] = $row->{$field};
                    $row->{$field} = null;
                }
            }

            // Nothing left for this option -> remove the row.
            if (! $row->front_image && ! $row->back_image) {
                if ($row->exists) {
                    $row->delete();
                }

                continue;
            }

            $row->save();
        }
    }

    private function syncVariants(Request $request, Product $product, array $attributeIds): void
    {
        $existing = $product->variants()->get()->keyBy('id');
        $validOptionIds = AttributeOption::whereIn('attribute_id', $attributeIds)->pluck('id')->map(fn ($id) => (int) $id)->all();
        $keep = [];

        foreach ($request->input('variants', []) as $i => $row) {
            $variant = ! empty($row['id']) ? $existing->get((int) $row['id']) : null;

            $payload = [
                'sku' => strtoupper(trim($row['sku'])),
                'quantity' => (int) ($row['quantity'] ?? 0),
                'price' => $row['price'],
                'active' => filter_var($row['active'] ?? false, FILTER_VALIDATE_BOOLEAN),
            ];

            $file = $request->file("variants.$i.image");
            if ($file instanceof UploadedFile) {
                if ($variant) {
                    $this->obsoletePaths[] = $variant->image;
                }
                $payload['image'] = $this->storeImage($file, $product->name.' '.$payload['sku']);
            } elseif ($variant && filter_var($row['remove_image'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
                $this->obsoletePaths[] = $variant->image;
                $payload['image'] = null;
            }

            if ($variant) {
                $variant->update($payload);
            } else {
                $variant = $product->variants()->create($payload);
            }
            $keep[] = $variant->id;

            $optionIds = collect($row['options'] ?? [])
                ->filter()
                ->map(fn ($id) => (int) $id)
                ->filter(fn ($id) => in_array($id, $validOptionIds, true))
                ->values()
                ->all();
            $variant->attributeOptions()->sync($optionIds);
        }

        // Variants removed from the form
        foreach ($existing->except($keep) as $variant) {
            $this->obsoletePaths[] = $variant->image;
            $variant->attributeOptions()->detach();
            $variant->delete();
        }
    }

    /* -----------------------------------------------------------
     | File helpers — public/uploads/file-managers + file_managers table
     ----------------------------------------------------------- */

    private function storeImage(UploadedFile $file, ?string $alt = null): string
    {
        $dir = public_path(self::UPLOAD_DIR);
        if (! File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $originalName = $file->getClientOriginalName();
        $extension = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension());
        $size = $file->getSize();
        $base = Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) ?: 'file';
        $filename = Str::limit($base, 60, '').'-'.Str::random(8).'.'.$extension;

        $file->move($dir, $filename);

        $path = self::UPLOAD_DIR.'/'.$filename;

        FileManager::create([
            'file_original_name' => $originalName,
            'media_path' => $path,
            'alt_text' => $alt,
            'file_size' => $size,
            'file_extension' => $extension,
            'type' => FileManager::TYPE_IMAGE,
            'storage_type' => FileManager::STORAGE_LOCAL,
        ]);

        $this->createdPaths[] = $path;

        return $path;
    }

    /** Remove the physical file and its file_managers row, unless another product record still uses it. */
    private function deleteImage(?string $path): void
    {
        if (! $path || $this->isReferenced($path)) {
            return;
        }

        FileManager::where('media_path', $path)->get()->each->delete();

        $full = public_path($path);
        if (File::exists($full)) {
            File::delete($full);
        }
    }

    private function isReferenced(string $path): bool
    {
        return Product::where('featured_image', $path)->exists()
            || Product::whereJsonContains('gallery_images', $path)->exists()
            || ProductVariant::where('image', $path)->exists()
            || ProductAttributeOptionImage::where('front_image', $path)->exists()
            || ProductAttributeOptionImage::where('back_image', $path)->exists();
    }

    private function cleanupCreated(): void
    {
        foreach ($this->createdPaths as $path) {
            FileManager::where('media_path', $path)->get()->each->delete();
            File::delete(public_path($path));
        }
        $this->createdPaths = [];
    }
}
