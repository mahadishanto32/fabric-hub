<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\FileManager;
use App\Models\Material;
use App\Models\Product;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    private const PER_PAGE = 12;

    /** /shop  (supports ?category=slug&material=slug&q=&min=&max=&sort=&stock=&colour=&gsm=) */
    public function index(Request $request)
    {
        $categories = $this->categories();
        $materials = $this->materials();

        $activeCategory = $request->filled('category')
            ? $categories->firstWhere('slug', $request->query('category')) : null;
        $activeMaterial = $request->filled('material')
            ? $materials->firstWhere('slug', $request->query('material')) : null;

        $query = Product::query()->with(['category:id,name,slug', 'material:id,name,slug']);

        if ($activeCategory) {
            $query->where('category_id', $activeCategory->id);
        }
        if ($activeMaterial) {
            $query->where('material_id', $activeMaterial->id);
        }

        $products = $this->applyListing($query, $request)
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('frontend.shop.index', compact(
            'products', 'categories', 'materials', 'activeCategory', 'activeMaterial'
        ));
    }

    /** /category/{slug} */
    public function category(Request $request, string $slug)
    {
        $category = Category::with('imageFile')
            ->where('active', true)
            ->where('slug', $slug)
            ->firstOrFail();

        $query = Product::query()
            ->with(['category:id,name,slug', 'material:id,name,slug'])
            ->where('category_id', $category->id);

        // Materials that actually exist inside this category (for filter chips)
        $materialIds = Product::where('category_id', $category->id)
            ->whereNotNull('material_id')->distinct()->pluck('material_id');
        $materials = Material::active()->whereIn('id', $materialIds)->orderBy('name')->get();

        $activeMaterial = $request->filled('material')
            ? $materials->firstWhere('slug', $request->query('material')) : null;
        if ($activeMaterial) {
            $query->where('material_id', $activeMaterial->id);
        }

        $products = $this->applyListing($query, $request)
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        $categories = $this->categories();

        return view('frontend.shop.category-by-product', compact(
            'category', 'products', 'materials', 'activeMaterial', 'categories'
        ));
    }

    /** /material/{slug} */
    public function material(Request $request, string $slug)
    {
        $material = Material::active()->where('slug', $slug)->firstOrFail();
        $material->image_url = $this->materialImageUrl($material);

        $query = Product::query()
            ->with(['category:id,name,slug', 'material:id,name,slug'])
            ->where('material_id', $material->id);

        // Categories that actually exist inside this material (for filter chips)
        $categoryIds = Product::where('material_id', $material->id)
            ->whereNotNull('category_id')->distinct()->pluck('category_id');
        $categories = Category::where('active', true)->whereIn('id', $categoryIds)->orderBy('name')->get();

        $activeCategory = $request->filled('category')
            ? $categories->firstWhere('slug', $request->query('category')) : null;
        if ($activeCategory) {
            $query->where('category_id', $activeCategory->id);
        }

        $products = $this->applyListing($query, $request)
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        $materials = $this->materials();

        return view('frontend.shop.material-by-product', compact(
            'material', 'products', 'categories', 'activeCategory', 'materials'
        ));
    }

    /* -----------------------------------------------------------
     | Helpers
     | ----------------------------------------------------------- */

    /** Search, price range, stock filter, attribute filters and sorting shared by all 3 pages. */
    private function applyListing(Builder $query, Request $request): Builder
    {
        if ($q = trim((string) $request->query('q'))) {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                    ->orWhere('sku', 'like', "%{$q}%")
                    ->orWhere('product_code', 'like', "%{$q}%");
            });
        }

        if (is_numeric($request->query('min'))) {
            $query->where('sale_price', '>=', (float) $request->query('min'));
        }
        if (is_numeric($request->query('max'))) {
            $query->where('sale_price', '<=', (float) $request->query('max'));
        }

        if ($request->boolean('in_stock')) {
            $query->where('stock_type', '!=', 'Out of Stock');
        }

        $this->applyAttributeFilters($query, $request);

        match ($request->query('sort')) {
            'price_asc' => $query->orderBy('sale_price'),
            'price_desc' => $query->orderByDesc('sale_price'),
            'name_asc' => $query->orderBy('name'),
            'name_desc' => $query->orderByDesc('name'),
            'latest' => $query->latest('id'),
            default => $query->orderBy('serial')->latest('id'),
        };

        return $query;
    }

    /**
     * Filter products by variant attribute options (Colour, GSM, ...).
     *
     * A product matches when it has a variant that carries every selected option,
     * so selecting Red + 170 GSM returns only fabrics available in that combination.
     *
     * The filter key identifies the attribute ("colour" -> the Colour attribute)
     * and the filter value identifies the option within it ("Red").
     */
    private function applyAttributeFilters(Builder $query, Request $request): void
    {
        $filters = collect(['colour', 'gsm'])
            ->map(fn (string $key) => trim((string) $request->query($key)))
            ->filter()
            ->all();

        if ($filters === []) {
            return;
        }

        $query->where(function (Builder $variantQuery) use ($filters) {
            $variantQuery->whereHas('variants', function (Builder $v) use ($filters) {
                foreach ($filters as $key => $value) {
                    $v->whereHas('attributeOptions', function (Builder $opt) use ($key, $value) {
                        // The option must belong to the requested attribute ...
                        $opt->whereHas('attribute', function (Builder $attr) use ($key) {
                            $attr->where('slug', $key)
                                ->orWhere('name', $this->attributeLabel($key));
                        });

                        // ... and be the requested option within that attribute.
                        // GSM options are stored with a tolerance suffix ("170 (±5%)"),
                        // so compare on the leading numeric part as well.
                        $opt->where('value', $value)
                            ->orWhere('value', 'like', $value.'%');
                    });
                }
            });
        });
    }

    /** Friendly attribute label used when matching the option's owning attribute by name. */
    private function attributeLabel(string $key): string
    {
        return match ($key) {
            'colour' => 'Colour',
            'gsm' => 'GSM',
            default => ucfirst($key),
        };
    }

    private function categories()
    {
        return Category::with('imageFile')
            ->where('active', true)
            ->orderBy('name')
            ->get();
    }

    /** Active materials with a resolved ->image_url attribute. */
    private function materials()
    {
        $materials = Material::active()->orderBy('name')->get();

        // Material.image may hold a FileManager id or a direct path: support both.
        $ids = $materials->pluck('image')->filter(fn ($v) => is_numeric($v))->all();
        $files = $ids ? FileManager::whereIn('id', $ids)->get()->keyBy('id') : collect();

        return $materials->each(function (Material $m) use ($files) {
            $m->image_url = $this->resolveImage($m->image, $files);
        });
    }

    private function materialImageUrl(Material $material): ?string
    {
        $files = is_numeric($material->image)
            ? FileManager::where('id', $material->image)->get()->keyBy('id')
            : collect();

        return $this->resolveImage($material->image, $files);
    }

    private function resolveImage($value, $files): ?string
    {
        if (blank($value)) {
            return null;
        }
        if (is_numeric($value)) {
            return $files->get((int) $value)?->url;
        }

        return filter_var($value, FILTER_VALIDATE_URL) ? $value : asset($value);
    }
}
