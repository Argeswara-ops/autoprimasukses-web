<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Faktur Penjualan {{ $invoice->invoice_number }} — PT Auto Prima Sukses</title>
    <style>
        @page {
            size: A5 portrait;
            margin: 0;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: Verdana, Arial, Helvetica, sans-serif;
            font-weight: 400;
            color: #000000;
            font-size: 13.5px;
            line-height: 1.4;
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
            max-width: 148mm;
            min-height: 210mm;
            height: auto;
            margin: 0 auto;
            background: #ffffff;
            padding: 5mm 6mm;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
        }
        .sheet.paper-a4 {
            max-width: 210mm;
            min-height: 297mm;
            padding: 8mm 10mm;
        }
        .sheet.paper-half-a4-landscape {
            max-width: 210mm;
            min-height: 148mm;
            padding: 5mm 8mm;
        }
        .sheet.paper-half-a4-portrait .logo-box img { width: 105px; }
        .sheet.paper-half-a4-portrait .company-name { font-size: 14px; }
        .sheet.paper-half-a4-portrait .company-sub { font-size: 10.5px; }
        .sheet.paper-half-a4-portrait .inv-number { font-size: 14px; }
        .sheet.paper-half-a4-portrait .info-col p { font-size: 11.5px; }
        .sheet.paper-half-a4-portrait table.items-table thead th { font-size: 10.5px; padding: 4px 5px; }
        .sheet.paper-half-a4-portrait table.items-table tbody td { font-size: 11.5px; padding: 4px 5px; }
        .sheet.paper-half-a4-portrait .bank-box { font-size: 11px; padding: 5px 7px; }
        .sheet.paper-half-a4-portrait .totals-table td { font-size: 11.5px; padding: 4px 6px; }
        .sheet.paper-half-a4-portrait .totals-table tr.grand td { font-size: 13px; }
        .sheet.paper-half-a4-portrait .sig-grid { margin-top: 14px; gap: 10px; }
        .sheet.paper-half-a4-portrait .sig-box { min-height: 75px; }
        .sheet.paper-half-a4-portrait .sig-role,
        .sheet.paper-half-a4-portrait .sig-name { font-size: 11px; }
        .sheet.paper-half-a4-landscape .sig-grid { margin-top: 12px; }
        .sheet.paper-half-a4-landscape .sig-box { min-height: 70px; }
        .sheet.paper-half-a4-landscape table.items-table tbody td { padding: 4px 7px; }
        .sheet.paper-half-a4-landscape .info-grid { margin-bottom: 7px; padding: 5px 8px; }
        .sheet.paper-half-a4-landscape .bottom-grid { margin-bottom: 6px; }

        /* Header */
        .inv-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            border-bottom: 2px solid #000000;
            padding-bottom: 6px;
            margin-bottom: 8px;
        }
        .brand-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .logo-box img {
            width: 150px;
            height: auto;
            display: block;
            object-fit: contain;
            padding: 0;
            filter: grayscale(100%) contrast(150%);
        }
        .company-info { text-align: left; }
        .company-name { font-size: 17px; font-weight: 700; color: #000000; letter-spacing: 0.02em; }
        .company-sub { font-size: 12.5px; font-weight: 400; color: #000000; margin-top: 2px; }

        .meta-box { text-align: right; }
        .doc-title { font-size: 12.5px; font-weight: 400; letter-spacing: 0.05em; text-transform: uppercase; color: #000000; }
        .inv-number { font-size: 17px; font-weight: 700; font-family: Verdana, Arial, sans-serif; color: #000000; margin: 2px 0; letter-spacing: 0.02em; }
        .meta-line { font-size: 13px; font-weight: 400; color: #000000; }

        /* Grid Info */
        .info-grid {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 12px;
            border: 1.5px solid #000000;
            padding: 7px 10px;
            margin-bottom: 10px;
        }
        .info-col p { font-size: 13.5px; font-weight: 400; margin-bottom: 2px; color: #000000; }
        .info-col strong { color: #000000; font-weight: 400; }
        .info-title {
            font-size: 12px;
            font-weight: 400;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #000000;
            border-bottom: 1.5px solid #000000;
            padding-bottom: 2px;
            margin-bottom: 4px;
        }

        /* Items Table */
        table.items-table { width: 100%; border-collapse: collapse; margin-bottom: 10px; border: 1.5px solid #000000; }
        table.items-table thead th {
            background: #ffffff;
            color: #000000;
            border-top: 1.5px solid #000000;
            border-bottom: 2px solid #000000;
            border-right: 1.5px solid #000000;
            padding: 6px 8px;
            text-align: left;
            font-size: 12.5px;
            font-weight: 400;
            letter-spacing: 0.03em;
            text-transform: uppercase;
        }
        table.items-table thead th:last-child { border-right: none; }
        table.items-table thead th.right { text-align: right; }
        table.items-table thead th.center { text-align: center; }
        table.items-table tbody tr { border-bottom: 1.5px solid #000000; page-break-inside: avoid; }
        table.items-table tbody td {
            padding: 6px 8px;
            font-size: 13.5px;
            font-weight: 400;
            vertical-align: top;
            border-right: 1.5px solid #000000;
            color: #000000;
        }
        table.items-table tbody td:last-child { border-right: none; }
        td.right { text-align: right; font-variant-numeric: tabular-nums; font-weight: 400; }
        td.center { text-align: center; }
        .prod-title { font-weight: 400; color: #000000; }
        .prod-sku { font-size: 12px; font-weight: 400; color: #000000; letter-spacing: 0.02em; margin-top: 1px; }

        /* Bottom Grid: Instructions & Totals */
        .bottom-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 10px;
            margin-bottom: 10px;
            align-items: start;
            page-break-inside: avoid;
        }
        .bank-box {
            border: 1.5px solid #000000;
            padding: 6px 10px;
            background: #ffffff;
            font-size: 12.5px;
            font-weight: 400;
            line-height: 1.4;
            color: #000000;
        }
        .bank-box strong { font-weight: 400; }
        .bank-box .bank-title {
            font-weight: 400;
            letter-spacing: 0.03em;
            color: #000000;
            margin-bottom: 2px;
            text-transform: uppercase;
            font-size: 12px;
        }

        .totals-table { width: 100%; border-collapse: collapse; border: 1.5px solid #000000; }
        .totals-table td {
            padding: 6px 8px;
            font-size: 13.5px;
            font-weight: 400;
            border-bottom: 1.5px solid #000000;
            color: #000000;
        }
        .totals-table tr:last-child td { border-bottom: none; }
        .totals-table tr.grand td {
            background: #ffffff;
            color: #000000;
            font-weight: 700;
            font-size: 15px;
        }

        /* Signatures */
        .sig-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 16px;
            text-align: center;
            margin-top: 22px;
            page-break-inside: avoid;
        }
        .sig-box {
            border: none;
            padding: 4px 6px;
            min-height: 92px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .sig-role { font-size: 12.5px; font-weight: 400; color: #000000; }
        .sig-name { font-size: 13px; font-weight: 400; border-top: 1.5px solid #000000; padding-top: 3px; margin: 0 8px; color: #000000; }

        @media print {
            .no-print { display: none !important; }
            * {
                -webkit-font-smoothing: none !important;
                font-smooth: never !important;
            }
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
                height: auto;
                margin: 0;
                padding: 5mm 8mm;
                box-shadow: none;
            }
            .sheet.paper-a4 {
                padding: 8mm 10mm;
            }
        }
    </style>
    <style id="a4-page-override"></style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" defer></script>
</head>
<body>

    <div class="no-print" style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:8px;">
        <div style="display:flex;flex-wrap:wrap;gap:6px;">
            <a href="{{ route('invoices.print', $invoice) }}"
               style="display:inline-block;padding:8px 14px;font-weight:700;font-size:12px;border-radius:8px;text-decoration:none;border:1px solid {{ !($detailMode ?? false) ? '#0B2D6B' : '#cbd5e1' }};background:{{ !($detailMode ?? false) ? '#0B2D6B' : '#ffffff' }};color:{{ !($detailMode ?? false) ? '#ffffff' : '#0B2D6B' }};">
                Tidak Dirinci (Gabung ltset)
            </a>
            <a href="{{ route('invoices.print', [$invoice, 'detail' => 1]) }}"
               style="display:inline-block;padding:8px 14px;font-weight:700;font-size:12px;border-radius:8px;text-decoration:none;border:1px solid {{ ($detailMode ?? false) ? '#0B2D6B' : '#cbd5e1' }};background:{{ ($detailMode ?? false) ? '#0B2D6B' : '#ffffff' }};color:{{ ($detailMode ?? false) ? '#ffffff' : '#0B2D6B' }};">
                Dirinci (Per Item)
            </a>
        </div>
        <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;">
            <label style="display:inline-flex;align-items:center;gap:6px;background:#ffffff;border:1px solid #cbd5e1;padding:6px 10px;border-radius:8px;font-size:12px;font-weight:700;color:#0B2D6B;">
                <span>Kertas:</span>
                <select id="paper-size-select" onchange="setPaperSize(this.value)"
                        style="border:none;background:transparent;font-size:12px;font-weight:700;color:#0B2D6B;outline:none;cursor:pointer;">
                    <option value="half-a4-portrait">1/2 A4 HVS Berdiri (148×210 mm)</option>
                    <option value="half-a4-landscape">1/2 A4 HVS Tidur (210×148 mm)</option>
                    <option value="a4">A4 Penuh (210×297 mm)</option>
                </select>
            </label>
            <a href="{{ route('invoices.receipt', $invoice) }}"
               style="display:inline-block;background:#f8fafc;color:#0B2D6B;border:1px solid #cbd5e1;padding:8px 14px;font-weight:700;font-size:12px;border-radius:8px;text-decoration:none;">
                Mode Struk Thermal (58mm/80mm)
            </a>
            <button type="button" id="btn-pdf-clean" class="btn-print" onclick="openCleanPdf()">
                Cetak Faktur (Tanpa Link)
            </button>
        </div>
    </div>

    <div class="sheet">
    <!-- Header -->
    <div class="inv-header">
        <div class="brand-left">
            <div class="logo-box">
                <img src="{{ asset('images/logo-aps.jpeg') }}" alt="PT APS" onerror="this.style.display='none'">
            </div>
            <div class="company-info">
                <p class="company-name">PT AUTO PRIMA SUKSES</p>
                <p class="company-sub">Distributor Cat &amp; Pelapis Otomotif Huber</p>
                <p class="company-sub">Jawa Timur, Indonesia · autoprimasukses.com</p>
            </div>
        </div>
        <div class="meta-box">
            <p class="doc-title">FAKTUR PENJUALAN</p>
            <p class="inv-number">{{ $invoice->invoice_number }}</p>
            <p class="meta-line">Tanggal: {{ optional($invoice->transaction_date ?? $invoice->invoice_date)->format('d F Y') }}</p>
            @if(strcasecmp((string) $invoice->status, 'Lunas') !== 0)
            <p class="meta-line">Jatuh Tempo: {{ $invoice->due_date ? $invoice->due_date->format('d F Y') : 'Cash / COD' }}</p>
            @endif
        </div>
    </div>

    <!-- Customer & Sales Info -->
    @php
        $txDate = $invoice->transaction_date ?? $invoice->invoice_date;
        $days = ($txDate && $invoice->due_date) ? max(0, (int) $txDate->diffInDays($invoice->due_date)) : 0;
        $isPaid = strcasecmp((string) $invoice->status, 'Lunas') === 0;
    @endphp
    <div class="info-grid">
        <div class="info-col">
            <p>Nama: {{ $invoice->customer_name }}</p>
            <p>Alamat: {{ $invoice->customer_address ?: '—' }}</p>
            <p>Telepon: {{ $invoice->customer_phone ?: '—' }}</p>
        </div>
        <div class="info-col">
            <p>Salesman: {{ $invoice->sales_person ?: 'Direct / Sales Kantor' }}</p>
            @if($isPaid)
            <p>Status: Lunas</p>
            @elseif($days > 0)
            <p>TOP: {{ $days }} Hari</p>
            @else
            <p>TOP: Cash / COD</p>
            @endif
            @if($invoice->notes)
            <p>Catatan: {{ $invoice->notes }}</p>
            @endif
        </div>
    </div>

    <!-- Items Table -->
    <table class="items-table">
        <thead>
            <tr>
                <th class="center" style="width: 32px;">No</th>
                <th>Nama Barang</th>
                <th class="center" style="width: 70px;">Ukuran</th>
                <th class="right" style="width: 60px;">Qty</th>
                <th class="right" style="width: 110px;">Harga</th>
                <th class="right" style="width: 120px;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach(($printRows ?? $invoice->buildPrintRows(true)) as $idx => $row)
            <tr>
                <td class="center">{{ $idx + 1 }}</td>
                <td>
                    <p class="prod-title">{{ $row['name'] }}</p>
                </td>
                <td class="center">{{ $row['size'] }}</td>
                <td class="right font-bold">{{ $row['qty_label'] }}</td>
                <td class="right">Rp {{ number_format($row['price'], 0, ',', '.') }}</td>
                <td class="right font-bold">Rp {{ number_format($row['subtotal'], 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Bottom Totals & Payment Info -->
    <div class="bottom-grid">
        <div class="bank-box">
            @if(($invoice->payment_method ?? '') === 'Tunai / Cash')
            <p class="bank-title">Pembayaran: Tunai / Cash</p>
            <p>PT AUTO PRIMA SUKSES</p>
            <p>*No. Faktur: {{ $invoice->invoice_number }}</p>
            @else
            <p class="bank-title">Transfer Bank: BCA 018-453-8373</p>
            <p>a/n ARGESWARA PRADANA KARAMULLAH</p>
            <p>*Cantumkan No. Faktur: {{ $invoice->invoice_number }}</p>
            @endif
        </div>

        <div>
            <table class="totals-table">
                @if($invoice->discount > 0)
                @php
                    $discountPct = $invoice->subtotal > 0 ? round(($invoice->discount / $invoice->subtotal) * 100, 1) : 0;
                    $discountPctLabel = rtrim(rtrim(number_format($discountPct, 1, '.', ''), '0'), '.');
                @endphp
                <tr>
                    <td>Subtotal</td>
                    <td class="right">Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Diskon{{ $discountPct > 0 ? ' ('.$discountPctLabel.'%)' : '' }}</td>
                    <td class="right">- Rp {{ number_format($invoice->discount, 0, ',', '.') }}</td>
                </tr>
                @endif
                <tr class="grand">
                    <td>TOTAL</td>
                    <td class="right">Rp {{ number_format($invoice->grand_total ?: $invoice->total, 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Signatures -->
    <div class="sig-grid">
        <div class="sig-box">
            <p class="sig-role">Penerima</p>
            <p class="sig-name">( {{ $invoice->customer_name }} )</p>
        </div>
        <div class="sig-box">
            <p class="sig-role">Pengirim</p>
            <p class="sig-name">( .............................. )</p>
        </div>
        <div class="sig-box">
            <p class="sig-role">Hormat Kami</p>
            <p class="sig-name">PT Auto Prima Sukses</p>
        </div>
    </div>
    </div>

    <script>
        function setPaperSize(mode) {
            const overrideStyle = document.getElementById('a4-page-override');
            const sheet = document.querySelector('.sheet');
            const select = document.getElementById('paper-size-select');
            sheet.classList.remove('paper-half-a4-portrait', 'paper-half-a4-landscape', 'paper-a4');
            if (mode === 'a4') {
                overrideStyle.textContent = '@page { size: A4 portrait; margin: 0; }';
                sheet.classList.add('paper-a4');
            } else if (mode === 'half-a4-landscape') {
                overrideStyle.textContent = '@page { size: A5 landscape; margin: 0; }';
                sheet.classList.add('paper-half-a4-landscape');
            } else {
                mode = 'half-a4-portrait';
                overrideStyle.textContent = '';
                sheet.classList.add('paper-half-a4-portrait');
            }
            if (select) select.value = mode;
            try { localStorage.setItem('aps_print_paper_size', mode); } catch (e) {}
        }
        (function () {
            let saved = 'half-a4-portrait';
            try {
                const raw = localStorage.getItem('aps_print_paper_size');
                saved = (raw === 'a4' || raw === 'half-a4-landscape') ? raw : 'half-a4-portrait';
            } catch (e) {}
            setPaperSize(saved);
        })();

        function openCleanPdf() {
            const btn = document.getElementById('btn-pdf-clean');
            const sheet = document.querySelector('.sheet');
            const mode = document.getElementById('paper-size-select')?.value || 'half-a4-portrait';
            const isA4 = mode === 'a4';
            const isLandscape = mode === 'half-a4-landscape';

            if (typeof html2pdf === 'undefined') {
                window.print();
                return;
            }

            if (btn) {
                btn.disabled = true;
                btn.textContent = 'Membuat PDF...';
            }

            const prevShadow = sheet.style.boxShadow;
            const prevMinHeight = sheet.style.minHeight;
            sheet.style.boxShadow = 'none';
            sheet.style.minHeight = '0';

            const opt = {
                margin: 0,
                filename: 'Faktur-{{ $invoice->invoice_number }}.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 3, useCORS: true, backgroundColor: '#ffffff' },
                jsPDF: {
                    unit: 'mm',
                    format: isA4 ? [210, 297] : (isLandscape ? [210, 148] : [148, 210]),
                    orientation: isLandscape ? 'landscape' : 'portrait'
                }
            };

            html2pdf().set(opt).from(sheet).toPdf().get('pdf').then(function (pdf) {
                pdf.autoPrint();
                const url = pdf.output('bloburl');
                const win = window.open(url, '_blank');
                if (!win) {
                    pdf.save(opt.filename);
                }
            }).catch(function () {
                window.print();
            }).finally(function () {
                sheet.style.boxShadow = prevShadow;
                sheet.style.minHeight = prevMinHeight;
                if (btn) {
                    btn.disabled = false;
                    btn.textContent = 'Cetak Faktur (Tanpa Link)';
                }
            });
        }
    </script>
</body>
</html>
