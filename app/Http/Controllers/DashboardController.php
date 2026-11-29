<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Product;
use App\Models\PurchaseOrder;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $products = Product::all();
        $productCount = $products->count();

        $outOfStockCount = $products->filter(fn (Product $p) => $p->stock <= 0)->count();
        $lowStockCount = $products->filter(fn (Product $p) => $p->low_stock)->count();
        $safeStockCount = max(0, $productCount - $lowStockCount - $outOfStockCount);

        $invoiceCount = Invoice::count();
        $paidCount = Invoice::where('status', 'Lunas')->count();
        $unpaidCount = $invoiceCount - $paidCount;
        $totalRevenue = (float) Invoice::where('status', 'Lunas')->sum('grand_total');

        $poCount = PurchaseOrder::count();
        $totalPoCost = (float) PurchaseOrder::sum('total_estimated_cost');

        // Tren Penjualan & Margin 6 Bulan Terakhir (berdasarkan transaction_date / invoice_date)
        $monthLabels = [];
        $salesData = [];
        $paidSalesData = [];
        $invoiceCountData = [];
        $marginData = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthLabels[] = $date->translatedFormat('M Y');

            $monthInvoices = Invoice::query()
                ->whereYear(DB::raw('COALESCE(transaction_date, invoice_date)'), $date->year)
                ->whereMonth(DB::raw('COALESCE(transaction_date, invoice_date)'), $date->month);

            $salesData[] = (float) (clone $monthInvoices)->sum('grand_total');
            $paidSalesData[] = (float) (clone $monthInvoices)->where('status', 'Lunas')->sum('grand_total');
            $invoiceCountData[] = (int) (clone $monthInvoices)->count();

            $paidMargin = InvoiceItem::whereHas('invoice', function ($query) use ($date) {
                $query->where('status', 'Lunas')
                    ->whereYear(DB::raw('COALESCE(transaction_date, invoice_date)'), $date->year)
                    ->whereMonth(DB::raw('COALESCE(transaction_date, invoice_date)'), $date->month);
            })->with('product')->get()->sum(function (InvoiceItem $item) {
                $cost = (float) ($item->product->purchase_price ?? 0);

                return max(0, ((float) $item->price - $cost) * $item->quantity);
            });

            $marginData[] = (float) $paidMargin;
        }

        // Grafik Stok & Suggest PO per Kategori (dalam satuan Dus)
        $poByProduct = PurchaseOrder::select('product_id', DB::raw('SUM(suggested_boxes) as total_suggested'))
            ->groupBy('product_id')
            ->pluck('total_suggested', 'product_id');

        $categoryStats = $products
            ->groupBy(fn (Product $p) => $p->category ?: 'Lainnya')
            ->map(function ($group, $categoryName) use ($poByProduct) {
                $stockBoxes = $group->sum(fn (Product $p) => $p->boxes);
                $suggestedBoxes = $group->sum(fn (Product $p) => (int) ($poByProduct[$p->id] ?? 0));

                return [
                    'category' => $categoryName,
                    'stock_boxes' => $stockBoxes,
                    'suggested_boxes' => $suggestedBoxes,
                    'sku_count' => $group->count(),
                ];
            })
            ->sortByDesc('sku_count')
            ->values();

        $categoryLabels = $categoryStats->pluck('category')->values();
        $categoryStockBoxes = $categoryStats->pluck('stock_boxes')->values();
        $categorySuggestedBoxes = $categoryStats->pluck('suggested_boxes')->values();

        // Produk Kritis / Stok Terendah
        $criticalProducts = Product::orderBy('stock', 'asc')->take(5)->get();

        // Distribusi Kategori Produk
        $categories = Product::select('category', DB::raw('count(*) as total'))
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->groupBy('category')
            ->orderByDesc('total')
            ->take(6)
            ->get();

        return view('dashboard', compact(
            'productCount',
            'lowStockCount',
            'outOfStockCount',
            'safeStockCount',
            'invoiceCount',
            'unpaidCount',
            'paidCount',
            'totalRevenue',
            'poCount',
            'totalPoCost',
            'monthLabels',
            'salesData',
            'paidSalesData',
            'invoiceCountData',
            'marginData',
            'categoryLabels',
            'categoryStockBoxes',
            'categorySuggestedBoxes',
            'criticalProducts',
            'categories'
        ));
    }
}
