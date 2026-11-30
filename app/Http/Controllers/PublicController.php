<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\HomepageSetting;
use App\Models\Product;
use App\Services\HuberKnowledgeService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $setting = HomepageSetting::current();
        $products = Product::query()
            ->when($search !== '', function ($query) use ($search) {
                $qLower = mb_strtolower($search);
                $query->orderByRaw(
                    "CASE WHEN LOWER(COALESCE(name, '')) LIKE ? THEN 0 WHEN LOWER(COALESCE(name, '')) LIKE ? THEN 1 WHEN LOWER(COALESCE(sku, '')) LIKE ? THEN 2 ELSE 3 END ASC",
                    [$qLower.'%', '%'.$qLower.'%', '%'.$qLower.'%']
                )->orderBy('name');
            })
            ->when($search === '', fn ($query) => $query->orderBy('brand')->orderBy('category')->orderBy('name'))
            ->get();

        $catalog = $products
            ->groupBy(fn (Product $product): string => $product->catalog_category)
            ->map(function ($categoryProducts) {
                return $categoryProducts
                    ->groupBy(fn (Product $product): string => $product->catalog_series)
                    ->map(fn ($seriesProducts) => $seriesProducts
                        ->unique(fn (Product $product): string => $product->size.'|'.$product->color_code.'|'.$product->name)
                        ->values());
            });

        return view('public.home', compact('catalog', 'setting'));
    }

    public function catalog(Request $request): View
    {
        $setting = HomepageSetting::current();
        $category = $request->string('category')->trim()->toString();
        $brand = $request->string('brand')->trim()->toString();
        $search = $request->string('search')->trim()->toString();

        $brands = Brand::orderBy('name')->get();

        $products = Product::query()
            ->when($brand !== '', fn ($query) => $query->where('brand', $brand))
            ->when($search !== '', function ($query) use ($search) {
                $words = preg_split('/\s+/', mb_strtolower($search), -1, PREG_SPLIT_NO_EMPTY) ?: [];
                foreach ($words as $word) {
                    $term = '%'.$word.'%';
                    $query->where(function ($q) use ($term) {
                        $q->whereRaw("LOWER(COALESCE(name, '')) LIKE ?", [$term])
                            ->orWhereRaw("LOWER(COALESCE(sku, '')) LIKE ?", [$term])
                            ->orWhereRaw("LOWER(COALESCE(size, '')) LIKE ?", [$term])
                            ->orWhereRaw("LOWER(COALESCE(category, '')) LIKE ?", [$term])
                            ->orWhereRaw("LOWER(COALESCE(brand, '')) LIKE ?", [$term]);
                    });
                }
            })
            ->when($search !== '', function ($query) use ($search) {
                $qLower = mb_strtolower($search);
                $query->orderByRaw(
                    "CASE WHEN LOWER(COALESCE(name, '')) LIKE ? THEN 0 WHEN LOWER(COALESCE(name, '')) LIKE ? THEN 1 WHEN LOWER(COALESCE(sku, '')) LIKE ? THEN 2 ELSE 3 END ASC",
                    [$qLower.'%', '%'.$qLower.'%', '%'.$qLower.'%']
                )->orderBy('name');
            })
            ->when($search === '', fn ($query) => $query->orderBy('brand')->orderBy('category')->orderBy('name'))
            ->get();

        if ($category !== '') {
            $products = $products->filter(
                fn (Product $product): bool => $product->catalog_category === $category
            )->values();
        }

        $catalog = $products
            ->groupBy(fn (Product $product): string => $product->catalog_category)
            ->map(fn ($items) => $items
                ->groupBy(fn (Product $product): string => $product->catalog_series)
                ->map(fn ($series) => $series
                    ->unique(fn (Product $product): string => $product->size.'|'.$product->name)
                    ->values()));

        return view('public.catalog', compact('catalog', 'category', 'brand', 'brands', 'search', 'setting'));
    }

    public function showProduct(Product $product): View
    {
        $setting = HomepageSetting::current();

        $variants = Product::query()
            ->where('brand', $product->brand)
            ->orderBy('size')
            ->get()
            ->filter(fn (Product $item): bool => $item->catalog_series === $product->catalog_series)
            ->values();

        if ($variants->isEmpty()) {
            $variants = collect([$product]);
        }

        $huberGuide = HuberKnowledgeService::analyze($product);

        return view('public.catalog_show', compact('product', 'variants', 'setting', 'huberGuide'));
    }
}
