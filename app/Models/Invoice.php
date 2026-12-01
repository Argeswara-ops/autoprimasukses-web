<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'customer_id',
        'customer_name',
        'customer_address',
        'customer_phone',
        'invoice_date',
        'invoice_time',
        'transaction_date',
        'due_date',
        'subtotal',
        'discount',
        'tax_ppn',
        'tax',
        'total',
        'grand_total',
        'status',
        'payment_method',
        'payment_date',
        'sales_person',
        'notes',
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'transaction_date' => 'date',
        'due_date' => 'date',
        'payment_date' => 'date',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    protected static function booted(): void
    {
        static::creating(function (Invoice $invoice) {
            if (! $invoice->invoice_date && $invoice->transaction_date) {
                $invoice->invoice_date = $invoice->transaction_date;
            } elseif (! $invoice->transaction_date && $invoice->invoice_date) {
                $invoice->transaction_date = $invoice->invoice_date;
            } elseif (! $invoice->invoice_date && ! $invoice->transaction_date) {
                $invoice->invoice_date = now()->toDateString();
                $invoice->transaction_date = now()->toDateString();
            }
        });
    }

    public function getIsOverdueAttribute(): bool
    {
        if ($this->status === 'Lunas') {
            return false;
        }

        $due = $this->due_date ?? $this->transaction_date ?? $this->invoice_date;

        return $due && $due->isPast();
    }

    public function getCostTotalAttribute(): float
    {
        return (float) $this->items->sum(function ($item) {
            return (int) $item->quantity * (float) ($item->product->purchase_price ?? 0);
        });
    }

    public function getNetRevenueAttribute(): float
    {
        return (float) ($this->grand_total ?: $this->total ?: max(0, (float) $this->subtotal - (float) $this->discount));
    }

    public function getMarginAmountAttribute(): float
    {
        return $this->net_revenue - $this->cost_total;
    }

    public function getMarginPercentAttribute(): float
    {
        return $this->net_revenue > 0
            ? ($this->margin_amount / $this->net_revenue) * 100
            : 0.0;
    }

    /**
     * Build invoice rows for printing. When $combineSets is true, matching
     * base + hardener pairs with equal quantities are merged into 1 ltset row.
     */
    public function buildPrintRows(bool $combineSets = true): array
    {
        $items = $this->items->values();
        if (! $combineSets) {
            return $items->map(fn ($item) => [
                'name' => $item->product->name ?? 'Produk Huber',
                'sku' => optional($item->product)->sku,
                'size' => $item->product->size ?? '-',
                'qty_label' => $item->quantity.' pcs',
                'price' => (float) $item->price,
                'subtotal' => (float) ($item->total ?: ($item->quantity * $item->price)),
            ])->all();
        }

        $classify = static function ($item): ?array {
            $name = strtolower((string) ($item->product->name ?? ''));
            $size = strtolower(trim((string) ($item->product->size ?? '')));
            $isHardener = str_contains($name, 'hardener');

            $map = [
                ['filler ef', 'HUBER Epoxy Filler (4:1) Grey 009', '1.00 ltset', '0.8', '0.2'],
                ['epoxy fd', 'HUBER Epoxy Primer FAST DRY (4:1) Grey 009', '1.00 ltset', '0.8', '0.2'],
                ['qs 401', 'HUBER PU Primer QUICK SAND (4:1) Grey 009', '1.00 ltset', '0.8', '0.2'],
                ['lc 001', 'HUBER Clear LC 001 (4:1)', '1.00 ltset', '0.8', '0.2'],
                ['gp 101', 'HUBER Clear GP 101 (4:1)', '1.00 ltset', '0.8', '0.2'],
                ['ms 201', 'HUBER Clear MS 201 (2:1)', '1.50 ltset', '1', '0.5'],
                ['ms 210', 'HUBER Clear MS 201 (2:1)', '1.50 ltset', '1', '0.5'],
                ['clear doff', 'Huber PU Clear Doff KL (4:1)', '1.00 ltset', '0.8', '0.2'],
            ];

            foreach ($map as [$needle, $setName, $setSize, $baseSz, $hardSz]) {
                if (str_contains($name, $needle)) {
                    $expectedSz = $isHardener ? $hardSz : $baseSz;
                    if (str_contains($size, $expectedSz)) {
                        return [
                            'key' => $needle.'|'.$setSize,
                            'role' => $isHardener ? 'hardener' : 'base',
                            'set_name' => $setName,
                            'set_size' => $setSize,
                        ];
                    }
                }
            }

            if (str_contains($name, 'epoxy primer') || str_contains($name, 'epoxy hardener')) {
                $isSmall = (! $isHardener && str_contains($size, '0.2')) || ($isHardener && str_contains($size, '0.05'));
                $isLarge = (! $isHardener && str_contains($size, '0.8')) || ($isHardener && str_contains($size, '0.2'));
                if ($isSmall || $isLarge) {
                    $setSize = $isSmall ? '0.25 ltset' : '1.00 ltset';

                    return [
                        'key' => 'epoxy_primer|'.$setSize,
                        'role' => $isHardener ? 'hardener' : 'base',
                        'set_name' => 'HUBER Epoxy Primer (4:1) Grey 009/White 000',
                        'set_size' => $setSize,
                    ];
                }
            }

            return null;
        };

        $bases = [];
        $hardeners = [];
        foreach ($items as $idx => $item) {
            $meta = $classify($item);
            if (! $meta) {
                continue;
            }
            if ($meta['role'] === 'base' && ! isset($bases[$meta['key']])) {
                $bases[$meta['key']] = ['idx' => $idx, 'item' => $item, 'meta' => $meta];
            } elseif ($meta['role'] === 'hardener' && ! isset($hardeners[$meta['key']])) {
                $hardeners[$meta['key']] = ['idx' => $idx, 'item' => $item, 'meta' => $meta];
            }
        }

        $mergedPairByBaseIdx = [];
        $skipIndices = [];
        foreach ($bases as $key => $baseInfo) {
            if (! isset($hardeners[$key])) {
                continue;
            }
            $hardInfo = $hardeners[$key];
            if ((int) $baseInfo['item']->quantity === (int) $hardInfo['item']->quantity) {
                $mergedPairByBaseIdx[$baseInfo['idx']] = [$baseInfo['item'], $hardInfo['item'], $baseInfo['meta']];
                $skipIndices[$hardInfo['idx']] = true;
            }
        }

        $rows = [];
        foreach ($items as $idx => $item) {
            if (isset($skipIndices[$idx])) {
                continue;
            }
            if (isset($mergedPairByBaseIdx[$idx])) {
                [$baseItem, $hardItem, $meta] = $mergedPairByBaseIdx[$idx];
                $qty = (int) $baseItem->quantity;
                $unitPrice = (float) $baseItem->price + (float) $hardItem->price;
                $sub = (float) ($baseItem->total ?: ($qty * (float) $baseItem->price))
                    + (float) ($hardItem->total ?: ($qty * (float) $hardItem->price));

                $rows[] = [
                    'name' => $meta['set_name'],
                    'sku' => null,
                    'size' => $meta['set_size'],
                    'qty_label' => $qty.' set',
                    'price' => $unitPrice,
                    'subtotal' => $sub,
                ];
                continue;
            }

            $rows[] = [
                'name' => $item->product->name ?? 'Produk Huber',
                'sku' => optional($item->product)->sku,
                'size' => $item->product->size ?? '-',
                'qty_label' => $item->quantity.' pcs',
                'price' => (float) $item->price,
                'subtotal' => (float) ($item->total ?: ($item->quantity * $item->price)),
            ];
        }

        return $rows;
    }
}
