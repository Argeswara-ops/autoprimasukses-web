<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@autoprimasukses.com')],
            [
                'name' => 'Administrator APS',
                'role' => 'super_admin',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'Admin123!')),
            ]
        );

        Brand::firstOrCreate(
            ['name' => 'Huber'],
            ['description' => 'Cat & pelapis otomotif berkualitas tinggi dari PT Rajawali Hiyoto.']
        );

        // Format: [sku, name, size, boxContent, price, stock]
        // Data SKU & stok disesuaikan dengan Surat Jalan resmi PT Rajawali Hiyoto (25-11-2026)
        $products = [
            // === SURAT JALAN #028DSBY/OUT/2026/09935 (Clear, Hardener, Primer, Filler, Thinner) ===
            ['FM9F10800000_FM9F', 'Huber Clear GP 101 Clearcoats KL 0.8 Lt 0000 - CLEAR', '0.8 Lt', 6, 80000, 6],
            ['R49F10200000_R49F', 'Huber Clear GP 101 Hardener KL 0.2 Lt 0000 - CLEAR', '0.2 Lt', 6, 34000, 6],
            ['FM9O10800000_FM9O', 'Huber Clear LC 001 Clearcoats KL 0.8 Lt 0000 - CLEAR', '0.8 Lt', 6, 66000, 12],
            ['R49O10200000_R49O', 'Huber Clear LC 001 Hardener KL 0.2 Lt 0000 - CLEAR', '0.2 Lt', 6, 35000, 12],
            ['FM9I10100000_FM9I', 'Huber Clear MS 201 Clearcoat KTK 1 Lt 0000 - CLEAR', '1 Lt', 6, 192000, 6],
            ['R49I10500000_R49I', 'Huber Clear MS 201 Hardener KTK 0.5 Lt 0000 - TRANSPARANT', '0.5 Lt', 6, 92000, 6],
            ['R49L10200000_R49L', 'Huber Epoxy FD Hardener KL 0.2 Lt 0000 - TRANSPARANT', '0.2 Lt', 6, 71000, 12],
            ['SG9L1080HB009SG9L', 'Huber Epoxy FD Primer KL 0.8 Lt HB009 - GREY', '0.8 Lt', 6, 27000, 12],
            ['R49K10200000_R49K', 'Huber Epoxy Filler EF Hardener KL 0.2 Lt 0000 - TRANSPARANT', '0.2 Lt', 6, 23000, 6],
            ['SG9K1080HB009SG9K', 'Huber Epoxy Filler EF Primer KL 0.8 Lt HB009 - GREY', '0.8 Lt', 6, 58000, 6],
            ['R49A1N500000_R49A', 'Huber Epoxy Hardener KL 0.05 Lt 0000 - CLEAR', '0.05 Lt', 12, 9000, 60],
            ['R49A10200000_R49A', 'Huber Epoxy Hardener KL 0.2 Lt 0000 - CLEAR', '0.2 Lt', 6, 22000, 60],
            ['SG9A1020HB009SG9A', 'Huber Epoxy Primer KL 0.2 Lt HB009 - GREY', '0.2 Lt', 12, 21000, 60],
            ['SG9A1080HB009SG9A', 'Huber Epoxy Primer KL 0.8 Lt HB009 - GREY', '0.8 Lt', 6, 71000, 60],
            ['YD9410200000_YD94', 'Huber PP Primer KL 0.2 Lt 0000 - CLEAR', '0.2 Lt', 12, 20000, 12],
            ['R49J10200000_R49J', 'Huber PU QS 401 Hardener KL 0.2 Lt 0000 - TRANSPARANT', '0.2 Lt', 6, 74000, 12],
            ['SG9J1080HB009SG9J', 'Huber PU QS 401 Primer KL 0.8 Lt HB009 - GREY', '0.8 Lt', 6, 25000, 12],
            ['TEA410100000_TEA4', 'Huber PU Thinner KL 1 Lt 0000 - CLEAR', '1 Lt', 6, 47000, 12],

            // === SURAT JALAN #028DSBY/OUT/2026/09937 (NC Top Coat KL 0.9 Lt) ===
            ['GZ9410900001_GZ94', 'Huber NC Top Coat KL 0.9 Lt 0001 - WHITE', '0.9 Lt', 6, 95000, 60],
            ['GZ9410900006_GZ94', 'Huber NC Top Coat KL 0.9 Lt 0006 - LIGHT CHROME YELLOW', '0.9 Lt', 6, 95000, 6],
            ['GZ9410900007_GZ94', 'Huber NC Top Coat KL 0.9 Lt 0007 - OXIDE YELLOW', '0.9 Lt', 6, 95000, 8],
            ['GZ9410900011_GZ94', 'Huber NC Top Coat KL 0.9 Lt 0011 - WHITE DOFF', '0.9 Lt', 6, 95000, 6],
            ['GZ9410900020_GZ94', 'Huber NC Top Coat KL 0.9 Lt 0020 - BLACK', '0.9 Lt', 6, 95000, 60],
            ['GZ9410900021_GZ94', 'Huber NC Top Coat KL 0.9 Lt 0021 - BLACK DOFF', '0.9 Lt', 6, 95000, 12],
            ['GZ9410900101_GZ94', 'Huber NC Top Coat KL 0.9 Lt 0101 - PERMANENT GREEN', '0.9 Lt', 6, 95000, 6],
            ['GZ9410900106_GZ94', 'Huber NC Top Coat KL 0.9 Lt 0106 - PERMANENT BLUE', '0.9 Lt', 6, 95000, 30],
            ['GZ9410900090M_GZ94', 'Huber NC Top Coat KL 0.9 Lt 090M - FINE METALLIC', '0.9 Lt', 6, 95000, 6],
            ['GZ9410902165_GZ94', 'Huber NC Top Coat KL 0.9 Lt 2165 - EXCELLENT WHITE', '0.9 Lt', 6, 95000, 6],
            ['GZ9410902261_GZ94', 'Huber NC Top Coat KL 0.9 Lt 2261 - RED', '0.9 Lt', 6, 95000, 6],
            ['GZ9410904345_GZ94', 'Huber NC Top Coat KL 0.9 Lt 4345 - MAGENTA', '0.9 Lt', 6, 95000, 3],
            ['GZ9410905542_GZ94', 'Huber NC Top Coat KL 0.9 Lt 5542 - DAKAR YELLOW MIT', '0.9 Lt', 6, 95000, 2],
            ['GZ9410907314_GZ94', 'Huber NC Top Coat KL 0.9 Lt 7314 - HINO GREEN', '0.9 Lt', 6, 95000, 6],

            // === SURAT JALAN #028DSBY/OUT/2026/09942 (Huber T200 Basecoat SB) ===
            ['90981Q100000_9098', 'Huber T200 Basecoat SB KL 1 Lt H000 - CLEAR BASE', '1 Lt', 6, 120000, 10],
            ['90981Q10H001_9098', 'Huber T200 Basecoat SB KL 1 Lt H001 - CLEAR BASE TRANSPARANT', '1 Lt', 6, 120000, 2],
            ['90981Q100010_9098', 'Huber T200 Basecoat SB KL 1 Lt H010 - BRILLIANT WHITE', '1 Lt', 6, 120000, 10],
            ['90981Q100022_9098', 'Huber T200 Basecoat SB KL 1 Lt H022 - BLACK', '1 Lt', 6, 120000, 2],
            ['90981Q100024_9098', 'Huber T200 Basecoat SB KL 1 Lt H024 - JET BLACK', '1 Lt', 6, 120000, 20],
            ['90981Q100031_9098', 'Huber T200 Basecoat SB KL 1 Lt H031 - BRIGHT RED', '1 Lt', 6, 120000, 4],
            ['90981Q100032_9098', 'Huber T200 Basecoat SB KL 1 Lt H032 - SCARLET RED', '1 Lt', 6, 120000, 2],
            ['90981Q100033_9098', 'Huber T200 Basecoat SB KL 1 Lt H033 - RED TRANSP', '1 Lt', 6, 120000, 1],
            ['90981Q100037_9098', 'Huber T200 Basecoat SB KL 1 Lt H037 - DARK RED OXIDE TRANSP', '1 Lt', 6, 120000, 1],
            ['90981Q100041_9098', 'Huber T200 Basecoat SB KL 1 Lt H041 - BLUE TRANSP', '1 Lt', 6, 120000, 2],
            ['90981Q100043_9098', 'Huber T200 Basecoat SB KL 1 Lt H043 - BRIGHT BLUE TRANSP', '1 Lt', 6, 120000, 2],
            ['90981Q100047_9098', 'Huber T200 Basecoat SB KL 1 Lt H047 - GREENISH BLUE TRANSP', '1 Lt', 6, 120000, 2],
            ['90981Q100051_9098', 'Huber T200 Basecoat SB KL 1 Lt H051 - GREEN (YELLOW) TRANSP', '1 Lt', 6, 120000, 2],
            ['90981Q100052_9098', 'Huber T200 Basecoat SB KL 1 Lt H052 - GREEN (BLUE) TRANSP', '1 Lt', 6, 120000, 2],
            ['90981Q100061_9098', 'Huber T200 Basecoat SB KL 1 Lt H061 - LIGHT YELLOW', '1 Lt', 6, 120000, 3],
            ['90981Q100062_9098', 'Huber T200 Basecoat SB KL 1 Lt H062 - BRIGHT YELLOW', '1 Lt', 6, 120000, 2],
            ['90981Q100064_9098', 'Huber T200 Basecoat SB KL 1 Lt H064 - DARK YELLOW OXIDE TRANSP', '1 Lt', 6, 120000, 2],
            ['90981Q100071_9098', 'Huber T200 Basecoat SB KL 1 Lt H071 - DARK ORANGE', '1 Lt', 6, 120000, 2],
            ['90981Q100073_9098', 'Huber T200 Basecoat SB KL 1 Lt H073 - ORANGE YELLOW TRANSP', '1 Lt', 6, 120000, 1],
            ['90981Q100074_9098', 'Huber T200 Basecoat SB KL 1 Lt H074 - BRIGHT ORANGE', '1 Lt', 6, 120000, 2],
            ['90981Q100081_9098', 'Huber T200 Basecoat SB KL 1 Lt H081 - RED MAROON TRANSP', '1 Lt', 6, 120000, 2],
            ['90981Q100082_9098', 'Huber T200 Basecoat SB KL 1 Lt H082 - BRIGHT MAROON TRANSP', '1 Lt', 6, 120000, 2],
            ['90981Q100083_9098', 'Huber T200 Basecoat SB KL 1 Lt H083 - VIOLET RED TRANSP', '1 Lt', 6, 120000, 2],
            ['90981Q100084_9098', 'Huber T200 Basecoat SB KL 1 Lt H084 - VIOLET TRANSP', '1 Lt', 6, 120000, 2],
            ['90981Q100190_9098', 'Huber T200 Basecoat SB KL 1 Lt H190 - FLIP FLOP ADJUSTER', '1 Lt', 6, 120000, 16],
            ['90981Q10191P_9098', 'Huber T200 Basecoat SB KL 1 Lt H191P - REDDISH YELLOW PEARL', '1 Lt', 6, 120000, 2],
            ['90981Q10192P_9098', 'Huber T200 Basecoat SB KL 1 Lt H192P - BRIGHT GREEN PEARL', '1 Lt', 6, 120000, 2],
            ['90981Q10195P_9098', 'Huber T200 Basecoat SB KL 1 Lt H195P - BROWN RED PEARL MED COARSE', '1 Lt', 6, 120000, 2],
            ['90981Q10290P_9098', 'Huber T200 Basecoat SB KL 1 Lt H290P - BLUISH GREEN PEARL MED', '1 Lt', 6, 120000, 2],
            ['90981Q10329CY9098', 'Huber T200 Basecoat SB KL 1 Lt H29CY - RED (BRIGHT RED)', '1 Lt', 6, 120000, 2],
            ['90981Q10333CY9098', 'Huber T200 Basecoat SB KL 1 Lt H33CY - ORANGE', '1 Lt', 6, 120000, 1],
            ['90981Q10090M_9098', 'Huber T200 Basecoat SB KL 1 Lt H90M - MEDIUM COARSE METALLIC', '1 Lt', 6, 120000, 2],
            ['90981Q10090P_9098', 'Huber T200 Basecoat SB KL 1 Lt H90P - PEARL WHITE', '1 Lt', 6, 120000, 2],
            ['90981Q10090X_9098', 'Huber T200 Basecoat SB KL 1 Lt H90X - GOLD EFFECT MED COARSE TRANSP', '1 Lt', 6, 120000, 2],
            ['90981Q10091M_9098', 'Huber T200 Basecoat SB KL 1 Lt H91M - BRIGHT SILVER FINE METALLIC', '1 Lt', 6, 120000, 2],
            ['90981Q10091P_9098', 'Huber T200 Basecoat SB KL 1 Lt H91P - REDDISH BLUE PEARL', '1 Lt', 6, 120000, 2],
            ['90981Q10091X_9098', 'Huber T200 Basecoat SB KL 1 Lt H91X - SILVER EFFECT MED COARSE TRANS', '1 Lt', 6, 120000, 2],
            ['90981Q10092M_9098', 'Huber T200 Basecoat SB KL 1 Lt H92M - COARSE METALLIC', '1 Lt', 6, 120000, 2],
            ['90981Q10092X_9098', 'Huber T200 Basecoat SB KL 1 Lt H92X - RED EFFECT MED COARSE TRANSP', '1 Lt', 6, 120000, 2],
            ['90981Q10093P_9098', 'Huber T200 Basecoat SB KL 1 Lt H93P - PEARL RED', '1 Lt', 6, 120000, 2],
            ['90981Q10093X_9098', 'Huber T200 Basecoat SB KL 1 Lt H93X - ORANGE EFFECT MED COARSE', '1 Lt', 6, 120000, 2],
            ['90981Q10094M_9098', 'Huber T200 Basecoat SB KL 1 Lt H94M - EXTRA COARSE METALLIC', '1 Lt', 6, 120000, 2],
            ['90981Q10094X_9098', 'Huber T200 Basecoat SB KL 1 Lt H94X - BLUE EFFECT MED COARSE TRANSP', '1 Lt', 6, 120000, 2],
            ['90981Q10095M_9098', 'Huber T200 Basecoat SB KL 1 Lt H95M - FINE METALLIC (HIGH SPARKLE)', '1 Lt', 6, 120000, 2],
            ['90981Q10095P_9098', 'Huber T200 Basecoat SB KL 1 Lt H95P - PEARL GREEN', '1 Lt', 6, 120000, 2],
            ['90981Q10095X_9098', 'Huber T200 Basecoat SB KL 1 Lt H95X - COPPER EFFECT MED COARSE', '1 Lt', 6, 120000, 2],
            ['90981Q10096M_9098', 'Huber T200 Basecoat SB KL 1 Lt H96M - COARSE METALLIC (HIGH SPARKLE)', '1 Lt', 6, 120000, 2],
            ['90981Q10096P_9098', 'Huber T200 Basecoat SB KL 1 Lt H96P - PEARL VIOLET', '1 Lt', 6, 120000, 2],
            ['90981Q10097M_9098', 'Huber T200 Basecoat SB KL 1 Lt H97M - VERY COARSE METALLIC', '1 Lt', 6, 120000, 2],
            ['90981Q10097P_9098', 'Huber T200 Basecoat SB KL 1 Lt H97P - BLUISH RED PEARL', '1 Lt', 6, 120000, 2],
            ['90981Q10098P_9098', 'Huber T200 Basecoat SB KL 1 Lt H98P - WHITE PEARL EXTRA FINE', '1 Lt', 6, 120000, 1],
            ['90981Q10099P_9098', 'Huber T200 Basecoat SB KL 1 Lt H99P - PEARL WHITE FINE', '1 Lt', 6, 120000, 2],
            ['90987S200000_9098', 'Huber T200 Basecoat SB PL 20 Lt H000 - CLEAR BASE', '20 Lt', 1, 2068000, 1],

            // === PRODUK TAMBAHAN KATALOG HUBER LAINNYA ===
            [null, 'Huber Degreaser KL 1 Lt 0000 - CLEAR', '1 Lt', 6, 45000, 0],
            [null, 'Huber PP Primer KL 1 Lt 0000 - CLEAR', '1 Lt', 6, 70000, 0],
            [null, 'Huber PU Clear Doff Hardener KL 0.2 Lt 0000 - CLEAR', '0.2 Lt', 6, 41000, 0],
            [null, 'Huber PU Clear Doff KL 0.8 Lt 0000 - CLEAR', '0.8 Lt', 6, 104000, 0],
            [null, 'Huber PU Clear Base 2K PL 20 Lt H000 - CLEAR', '20 Lt', 1, 2068000, 0],
            [null, 'Huber T200 Basecoat SB PL 20 Lt H001 - CLEAR BASE Transparant', '20 Lt', 1, 2068000, 0],
            [null, 'Huber Spot Putty 1K 200 gram Cokelat', '200 gram', 15, 35000, 0],
            [null, 'Huber NC Thinner High Gloss KL 1 Lt 0000 - CLEAR', '1 Lt', 6, 60000, 0],
            [null, 'Huber NC Thinner High Gloss KL 5 Lt 0000 - CLEAR', '5 Lt', 4, 280000, 0],
            [null, 'Huber NC Thinner Super High Gloss KL 1 Lt 0000 - CLEAR', '1 Lt', 6, 65000, 0],
            [null, 'Huber NC Thinner Super High Gloss KL 5 Lt 0000 - CLEAR', '5 Lt', 4, 300000, 0],
        ];

        foreach ($products as [$sku, $name, $size, $boxContent, $price, $stock]) {
            $nl = strtolower($name);
            if (str_contains($nl, 'degreaser')) {
                $category = 'Degreaser';
            } elseif (str_contains($nl, 'thinner')) {
                $category = 'Thinner';
            } elseif (str_contains($nl, 'basecoat') || str_contains($nl, 'top coat')) {
                $category = 'Basecoat';
            } elseif (str_contains($nl, 'hardener')) {
                $category = 'Hardener';
            } elseif (str_contains($nl, 'primer') || str_contains($nl, 'filler') || str_contains($nl, 'putty')) {
                $category = 'Primer';
            } elseif (str_contains($nl, 'clear')) {
                $category = 'Clearcoats';
            } else {
                $category = 'Clearcoats';
            }

            $image = Product::defaultImageForCategory($category, $name);
            $priceUnit = str_contains($nl, 'putty') ? 'Dus' : 'Liter';
            $resolvedSku = $sku ?: 'APS-'.substr(md5($name.$size), 0, 8);

            $existing = Product::where('sku', $resolvedSku)
                ->orWhere(function ($q) use ($name, $size) {
                    $q->where('name', $name)->where('size', $size);
                })
                ->first();

            if ($existing) {
                $existing->update([
                    'sku' => $resolvedSku,
                    'name' => $name,
                    'category' => $category,
                    'brand' => 'Huber',
                    'size' => $size,
                    'stock' => $stock,
                    'box_content' => $boxContent,
                    'unit_per_box' => $boxContent,
                    'price_unit' => $priceUnit,
                    'image' => $existing->image ?: $image,
                ]);
            } else {
                Product::create([
                    'sku' => $resolvedSku,
                    'name' => $name,
                    'category' => $category,
                    'brand' => 'Huber',
                    'size' => $size,
                    'stock' => $stock,
                    'box_content' => $boxContent,
                    'unit_per_box' => $boxContent,
                    'price_unit' => $priceUnit,
                    'selling_price' => $price,
                    'purchase_price' => $price,
                    'image' => $image,
                ]);
            }
        }

        Artisan::call('products:sync-excel-prices');
    }
}
