<?php

namespace App\Services;

use App\Models\Product;

class HuberKnowledgeService
{
    /**
     * Build official Huber Automotive Refinishes (PT Rajawali Hiyoto)
     * technical knowledge, layering order, and compatible product suggestions.
     */
    public static function analyze(Product $product): array
    {
        $name = strtolower($product->name);
        $brand = strtolower((string) ($product->brand ?: 'Huber'));
        $isHuber = str_contains($brand, 'huber');

        $profile = self::matchProductProfile($product, $name, strtolower((string) ($product->category ?: $product->category_from_name)));

        $allProducts = Product::query()->orderBy('name')->get();
        $recommendations = [];

        foreach ($profile['recommend'] as $rec) {
            $matched = $allProducts->first(function (Product $p) use ($rec) {
                return stripos($p->name, $rec['keyword']) !== false;
            });

            $recommendations[] = [
                'role' => $rec['role'],
                'name' => $rec['name'],
                'segment_type' => $rec['segment_type'],
                'reason' => $rec['reason'],
                'product' => $matched,
            ];
        }

        return [
            'is_huber' => $isHuber,
            'manufacturer' => 'PT Rajawali Hiyoto (Bandung/Cimahi, berdiri 1973 · ISO 9001:2015 & ISO 14001)',
            'tagline' => 'here your journey begins',
            'segment' => $profile['segment'],
            'type' => $profile['type'],
            'ratio' => $profile['ratio'],
            'active_step' => $profile['step'],
            'highlights' => $profile['highlights'],
            'technical' => $profile['technical'],
            'data_notes' => $profile['data_notes'],
            'safety' => [
                'Hindari menghirup uap cat dan kontak langsung dengan kulit atau mata; pastikan ventilasi ruang kerja baik.',
                'Gunakan APD lengkap saat penyemprotan: pelindung kulit, kacamata pelindung, dan fresh air supply respirator.',
                'Pelarut mudah menguap dan mudah terbakar — jauhkan dari percikan api dan sumber panas. Rujuk MSDS/TDS resmi Huber untuk detail lengkap.',
            ],
            'layers' => [
                ['step' => 1, 'title' => 'Metal Body', 'products' => 'Substrat bodi kendaraan yang bersih & bebas minyak'],
                ['step' => 2, 'title' => 'Anti-Corrosive Primer', 'products' => 'Epoxy Primer / Epoxy Primer FD (Medium) · PU Rapid Primer RS 4100 / PSEP Pro (Premium)'],
                ['step' => 3, 'title' => 'Putty (Dempul)', 'products' => 'Spot Putty 101 (1K)'],
                ['step' => 4, 'title' => 'Primer Surfacer', 'products' => 'PU Primer QS 401 / Epoxy Filler EF (Medium)'],
                ['step' => 5, 'title' => 'Basecoat / Solid Color', 'products' => 'Basecoat T200 / NC Topcoat (Medium) · Basecoat P2000 / PU Enamel 601 (Premium)'],
                ['step' => 6, 'title' => 'Clearcoat (Pelindung)', 'products' => 'Clear GP 101 / LC 001 / MS 201 (Medium) · HS 503 / Crystal MS / MS 502 / RC 4100 (Premium)'],
            ],
            'recommendations' => $recommendations,
        ];
    }

