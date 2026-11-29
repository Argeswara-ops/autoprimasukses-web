<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Faktur Penjualan {{ $invoice->invoice_number }} — PT Auto Prima Sukses</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 6mm 8mm;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: Tahoma, Verdana, Arial, sans-serif;
            font-weight: 400;
            color: #000000;
            font-size: 10.5px;
            line-height: 1.35;
            background: #e2e8f0;
            padding: 16px;
        }

        .no-print {
            max-width: 210mm;
            margin: 0 auto 10px auto;
            text-align: right;
        }
        .btn-print {
            background: #0B2D6B; color: #ffffff; border: none; padding: 7px 14px;
            font-weight: 700; font-size: 11px; border-radius: 6px; cursor: pointer;
        }
        .btn-print:hover { background: #09245a; }

        .sheet {
            width: 100%;
            max-width: 210mm;
            min-height: 140mm;
            max-height: 142mm;
            margin: 0 auto;
            background: #ffffff;
            padding: 6mm 8mm;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
        }

        /* Header */
        .inv-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #000000;
            padding-bottom: 6px;
            margin-bottom: 8px;
        }
        .logo-box { display: flex; align-items: center; gap: 8px; }
        .logo-box img {
            height: 40px;
            width: 40px;
            object-fit: contain;
            border: 1px solid #000000;
            padding: 1px;
            filter: grayscale(100%) contrast(140%);
        }
        .company-name { font-size: 13px; font-weight: 700; color: #000000; letter-spacing: 0.03em; }
        .company-sub { font-size: 9.5px; font-weight: 400; color: #000000; margin-top: 1px; }

        .meta-box { text-align: right; }
        .doc-title { font-size: 9.5px; font-weight: 400; letter-spacing: 0.08em; text-transform: uppercase; color: #000000; }
        .inv-number { font-size: 13px; font-weight: 700; font-family: Arial, Helvetica, sans-serif; color: #000000; margin: 1px 0; letter-spacing: 0.02em; }
        .meta-line { font-size: 9.5px; font-weight: 400; color: #000000; }

        /* Grid Info */
        .info-grid {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 10px;
            border: 1px solid #000000;
            padding: 6px 8px;
            margin-bottom: 8px;
        }
        .info-col p { font-size: 9.5px; font-weight: 400; margin-bottom: 1.5px; color: #000000; }
        .info-col strong { color: #000000; font-weight: 400; }
        .info-title {
            font-size: 9px;
            font-weight: 400;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #000000;
            border-bottom: 1px solid #000000;
            padding-bottom: 2px;
            margin-bottom: 4px;
        }

        /* Items Table */
        table.items-table { width: 100%; border-collapse: collapse; margin-bottom: 8px; border: 1px solid #000000; }
        table.items-table thead th {
            background: #ffffff;
            color: #000000;
            border-top: 1px solid #000000;
            border-bottom: 1.5px solid #000000;
            border-right: 1px solid #000000;
            padding: 4px 6px;
            text-align: left;
            font-size: 9.5px;
            font-weight: 400;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }
        table.items-table thead th:last-child { border-right: none; }
        table.items-table thead th.right { text-align: right; }
        table.items-table thead th.center { text-align: center; }
        table.items-table tbody tr { border-bottom: 1px solid #000000; }
        table.items-table tbody td {
            padding: 4px 6px;
            font-size: 10px;
            font-weight: 400;
            vertical-align: top;
            border-right: 1px solid #000000;
            color: #000000;
        }
        table.items-table tbody td:last-child { border-right: none; }
        td.right { text-align: right; font-variant-numeric: tabular-nums; font-weight: 400; }
        td.center { text-align: center; }
        .prod-title { font-weight: 400; color: #000000; }
        .prod-sku { font-size: 8.5px; font-weight: 400; color: #000000; letter-spacing: 0.02em; }

        /* Bottom Grid: Instructions & Totals */
        .bottom-grid {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 10px;
            margin-bottom: 10px;
            align-items: start;
        }
        .bank-box {
            border: 1px solid #000000;
            padding: 6px 8px;
            background: #ffffff;
            font-size: 9.5px;
            font-weight: 400;
            color: #000000;
        }
        .bank-box strong { font-weight: 400; }
        .bank-box .bank-title {
            font-weight: 400;
            letter-spacing: 0.04em;
            color: #000000;
            margin-bottom: 2px;
            text-transform: uppercase;
            font-size: 9px;
            border-bottom: 1px solid #000000;
            padding-bottom: 2px;
        }

        .totals-table { width: 100%; border-collapse: collapse; border: 1px solid #000000; }
        .totals-table td {
            padding: 3px 8px;
            font-size: 10px;
            font-weight: 400;
            border-bottom: 1px solid #000000;
            color: #000000;
        }
        .totals-table tr:last-child td { border-bottom: none; }
        .totals-table tr.grand td {
            background: #ffffff;
            color: #000000;
            border-top: 1.5px solid #000000;
            font-weight: 700;
            font-size: 11px;
        }

        /* Signatures */
        .sig-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 10px;
            text-align: center;
            margin-top: 8px;
            page-break-inside: avoid;
        }
        .sig-box {
            border: 1px solid #000000;
            padding: 5px 6px;
            min-height: 58px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .sig-role { font-size: 9px; font-weight: 400; letter-spacing: 0.04em; text-transform: uppercase; color: #000000; }
        .sig-name { font-size: 9.5px; font-weight: 400; border-top: 1px solid #000000; padding-top: 2px; margin: 0 6px; color: #000000; }

        @media print {
            .no-print { display: none !important; }
            body {
                background: #ffffff;
                padding: 0;
                margin: 0;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .sheet {
                max-width: none;
                min-height: 0;
                max-height: 136mm;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <a href="{{ route('invoices.receipt', $invoice) }}"
           style="display:inline-block;margin-right:8px;background:#f8fafc;color:#0B2D6B;border:1px solid #cbd5e1;padding:8px 14px;font-weight:700;font-size:12px;border-radius:8px;text-decoration:none;">
            Mode Struk Thermal (58mm/80mm)
        </a>
        <button class="btn-print" onclick="window.print()">
            Cetak Faktur 1/2 A4 (Dot Matrix / PDF)
        </button>
    </div>

    <div class="sheet">
    <!-- Header -->
    <div class="inv-header">
        <div class="logo-box">
            <img src="{{ public_path('images/logo-aps.jpeg') }}" alt="PT APS" onerror="this.style.display='none'">
            <div>
                <p class="company-name">PT AUTO PRIMA SUKSES</p>
                <p class="company-sub">Distributor Cat &amp; Pelapis Otomotif Huber</p>
                <p class="company-sub">Jawa Timur, Indonesia · autoprimasukses.com</p>
            </div>
        </div>
        <div class="meta-box">
            <p class="doc-title">FAKTUR PENJUALAN (SALES INVOICE)</p>
            <p class="inv-number">{{ $invoice->invoice_number }}</p>
            <p class="meta-line">Tanggal: <strong>{{ optional($invoice->transaction_date ?? $invoice->invoice_date)->format('d F Y') }}</strong></p>
            <p class="meta-line">Jatuh Tempo: <strong>{{ $invoice->due_date ? $invoice->due_date->format('d F Y') : 'Cash / COD' }}</strong></p>
        </div>
    </div>

    <!-- Customer & Terms Info -->
    <div class="info-grid">
        <div class="info-col">
            <p class="info-title">Kepada Yth. (Pelanggan / Toko):</p>
            <p>Nama: <strong>{{ $invoice->customer_name }}</strong></p>
            <p>Alamat: {{ $invoice->customer_address ?: '—' }}</p>
            <p>Telepon: {{ $invoice->customer_phone ?: '—' }}</p>
        </div>
        <div class="info-col">
            <p class="info-title">Ketentuan Transaksi:</p>
            <p>Metode Pembayaran: <strong>{{ $invoice->payment_method ?: 'Transfer Bank' }}</strong></p>
            <p>Salesman: <strong>{{ $invoice->sales_person ?: 'Direct / Sales Kantor' }}</strong></p>
            <p>Status: <strong>{{ strtoupper($invoice->status) }}</strong></p>
            @if($invoice->notes)
            <p>Catatan: <em>{{ $invoice->notes }}</em></p>
            @endif
        </div>
    </div>

    <!-- Items Table -->
    <table class="items-table">
        <thead>
            <tr>
                <th class="center" style="width: 32px;">No</th>
                <th>Nama Barang &amp; Deskripsi Produk</th>
                <th class="center" style="width: 70px;">Ukuran</th>
                <th class="right" style="width: 60px;">Qty</th>
                <th class="right" style="width: 110px;">Harga Satuan</th>
                <th class="right" style="width: 120px;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $idx => $item)
            <tr>
                <td class="center">{{ $idx + 1 }}</td>
                <td>
                    <p class="prod-title">{{ $item->product->name ?? 'Produk Huber' }}</p>
                    @if(optional($item->product)->sku)
                    <p class="prod-sku">SKU: {{ $item->product->sku }}</p>
                    @endif
                </td>
                <td class="center">{{ $item->product->size ?? '-' }}</td>
                <td class="right font-bold">{{ $item->quantity }} pcs</td>
                <td class="right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td class="right font-bold">Rp {{ number_format($item->total ?: ($item->quantity * $item->price), 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Bottom Totals & Payment Info -->
    <div class="bottom-grid">
        <div class="bank-box">
            <p class="bank-title">Instruksi Pembayaran Transfer Bank:</p>
            <p>Pembayaran resmi ditujukan ke rekening perusahaan:</p>
            <p style="margin-top:2px;"><strong>Bank Central Asia (BCA)</strong></p>
            <p>No. Rekening: <strong style="font-size:11px; font-family:'Courier New', Courier, monospace;">8290-888-999</strong></p>
            <p>Atas Nama: <strong>PT AUTO PRIMA SUKSES</strong></p>
            <p style="margin-top:3px; font-size:8.5px;">
                *Mohon cantumkan no faktur <strong>{{ $invoice->invoice_number }}</strong> saat transfer.
            </p>
        </div>

        <div>
            <table class="totals-table">
                <tr>
                    <td>Subtotal</td>
                    <td class="right">Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</td>
                </tr>
                @if($invoice->discount > 0)
                <tr>
                    <td>Diskon</td>
                    <td class="right">- Rp {{ number_format($invoice->discount, 0, ',', '.') }}</td>
                </tr>
                @endif
                <tr>
                    <td>DPP</td>
                    <td class="right">Rp {{ number_format(max(0, $invoice->subtotal - $invoice->discount), 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>PPN (11%)</td>
                    <td class="right">Rp {{ number_format($invoice->tax_ppn ?: $invoice->tax, 0, ',', '.') }}</td>
                </tr>
                <tr class="grand">
                    <td>TOTAL FAKTUR</td>
                    <td class="right">Rp {{ number_format($invoice->grand_total ?: $invoice->total, 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Signatures -->
    <div class="sig-grid">
        <div class="sig-box">
            <p class="sig-role">Penerima / Toko</p>
            <p class="sig-name">( {{ $invoice->customer_name }} )</p>
        </div>
        <div class="sig-box">
            <p class="sig-role">Pengirim / Ekspedisi</p>
            <p class="sig-name">( Sopir / Ekspedisi )</p>
        </div>
        <div class="sig-box">
            <p class="sig-role">Hormat Kami</p>
            <p class="sig-name">PT AUTO PRIMA SUKSES</p>
        </div>
    </div>
    </div>

</body>
</html>
