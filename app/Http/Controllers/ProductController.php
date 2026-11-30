<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    private function masterOptions(): array
    {
        $defaultCategories = ['Basecoat', 'Clearcoats', 'Degreaser', 'Hardener', 'Primer', 'Thinner'];
        $defaultBrands = ['Huber'];
        $defaultSizes = ['0.05 Lt', '0.2 Lt', '0.5 Lt', '0.6 Lt', '0.8 Lt', '0.9 Lt', '1 Lt', '1.5 Lt', '5 Lt', '20 Lt', '200 gram'];

        $dbCategories = Product::query()->whereNotNull('category')->where('category', '!=', '')->distinct()->pluck('category')->all();
        $dbBrands = Product::query()->whereNotNull('brand')->where('brand', '!=', '')->distinct()->pluck('brand')->all();
        $masterBrands = Brand::query()->pluck('name')->all();
        $dbSizes = Product::query()->whereNotNull('size')->where('size', '!=', '')->distinct()->pluck('size')->all();

        $categories = collect(array_merge($defaultCategories, $dbCategories))->unique()->sort()->values();
        $brands = collect(array_merge($defaultBrands, $masterBrands, $dbBrands))->unique()->sort()->values();
        $sizes = collect(array_merge($defaultSizes, $dbSizes))->unique()->values();

        return compact('categories', 'brands', 'sizes');
    }

    public function index(Request $request)
    {
        $perPage = (int) $request->input('per_page', 20);
        if (! in_array($perPage, [10, 20, 50, 100], true)) {
            $perPage = 20;
        }

        $stockStatus = $request->string('stock_status')->trim()->toString();
        $sort = $request->string('sort')->trim()->toString();

        $search = $request->string('search')->trim()->toString();

        $products = Product::query()
            ->when($search !== '', function ($query) use ($search) {
                $words = preg_split('/\s+/', mb_strtolower($search), -1, PREG_SPLIT_NO_EMPTY) ?: [];
                foreach ($words as $word) {
                    $term = '%'.$word.'%';
                    $query->where(function ($q) use ($term) {
                        $q->whereRaw("LOWER(COALESCE(name, '')) LIKE ?", [$term])
                            ->orWhereRaw("LOWER(COALESCE(sku, '')) LIKE ?", [$term])
                            ->orWhereRaw("LOWER(COALESCE(brand, '')) LIKE ?", [$term])
                            ->orWhereRaw("LOWER(COALESCE(size, '')) LIKE ?", [$term])
                            ->orWhereRaw("LOWER(COALESCE(category, '')) LIKE ?", [$term]);
                    });
                }
            })
            ->when($request->filled('category'), fn ($query) => $query->where('category', trim($request->category)))
            ->when($request->filled('brand'), fn ($query) => $query->where('brand', trim($request->brand)))
            ->when($request->filled('size'), fn ($query) => $query->where('size', trim($request->size)))
            ->when($stockStatus === 'in_stock', fn ($query) => $query->where('stock', '>', 0))
            ->when($stockStatus === 'safe', fn ($query) => $query->whereColumn('stock', '>', 'box_content'))
            ->when($stockStatus === 'low', fn ($query) => $query->where('stock', '>', 0)->whereColumn('stock', '<=', 'box_content'))
            ->when($stockStatus === 'empty', fn ($query) => $query->where('stock', '<=', 0))
            ->when($sort === 'stock_desc', fn ($query) => $query->orderByDesc('stock')->orderBy('name'))
            ->when($sort === 'stock_asc', fn ($query) => $query->orderBy('stock')->orderBy('name'))
            ->when(! in_array($sort, ['stock_desc', 'stock_asc'], true) && $search !== '', function ($query) use ($search) {
                $qLower = mb_strtolower($search);
                $query->orderByRaw(
                    "CASE WHEN LOWER(COALESCE(name, '')) LIKE ? THEN 0 WHEN LOWER(COALESCE(name, '')) LIKE ? THEN 1 WHEN LOWER(COALESCE(sku, '')) LIKE ? THEN 2 ELSE 3 END ASC",
                    [$qLower.'%', '%'.$qLower.'%', '%'.$qLower.'%']
                )->orderBy('name');
            })
            ->when(! in_array($sort, ['stock_desc', 'stock_asc'], true) && $search === '', fn ($query) => $query->orderBy('category')->orderBy('brand')->orderBy('name'))
            ->paginate($perPage)
            ->withQueryString();

        $totalCount = Product::count();
        $inStockCount = Product::where('stock', '>', 0)->count();
        $lowStockCount = Product::where('stock', '>', 0)->whereColumn('stock', '<=', 'box_content')->count();
        $emptyStockCount = Product::where('stock', '<=', 0)->count();

        $categoryCounts = Product::query()
            ->when($stockStatus === 'in_stock', fn ($q) => $q->where('stock', '>', 0))
            ->when($stockStatus === 'empty', fn ($q) => $q->where('stock', '<=', 0))
            ->whereNotNull('category')
            ->groupBy('category')
            ->selectRaw('category, count(*) as total')
            ->pluck('total', 'category');

        extract($this->masterOptions());

        return view('products.index', compact(
            'products',
            'categories',
            'brands',
            'sizes',
            'perPage',
            'stockStatus',
            'sort',
            'totalCount',
            'inStockCount',
            'lowStockCount',
            'emptyStockCount',
            'categoryCounts'
        ));
    }

    public function create()
    {
        return view('products.create', $this->masterOptions());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sku' => 'nullable|string|max:50|unique:products,sku',
            'name' => 'required|string',
            'category' => 'required|string|max:100',
            'brand' => 'required|string|max:100',
            'size' => 'required|string|max:50',
            'price_unit' => 'required|string|in:pcs,Liter,Set,Dus',
            'color_code' => 'nullable|string|max:100',
            'stock' => 'required|integer|min:0',
            'box_content' => 'required|integer|min:1',
            'unit_per_box' => 'nullable|integer|min:1',
            'selling_price' => 'required|numeric|min:0',
            'bali_price' => 'nullable|numeric|min:0',
            'purchase_price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
            'description' => 'nullable|string|max:2000',
            'product_knowledge' => 'nullable|string|max:4000',
        ]);

        $validated['bali_price'] = isset($validated['bali_price']) && $validated['bali_price'] !== ''
            ? $validated['bali_price']
            : round((float) $validated['selling_price'] * 1.05);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', config('filesystems.media_disk', 'public'));
        } else {
            $validated['image'] = Product::defaultImageForCategory($validated['category'], $validated['name']);
        }

        $validated['unit_per_box'] = $validated['unit_per_box'] ?? $validated['box_content'];
        Brand::firstOrCreate(['name' => trim($validated['brand'])]);
        Product::create($validated);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('products.edit', array_merge(['product' => $product], $this->masterOptions()));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'sku' => 'nullable|string|max:50|unique:products,sku,'.$product->id,
            'name' => 'required|string',
            'category' => 'required|string|max:100',
            'brand' => 'required|string|max:100',
            'size' => 'required|string|max:50',
            'price_unit' => 'required|string|in:pcs,Liter,Set,Dus',
            'color_code' => 'nullable|string|max:100',
            'stock' => 'required|integer|min:0',
            'box_content' => 'required|integer|min:1',
            'unit_per_box' => 'nullable|integer|min:1',
            'selling_price' => 'required|numeric|min:0',
            'bali_price' => 'nullable|numeric|min:0',
            'purchase_price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
            'description' => 'nullable|string|max:2000',
            'product_knowledge' => 'nullable|string|max:4000',
        ]);

        $validated['bali_price'] = isset($validated['bali_price']) && $validated['bali_price'] !== ''
            ? $validated['bali_price']
            : round((float) $validated['selling_price'] * 1.05);

        if ($request->hasFile('image')) {
            $disk = config('filesystems.media_disk', 'public');
            if ($product->image && ! str_starts_with($product->image, 'images/')) {
                Storage::disk($disk)->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', $disk);
        } else {
            unset($validated['image']);
        }

        $validated['unit_per_box'] = $validated['unit_per_box'] ?? $validated['box_content'];
        Brand::firstOrCreate(['name' => trim($validated['brand'])]);
        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function stockCard(Product $product)
    {
        $items = $product->invoiceItems()
            ->with('invoice')
            ->whereHas('invoice')
            ->get()
            ->sortBy(function ($item) {
                $date = optional($item->invoice->transaction_date ?? $item->invoice->invoice_date)->format('Y-m-d') ?? '0000-00-00';

                return sprintf('%s-%010d-%010d', $date, $item->invoice_id, $item->id);
            })
            ->values();

        $totalOut = (int) $items->sum('quantity');
        $currentStock = (int) $product->stock;
        $initialStock = $currentStock + $totalOut;
        $running = $initialStock;

        $movements = $items->map(function ($item) use (&$running) {
            $qty = (int) $item->quantity;
            $running -= $qty;

            return [
                'date' => $item->invoice->transaction_date ?? $item->invoice->invoice_date,
                'invoice_number' => $item->invoice->invoice_number,
                'customer_name' => $item->invoice->customer_name,
                'sales_person' => $item->invoice->sales_person ?: '-',
                'status' => $item->invoice->status,
                'qty_out' => $qty,
                'balance' => $running,
                'price' => (float) $item->price,
            ];
        });

        return view('products.stock_card', compact('product', 'movements', 'initialStock', 'totalOut', 'currentStock'));
    }

    public function stockCardAll(Request $request)
    {
        $search = $request->string('search')->trim()->toString();
        $stockStatus = $request->string('stock_status')->trim()->toString();

        $products = Product::query()
            ->withSum('invoiceItems as total_out', 'quantity')
            ->when($search !== '', function ($query) use ($search) {
                $words = preg_split('/\s+/', mb_strtolower($search), -1, PREG_SPLIT_NO_EMPTY) ?: [];
                foreach ($words as $word) {
                    $term = '%'.$word.'%';
                    $query->where(function ($q) use ($term) {
                        $q->whereRaw("LOWER(COALESCE(name, '')) LIKE ?", [$term])
                            ->orWhereRaw("LOWER(COALESCE(sku, '')) LIKE ?", [$term])
                            ->orWhereRaw("LOWER(COALESCE(brand, '')) LIKE ?", [$term])
                            ->orWhereRaw("LOWER(COALESCE(size, '')) LIKE ?", [$term])
                            ->orWhereRaw("LOWER(COALESCE(category, '')) LIKE ?", [$term]);
                    });
                }
            })
            ->when($request->filled('category'), fn ($query) => $query->where('category', trim($request->category)))
            ->when($request->filled('brand'), fn ($query) => $query->where('brand', trim($request->brand)))
            ->when($request->filled('size'), fn ($query) => $query->where('size', trim($request->size)))
            ->when($stockStatus === 'in_stock', fn ($query) => $query->where('stock', '>', 0))
            ->when($stockStatus === 'safe', fn ($query) => $query->whereColumn('stock', '>', 'box_content'))
            ->when($stockStatus === 'low', fn ($query) => $query->where('stock', '>', 0)->whereColumn('stock', '<=', 'box_content'))
            ->when($stockStatus === 'empty', fn ($query) => $query->where('stock', '<=', 0))
            ->orderBy('category')
            ->orderBy('brand')
            ->orderBy('name')
            ->get();

        return view('products.stock_card_all', compact('products'));
    }

    public function destroy(Product $product)
    {
        if ($product->image && ! str_starts_with($product->image, 'images/')) {
            Storage::disk(config('filesystems.media_disk', 'public'))->delete($product->image);
        }
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }
}
