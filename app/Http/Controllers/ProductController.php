<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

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

    public function exportPriceListExcel(Request $request)
    {
        $search = $request->string('search')->trim()->toString();
        $stockStatus = $request->string('stock_status')->trim()->toString();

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
            ->orderBy('category')
            ->orderBy('brand')
            ->orderBy('name')
            ->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Price List & Margin');

        $configurePrintSheet = static function ($ws, string $lastCol, int $headerRow): void {
            $ws->getPageSetup()
                ->setOrientation(PageSetup::ORIENTATION_LANDSCAPE)
                ->setPaperSize(PageSetup::PAPERSIZE_A4)
                ->setFitToWidth(1)
                ->setFitToHeight(0);
            $ws->getPageMargins()
                ->setTop(0.45)
                ->setBottom(0.45)
                ->setLeft(0.35)
                ->setRight(0.35)
                ->setHeader(0.2)
                ->setFooter(0.2);
            $ws->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd($headerRow, $headerRow);
            $ws->getHeaderFooter()->setOddFooter('&LPT Auto Prima Sukses&RHal &P dari &N');
            $ws->freezePane('A'.($headerRow + 1));
            $ws->setShowGridlines(true);
        };

        // Title & Subtitle
        $sheet->mergeCells('A1:N1');
        $sheet->setCellValue('A1', 'PT AUTO PRIMA SUKSES — PRICE LIST HARGA BELI (SUGGEST PO), HARGA JUAL & KEUNTUNGAN');
        $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 13, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0B2D6B']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(28);

        $sheet->mergeCells('A2:N2');
        $sheet->setCellValue('A2', 'Sumber Harga: HET Resmi Huber 1 Juni 2026 & Harga Modal Suggest PO · Dicetak: '.now()->format('d/m/Y H:i'));
        $sheet->getStyle('A2')->applyFromArray([
            'font' => ['italic' => true, 'size' => 9.5, 'color' => ['rgb' => '334155']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F1F5F9']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(2)->setRowHeight(20);

        $headers = [
            'No',
            'SKU',
            'Nama Produk',
            'Kategori',
            'Ukuran',
            'Isi/Dus',
            'Stok (pcs)',
            'Harga Beli / PO (Rp)',
            'Harga Jual Jatim (Rp)',
            'Harga Jual Bali +5% (Rp)',
            'Keuntungan Jatim (Rp)',
            'Margin Jatim (%)',
            'Keuntungan Bali (Rp)',
            'Margin Bali (%)',
        ];

        $headerRow = 4;
        foreach ($headers as $idx => $label) {
            $col = Coordinate::stringFromColumnIndex($idx + 1);
            $sheet->setCellValue("{$col}{$headerRow}", $label);
        }
        $sheet->getStyle("A{$headerRow}:N{$headerRow}")->applyFromArray([
            'font' => ['bold' => true, 'size' => 9.5, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0B2D6B']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
        ]);
        $sheet->getRowDimension($headerRow)->setRowHeight(28);

        $rowNum = $headerRow + 1;
        foreach ($products as $index => $product) {
            $sheet->setCellValue("A{$rowNum}", $index + 1);
            $sheet->setCellValue("B{$rowNum}", $product->sku ?: '-');
            $sheet->setCellValue("C{$rowNum}", $product->name);
            $sheet->setCellValue("D{$rowNum}", $product->category ?: '-');
            $sheet->setCellValue("E{$rowNum}", $product->size);
            $sheet->setCellValue("F{$rowNum}", (int) $product->box_content);
            $sheet->setCellValue("G{$rowNum}", (int) $product->stock);
            $sheet->setCellValue("H{$rowNum}", round((float) $product->purchase_price, 2));
            $sheet->setCellValue("I{$rowNum}", round((float) $product->selling_price, 2));
            $sheet->setCellValue("J{$rowNum}", round((float) $product->effective_bali_price, 2));
            $sheet->setCellValue("K{$rowNum}", "=I{$rowNum}-H{$rowNum}");
            $sheet->setCellValue("L{$rowNum}", "=IF(I{$rowNum}>0,(I{$rowNum}-H{$rowNum})/I{$rowNum},0)");
            $sheet->setCellValue("M{$rowNum}", "=J{$rowNum}-H{$rowNum}");
            $sheet->setCellValue("N{$rowNum}", "=IF(J{$rowNum}>0,(J{$rowNum}-H{$rowNum})/J{$rowNum},0)");

            if ($index % 2 === 1) {
                $sheet->getStyle("A{$rowNum}:N{$rowNum}")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('F8FAFC');
            }
            $sheet->getRowDimension($rowNum)->setRowHeight(20);
            $rowNum++;
        }

        $lastDataRow = max($headerRow + 1, $rowNum - 1);
        $firstDataRow = $headerRow + 1;

        if ($products->isNotEmpty()) {
            $sheet->getStyle("A{$firstDataRow}:N{$lastDataRow}")->applyFromArray([
                'font' => ['size' => 9.5],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheet->getStyle("A{$firstDataRow}:A{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("E{$firstDataRow}:G{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("H{$firstDataRow}:K{$lastDataRow}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("M{$firstDataRow}:M{$lastDataRow}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("L{$firstDataRow}:L{$lastDataRow}")->getNumberFormat()->setFormatCode('0.0%');
            $sheet->getStyle("N{$firstDataRow}:N{$lastDataRow}")->getNumberFormat()->setFormatCode('0.0%');
            $sheet->getStyle("K{$firstDataRow}:L{$lastDataRow}")->getFont()->setBold(true)->getColor()->setRGB('047857');
            $sheet->getStyle("M{$firstDataRow}:N{$lastDataRow}")->getFont()->setBold(true)->getColor()->setRGB('0B2D6B');
            $sheet->getStyle("C{$firstDataRow}:C{$lastDataRow}")->getAlignment()->setWrapText(true);

            // Summary Row
            $sumRow = $lastDataRow + 1;
            $sheet->mergeCells("A{$sumRow}:F{$sumRow}");
            $sheet->setCellValue("A{$sumRow}", 'TOTAL STOK & RATA-RATA MARGIN');
            $sheet->setCellValue("G{$sumRow}", "=SUM(G{$firstDataRow}:G{$lastDataRow})");
            $sheet->setCellValue("H{$sumRow}", "=AVERAGE(H{$firstDataRow}:H{$lastDataRow})");
            $sheet->setCellValue("I{$sumRow}", "=AVERAGE(I{$firstDataRow}:I{$lastDataRow})");
            $sheet->setCellValue("J{$sumRow}", "=AVERAGE(J{$firstDataRow}:J{$lastDataRow})");
            $sheet->setCellValue("K{$sumRow}", "=AVERAGE(K{$firstDataRow}:K{$lastDataRow})");
            $sheet->setCellValue("L{$sumRow}", "=AVERAGE(L{$firstDataRow}:L{$lastDataRow})");
            $sheet->setCellValue("M{$sumRow}", "=AVERAGE(M{$firstDataRow}:M{$lastDataRow})");
            $sheet->setCellValue("N{$sumRow}", "=AVERAGE(N{$firstDataRow}:N{$lastDataRow})");
            $sheet->getStyle("A{$sumRow}:N{$sumRow}")->applyFromArray([
                'font' => ['bold' => true, 'size' => 9.5, 'color' => ['rgb' => '0B2D6B']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E2E8F0']],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '94A3B8']]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheet->getStyle("G{$sumRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("G{$sumRow}:K{$sumRow}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("M{$sumRow}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("L{$sumRow}")->getNumberFormat()->setFormatCode('0.0%');
            $sheet->getStyle("N{$sumRow}")->getNumberFormat()->setFormatCode('0.0%');
            $sheet->getRowDimension($sumRow)->setRowHeight(22);
        }

        $colWidths = [
            'A' => 5, 'B' => 20, 'C' => 42, 'D' => 14, 'E' => 11, 'F' => 9, 'G' => 10,
            'H' => 18, 'I' => 18, 'J' => 19, 'K' => 19, 'L' => 13, 'M' => 19, 'N' => 13,
        ];
        foreach ($colWidths as $col => $width) {
            $sheet->getColumnDimension($col)->setWidth($width);
        }
        $configurePrintSheet($sheet, 'N', $headerRow);

        $allProducts = Product::orderBy('category')->orderBy('name')->orderBy('size')->get();
        $findPair = static function (array $baseInc, array $baseExc, array $hardInc, array $hardExc) use ($allProducts): ?array {
            $match = static function (array $inc, array $exc) use ($allProducts) {
                return $allProducts->first(function ($p) use ($inc, $exc) {
                    $hay = strtolower($p->name.' '.$p->size);
                    foreach ($inc as $k) {
                        if (! str_contains($hay, $k)) {
                            return false;
                        }
                    }
                    foreach ($exc as $k) {
                        if (str_contains($hay, $k)) {
                            return false;
                        }
                    }

                    return true;
                });
            };
            $b = $match($baseInc, $baseExc);
            $h = $match($hardInc, $hardExc);

            return ($b && $h) ? [$b, $h] : null;
        };

        $setDefs = [
            ['HUBER Epoxy Filler (4:1) Grey 009', '1.00 ltset', ['filler ef', '0.8'], ['hardener'], ['filler ef', 'hardener', '0.2'], []],
            ['HUBER Epoxy Primer (4:1) Grey 009/White 000', '1.00 ltset', ['epoxy primer', '0.8'], ['hardener', 'fd', 'filler'], ['epoxy', 'hardener', '0.2'], ['fd', 'filler']],
            ['HUBER Epoxy Primer (4:1) Grey 009/White 000', '0.25 ltset', ['epoxy primer', '0.2'], ['hardener', 'fd', 'filler'], ['epoxy', 'hardener', '0.05'], ['fd', 'filler']],
            ['HUBER Epoxy Primer FAST DRY (4:1) Grey 009', '1.00 ltset', ['epoxy fd', '0.8'], ['hardener'], ['epoxy fd', 'hardener', '0.2'], []],
            ['HUBER PU Primer QUICK SAND (4:1) Grey 009', '1.00 ltset', ['qs 401', '0.8'], ['hardener'], ['qs 401', 'hardener', '0.2'], []],
            ['HUBER Clear LC 001 (4:1)', '1.00 ltset', ['lc 001', '0.8'], ['hardener'], ['lc 001', 'hardener', '0.2'], []],
            ['HUBER Clear GP 101 (4:1)', '1.00 ltset', ['gp 101', '0.8'], ['hardener'], ['gp 101', 'hardener', '0.2'], []],
            ['HUBER Clear MS 201 (2:1)', '1.50 ltset', ['ms 201', '1 lt'], ['hardener'], ['ms 201', 'hardener', '0.5'], []],
            ['Huber PU Clear Doff KL (4:1)', '1.00 ltset', ['clear doff', '0.8'], ['hardener'], ['clear doff', 'hardener', '0.2'], []],
        ];

        $matchedSets = [];
        $pairedProductIds = [];
        foreach ($setDefs as [$label, $pack, $bInc, $bExc, $hInc, $hExc]) {
            $pair = $findPair($bInc, $bExc, $hInc, $hExc);
            if (! $pair) {
                continue;
            }
            [$b, $h] = $pair;
            $pairedProductIds[] = $b->id;
            $pairedProductIds[] = $h->id;
            $matchedSets[] = compact('label', 'pack', 'b', 'h');
        }

        // Sheet 2: Price List Gabungan (Sesuai 3 PDF + Info Satuan)
        $gabunganSheet = $spreadsheet->createSheet();
        $gabunganSheet->setTitle('Price List Gabungan (3 PDF)');
        $gabunganSheet->mergeCells('A1:K1');
        $gabunganSheet->setCellValue('A1', 'PT AUTO PRIMA SUKSES — PRICE LIST GABUNGAN (SESUAI 3 PDF HUBER & RINCIAN SATUAN)');
        $gabunganSheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 13, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0B2D6B']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $gabunganSheet->getRowDimension(1)->setRowHeight(28);

        $gabunganSheet->mergeCells('A2:K2');
        $gabunganSheet->setCellValue('A2', 'Barang 2-komponen digabung 1 set (ltset) sesuai PDF beserta info harga satuan komponennya jika tersedia di sistem.');
        $gabunganSheet->getStyle('A2')->applyFromArray([
            'font' => ['italic' => true, 'size' => 9.5, 'color' => ['rgb' => '334155']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F1F5F9']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $gabunganSheet->getRowDimension(2)->setRowHeight(20);

        $gabHeaders = [
            'No', 'Nama Produk / Paket Set', 'Tipe', 'Kemasan',
            'Modal / PO (Rp)', 'HET Jatim (Rp)', 'Harga Bali +5% (Rp)',
            'Untung Jatim (Rp)', 'Margin Jatim (%)', 'Untung Bali (Rp)',
            'Ketersediaan & Harga Satuan (Base / Hardener)',
        ];
        foreach ($gabHeaders as $idx => $label) {
            $col = Coordinate::stringFromColumnIndex($idx + 1);
            $gabunganSheet->setCellValue("{$col}4", $label);
        }
        $gabunganSheet->getStyle('A4:K4')->applyFromArray([
            'font' => ['bold' => true, 'size' => 9.5, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0B2D6B']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
        ]);
        $gabunganSheet->getRowDimension(4)->setRowHeight(28);

        $gabRow = 5;
        $gabNo = 1;
        foreach ($matchedSets as $item) {
            $b = $item['b'];
            $h = $item['h'];
            $modal = round((float) $b->purchase_price + (float) $h->purchase_price, 2);
            $jatim = round((float) $b->selling_price + (float) $h->selling_price, 2);
            $bali = round((float) $b->effective_bali_price + (float) $h->effective_bali_price, 2);
            $rincian = sprintf(
                'Ada Satuan — Base (%s): Rp %s + Hardener (%s): Rp %s',
                $b->size,
                number_format((float) $b->selling_price, 0, ',', '.'),
                $h->size,
                number_format((float) $h->selling_price, 0, ',', '.')
            );

            $gabunganSheet->setCellValue("A{$gabRow}", $gabNo++);
            $gabunganSheet->setCellValue("B{$gabRow}", $item['label']);
            $gabunganSheet->setCellValue("C{$gabRow}", 'Set (Gabungan)');
            $gabunganSheet->setCellValue("D{$gabRow}", $item['pack']);
            $gabunganSheet->setCellValue("E{$gabRow}", $modal);
            $gabunganSheet->setCellValue("F{$gabRow}", $jatim);
            $gabunganSheet->setCellValue("G{$gabRow}", $bali);
            $gabunganSheet->setCellValue("H{$gabRow}", "=F{$gabRow}-E{$gabRow}");
            $gabunganSheet->setCellValue("I{$gabRow}", "=IF(F{$gabRow}>0,(F{$gabRow}-E{$gabRow})/F{$gabRow},0)");
            $gabunganSheet->setCellValue("J{$gabRow}", "=G{$gabRow}-E{$gabRow}");
            $gabunganSheet->setCellValue("K{$gabRow}", $rincian);
            $gabunganSheet->getStyle("A{$gabRow}:K{$gabRow}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('EFF6FF');
            $gabunganSheet->getRowDimension($gabRow)->setRowHeight(22);
            $gabRow++;
        }

        foreach ($allProducts as $p) {
            if (in_array($p->id, $pairedProductIds, true)) {
                continue;
            }
            $modal = round((float) $p->purchase_price, 2);
            $jatim = round((float) $p->selling_price, 2);
            $bali = round((float) $p->effective_bali_price, 2);

            $gabunganSheet->setCellValue("A{$gabRow}", $gabNo++);
            $gabunganSheet->setCellValue("B{$gabRow}", $p->name);
            $gabunganSheet->setCellValue("C{$gabRow}", 'Satuan');
            $gabunganSheet->setCellValue("D{$gabRow}", $p->size);
            $gabunganSheet->setCellValue("E{$gabRow}", $modal);
            $gabunganSheet->setCellValue("F{$gabRow}", $jatim);
            $gabunganSheet->setCellValue("G{$gabRow}", $bali);
            $gabunganSheet->setCellValue("H{$gabRow}", "=F{$gabRow}-E{$gabRow}");
            $gabunganSheet->setCellValue("I{$gabRow}", "=IF(F{$gabRow}>0,(F{$gabRow}-E{$gabRow})/F{$gabRow},0)");
            $gabunganSheet->setCellValue("J{$gabRow}", "=G{$gabRow}-E{$gabRow}");
            $gabunganSheet->setCellValue("K{$gabRow}", 'Satuan (Tanpa Set)');
            $gabunganSheet->getRowDimension($gabRow)->setRowHeight(20);
            $gabRow++;
        }

        if ($gabRow > 5) {
            $lastGabRow = $gabRow - 1;
            $gabunganSheet->getStyle("A5:K{$lastGabRow}")->applyFromArray([
                'font' => ['size' => 9.5],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $gabunganSheet->getStyle("A5:A{$lastGabRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $gabunganSheet->getStyle("C5:D{$lastGabRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $gabunganSheet->getStyle("E5:H{$lastGabRow}")->getNumberFormat()->setFormatCode('#,##0');
            $gabunganSheet->getStyle("J5:J{$lastGabRow}")->getNumberFormat()->setFormatCode('#,##0');
            $gabunganSheet->getStyle("I5:I{$lastGabRow}")->getNumberFormat()->setFormatCode('0.0%');
            $gabunganSheet->getStyle("H5:I{$lastGabRow}")->getFont()->setBold(true)->getColor()->setRGB('047857');
            $gabunganSheet->getStyle("J5:J{$lastGabRow}")->getFont()->setBold(true)->getColor()->setRGB('0B2D6B');
            $gabunganSheet->getStyle("K5:K{$lastGabRow}")->getAlignment()->setWrapText(true);
        }

        foreach (['A' => 5, 'B' => 42, 'C' => 15, 'D' => 12, 'E' => 17, 'F' => 17, 'G' => 19, 'H' => 17, 'I' => 13, 'J' => 17, 'K' => 46] as $col => $w) {
            $gabunganSheet->getColumnDimension($col)->setWidth($w);
        }
        $configurePrintSheet($gabunganSheet, 'K', 4);

        // Sheet 3: Paket Set (ltset) & Rincian Komponen
        $setSheet = $spreadsheet->createSheet();
        $setSheet->setTitle('Paket Set (ltset)');
        $setSheet->mergeCells('A1:K1');
        $setSheet->setCellValue('A1', 'PT AUTO PRIMA SUKSES — PRICE LIST PAKET SET (ltset) & RINCIAN KOMPONEN');
        $setSheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 13, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0B2D6B']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $setSheet->getRowDimension(1)->setRowHeight(28);

        $setHeaders = [
            'No', 'Nama Paket Set (Price List)', 'Kemasan',
            'HET Base Satuan (Rp)', 'HET Hardener Satuan (Rp)',
            'Modal / PO Set (Rp)', 'HET Jatim Set (Rp)', 'Harga Bali +5% Set (Rp)',
            'Untung Jatim (Rp)', 'Margin Jatim (%)', 'Untung Bali (Rp)',
        ];
        foreach ($setHeaders as $idx => $label) {
            $col = Coordinate::stringFromColumnIndex($idx + 1);
            $setSheet->setCellValue("{$col}3", $label);
        }
        $setSheet->getStyle('A3:K3')->applyFromArray([
            'font' => ['bold' => true, 'size' => 9.5, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0B2D6B']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
        ]);
        $setSheet->getRowDimension(3)->setRowHeight(28);

        $setRow = 4;
        foreach ($matchedSets as $i => $item) {
            $b = $item['b'];
            $h = $item['h'];
            $modal = round((float) $b->purchase_price + (float) $h->purchase_price, 2);
            $jatim = round((float) $b->selling_price + (float) $h->selling_price, 2);
            $bali = round((float) $b->effective_bali_price + (float) $h->effective_bali_price, 2);

            $setSheet->setCellValue("A{$setRow}", $i + 1);
            $setSheet->setCellValue("B{$setRow}", $item['label']);
            $setSheet->setCellValue("C{$setRow}", $item['pack']);
            $setSheet->setCellValue("D{$setRow}", round((float) $b->selling_price, 2));
            $setSheet->setCellValue("E{$setRow}", round((float) $h->selling_price, 2));
            $setSheet->setCellValue("F{$setRow}", $modal);
            $setSheet->setCellValue("G{$setRow}", $jatim);
            $setSheet->setCellValue("H{$setRow}", $bali);
            $setSheet->setCellValue("I{$setRow}", "=G{$setRow}-F{$setRow}");
            $setSheet->setCellValue("J{$setRow}", "=IF(G{$setRow}>0,(G{$setRow}-F{$setRow})/G{$setRow},0)");
            $setSheet->setCellValue("K{$setRow}", "=H{$setRow}-F{$setRow}");
            $setSheet->getRowDimension($setRow)->setRowHeight(21);
            $setRow++;
        }

        if ($setRow > 4) {
            $lastSetRow = $setRow - 1;
            $setSheet->getStyle("A4:K{$lastSetRow}")->applyFromArray([
                'font' => ['size' => 10],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $setSheet->getStyle("A4:A{$lastSetRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $setSheet->getStyle("C4:C{$lastSetRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $setSheet->getStyle("D4:I{$lastSetRow}")->getNumberFormat()->setFormatCode('#,##0');
            $setSheet->getStyle("K4:K{$lastSetRow}")->getNumberFormat()->setFormatCode('#,##0');
            $setSheet->getStyle("J4:J{$lastSetRow}")->getNumberFormat()->setFormatCode('0.0%');
            $setSheet->getStyle("I4:J{$lastSetRow}")->getFont()->setBold(true)->getColor()->setRGB('047857');
            $setSheet->getStyle("K4:K{$lastSetRow}")->getFont()->setBold(true)->getColor()->setRGB('0B2D6B');
        }

        foreach (['A' => 5, 'B' => 42, 'C' => 13, 'D' => 19, 'E' => 21, 'F' => 18, 'G' => 18, 'H' => 20, 'I' => 18, 'J' => 14, 'K' => 18] as $col => $w) {
            $setSheet->getColumnDimension($col)->setWidth($w);
        }
        $configurePrintSheet($setSheet, 'K', 3);

        $spreadsheet->setActiveSheetIndex(0);
        $filename = 'Price-List-Modal-Margin-APS-'.now()->format('Y-m-d').'.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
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
