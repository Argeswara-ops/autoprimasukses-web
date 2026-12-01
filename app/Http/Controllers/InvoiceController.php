<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->trim()->toString();
        $search = $request->string('search')->trim()->toString();

        $query = Invoice::with('items.product')->latest('transaction_date')->latest('id');

        if ($search !== '') {
            $term = '%'.mb_strtolower($search).'%';
            $query->where(function ($q) use ($term) {
                $q->whereRaw('LOWER(invoice_number) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(customer_name) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(customer_phone) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(sales_person) LIKE ?', [$term]);
            });
        }

        if ($status !== '') {
            if ($status === 'Overdue') {
                $query->where('status', '!=', 'Lunas')
                    ->where('due_date', '<', now()->toDateString());
            } else {
                $query->where('status', $status);
            }
        }

        $invoices = $query->paginate(15)->withQueryString();

        // Metrics for Invoice System
        $totalInvoices = Invoice::count();
        $paidTotal = (float) Invoice::where('status', 'Lunas')->sum('grand_total');
        $paidCount = Invoice::where('status', 'Lunas')->count();
        $unpaidTotal = (float) Invoice::where('status', '!=', 'Lunas')->sum('grand_total');
        $unpaidCount = Invoice::where('status', '!=', 'Lunas')->count();
        $overdueCount = Invoice::where('status', '!=', 'Lunas')
            ->where('due_date', '<', now()->toDateString())
            ->count();

        return view('invoices.index', compact(
            'invoices',
            'search',
            'status',
            'totalInvoices',
            'paidTotal',
            'paidCount',
            'unpaidTotal',
            'unpaidCount',
            'overdueCount'
        ));
    }

    public function create(Request $request): View
    {
        $products = Product::orderBy('name')->get();
        $customers = Customer::orderBy('name')->get();
        $selectedCustomerId = $request->integer('customer_id') ?: null;
        $month = now()->format('Ym');
        $last = Invoice::query()->where('invoice_number', 'like', "APS-INV-$month-%")->latest('id')->first();
        $sequence = $last ? (((int) substr((string) $last->invoice_number, -3)) + 1) : 1;
        $suggestedInvoiceNumber = sprintf('APS-INV-%s-%03d', $month, $sequence);

        return view('invoices.create', compact('products', 'customers', 'selectedCustomerId', 'suggestedInvoiceNumber'));
    }

    public function show(Invoice $invoice): View
    {
        $invoice->load('items.product');

        return view('invoices.show', compact('invoice'));
    }

    public function print(Request $request, Invoice $invoice): View
    {
        $invoice->load('items.product');
        $detailMode = $request->boolean('detail');
        $printRows = $invoice->buildPrintRows(! $detailMode);

        return view('invoices.print', compact('invoice', 'printRows', 'detailMode'));
    }

    public function receipt(Invoice $invoice): View
    {
        $invoice->load('items.product');

        return view('invoices.receipt', compact('invoice'));
    }

    public function deliveryOrder(Invoice $invoice): View
    {
        $invoice->load('items.product');

        return view('invoices.delivery_order', compact('invoice'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'save_customer' => 'nullable|boolean',
            'customer_type' => 'nullable|string|in:Bengkel,Toko Cat,Dealer,Lainnya',
            'customer_name' => 'required|string|max:150',
            'customer_address' => 'nullable|string|max:255',
            'customer_phone' => 'nullable|string|max:50',
            'transaction_date' => 'required|date',
            'due_date' => 'nullable|date',
            'payment_method' => 'nullable|string|max:50',
            'sales_person' => 'nullable|string|max:100',
            'discount' => 'nullable|numeric|min:0',
            'discount_type' => 'nullable|in:nominal,percent',
            'status' => 'required|in:Belum Lunas,Lunas,Pending',
            'notes' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'nullable|numeric|min:0',
        ]);

        $invoice = DB::transaction(function () use ($validated, $request) {
            $customerId = $validated['customer_id'] ?? null;
            if (! $customerId && $request->boolean('save_customer')) {
                $customer = Customer::firstOrCreate(
                    ['name' => trim($validated['customer_name'])],
                    [
                        'type' => $validated['customer_type'] ?? 'Bengkel',
                        'phone' => $validated['customer_phone'] ?? null,
                        'address' => $validated['customer_address'] ?? null,
                        'sales_person' => $validated['sales_person'] ?? null,
                    ]
                );
                $customerId = $customer->id;
            }

            $month = now()->format('Ym');
            $last = Invoice::query()->where('invoice_number', 'like', "APS-INV-$month-%")->lockForUpdate()->latest('id')->first();
            $sequence = $last ? (((int) substr((string) $last->invoice_number, -3)) + 1) : 1;
            $invoiceNumber = sprintf('APS-INV-%s-%03d', $month, $sequence);

            $dueDate = $validated['due_date'] ?? $validated['transaction_date'];
            $isPaid = $validated['status'] === 'Lunas';

            $invoice = Invoice::create([
                'invoice_number' => $invoiceNumber,
                'customer_id' => $customerId,
                'customer_name' => $validated['customer_name'],
                'customer_address' => $validated['customer_address'] ?? null,
                'customer_phone' => $validated['customer_phone'] ?? null,
                'invoice_date' => $validated['transaction_date'],
                'invoice_time' => now()->format('H:i'),
                'transaction_date' => $validated['transaction_date'],
                'due_date' => $dueDate,
                'sales_person' => $validated['sales_person'] ?? null,
                'payment_method' => $validated['payment_method'] ?? 'Transfer Bank (BCA)',
                'payment_date' => $isPaid ? now()->toDateString() : null,
                'subtotal' => 0,
                'tax' => 0,
                'total' => 0,
                'discount' => (float) ($validated['discount'] ?? 0),
                'tax_ppn' => 0,
                'grand_total' => 0,
                'status' => $validated['status'],
                'notes' => $validated['notes'] ?? null,
            ]);

            $subtotal = 0;
            foreach ($validated['items'] as $itemData) {
                $product = Product::findOrFail($itemData['product_id']);
                $price = isset($itemData['price']) && (float) $itemData['price'] > 0
                    ? (float) $itemData['price']
                    : (float) $product->selling_price;

                $total = $price * (int) $itemData['quantity'];

                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'product_id' => $product->id,
                    'quantity' => $itemData['quantity'],
                    'price' => $price,
                    'total' => $total,
                    'subtotal' => $total,
                ]);

                $subtotal += $total;

                // Kurangi stok jika tersedia
                if ($product->stock >= $itemData['quantity']) {
                    $product->decrement('stock', $itemData['quantity']);
                } else {
                    $product->update(['stock' => max(0, $product->stock - $itemData['quantity'])]);
                }
            }

            $rawDiscount = (float) ($validated['discount'] ?? 0);
            $discountType = $validated['discount_type'] ?? 'nominal';
            $discount = $discountType === 'percent'
                ? round($subtotal * min(100, max(0, $rawDiscount)) / 100, 2)
                : min($subtotal, max(0, $rawDiscount));

            $afterDiscount = max(0, $subtotal - $discount);
            $tax = 0;
            $grandTotal = $afterDiscount;

            $invoice->update([
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax' => $tax,
                'total' => $grandTotal,
                'tax_ppn' => $tax,
                'grand_total' => $grandTotal,
            ]);

            return $invoice;
        });

        return redirect()->route('invoices.show', $invoice)
            ->with('success', "Faktur Penjualan {$invoice->invoice_number} berhasil diterbitkan.");
    }

    public function edit(Invoice $invoice): View
    {
        $invoice->load('items.product');
        $products = Product::orderBy('name')->get([
            'id', 'sku', 'name', 'category', 'brand', 'size', 'stock', 'box_content', 'selling_price', 'bali_price',
        ]);

        return view('invoices.edit', compact('invoice', 'products'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:150',
            'customer_address' => 'nullable|string|max:255',
            'customer_phone' => 'nullable|string|max:50',
            'transaction_date' => 'required|date',
            'due_date' => 'nullable|date',
            'payment_method' => 'nullable|string|max:50',
            'sales_person' => 'nullable|string|max:100',
            'discount' => 'nullable|numeric|min:0',
            'discount_type' => 'nullable|in:nominal,percent',
            'status' => 'required|in:Belum Lunas,Lunas,Pending',
            'notes' => 'nullable|string|max:500',
            'items' => 'sometimes|array|min:1',
            'items.*.product_id' => 'required_with:items|exists:products,id',
            'items.*.quantity' => 'required_with:items|integer|min:1',
            'items.*.price' => 'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($validated, $request, $invoice) {
            $isPaid = $validated['status'] === 'Lunas';
            if ($isPaid && ! $invoice->payment_date) {
                $validated['payment_date'] = now()->toDateString();
            } elseif (! $isPaid) {
                $validated['payment_date'] = null;
            }

            $subtotal = (float) $invoice->subtotal;

            if ($request->has('items') && is_array($validated['items'] ?? null)) {
                $invoice->load('items.product');
                foreach ($invoice->items as $oldItem) {
                    if ($oldItem->product) {
                        $oldItem->product->increment('stock', $oldItem->quantity);
                    }
                }
                $invoice->items()->delete();

                $subtotal = 0;
                foreach ($validated['items'] as $itemData) {
                    $product = Product::findOrFail($itemData['product_id']);
                    $price = isset($itemData['price']) && (float) $itemData['price'] >= 0 && $itemData['price'] !== ''
                        ? (float) $itemData['price']
                        : (float) $product->selling_price;
                    $qty = (int) $itemData['quantity'];
                    $total = $price * $qty;

                    InvoiceItem::create([
                        'invoice_id' => $invoice->id,
                        'product_id' => $product->id,
                        'quantity' => $qty,
                        'price' => $price,
                        'total' => $total,
                        'subtotal' => $total,
                    ]);

                    $subtotal += $total;

                    if ($product->stock >= $qty) {
                        $product->decrement('stock', $qty);
                    } else {
                        $product->update(['stock' => max(0, $product->stock - $qty)]);
                    }
                }

                $validated['subtotal'] = $subtotal;
            }

            if (array_key_exists('discount', $validated) || $request->has('items')) {
                $rawDiscount = array_key_exists('discount', $validated)
                    ? (float) ($validated['discount'] ?? 0)
                    : (float) $invoice->discount;
                $discountType = $validated['discount_type'] ?? 'nominal';
                $discount = $discountType === 'percent'
                    ? round($subtotal * min(100, max(0, $rawDiscount)) / 100, 2)
                    : min($subtotal, max(0, $rawDiscount));

                $afterDiscount = max(0, $subtotal - $discount);
                $tax = 0;
                $grandTotal = $afterDiscount;

                $validated['discount'] = $discount;
                $validated['tax'] = $tax;
                $validated['tax_ppn'] = $tax;
                $validated['total'] = $grandTotal;
                $validated['grand_total'] = $grandTotal;
            }

            unset($validated['discount_type'], $validated['items']);

            $invoice->update($validated);
        });

        return redirect()->route('invoices.show', $invoice)
            ->with('success', 'Faktur Penjualan berhasil diperbarui.');
    }

    public function markAsPaid(Request $request, Invoice $invoice)
    {
        $paymentMethod = $request->input('payment_method', $invoice->payment_method ?: 'Transfer Bank (BCA)');

        $invoice->update([
            'status' => 'Lunas',
            'payment_method' => $paymentMethod,
            'payment_date' => now()->toDateString(),
        ]);

        return redirect()->back()->with('success', "Faktur {$invoice->invoice_number} berhasil ditandai Lunas.");
    }

    public function destroy(Invoice $invoice)
    {
        DB::transaction(function () use ($invoice) {
            foreach ($invoice->items as $item) {
                if ($item->product) {
                    $item->product->increment('stock', $item->quantity);
                }
            }

            $invoice->delete();
        });

        return redirect()->route('invoices.index')
            ->with('success', "Faktur {$invoice->invoice_number} berhasil dihapus dan stok telah dikembalikan.");
    }
}
