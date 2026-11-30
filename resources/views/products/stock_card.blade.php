<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu Stok Produk {{ $product->name }} — PT Auto Prima Sukses</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 10mm 12mm;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #000000;
            font-size: 11.5px;
            line-height: 1.4;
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
            min-height: 277mm;
            margin: 0 auto;
            background: #ffffff;
            padding: 10mm 12mm;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #000000;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .brand img {
            width: 120px;
            height: auto;
            filter: grayscale(100%) contrast(150%);
        }
        .company-name { font-size: 15px; font-weight: 700; }
        .sub { font-size: 10.5px; }
        .doc-meta { text-align: right; }
        .doc-title { font-size: 15px; font-weight: 700; text-transform: uppercase; }

        .info-grid {
            display: grid;
            grid-template-columns: 1.3fr 1fr;
            gap: 12px;
            border: 1px solid #000000;
            padding: 8px 10px;
            margin-bottom: 12px;
        }
        .info-row { font-size: 11.5px; margin-bottom: 2px; }
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            margin-bottom: 12px;
        }
        .summary-box {
            border: 1px solid #000000;
            padding: 6px 8px;
            text-align: center;
        }
        .summary-label { font-size: 10px; text-transform: uppercase; }
        .summary-val { font-size: 14px; font-weight: 700; margin-top: 2px; font-variant-numeric: tabular-nums; }

        table { width: 100%; border-collapse: collapse; border: 1px solid #000000; }
        th, td {
            border: 1px solid #000000;
            padding: 5px 7px;
            font-size: 11px;
            text-align: left;
        }
        th { text-transform: uppercase; font-weight: 700; background: #ffffff; }
        .right { text-align: right; font-variant-numeric: tabular-nums; }
        .center { text-align: center; }

        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff; padding: 0; margin: 0; }
            .sheet { max-width: none; min-height: 0; margin: 0; padding: 0; box-shadow: none; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <a href="{{ route('products.index') }}" class="btn">← Kembali ke Daftar Produk</a>
        <div style="display:flex;gap:8px;">
            <a href="{{ route('products.stock_card_all') }}" class="btn">Rekap Semua Produk</a>
            <button type="button" onclick="window.print()" class="btn btn-primary">Cetak Kartu Produk</button>
        </div>
    </div>

    <div class="sheet">
        <div class="header">
            <div class="brand">
                <img src="{{ asset('images/logo-aps.jpeg') }}" alt="PT APS" onerror="this.style.display='none'">
                <div>
                    <p class="company-name">PT Auto Prima Sukses</p>
                    <p class="sub">Distributor Cat &amp; Pelapis Otomotif Huber</p>
                    <p class="sub">Jawa Timur, Indonesia · autoprimasukses.com</p>
                </div>
            </div>
            <div class="doc-meta">
                <p class="doc-title">KARTU STOK PRODUK</p>
                <p class="sub">Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        <div class="info-grid">
            <div>
                <p class="info-row"><strong>Nama Produk:</strong> {{ $product->name }}</p>
                <p class="info-row"><strong>SKU:</strong> {{ $product->sku ?: '-' }} | <strong>Ukuran:</strong> {{ $product->size }}</p>
                <p class="info-row"><strong>Kategori / Merk:</strong> {{ $product->category ?: '-' }} / {{ $product->brand ?: '-' }}</p>
            </div>
            <div>
                <p class="info-row"><strong>Harga Jatim:</strong> Rp {{ number_format($product->selling_price, 0, ',', '.') }}</p>
                <p class="info-row"><strong>Harga Bali (+5%):</strong> Rp {{ number_format($product->effective_bali_price, 0, ',', '.') }}</p>
                <p class="info-row"><strong>Isi per Dus:</strong> {{ $product->box_content }} pcs</p>
            </div>
        </div>

        <div class="summary-grid">
            <div class="summary-box">
                <p class="summary-label">Stok Awal Tercatat</p>
                <p class="summary-val">{{ number_format($initialStock) }} pcs</p>
            </div>
            <div class="summary-box">
                <p class="summary-label">Total Keluar</p>
                <p class="summary-val">{{ number_format($totalOut) }} pcs</p>
            </div>
            <div class="summary-box">
                <p class="summary-label">Sisa Stok (Pcs)</p>
                <p class="summary-val">{{ number_format($currentStock) }} pcs</p>
            </div>
            <div class="summary-box">
                <p class="summary-label">Sisa Stok (Dus)</p>
                <p class="summary-val">{{ number_format($product->boxes) }} dus</p>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th class="center" style="width: 34px;">No</th>
                    <th style="width: 82px;">Tanggal</th>
                    <th style="width: 120px;">No. Faktur</th>
                    <th>Keluar Ke (Pelanggan / Tujuan)</th>
                    <th style="width: 95px;">Salesman</th>
                    <th class="right" style="width: 72px;">Masuk</th>
                    <th class="right" style="width: 72px;">Keluar</th>
                    <th class="right" style="width: 78px;">Sisa Stok</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="center">-</td>
                    <td>-</td>
                    <td>STOK AWAL</td>
                    <td>Saldo awal tercatat sebelum pengeluaran faktur</td>
                    <td>-</td>
                    <td class="right">{{ number_format($initialStock) }}</td>
                    <td class="right">-</td>
                    <td class="right"><strong>{{ number_format($initialStock) }}</strong></td>
                </tr>
                @forelse($movements as $idx => $move)
                <tr>
                    <td class="center">{{ $idx + 1 }}</td>
                    <td>{{ optional($move['date'])->format('d/m/Y') ?: '-' }}</td>
                    <td>{{ $move['invoice_number'] }}</td>
                    <td>{{ $move['customer_name'] }}</td>
                    <td>{{ $move['sales_person'] }}</td>
                    <td class="right">-</td>
                    <td class="right">{{ number_format($move['qty_out']) }}</td>
                    <td class="right"><strong>{{ number_format($move['balance']) }}</strong></td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="center" style="padding: 14px;">Belum ada riwayat barang keluar dari faktur.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
