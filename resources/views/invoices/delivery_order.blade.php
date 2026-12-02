<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Jalan {{ $invoice->invoice_number }} — PT Auto Prima Sukses</title>
    <style>
        @page {
            size: A5 portrait;
            margin: 0;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Arial, sans-serif; color: #0f172a; font-size: 12px; line-height: 1.5; padding: 24px 32px; background: white; }

        .no-print { text-align: right; margin-bottom: 20px; }
        .btn-print {
            background: #0B2D6B; color: white; border: none; padding: 8px 18px;
            font-weight: 800; font-size: 12px; border-radius: 8px; cursor: pointer;
        }

        /* Header */
        .inv-header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #0B2D6B; padding-bottom: 16px; margin-bottom: 16px; }
        .logo-box { display: flex; align-items: center; gap: 12px; }
        .logo-box img { height: 60px; width: 60px; object-fit: contain; border: 1px solid #cbd5e1; border-radius: 8px; padding: 2px; }
        .company-name { font-size: 16px; font-weight: 900; color: #0B2D6B; }
        .company-sub { font-size: 11px; color: #475569; margin-top: 1px; }

        .meta-box { text-align: right; }
        .doc-title { font-size: 11px; font-weight: 900; letter-spacing: 0.15em; text-transform: uppercase; color: #0B2D6B; }
        .inv-number { font-size: 18px; font-weight: 900; color: #0B2D6B; margin: 2px 0; }
        .meta-line { font-size: 11px; color: #475569; }

        /* Grid Info */
        .info-grid { display: grid; grid-template-columns: 1.3fr 1fr; gap: 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 16px; margin-bottom: 16px; }
        .info-col p { font-size: 11px; margin-bottom: 3px; }
        .info-title { font-size: 9px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.1em; color: #64748b; margin-bottom: 6px; }

        /* Items Table */
        table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        thead th { background: #0B2D6B; color: white; padding: 8px 10px; text-align: left; font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; }
        thead th.right { text-align: right; }
        thead th.center { text-align: center; }
        tbody tr { border-bottom: 1px solid #e2e8f0; }
        tbody td { padding: 8px 10px; font-size: 11px; vertical-align: top; }
        td.right { text-align: right; font-variant-numeric: tabular-nums; }
        td.center { text-align: center; }

        /* Signatures */
        .sig-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; text-align: center; margin-top: 40px; page-break-inside: avoid; }
        .sig-box { border: 1px dashed #cbd5e1; border-radius: 8px; padding: 12px 8px; min-height: 110px; display: flex; flex-direction: column; justify-content: space-between; }
        .sig-role { font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; color: #475569; }
        .sig-name { font-size: 11px; font-weight: 700; border-top: 1px solid #94a3b8; padding-top: 4px; margin: 0 12px; }

        @media print {
            .no-print { display: none !important; }
            body { padding: 6mm 8mm; }
        }
    </style>
    <style id="a4-page-override"></style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" defer></script>
</head>
<body>

    <div class="no-print" style="display:flex;justify-content:flex-end;align-items:center;gap:8px;flex-wrap:wrap;">
        <label style="display:inline-flex;align-items:center;gap:6px;background:#ffffff;border:1px solid #cbd5e1;padding:6px 10px;border-radius:8px;font-size:12px;font-weight:700;color:#0B2D6B;">
            <span>Kertas:</span>
            <select id="paper-size-select" onchange="setPaperSize(this.value)"
                    style="border:none;background:transparent;font-size:12px;font-weight:700;color:#0B2D6B;outline:none;cursor:pointer;">
                <option value="half-a4-portrait">1/2 A4 HVS Berdiri (148×210 mm)</option>
                <option value="half-a4-landscape">1/2 A4 HVS Tidur (210×148 mm)</option>
                <option value="a4">A4 Penuh (210×297 mm)</option>
            </select>
        </label>
        <button type="button" id="btn-pdf-clean" class="btn-print" onclick="openCleanPdf()">
            Cetak Surat Jalan (Tanpa Link)
        </button>
    </div>

    <!-- Header -->
    <div class="inv-header">
        <div class="logo-box">
            <img src="{{ public_path('images/logo-aps.jpeg') }}" alt="PT APS" onerror="this.style.display='none'">
            <div>
                <p class="company-name">PT AUTO PRIMA SUKSES</p>
                <p class="company-sub">Gudang &amp; Distribusi Logistik Huber</p>
                <p class="company-sub">Jawa Timur, Indonesia</p>
            </div>
        </div>
        <div class="meta-box">
            <p class="doc-title">SURAT JALAN / DELIVERY ORDER</p>
            <p class="inv-number">{{ str_replace('APS-INV-', 'APS-SJ-', $invoice->invoice_number) }}</p>
            <p class="meta-line">Ref. Faktur: <strong>{{ $invoice->invoice_number }}</strong></p>
            <p class="meta-line">Tanggal Kirim: <strong>{{ optional($invoice->transaction_date ?? $invoice->invoice_date)->format('d F Y') }}</strong></p>
        </div>
    </div>

    <!-- Info Grid -->
    <div class="info-grid">
        <div class="info-col">
            <p class="info-title">Tujuan Pengiriman / Penerima:</p>
            <p>Toko/Bengkel: <strong>{{ $invoice->customer_name }}</strong></p>
            <p>Alamat Pengiriman: <strong>{{ $invoice->customer_address ?: '—' }}</strong></p>
            <p>Kontak Telepon: {{ $invoice->customer_phone ?: '—' }}</p>
        </div>
        <div class="info-col">
            <p class="info-title">Keterangan Ekspedisi &amp; Armada:</p>
            <p>Salesman: <strong>{{ $invoice->sales_person ?: 'Direct Sales' }}</strong></p>
            @if($invoice->notes)
            <p>Instruksi Supir: <em>{{ $invoice->notes }}</em></p>
            @endif
            <p style="margin-top:6px; font-size:10px; color:#64748b;">
                *Barang telah diperiksa dalam kondisi baik dan lengkap sebelum diberangkatkan dari gudang.
            </p>
        </div>
    </div>

    <!-- Items Table -->
    <table>
        <thead>
            <tr>
                <th class="center" style="width: 36px;">No</th>
                <th>Nama Produk &amp; Spesifikasi</th>
                <th class="center" style="width: 80px;">Ukuran</th>
                <th class="right" style="width: 90px;">Jumlah Fisik</th>
                <th class="center" style="width: 100px;">Kondisi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $idx => $item)
            <tr>
                <td class="center">{{ $idx + 1 }}</td>
                <td>
                    <p style="font-weight:700; color:#0f172a;">{{ $item->product->name ?? 'Produk Huber' }}</p>
                </td>
                <td class="center">{{ $item->product->size ?? '-' }}</td>
                <td class="right font-bold" style="font-size:12px;">{{ $item->quantity }} pcs</td>
                <td class="center text-xs">[ &nbsp; ] Baik</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Signatures -->
    <div class="sig-grid">
        <div class="sig-box">
            <p class="sig-role">Penerima Toko / Bengkel</p>
            <p style="font-size:9px; color:#64748b; margin-bottom:auto;">Barang diterima lengkap &amp; baik</p>
            <p class="sig-name">( Nama &amp; Cap Toko )</p>
        </div>
        <div class="sig-box">
            <p class="sig-role">Pengantar / Driver</p>
            <p style="font-size:9px; color:#64748b; margin-bottom:auto;">Telah diserahkan</p>
            <p class="sig-name">( Sopir / Kurir )</p>
        </div>
        <div class="sig-box">
            <p class="sig-role">Petugas Gudang APS</p>
            <p style="font-size:9px; color:#64748b; margin-bottom:auto;">Dikeluarkan dari gudang</p>
            <p class="sig-name">PT AUTO PRIMA SUKSES</p>
        </div>
    </div>

    <script>
        function setPaperSize(mode) {
            const overrideStyle = document.getElementById('a4-page-override');
            const select = document.getElementById('paper-size-select');
            if (mode === 'a4') {
                overrideStyle.textContent = '@page { size: A4 portrait; margin: 0; }';
            } else if (mode === 'half-a4-landscape') {
                overrideStyle.textContent = '@page { size: A5 landscape; margin: 0; }';
            } else {
                mode = 'half-a4-portrait';
                overrideStyle.textContent = '';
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

            const opt = {
                margin: 0,
                filename: 'Surat-Jalan-{{ $invoice->invoice_number }}.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 3, useCORS: true, backgroundColor: '#ffffff', ignoreElements: (el) => el.classList?.contains('no-print') },
                jsPDF: {
                    unit: 'mm',
                    format: isA4 ? [210, 297] : (isLandscape ? [210, 148] : [148, 210]),
                    orientation: isLandscape ? 'landscape' : 'portrait'
                }
            };

            html2pdf().set(opt).from(document.body).toPdf().get('pdf').then(function (pdf) {
                pdf.autoPrint();
                const url = pdf.output('bloburl');
                const win = window.open(url, '_blank');
                if (!win) {
                    pdf.save(opt.filename);
                }
            }).catch(function () {
                window.print();
            }).finally(function () {
                if (btn) {
                    btn.disabled = false;
                    btn.textContent = 'Cetak Surat Jalan (Tanpa Link)';
                }
            });
        }
    </script>
</body>
</html>
