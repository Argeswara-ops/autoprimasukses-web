<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CatalogManagerController extends Controller
{
    public function index(Request $request): View
    {
        $brandFilter = $request->string('brand')->trim()->toString();
        $categoryFilter = $request->string('category')->trim()->toString();

        $brands = Brand::orderBy('name')->get()->map(function (Brand $brand) {
            $brand->products_count = Product::where('brand', $brand->name)->count();

            return $brand;
        });

        $products = Product::query()
            ->when($brandFilter !== '', fn ($q) => $q->where('brand', $brandFilter))
            ->when($categoryFilter !== '', fn ($q) => $q->where('category', $categoryFilter))
            ->orderBy('brand')
            ->orderBy('category')
            ->orderBy('name')
            ->paginate(24)
            ->withQueryString();

        $categories = Product::query()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('admin.catalog.index', compact('brands', 'products', 'categories', 'brandFilter', 'categoryFilter'));
    }

    public function storeBrand(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:brands,name',
            'description' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('brands', config('filesystems.media_disk', 'public'));
        }

        Brand::create($validated);

        return redirect()->route('catalog_manager.index')->with('success', 'Brand produk baru berhasil ditambahkan.');
    }

    public function updateBrand(Request $request, Brand $brand): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:brands,name,'.$brand->id,
            'description' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
        ]);

        $oldName = $brand->name;

        if ($request->hasFile('image')) {
            $disk = config('filesystems.media_disk', 'public');
            if ($brand->image && ! str_starts_with($brand->image, 'images/')) {
                Storage::disk($disk)->delete($brand->image);
            }
            $validated['image'] = $request->file('image')->store('brands', $disk);
        } else {
            unset($validated['image']);
        }

        $brand->update($validated);

        if ($oldName !== $validated['name']) {
            Product::where('brand', $oldName)->update(['brand' => $validated['name']]);
        }

        return redirect()->route('catalog_manager.index')->with('success', 'Data & gambar brand berhasil diperbarui.');
    }

    public function destroyBrand(Brand $brand): RedirectResponse
    {
        $usedCount = Product::where('brand', $brand->name)->count();
        if ($usedCount > 0) {
            return redirect()->route('catalog_manager.index')
                ->with('error', "Brand {$brand->name} masih digunakan oleh {$usedCount} produk.");
        }

        if ($brand->image && ! str_starts_with($brand->image, 'images/')) {
            Storage::disk(config('filesystems.media_disk', 'public'))->delete($brand->image);
        }

        $brand->delete();

        return redirect()->route('catalog_manager.index')->with('success', 'Brand berhasil dihapus.');
    }

    public function updateProductImage(Request $request, Product $product): RedirectResponse
    {
        $request->validate([
            'image' => 'required|image|max:2048',
        ]);

        $disk = config('filesystems.media_disk', 'public');
        if ($product->image && ! str_starts_with($product->image, 'images/')) {
            Storage::disk($disk)->delete($product->image);
        }

        $path = $request->file('image')->store('products', $disk);
        $product->update(['image' => $path]);

        return back()->with('success', "Foto produk {$product->name} berhasil diperbarui.");
    }
}
