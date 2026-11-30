<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Kartu Stok Semua Produk — PT Auto Prima Sukses</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 10mm 10mm;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #000000;
            font-size: 10.5px;
            line-height: 1.35;
            background: #e2e8f0;
            padding: 16px;
        }
        .no-print {
            max-width: 210mm;
            margin: 0 auto 12px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
        }
        .btn {
            display: inline-block;
            padding: 8px 16px;
            font-weight: 700;
            font-size: 12px;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0B2D6B;
        }
        .btn-primary {
            background: #0B2D6B;
            color: #ffffff;
            border-color: #0B2D6B;
        }
        .sheet {
            width: 100%;
            max-width: 210mm;
            margin: 0 auto;
            background: #ffffff;
            padding: 10mm;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #000000;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }
        .brand { display: flex; align-items: center; gap: 10px; }
        .brand img { width: 110px; height: auto; filter: grayscale(100%) contrast(150%); }
        .company-name { font-size: 14px; font-weight: 700; }
        .sub { font-size: 10px; }
        .doc-title { font-size: 14px; font-weight: 700; text-transform: uppercase; text-align: right; }

        table { width: 100%; border-collapse: collapse; border: 1px solid #000000; }
        th, td {
            border: 1px solid #000000;
            padding: 4px 6px;
            font-size: 10px;
            text-align: left;
        }
        th { text-transform: uppercase; font-weight: 700; }
        .right { text-align: right; font-variant-numeric: tabular-nums; }
        .center { text-align: center; }

        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff; padding: 0; margin: 0; }
            .sheet { max-width: none; margin: 0; padding: 0; box-shadow: none; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <a href="{{ route('products.index') }}" class="btn">← Kembali ke Daftar Produk</a>
        <button type="button" onclick="window.print()" class="btn btn-primary">Cetak Rekap Kartu Stok</button>
    </div>

    <div class="sheet">
        <div class="header">
            <div class="brand">
                <img src="{{ asset('images/logo-aps.jpeg') }}" alt="PT APS" onerror="this.style.display='none'">
                <div>
                    <p class="company-name">PT Auto Prima Sukses</p>
                    <p class="sub">Jawa Timur, Indonesia · autoprimasukses.com</p>
                </div>
            </div>
            <div>
                <p class="doc-title">REKAP KARTU STOK PRODUK</p>
                <p class="sub" style="text-align:right;">Total: {{ $products->count() }} Produk · Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th class="center" style="width: 28px;">No</th>
                    <th>Nama Produk</th>
                    <th style="width: 65px;">Ukuran</th>
                    <th style="width: 75px;">Kategori</th>
                    <th class="right" style="width: 55px;">Keluar</th>
                    <th class="right" style="width: 65px;">Sisa (pcs)</th>
                    <th class="right" style="width: 50px;">Dus</th>
                    <th class="right" style="width: 82px;">Harga Jatim</th>
                    <th class="right" style="width: 82px;">Harga Bali</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $idx => $p)
                <tr>
                    <td class="center">{{ $idx + 1 }}</td>
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->size }}</td>
                    <td>{{ $p->category ?: '-' }}</td>
                    <td class="right">{{ number_format((int) ($p->total_out ?? 0)) }}</td>
                    <td class="right"><strong>{{ number_format($p->stock) }}</strong></td>
                    <td class="right">{{ number_format($p->boxes) }}</td>
                    <td class="right">{{ number_format($p->selling_price, 0, ',', '.') }}</td>
                    <td class="right">{{ number_format($p->effective_bali_price, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