    private static function matchProductProfile(Product $product, string $name, string $category): array
    {
        if (str_contains($name, 't200') || str_contains($category, 'basecoat')) {
            return [
                'segment' => 'Medium Class (Middle Segment)',
                'type' => '1K (Sistem Mixing Machine / Tinting)',
                'ratio' => '1 : 0,8–1 (Basecoat T200 : Huber PU Thinner)',
                'step' => 5,
                'highlights' => [
                    'Menghasilkan warna solid, metalik, pearl, crystal effect, hingga candy tone dengan akurasi warna tinggi.',
                    'Cocok untuk pengecatan baru maupun ulang (spot panel hingga full body).',
                    'Daya tutup dan daya sebar baik serta mudah diaplikasikan.',
                ],
                'technical' => [
                    ['label' => 'Aplikasi Spray Gun', 'value' => 'Gravity feed, 2 x 1 coat, nozzle 1,2–1,5 mm, tekanan 2–4 bar'],
                    ['label' => 'Flash-off & Kering', 'value' => 'Flash-off antar lapis 3–5 menit · Waktu kering 15–20 menit'],
                    ['label' => 'Viskositas Semprot', 'value' => '9–11 detik NK2 @ 25°C'],
                    ['label' => 'Kemasan Resmi', 'value' => '1 L dan 0,2 L (tersedia lewat mixing machine)'],
                ],
                'data_notes' => [],
                'recommend' => [
                    ['role' => 'Dasaran Anti-Korosi', 'name' => 'Huber Epoxy Primer FD', 'keyword' => 'Epoxy FD', 'segment_type' => 'Medium · 2K (4:1)', 'reason' => 'Dasaran anti-korosi cepat kering pada panel metal sebelum dempul/surfacer.'],
                    ['role' => 'Primer Surfacer', 'name' => 'Huber PU Primer QS 401', 'keyword' => 'QS 401', 'segment_type' => 'Medium · 2K (4:1)', 'reason' => 'Surfacer halus & cepat amplas (< 30 menit di iklim tropis) sebelum naik warna T200.'],
                    ['role' => 'Pengencer Wajib', 'name' => 'Huber PU Thinner', 'keyword' => 'PU Thinner', 'segment_type' => 'Medium · Thinner', 'reason' => 'Pengencer resmi rasio 1 : 0,8–1 untuk viskositas semprot T200 yang optimal.'],
                    ['role' => 'Clearcoat (Spot/Medium)', 'name' => 'Huber Clear GP 101', 'keyword' => 'GP 101', 'segment_type' => 'Medium · 2K (4:1)', 'reason' => 'Cepat kering tanpa oven, cocok untuk perbaikan panel & spot job.'],
                    ['role' => 'Clearcoat (Full Body)', 'name' => 'Huber Clear LC 001', 'keyword' => 'LC 001', 'segment_type' => 'Medium · 2K (4:1)', 'reason' => 'Ekonomis dan cepat kering untuk pengecatan seluruh bodi.'],
                    ['role' => 'Clearcoat (Kilap & UV Terbaik)', 'name' => 'Huber Clear MS 201', 'keyword' => 'MS 201', 'segment_type' => 'Medium · 2K (2:1)', 'reason' => 'Medium solid dengan lapisan keras, kilap tahan lama, dan ketahanan UV tinggi.'],
                ],
            ];
        }

        if (str_contains($name, 'gp 101')) {
            return [
                'segment' => 'Medium Class (Middle Segment)',
                'type' => '2K (Base + Hardener 101)',
                'ratio' => '4 : 1 (Clear GP 101 : Hardener 101)',
                'step' => 6,
                'highlights' => [
                    'Cepat kering tanpa oven, ideal untuk perbaikan cepat (spot & medium job).',
                    'Flow baik dengan kilap tinggi, tahan lama, dan ekonomis (kemasan kaleng kuning).',
                ],
                'technical' => [
                    ['label' => 'Kemasan Set 1 L', 'value' => '0,8 L Clear + 0,2 L Hardener (6 set/box)'],
                    ['label' => 'Kemasan Set Kecil', 'value' => 'Tercantum 0,3 L (0,2 + 0,1) isi 12/box — lihat catatan data'],
                ],
                'data_notes' => [
                    'Set kecil Transparan GP 101 di tabel kemasan tertulis 0,3 L (0,2 + 0,1) yang tidak sesuai rasio 4:1. Disarankan konfirmasi ke tim Huber.',
                ],
                'recommend' => [
                    ['role' => 'Lapisan Warna (Basecoat)', 'name' => 'Huber Basecoat T200', 'keyword' => 'T200', 'segment_type' => 'Medium · 1K', 'reason' => 'Warna dasar solid/metalik/pearl sebelum dilapisi Clear GP 101.'],
                    ['role' => 'Pengencer', 'name' => 'Huber PU Thinner', 'keyword' => 'PU Thinner', 'segment_type' => 'Medium · Thinner', 'reason' => 'Pengencer kompatibel untuk sistem PU/Clearcoat Huber.'],
                    ['role' => 'Alternatif Kilap Tinggi', 'name' => 'Huber Clear MS 201', 'keyword' => 'MS 201', 'segment_type' => 'Medium · 2K (2:1)', 'reason' => 'Pilihan upgrade jika membutuhkan ketahanan UV & kekerasan ekstra.'],
                ],
            ];
        }

        if (str_contains($name, 'lc 001')) {
            return [
                'segment' => 'Medium Class (Middle Segment)',
                'type' => '2K (Base + Hardener 001)',
                'ratio' => '4 : 1 (Clear LC 001 : Hardener 001)',
                'step' => 6,
                'highlights' => [
                    'Cepat kering tanpa oven, dirancang ekonomis untuk perbaikan besar (full body).',
                    'Menghasilkan kilap yang baik dan merata (kemasan kaleng hijau).',
                ],
                'technical' => [
                    ['label' => 'Kemasan Set 1 L', 'value' => '0,8 L Clear + 0,2 L Hardener (6 set/box)'],
                    ['label' => 'Kemasan Set 0,25 L', 'value' => '0,2 L Clear + 0,05 L Hardener (12 set/box)'],
                ],
                'data_notes' => [],
                'recommend' => [
                    ['role' => 'Lapisan Warna (Basecoat)', 'name' => 'Huber Basecoat T200', 'keyword' => 'T200', 'segment_type' => 'Medium · 1K', 'reason' => 'Pasangan warna dasar 1K untuk pengecatan full body sebelum Clear LC 001.'],
                    ['role' => 'Pengencer', 'name' => 'Huber PU Thinner', 'keyword' => 'PU Thinner', 'segment_type' => 'Medium · Thinner', 'reason' => 'Pengencer standar seluruh produk cat otomotif Huber.'],
                    ['role' => 'Primer Surfacer', 'name' => 'Huber Epoxy Filler EF', 'keyword' => 'Filler EF', 'segment_type' => 'Medium · 2K (4:1)', 'reason' => 'Mengisi pori-pori bodi secara merata sebelum cat dasar full body.'],
                ],
            ];
        }

        if (str_contains($name, 'ms 201') || str_contains($name, 'ms 210')) {
            return [
                'segment' => 'Medium Class (Middle Segment)',
                'type' => '2K Medium Solid (Base + Hardener)',
                'ratio' => '2 : 1 (Clear MS 201 : Hardener)',
                'step' => 6,
                'highlights' => [
                    'Medium Solid dengan kilap tinggi yang tahan lama dan lapisan akhir yang keras.',
                    'Daya sebar optimal serta ketahanan sangat baik terhadap cuaca & sinar UV (kemasan oranye).',
                ],
                'technical' => [
                    ['label' => 'Kemasan Set 1,5 L', 'value' => '1 L Clear + 0,5 L Hardener (6 set/box)'],
                    ['label' => 'Kemasan Set 0,6 L', 'value' => '0,4 L Clear + 0,2 L Hardener (6 set/box)'],
                ],
                'data_notes' => [
                    'Pada tabel kemasan tercantum nama "Transparan MS 210", sedangkan di bagian katalog lain tertulis "MS 201" (kemungkinan salah ketik; merujuk pada produk yang sama: MS 201).',
                ],
                'recommend' => [
                    ['role' => 'Lapisan Warna (Basecoat)', 'name' => 'Huber Basecoat T200', 'keyword' => 'T200', 'segment_type' => 'Medium · 1K', 'reason' => 'Memberikan kedalaman warna optimal di bawah lapisan Clear MS 201.'],
                    ['role' => 'Pengencer', 'name' => 'Huber PU Thinner', 'keyword' => 'PU Thinner', 'segment_type' => 'Medium · Thinner', 'reason' => 'Membantu flow & leveling kilap maksimal pada aplikasi 2K.'],
                    ['role' => 'Primer Surfacer', 'name' => 'Huber PU Primer QS 401', 'keyword' => 'QS 401', 'segment_type' => 'Medium · 2K (4:1)', 'reason' => 'Dasaran rata agar pantulan kilap MS 201 maksimal.'],
                ],
            ];
        }

        if (str_contains($name, 'doff')) {
            return [
                'segment' => 'Medium Class (Middle Segment)',
                'type' => '2K PU Transparan Doff',
                'ratio' => '4 : 1 (PU Clear Doff : Hardener)',
                'step' => 6,
                'highlights' => [
                    'Menghasilkan tampilan matt / doff yang halus dan merata.',
                    'Cocok untuk bodi mobil, sepeda motor, maupun helm (kemasan hijau tua).',
                ],
                'technical' => [
                    ['label' => 'Kemasan Tabel Katalog', 'value' => 'Set 1 L (0,8 + 0,2) dan Set 0,25 L (0,2 + 0,05)'],
                ],
                'data_notes' => [
                    'Dokumen Packaging Architecture menyebut kemasan 0,9 L, sedangkan tabel e-catalog menyebut set 1 L (0,8 + 0,2). Konfirmasikan kemasan fisik ke tim Huber.',
                ],
                'recommend' => [
                    ['role' => 'Lapisan Warna (Basecoat)', 'name' => 'Huber Basecoat T200', 'keyword' => 'T200', 'segment_type' => 'Medium · 1K', 'reason' => 'Warna dasar solid/metalik yang dapat di-finish doff dengan PU Clear Doff.'],
                    ['role' => 'Pengencer', 'name' => 'Huber PU Thinner', 'keyword' => 'PU Thinner', 'segment_type' => 'Medium · Thinner', 'reason' => 'Pengencer kompatibel untuk sistem PU 2K Huber.'],
                ],
            ];
        }

        if (str_contains($name, 'pp primer')) {
            return [
                'segment' => 'Medium Class (Middle Segment)',
                'type' => '1K (Air Dry)',
                'ratio' => 'Siap pakai (1K)',
                'step' => 2,
                'highlights' => [
                    'Meningkatkan daya rekat cat pada komponen plastik otomotif (bumper, spion, trim).',
                    'Khusus substrat plastik KECUALI PE (Polyethylene).',
                ],
                'technical' => [
                    ['label' => 'Kemasan', 'value' => '1 L (6 kaleng/box) dan 0,2 L tercantum di tabel'],
                ],
                'data_notes' => [
                    'Jangan gunakan Huber Degreaser pada substrat plastik/fiberglass karena tidak direkomendasikan di dokumen.',
                ],
                'recommend' => [
                    ['role' => 'Primer Surfacer', 'name' => 'Huber PU Primer QS 401', 'keyword' => 'QS 401', 'segment_type' => 'Medium · 2K (4:1)', 'reason' => 'Lapisan surfacer halus di atas PP Primer sebelum pengecatan warna.'],
                    ['role' => 'Lapisan Warna', 'name' => 'Huber Basecoat T200', 'keyword' => 'T200', 'segment_type' => 'Medium · 1K', 'reason' => 'Pewarnaan bumper/komponen plastik setelah PP Primer.'],
                ],
            ];
        }

        if (str_contains($name, 'qs 401') || str_contains($name, 'filler ef') || str_contains($name, 'epoxy')) {
            $isSurfacer = str_contains($name, 'qs 401') || str_contains($name, 'filler ef');

            return [
                'segment' => 'Medium Class (Middle Segment)',
                'type' => '2K (Base + Hardener)',
                'ratio' => '4 : 1 (Base : Hardener)',
                'step' => $isSurfacer ? 4 : 2,
                'highlights' => $isSurfacer
                    ? [
                        'Mengisi pori-pori permukaan dengan baik, leveling bagus, tekstur halus & mudah diamplas.',
                        'PU Primer QS 401 dapat diamplas < 30 menit (iklim tropis); Epoxy Filler EF fleksibel & daya lekat sangat baik.',
                    ]
                    : [
                        'Primer anti-korosi dengan daya lekat kuat pada metal body, permukaan halus, dan mudah diamplas.',
                        'Epoxy Primer FD (kaleng teal/tosca) unggul cepat kering; Epoxy Primer standar tersedia warna abu-abu & putih.',
                    ],
                'technical' => [
                    ['label' => 'Hasil Akhir', 'value' => 'Doff (tampilan rata sebagai dasaran enamel/basecoat)'],
                    ['label' => 'Kemasan Set', 'value' => 'Set 1 L (0,8 + 0,2) 6 kaleng/box · Set 0,25 L (0,2 + 0,05) 12 kaleng/box'],
                ],
                'data_notes' => [],
                'recommend' => [
                    ['role' => 'Pembersih Metal Awal', 'name' => 'Huber Degreaser', 'keyword' => 'Degreaser', 'segment_type' => 'Medium · Pembersih', 'reason' => 'Menghilangkan minyak, lemak & kotoran pada panel logam sebelum aplikasi primer.'],
                    ['role' => 'Dempul Halus', 'name' => 'Huber Spot Putty 101', 'keyword' => 'Putty', 'segment_type' => 'Medium · 1K', 'reason' => 'Mengisi lubang kecil & goresan di atas Epoxy Primer.'],
                    ['role' => 'Pengencer', 'name' => 'Huber PU Thinner', 'keyword' => 'PU Thinner', 'segment_type' => 'Medium · Thinner', 'reason' => 'Pengencer resmi untuk sistem primer & filler Huber.'],
                    ['role' => 'Lapisan Warna Berikutnya', 'name' => 'Huber Basecoat T200', 'keyword' => 'T200', 'segment_type' => 'Medium · 1K', 'reason' => 'Lapisan warna setelah primer surfacer diamplas halus.'],
                ],
            ];
        }

        if (str_contains($name, 'putty')) {
            return [
                'segment' => 'Medium Class (Middle Segment)',
                'type' => '1K (Siap Pakai)',
                'ratio' => '1K (Tanpa Hardener)',
                'step' => 3,
                'highlights' => [
                    'Mengisi permukaan tidak rata, lubang kecil (pinhole), dan goresan pada perbaikan bodi.',
                    'Daya lekat baik di atas 1K Primer, Epoxy Primer, maupun lapisan original (termasuk ThermoPlastic Acrylic).',
                ],
                'technical' => [
                    ['label' => 'Hasil Akhir & Warna', 'value' => 'Matt · Cokelat'],
                    ['label' => 'Kemasan', 'value' => '200 gram/tube (1 box = 15 tube)'],
                ],
                'data_notes' => [],
                'recommend' => [
                    ['role' => 'Primer Dasar', 'name' => 'Huber Epoxy Primer FD', 'keyword' => 'Epoxy FD', 'segment_type' => 'Medium · 2K (4:1)', 'reason' => 'Lapisan anti-korosi di bawah Spot Putty pada metal telanjang.'],
                    ['role' => 'Primer Surfacer Lanjutan', 'name' => 'Huber PU Primer QS 401', 'keyword' => 'QS 401', 'segment_type' => 'Medium · 2K (4:1)', 'reason' => 'Menutup area dempul agar rata sempurna sebelum Basecoat T200.'],
                ],
            ];
        }

        if (str_contains($name, 'nc top coat') || str_contains($name, 'nc topcoat')) {
            return [
                'segment' => 'Medium Class (Middle Segment)',
                'type' => '1K (Nitroselulosa)',
                'ratio' => 'Campur dengan NC Thinner High Gloss / Super High Gloss',
                'step' => 5,
                'highlights' => [
                    'Cepat kering, kilap tinggi, daya tutup dan kualitas warna baik.',
                    'Cocok untuk besi/baja, kayu, kendaraan, alat industri, furniture, dan plastik tipe ABS.',
                ],
                'technical' => [
                    ['label' => 'Kemasan', 'value' => '0,9 L (6 kaleng/box) dan 0,2 L (12 kaleng/box)'],
                ],
                'data_notes' => [],
                'recommend' => [
                    ['role' => 'Pengencer Kilap', 'name' => 'Huber NC Thinner High Gloss', 'keyword' => 'High Gloss', 'segment_type' => 'Medium · NC Thinner', 'reason' => 'Pengencer khusus NC Primer & NC Topcoat (BJ 0,85–0,87 g/cm³).'],
                    ['role' => 'Pengencer Pengeringan Lambat', 'name' => 'Huber NC Thinner Super High Gloss', 'keyword' => 'Super High Gloss', 'segment_type' => 'Medium · NC Thinner', 'reason' => 'Pengeringan lebih lambat untuk hasil kilap ekstra (BJ 0,86–0,88 g/cm³).'],
                ],
            ];
        }

        if (str_contains($name, 'nc thinner')) {
            $isSuper = str_contains($name, 'super');

            return [
                'segment' => 'Medium Class (Middle Segment)',
                'type' => '1K / NC Thinner',
                'ratio' => 'Sesuaikan viskositas semprot aplikasi NC',
                'step' => 5,
                'highlights' => [
                    $isSuper
                        ? 'Pengeringan lebih lambat untuk membantu aliran cat dan kilap ekstra pada sistem NC.'
                        : 'Pengencer khusus untuk NC Primer dan NC Topcoat agar hasil kilap rata.',
                ],
                'technical' => [
                    ['label' => 'Berat Jenis', 'value' => $isSuper ? '0,86–0,88 g/cm³' : '0,85–0,87 g/cm³'],
                    ['label' => 'Kemasan', 'value' => '1 L (6 kaleng/box) dan 5 L (4 kaleng/box)'],
                ],
                'data_notes' => [
                    'Tabel katalog memuat kisaran suhu >30°C (panel) dan 20–30°C (seluruh mobil), namun pemetaan spesifik tiap NC Thinner ke suhu tersebut tidak tertulis eksplisit di dokumen.',
                ],
                'recommend' => [
                    ['role' => 'Cat Utama Kompatibel', 'name' => 'Huber NC Top Coat 1K', 'keyword' => 'NC Top Coat', 'segment_type' => 'Medium · 1K', 'reason' => 'Cat nitroselulosa cepat kering untuk besi/baja, kayu, dan plastik ABS.'],
                ],
            ];
        }

        if (str_contains($name, 'degreaser')) {
            return [
                'segment' => 'Medium Class (Middle Segment)',
                'type' => 'Pembersih Permukaan Logam',
                'ratio' => 'Siap pakai (lap langsung dengan kain bersih)',
                'step' => 1,
                'highlights' => [
                    'Pembersih serba guna logam untuk menghilangkan lemak, minyak, kotoran, sisa cat, dan permukaan primer.',
                    'PENTING: TIDAK direkomendasikan untuk plastik dan fiberglass.',
                ],
                'technical' => [
                    ['label' => 'Kemasan', 'value' => '1 L (6 kaleng/box)'],
                ],
                'data_notes' => [],
                'recommend' => [
                    ['role' => 'Primer Setelah Pembersihan', 'name' => 'Huber Epoxy Primer FD', 'keyword' => 'Epoxy FD', 'segment_type' => 'Medium · 2K (4:1)', 'reason' => 'Aplikasikan segera setelah panel logam bersih dari minyak & debu.'],
                    ['role' => 'Primer Surfacer', 'name' => 'Huber PU Primer QS 401', 'keyword' => 'QS 401', 'segment_type' => 'Medium · 2K (4:1)', 'reason' => 'Alternatif surfacer cepat amplas sebelum pengecatan warna.'],
                ],
            ];
        }

        // Default / PU Thinner or general products
        return [
            'segment' => str_contains($name, 'p2000') || str_contains($name, 'hs 503') || str_contains($name, '4100') || str_contains($name, '502')
                ? 'Premium Class (High Segment)'
                : 'Medium Class (Middle Segment)',
            'type' => str_contains($name, 'thinner') ? 'Pengencer Universal Sistem Cat Huber' : '2K / 1K Automotive Refinishes',
            'ratio' => str_contains($name, 'thinner')
                ? 'Mengikuti rasio produk pasangan (contoh: Basecoat T200 = 1 : 0,8–1)'
                : 'Mengikuti TDS / label kemasan produk',
            'step' => str_contains($category, 'thinner') ? 5 : 6,
            'highlights' => [
                $product->display_description,
            ],
            'technical' => [
                ['label' => 'Kemasan Terdaftar', 'value' => $product->size.' ('.$product->box_content.' pcs/dus)'],
            ],
            'data_notes' => [],
            'recommend' => [
                ['role' => 'Basecoat Utama', 'name' => 'Huber Basecoat T200', 'keyword' => 'T200', 'segment_type' => 'Medium · 1K', 'reason' => 'Sistem warna tinting untuk solid, metalik, dan pearl.'],
                ['role' => 'Clearcoat Cepat Kering', 'name' => 'Huber Clear GP 101', 'keyword' => 'GP 101', 'segment_type' => 'Medium · 2K (4:1)', 'reason' => 'Clearcoat ekonomis cepat kering tanpa oven untuk spot & medium job.'],
                ['role' => 'Clearcoat Kilap Tinggi', 'name' => 'Huber Clear MS 201', 'keyword' => 'MS 201', 'segment_type' => 'Medium · 2K (2:1)', 'reason' => 'Clearcoat medium solid tahan cuaca dan sinar UV.'],
            ],
        ];
    }
}
