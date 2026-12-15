<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        // ---- Hero slider: first active slider, its active image items in order
        $slider = DB::table('home_sliders')
            ->where('status', 'active')
            ->orderBy('serial')
            ->first();

        $slides = $slider
            ? DB::table('home_slider_items as i')
                ->join('file_managers as f', 'f.id', '=', 'i.media_file')
                ->where('i.home_slider_id', $slider->id)
                ->where('i.status', 'active')
                ->where('i.type', 'image')
                ->orderBy('i.file_serial')
                ->get(['i.id', 'i.file_link', 'f.media_path', 'f.alt_text'])
            : collect();

        // ---- Categories with their image and a live product count
        $categories = Category::with('imageFile')
            ->where('active', true)
            ->orderBy('id')
            ->get();

        $counts = Product::whereIn('category_id', $categories->pluck('id'))
            ->selectRaw('category_id, count(*) as total')
            ->groupBy('category_id')
            ->pluck('total', 'category_id');

        $categories->each(fn (Category $c) => $c->product_count = (int) ($counts[$c->id] ?? 0));

        // ---- Featured fabrics
        $products = Product::query()
            ->where('is_featured', true)
            ->orderByRaw('CAST(serial AS UNSIGNED) asc')
            ->orderByDesc('id')
            ->limit(10)
            ->get(['id', 'name', 'slug', 'sale_price', 'previous_price', 'featured_image', 'stock_type', 'minimum_order_quantity']);

        // ---- New arrivals (newest catalogue entries)
        $newArrivals = Product::query()
            ->orderByDesc('id')
            ->limit(8)
            ->get(['id', 'name', 'slug', 'sale_price', 'previous_price', 'featured_image', 'stock_type', 'minimum_order_quantity']);

        // ---- Best sellers: most ordered, falling back to catalogue order when no orders exist yet
        $bestSellingIds = DB::table('order_items')
            ->selectRaw('product_id, sum(quantity) as sold')
            ->groupBy('product_id')
            ->orderByDesc('sold')
            ->limit(8)
            ->pluck('product_id');

        $bestSellers = Product::query()
            ->whereIn('id', $bestSellingIds)
            ->get(['id', 'name', 'slug', 'sale_price', 'previous_price', 'featured_image', 'stock_type', 'minimum_order_quantity']);

        if ($bestSellers->count() < 8 && $bestSellingIds->isNotEmpty()) {
            $bestSellers = $bestSellers->sortBy(
                fn ($p) => array_search($p->id, $bestSellingIds->all(), true)
            )->values();
        }

        if ($bestSellers->count() < 8) {
            $fallback = Product::query()
                ->whereNotIn('id', $bestSellers->pluck('id'))
                ->orderByRaw('CAST(serial AS UNSIGNED) asc')
                ->limit(8 - $bestSellers->count())
                ->get(['id', 'name', 'slug', 'sale_price', 'previous_price', 'featured_image', 'stock_type', 'minimum_order_quantity']);

            $bestSellers = $bestSellers->concat($fallback)->values();
        }

        return view('frontend.index', compact(
            'slides',
            'categories',
            'products',
            'newArrivals',
            'bestSellers'
        ));
    }
}
