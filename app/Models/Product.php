<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'sku',
        'name',
        'category',
        'brand',
        'size',
        'price_unit',
        'color_code',
        'stock',
        'box_content',
        'unit_per_box',
        'selling_price',
        'bali_price',
        'purchase_price',
        'image',
        'description',
        'product_knowledge',
    ];

    protected function casts(): array
    {
        return [
            'selling_price' => 'decimal:2',
            'bali_price' => 'decimal:2',
            'purchase_price' => 'decimal:2',
            'stock' => 'integer',
            'box_content' => 'integer',
            'unit_per_box' => 'integer',
        ];
    }

    public function getEffectiveBaliPriceAttribute(): float
    {
        if ($this->bali_price !== null && (float) $this->bali_price > 0) {
            return (float) $this->bali_price;
        }

        return (float) round((float) $this->selling_price * 1.05);
    }

    public function getMarginAmountAttribute(): float
    {
        return (float) $this->selling_price - (float) $this->purchase_price;
    }

    public function getMarginPercentAttribute(): float
    {
        $sellingPrice = (float) $this->selling_price;

        return $sellingPrice > 0
            ? (($sellingPrice - (float) $this->purchase_price) / $sellingPrice) * 100
            : 0.0;
    }

    public function invoiceItems()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class);
    }

    public function getCatalogCategoryAttribute(): string
    {
        $category = strtolower($this->category ?: $this->category_from_name);

        if (str_contains($category, 'basecoat') || str_contains($category, 'top coat')) {
            return 'Basecoat & Top Coat';
        }
        if (str_contains($category, 'thinner') || str_contains($category, 'degreaser')) {
            return 'Thinner & Degreaser';
        }
        if (str_contains($category, 'primer') || str_contains($category, 'epoxy') || str_contains($category, 'putty')) {
            return 'Primer & Epoxy';
        }

        return 'Clearcoats & Hardener';
    }

    public function getCatalogSeriesAttribute(): string
    {
        $name = $this->name;
        $knownSeries = [
            'Clear MS 201',
            'Clear GP 101',
            'Clear LC 001',
            'PU Clear Doff',
            'PU Clear Base 2K',
            'PU QS 401',
            'PU Thinner',
            'T200 Basecoat',
            'T200',
            'NC Top Coat',
            'PP Primer',
            'Epoxy Filler EF',
            'Epoxy FD',
            'Epoxy Primer',
            'Epoxy Hardener',
            'Degreaser',
        ];

        foreach ($knownSeries as $series) {
            if (stripos($name, $series) !== false) {
                $brand = $this->brand ?: 'Huber';

                return str_starts_with($series, $brand) ? $series : $brand.' '.$series;
            }
        }

        $brand = $this->brand ?: 'Huber';

        return str_starts_with(strtolower($name), strtolower($brand)) ? $name : $brand.' '.$name;
    }

    public function getCategoryFromNameAttribute(): string
    {
        $name = strtolower($this->name);

        if (str_contains($name, 'degreaser')) {
            return 'Degreaser';
        }
        if (str_contains($name, 'thinner')) {
            return 'Thinner';
        }
        if (str_contains($name, 'top coat') || str_contains($name, 'basecoat')) {
            return 'Basecoat';
        }
        if (str_contains($name, 'hardener')) {
            return 'Hardener';
        }
        if (str_contains($name, 'primer') || str_contains($name, 'epoxy') || str_contains($name, 'putty') || str_contains($name, 'filler')) {
            return 'Primer';
        }

        return 'Clearcoats';
    }

    public function getBoxesAttribute(): int
    {
        $unitPerBox = $this->unit_per_box ?: $this->box_content;

        return $unitPerBox > 0 ? intdiv((int) $this->stock, $unitPerBox) : 0;
    }

    public function getLowStockAttribute(): bool
    {
        $unitPerBox = max(1, (int) ($this->unit_per_box ?: $this->box_content ?: 1));

        return $this->stock > 0 && $this->stock <= $unitPerBox;
    }

    public static function defaultImageForCategory(?string $category, ?string $name = null): string
    {
        $cat = strtolower((string) $category);
        $nl = strtolower((string) $name);

        if (str_contains($nl, 'nc thinner')) {
            return 'images/catalog-huber/page-17.png';
        }
        if (str_contains($nl, 'pp primer')) {
            return 'images/catalog-huber/page-08.png';
        }
        if (str_contains($nl, 'top coat')) {
            return 'images/catalog-huber/page-16.png';
        }

        return match (true) {
            str_contains($cat, 'degreaser'), str_contains($cat, 'thinner') => 'images/catalog-huber/page-11.png',
            str_contains($cat, 'basecoat') => 'images/catalog-huber/page-12.png',
            str_contains($cat, 'primer') => 'images/catalog-huber/page-07.png',
            str_contains($cat, 'hardener') => 'images/catalog-huber/page-08.png',
            str_contains($cat, 'clear') => 'images/catalog-huber/page-10.png',
            default => 'images/logo-aps.jpeg',
        };
    }

    public function getImageUrlAttribute(): string
    {
        $path = $this->image ?: static::defaultImageForCategory($this->category, $this->name);

        if (str_starts_with($path, 'images/')) {
            return asset($path);
        }

        $disk = config('filesystems.media_disk', 'public');

        return $disk === 'public'
            ? asset('storage/'.$path)
            : \Illuminate\Support\Facades\Storage::disk($disk)->url($path);
    }

    public function getDisplayDescriptionAttribute(): string
    {
        if (! empty($this->description)) {
            return $this->description;
        }

        $brand = $this->brand ?: 'Huber';
        $category = $this->category ?: $this->category_from_name;

        return "{$this->name} adalah produk {$category} berkualitas tinggi dari {$brand} untuk kebutuhan pengecatan dan perbaikan bodi otomotif profesional.";
    }

    public function getDisplayKnowledgeAttribute(): string
    {
        if (! empty($this->product_knowledge)) {
            return $this->product_knowledge;
        }

        $cat = strtolower((string) ($this->category ?: $this->category_from_name));

        return match (true) {
            str_contains($cat, 'degreaser') => "Fungsi: Pembersih permukaan panel dari minyak, silikon, gemuk, dan debu sebelum proses pendempulan atau pengecatan.\nAplikasi: Usapkan dengan kain bersih bebas serat (microfiber), lalu lap kering sebelum cairan menguap.",
            str_contains($cat, 'thinner') => "Fungsi: Pengencer khusus cat/clearcoat/primer otomotif agar viskositas semprot optimal dan hasil akhir rata tanpa kulit jeruk.\nAplikasi: Gunakan sesuai rasio pencampuran masing-masing sistem cat (PU/NC) dan suhu ruangan bengkel.",
            str_contains($cat, 'basecoat') => "Fungsi: Lapisan warna dasar atau top coat dengan daya tutup tinggi, warna solid/metalik merata, dan cepat kering sentuh.\nAplikasi: Semprotkan 2–3 lapis tipis merata dengan jeda flash-off 5–10 menit sebelum pelapisan clearcoat.",
            str_contains($cat, 'hardener') => "Fungsi: Pengeras (komponen B) untuk sistem cat/clearcoat/primer 2K agar lapisan mengeras sempurna, tahan gores, dan tahan kimia.\nAplikasi: Campurkan sesuai rasio standar pabrik (umumnya 2:1 atau 4:1) sesaat sebelum penyemprotan.",
            str_contains($cat, 'primer') => "Fungsi: Lapisan dasar anti karat, pengisi pori (filler), dan peningkat daya rekat antara panel logam/plastik dengan cat utama.\nAplikasi: Aplikasikan pada permukaan yang sudah diamplas bersih dan bebas minyak, lalu amplas halus sebelum basecoat.",
            default => "Fungsi: Lapisan pelindung bening (Clearcoat) untuk menghasilkan kilap tinggi, ketahanan UV, dan perlindungan jangka panjang pada cat kendaraan.\nAplikasi: Campurkan dengan hardener & thinner sesuai rasio, aplikasikan 2 lapis merata dengan spray gun.",
        };
    }

    /**
     * @return array<int, array{label: ?string, text: string}>
     */
    public function getKnowledgeItemsAttribute(): array
    {
        $lines = preg_split('/\r\n|\r|\n/', trim($this->display_knowledge)) ?: [];
        $items = [];

        foreach ($lines as $line) {
            $trimmed = trim(ltrim($line, "-• \t"));
            if ($trimmed === '') {
                continue;
            }

            if (preg_match('/^([A-Za-z0-9\s\/&+-]{2,30}):\s+(.+)$/u', $trimmed, $matches)) {
                $items[] = [
                    'label' => trim($matches[1]),
                    'text' => trim($matches[2]),
                ];
            } else {
                $items[] = [
                    'label' => null,
                    'text' => $trimmed,
                ];
            }
        }

        return $items;
    }
}
