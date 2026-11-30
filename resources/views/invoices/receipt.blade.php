<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk {{ $invoice->invoice_number }} — PT Auto Prima Sukses</title>
    <style id="page-size-style">
        @page { size: 58mm auto; margin: 0; }
    </style>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Courier New', Courier, monospace;
            background: #f1f5f9;
            color: #0f172a;
            padding: 20px 12px;
        }
        .toolbar {
            max-width: 420px;
            margin: 0 auto 16px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 14px;
            padding: 14px;
            font-family: 'Segoe UI', Tahoma, Arial, sans-serif;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
        }
        .toolbar-title {
            font-size: 13px;
            font-weight: 800;
            color: #0B2D6B;
            margin-bottom: 10px;
        }
        .toolbar-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
            margin-bottom: 10px;
        }
        .btn {
            border: none;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.15s;
        }
        .btn-size {
            background: #f8fafc;
            color: #475569;
            border: 1px solid #cbd5e1;
        }
        .btn-size.active {
            background: #0B2D6B;
            color: #ffffff;
            border-color: #0B2D6B;
        }
        .btn-print {
            background: #0B2D6B;
            color: #ffffff;
            flex: 1;
        }
        .btn-print:hover { background: #09245a; }
        .btn-escpos {
            background: #D91B24;
            color: #ffffff;
            flex: 1;
        }
        .btn-escpos:hover { background: #b91c1c; }
        .status-text {
            font-size: 11px;
            color: #475569;
            line-height: 1.4;
        }

        /* Receipt Paper */
        .receipt {
            width: 58mm;
            margin: 0 auto;
            background: #ffffff;
            padding: 4mm 3mm;
            font-size: 11px;
            line-height: 1.35;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.08);
        }
        .receipt.w-80 {
            width: 80mm;
            padding: 5mm 4mm;
            font-size: 12px;
        }
        .center { text-align: center; }
        .right { text-align: right; }
        .bold { font-weight: 700; }
        .divider {
            border-top: 1px dashed #0f172a;
            margin: 6px 0;
        }
        .row-between {
            display: flex;
            justify-content: space-between;
            gap: 6px;
        }
        .item-block {
            margin-bottom: 5px;
        }
        .item-name {
            font-weight: 700;
            word-break: break-word;
        }
        .grand-total {
            font-size: 13px;
            font-weight: 700;
            margin-top: 2px;
        }

        @media print {
            body {
                background: #ffffff;
                padding: 0;
                margin: 0;
            }
            .no-print { display: none !important; }
            .receipt {
                box-shadow: none;
                margin: 0;
            }
        }
    </style>
</head>
<body>

    <div class="toolbar no-print">
        <div class="toolbar-title">Cetak Struk Thermal (58mm / 80mm)</div>

        <div class="toolbar-row">
            <span style="font-size:12px;font-weight:700;color:#475569;">Ukuran Kertas:</span>
            <button type="button" class="btn btn-size active" id="btn-58" onclick="setPaperSize('58')">58mm (Kecil)</button>
            <button type="button" class="btn btn-size" id="btn-80" onclick="setPaperSize('80')">80mm (Lebar)</button>
        </div>

        <div class="toolbar-row">
            <button type="button" class="btn btn-print" onclick="window.print()">
                Cetak via Driver Printer
            </button>
            <button type="button" class="btn btn-escpos" onclick="printEscPos()">
                Hubungkan Printer ESC/POS
            </button>
        </div>

        <p class="status-text" id="printer-status">
            Gunakan <strong>Cetak via Driver Printer</strong> untuk printer kasir yang sudah terinstall di Windows (Epson, Xprinter, Blueprint, dll), atau <strong>Hubungkan Printer ESC/POS</strong> untuk cetak langsung via USB/Serial di Chrome/Edge.
        </p>
    </div>

    <div class="receipt" id="receipt-paper">
        <div class="center">
            <div class="bold" style="font-size: 13px;">PT AUTO PRIMA SUKSES</div>
            <div>Distributor Cat &amp; Pelapis Otomotif</div>
            <div>Jawa Timur, Indonesia</div>
        </div>

        <div class="divider"></div>

        <div class="row-between">
            <span>No.</span>
            <span class="bold">{{ $invoice->invoice_number }}</span>
        </div>
        <div class="row-between">
            <span>Tgl</span>
            <span>{{ optional($invoice->transaction_date ?? $invoice->invoice_date)->format('d/m/Y') }} {{ $invoice->invoice_time ?? '' }}</span>
        </div>
        <div class="row-between">
            <span>Pelanggan</span>
            <span class="bold right">{{ $invoice->customer_name }}</span>
        </div>
        @if($invoice->customer_phone)
        <div class="row-between">
            <span>Telp</span>
            <span>{{ $invoice->customer_phone }}</span>
        </div>
        @endif
        @if($invoice->sales_person)
        <div class="row-between">
            <span>Sales</span>
            <span>{{ $invoice->sales_person }}</span>
        </div>
        @endif

        <div class="divider"></div>

        @foreach($invoice->items as $item)
        <div class="item-block">
            <div class="item-name">{{ $item->product->name ?? 'Produk' }}</div>
            <div class="row-between">
                <span>{{ $item->quantity }} x {{ number_format($item->price, 0, ',', '.') }}</span>
                <span class="bold">{{ number_format($item->subtotal ?? $item->total, 0, ',', '.') }}</span>
            </div>
        </div>
        @endforeach

        <div class="divider"></div>

        <div class="row-between">
            <span>Subtotal</span>
            <span>{{ number_format($invoice->subtotal, 0, ',', '.') }}</span>
        </div>
        @if(($invoice->discount ?? 0) > 0)
        <div class="row-between">
            <span>Diskon</span>
            <span>-{{ number_format($invoice->discount, 0, ',', '.') }}</span>
        </div>
        @endif
        @if(($invoice->tax_ppn ?? $invoice->tax ?? 0) > 0)
        <div class="row-between">
            <span>PPN 11%</span>
            <span>{{ number_format($invoice->tax_ppn ?? $invoice->tax ?? 0, 0, ',', '.') }}</span>
        </div>
        @endif
        <div class="row-between grand-total">
            <span>TOTAL</span>
            <span>Rp {{ number_format($invoice->grand_total ?? $invoice->total ?? 0, 0, ',', '.') }}</span>
        </div>

        <div class="divider"></div>

        <div class="row-between">
            <span>Status</span>
            <span class="bold">{{ strtoupper($invoice->status) }}</span>
        </div>
        <div class="row-between">
            <span>Bayar</span>
            <span>{{ $invoice->payment_method ?: 'Transfer Bank' }}</span>
        </div>
        @if($invoice->notes)
        <div style="margin-top:4px;">Catatan: {{ $invoice->notes }}</div>
        @endif

        <div class="divider"></div>
        <div class="center">
            <div>Terima kasih atas kepercayaan Anda</div>
            <div>autoprimasukses.com</div>
        </div>
        <br>
    </div>

    <script>
        let currentWidth = '58';

        function setPaperSize(size) {
            currentWidth = size;
            const receipt = document.getElementById('receipt-paper');
            const pageStyle = document.getElementById('page-size-style');
            document.getElementById('btn-58').classList.toggle('active', size === '58');
            document.getElementById('btn-80').classList.toggle('active', size === '80');

            if (size === '80') {
                receipt.classList.add('w-80');
                pageStyle.textContent = '@page { size: 80mm auto; margin: 0; }';
            } else {
                receipt.classList.remove('w-80');
                pageStyle.textContent = '@page { size: 58mm auto; margin: 0; }';
            }
        }

        function padLine(left, right, width) {
            const l = String(left);
            const r = String(right);
            const space = Math.max(1, width - l.length - r.length);
            return l + ' '.repeat(space) + r;
        }

        function buildEscPosPayload(charWidth) {
            const encoder = new TextEncoder();
            const chunks = [];
            const pushBytes = (...bytes) => chunks.push(new Uint8Array(bytes));
            const pushText = (txt) => chunks.push(encoder.encode(txt + '\n'));

            const sep = '-'.repeat(charWidth);

            // Init printer
            pushBytes(0x1B, 0x40);
            // Align center + bold
            pushBytes(0x1B, 0x61, 0x01);
            pushBytes(0x1B, 0x45, 0x01);
            pushText('PT AUTO PRIMA SUKSES');
            pushBytes(0x1B, 0x45, 0x00);
            pushText('Distributor Cat & Pelapis');
            pushText('Jawa Timur, Indonesia');

            // Align left
            pushBytes(0x1B, 0x61, 0x00);
            pushText(sep);
            pushText(padLine('No:', @json($invoice->invoice_number), charWidth));
            pushText(padLine('Tgl:', @json(optional($invoice->transaction_date ?? $invoice->invoice_date)->format('d/m/Y') . ' ' . ($invoice->invoice_time ?? '')), charWidth));
            pushText(padLine('Pelanggan:', @json($invoice->customer_name), charWidth));
            @if($invoice->sales_person)
            pushText(padLine('Sales:', @json($invoice->sales_person), charWidth));
            @endif
            pushText(sep);

            @foreach($invoice->items as $item)
            pushText(@json($item->product->name ?? 'Produk'));
            pushText(padLine(
                '{{ $item->quantity }} x {{ number_format($item->price, 0, ",", ".") }}',
                '{{ number_format($item->subtotal ?? $item->total, 0, ",", ".") }}',
                charWidth
            ));
            @endforeach

            pushText(sep);
            pushText(padLine('Subtotal', '{{ number_format($invoice->subtotal, 0, ",", ".") }}', charWidth));
            @if(($invoice->discount ?? 0) > 0)
            pushText(padLine('Diskon', '-{{ number_format($invoice->discount, 0, ",", ".") }}', charWidth));
            @endif
            @if(($invoice->tax_ppn ?? $invoice->tax ?? 0) > 0)
            pushText(padLine('PPN 11%', '{{ number_format($invoice->tax_ppn ?? $invoice->tax ?? 0, 0, ",", ".") }}', charWidth));
            @endif
            pushBytes(0x1B, 0x45, 0x01);
            pushText(padLine('TOTAL', 'Rp {{ number_format($invoice->grand_total ?? $invoice->total ?? 0, 0, ",", ".") }}', charWidth));
            pushBytes(0x1B, 0x45, 0x00);
            pushText(sep);
            pushText(padLine('Status', @json(strtoupper($invoice->status)), charWidth));
            pushText(padLine('Bayar', @json($invoice->payment_method ?: 'Transfer Bank'), charWidth));
            pushText(sep);

            pushBytes(0x1B, 0x61, 0x01);
            pushText('Terima kasih atas kepercayaan Anda');
            pushText('autoprimasukses.com\n\n\n');

            // Cut paper
            pushBytes(0x1D, 0x56, 0x41, 0x00);

            const totalLen = chunks.reduce((acc, c) => acc + c.length, 0);
            const result = new Uint8Array(totalLen);
            let offset = 0;
            for (const c of chunks) {
                result.set(c, offset);
                offset += c.length;
            }
            return result;
        }

        async function printEscPos() {
            const statusEl = document.getElementById('printer-status');
            if (!('serial' in navigator)) {
                statusEl.innerHTML = '<span style="color:#D91B24;font-weight:700;">Browser tidak mendukung Web Serial.</span> Gunakan Google Chrome / Microsoft Edge di desktop, atau gunakan tombol <strong>Cetak via Driver Printer</strong>.';
                return;
            }

            try {
                statusEl.textContent = 'Memilih port printer thermal...';
                const port = await navigator.serial.requestPort();
                await port.open({ baudRate: 9600 });

                const writer = port.writable.getWriter();
                const charWidth = currentWidth === '80' ? 48 : 32;
                await writer.write(buildEscPosPayload(charWidth));
                writer.releaseLock();
                await port.close();

                statusEl.innerHTML = '<span style="color:#059669;font-weight:700;">Struk berhasil dikirim ke printer ESC/POS!</span>';
            } catch (err) {
                statusEl.innerHTML = '<span style="color:#D91B24;font-weight:700;">Gagal terhubung ke printer ESC/POS:</span> ' + (err.message || err);
            }
        }
    </script>
</body>
</html>
