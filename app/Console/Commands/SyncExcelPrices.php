<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;

class SyncExcelPrices extends Command
{
    protected $signature = 'products:sync-excel-prices';

    protected $description = 'Sesuaikan harga jual (HET Juni 2026) dan harga beli (incl. PPN) produk sesuai data Excel.';

    public function handle(): int
    {
        // NC Top Coat 0.9 Lt by color code: [selling_price, purchase_price]
        $nc09 = [
            '0001' => [98000, 70577.25],
            '0006' => [98000, 70577.25],
            '0007' => [98000, 70577.25],
            '0011' => [106000, 77634.97],
            '0020' => [98000, 70577.25],
            '0021' => [106000, 77634.97],
            '0101' => [98000, 70577.25],
            '0106' => [98000, 70577.25],
            '090M' => [128000, 92633.09],
            '2165' => [98000, 70577.25],
            '2261' => [113000, 82046.50],
            '4345' => [113000, 82046.50],
            '5542' => [98000, 72694.20],
            '7314' => [98000, 70577.25],
        ];

        // T200 Basecoat 1 Lt by code: [selling_price, purchase_price]
        $t200_1l = [
            'H000' => [142000, 115269.56],
            'H001' => [142000, 115269.56], // Tidak ada di faktur, pakai padanan Clear Base H000
            'H190' => [142000, 118740.72],
            'H010' => [163000, 132264.72],
            'H011' => [163000, 132264.72],
            'H022' => [163000, 132264.72],
            'H023' => [163000, 136231.76],
            'H024' => [169000, 136727.64],
            'H034' => [219000, 177389.80],
            'H041' => [219000, 182709.24],
            'H043' => [219000, 177389.80],
            'H064' => [219000, 182709.24],
            'H065' => [219000, 182709.24],
            'H037' => [219000, 177389.80],
            'H052' => [219000, 177389.80],
            'H084' => [219000, 177389.80],
            'H90M' => [219000, 182709.24],
            'H92M' => [219000, 177389.80],
            'H94M' => [219000, 177389.80],
            'H96M' => [219000, 182709.24],
            'H97M' => [219000, 177389.80],
            'H012' => [268000, 224137.76],
            'H051' => [268000, 224137.76],
            'H90P' => [268000, 217601.16],
            'H91P' => [268000, 217601.16],
            'H92P' => [268000, 217601.16],
            'H95P' => [268000, 217601.16],
            'H96P' => [268000, 217601.16],
            'H97P' => [268000, 217601.16],
            'H98P' => [268000, 217601.16],
            'H99P' => [268000, 217601.16],
            'H191P' => [268000, 217601.16],
            'H192P' => [268000, 217601.16],
            'H195P' => [268000, 217601.16],
            'H290P' => [268000, 219160.93],
            'H033' => [299000, 241718.96],
            'H047' => [299000, 241718.96],
            'H053' => [299000, 241718.96],
            'H061' => [299000, 241718.96],
            'H062' => [299000, 241718.96],
            'H063' => [299000, 248976.84],
            'H071' => [299000, 241718.96],
            'H082' => [299000, 241718.96],
            'H083' => [299000, 241718.96],
            'H93P' => [299000, 241718.96],
            'H031' => [299000, 241718.96],
            'H073' => [299000, 241718.96],
            'H081' => [467000, 390212.48],
            'H95M' => [467000, 390212.48],
            'H90X' => [467000, 390212.48],
            'H91X' => [467000, 378852.32],
            'H92X' => [467000, 390212.48],
            'H94X' => [467000, 390212.48],
            'H93X' => [467000, 378852.32],
            'H95X' => [467000, 378852.32],
            'H96X' => [467000, 390212.48],
            'H032' => [467000, 390212.48],
            'H074' => [613000, 510801.48],
            'H91M' => [613000, 495925.08],
            'H072' => [962000, 803460.84],
            'H29CY' => [283000, 229637.52],
            'H33CY' => [163000, 132264.72],
        ];

        $updated = 0;
        $unmatched = [];

        foreach (Product::all() as $product) {
            $name = $product->name;
            $nl = strtolower($name);
            $size = strtolower(trim($product->size));
            $prices = null;

            // 1. NC Top Coat 0.9 Lt
            if (str_contains($nl, 'nc top coat') && str_contains($size, '0.9')) {
                foreach ($nc09 as $code => $pair) {
                    if (stripos($name, " {$code} ") !== false || stripos($name, " {$code}-") !== false) {
                        $prices = $pair;
                        break;
                    }
                }
            }
            // 2. T200 Basecoat / PU Clear Base 20 Lt
            elseif ((str_contains($nl, 't200') || str_contains($nl, 'clear base 2k')) && str_contains($size, '20')) {
                $prices = [2757000, 2233263.20];
            }
            // 3. T200 Basecoat 1 Lt
            elseif (str_contains($nl, 't200') && str_contains($size, '1 lt')) {
                foreach ($t200_1l as $code => $pair) {
                    if (stripos($name, " {$code} ") !== false || stripos($name, " {$code}-") !== false) {
                        $prices = $pair;
                        break;
                    }
                }
            }
            // 4. Clear GP 101
            elseif (str_contains($nl, 'gp 101') && str_contains($nl, 'hardener')) {
                $prices = [42000, 34080.48];
            } elseif (str_contains($nl, 'gp 101') && str_contains($nl, 'clear')) {
                $prices = [101000, 82225.92]; // Set 143000/116306.40 - Hardener 42000/34080.48
            }
            // 5. Clear LC 001
            elseif (str_contains($nl, 'lc 001') && str_contains($nl, 'hardener')) {
                $prices = [44000, 36244.32];
            } elseif (str_contains($nl, 'lc 001') && str_contains($nl, 'clear')) {
                $prices = [82000, 68701.92]; // Set 126000/104946.24 - Hardener 44000/36244.32
            }
            // 6. Clear MS 201 / 210
            elseif ((str_contains($nl, 'ms 201') || str_contains($nl, 'ms 210')) && str_contains($nl, 'hardener')) {
                $prices = [115000, 92864.80];
            } elseif ((str_contains($nl, 'ms 201') || str_contains($nl, 'ms 210')) && str_contains($nl, 'clear')) {
                $prices = [125000, 100979.20]; // Set 240000/193844.00 - Hardener 115000/92864.80
            }
            // 7. PU Clear Doff
            elseif (str_contains($nl, 'clear doff') && str_contains($nl, 'hardener')) {
                $prices = [52000, 40572.00];
            } elseif (str_contains($nl, 'clear doff')) {
                $prices = [130000, 106388.80]; // Set 182000/146960.80 - Hardener 52000/40572.00
            }
            // 8. Epoxy FD
            elseif (str_contains($nl, 'epoxy fd') && str_contains($nl, 'hardener')) {
                $prices = [34000, 27002.92];
            } elseif (str_contains($nl, 'epoxy fd')) {
                $prices = [88000, 67935.56]; // Set 122000/94938.48 - Hardener 34000/27002.92
            }
            // 9. Epoxy Filler EF
            elseif (str_contains($nl, 'filler ef') && str_contains($nl, 'hardener')) {
                $prices = [29000, 23216.20];
            } elseif (str_contains($nl, 'filler ef')) {
                $prices = [72000, 58063.04]; // Set 101000/81279.24 - Hardener 29000/23216.20
            }
            // 10. Epoxy Primer & Hardener
            elseif (str_contains($nl, 'epoxy hardener') && str_contains($size, '0.05')) {
                $prices = [12000, 9384.00];
            } elseif (str_contains($nl, 'epoxy hardener') && str_contains($size, '0.2')) {
                $prices = [27000, 21935.93];
            } elseif (str_contains($nl, 'epoxy primer') && str_contains($size, '0.2')) {
                $prices = [26000, 19872.00]; // Set 38000/29256.00 - Hardener 12000/9384.00
            } elseif (str_contains($nl, 'epoxy primer') && str_contains($size, '0.8')) {
                $prices = [89000, 67322.47]; // Set 116000/89258.40 - Hardener 27000/21935.93
            }
            // 11. PU QS 401
            elseif (str_contains($nl, 'qs 401') && str_contains($nl, 'hardener')) {
                $prices = [31000, 24613.68];
            } elseif (str_contains($nl, 'qs 401')) {
                $prices = [93000, 70505.12]; // Set 124000/95118.80 - Hardener 31000/24613.68
            }
            // 12. PP Primer
            elseif (str_contains($nl, 'pp primer') && str_contains($size, '0.2')) {
                $prices = [25000, 20516.00];
            } elseif (str_contains($nl, 'pp primer') && str_contains($size, '1 lt')) {
                $prices = [88000, 71947.68];
            }
            // 13. PU Thinner, Degreaser, Putty, NC Thinner
            elseif (str_contains($nl, 'pu thinner') && str_contains($size, '1 lt')) {
                $prices = [59000, 43096.48];
            } elseif (str_contains($nl, 'degreaser') && str_contains($size, '1 lt')) {
                $prices = [56000, 42555.52];
            } elseif (str_contains($nl, 'spot putty')) {
                $prices = [33000, 27876.00];
            } elseif (str_contains($nl, 'nc thinner super high gloss') && str_contains($size, '5 lt')) {
                $prices = [289000, 201838.80];
            } elseif (str_contains($nl, 'nc thinner super high gloss') && str_contains($size, '1 lt')) {
                $prices = [60000, 60000.00]; // Tidak ada di data faktur
            } elseif (str_contains($nl, 'nc thinner high gloss') && str_contains($size, '5 lt')) {
                $prices = [250000, 175997.73];
            } elseif (str_contains($nl, 'nc thinner high gloss') && str_contains($size, '1 lt')) {
                $prices = [55000, 36064.00];
            }

            if ($prices) {
                $product->update([
                    'selling_price' => $prices[0],
                    'purchase_price' => $prices[1],
                ]);
                $updated++;
            } else {
                $unmatched[] = "{$product->id}: {$name} ({$product->size})";
            }
        }

        $this->info("Berhasil menyesuaikan {$updated} produk.");
        if (! empty($unmatched)) {
            $this->warn('Tidak ada padanan di Excel: '.implode(', ', $unmatched));
        }

        return self::SUCCESS;
    }
}
