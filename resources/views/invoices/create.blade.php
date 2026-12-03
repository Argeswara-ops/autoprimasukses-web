@extends('layouts.admin')

@section('content')
<div class="mx-auto max-w-5xl">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-xs font-black uppercase tracking-[0.25em] text-[#D91B24]">Sistem Penjualan</p>
            <h1 class="mt-1 text-2xl sm:text-3xl font-black text-[#0B2D6B]">Terbitkan Faktur Penjualan (Invoice)</h1>
            <p class="mt-1 text-sm text-slate-500 font-medium">Buat dokumen faktur resmi B2B untuk bengkel, toko cat, atau dealer mitra.</p>
        </div>
        <a href="{{ route('invoices.index') }}"
           class="inline-flex shrink-0 self-start sm:self-auto items-center gap-2 rounded-xl border border-slate-300 px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
            ← Kembali ke Daftar
        </a>
    </div>

    @if ($errors->any())
    <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4">
        <p class="text-sm font-bold text-[#D91B24]">Mohon periksa data formulir berikut:</p>
        <ul class="mt-2 list-disc pl-5 text-xs text-red-700 space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Draft Banner --}}
    <div id="draft-banner" class="mb-6 hidden flex-col sm:flex-row sm:items-center justify-between gap-3 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-900 shadow-sm">
        <div class="flex items-center gap-2.5">
            <span class="rounded-lg bg-amber-200/80 px-2 py-0.5 font-black uppercase tracking-wider text-amber-900">Draft</span>
            <span class="font-semibold">Draf faktur terakhir dipulihkan otomatis karena Anda sempat keluar sebelum menyimpan.</span>
        </div>
        <button type="button" onclick="clearInvoiceDraft(true)"
                class="shrink-0 rounded-lg border border-amber-300 bg-white px-3 py-1.5 font-bold text-amber-900 hover:bg-amber-100 transition">
            Hapus Draf &amp; Mulai Baru
        </button>
    </div>

    <form action="{{ route('invoices.store') }}" method="POST" id="invoice-form"
          class="space-y-6">
        @csrf

        {{-- Section 1: Data Faktur & Pelanggan --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-base font-black text-[#0B2D6B] border-b border-slate-100 pb-3 mb-5 flex items-center gap-2">
                <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-[#0B2D6B] text-white text-xs">1</span>
                Informasi Dokumen &amp; Pelanggan
            </h2>

            {{-- Pilih Pelanggan Tersimpan --}}
            <div class="mb-5 rounded-xl border border-blue-100 bg-blue-50/70 p-4">
                <div class="grid gap-4 sm:grid-cols-[1fr_auto] sm:items-end">
                    <div>
                        <label for="customer_select" class="text-xs font-black uppercase tracking-wider text-[#0B2D6B]">
                            Pilih Pelanggan Tersimpan (Bengkel / Toko Cat / Dealer)
                        </label>
                        <select id="customer_select" name="customer_id"
                                class="mt-1.5 w-full rounded-xl border border-blue-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-800 focus:border-[#0B2D6B] outline-none">
                            <option value="">-- Pelanggan Baru / Ketik Manual --</option>
                            @foreach($customers as $cust)
                                <option value="{{ $cust->id }}"
                                        data-name="{{ $cust->name }}"
                                        data-phone="{{ $cust->phone }}"
                                        data-address="{{ $cust->address }}"
                                        data-sales="{{ $cust->sales_person }}"
                                        @selected(old('customer_id', $selectedCustomerId) == $cust->id)>
                                    {{ $cust->name }} ({{ $cust->type }}){{ $cust->phone ? ' · '.$cust->phone : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div id="save-customer-wrap" class="flex flex-wrap items-center gap-3 pb-1">
                        <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 cursor-pointer">
                            <input type="checkbox" name="save_customer" value="1" checked
                                   class="h-4 w-4 rounded border-slate-300 text-[#0B2D6B] focus:ring-[#0B2D6B]">
                            Simpan pelanggan baru
                        </label>
                        <select name="customer_type"
                                class="min-w-[115px] rounded-lg border border-blue-200 bg-white pl-3 pr-8 py-1.5 text-xs font-bold text-slate-700 outline-none">
                            @foreach(['Bengkel', 'Toko Cat', 'Dealer', 'Lainnya'] as $t)
                                <option value="{{ $t }}" @selected(old('customer_type', 'Bengkel') === $t)>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                {{-- No. Faktur --}}
                <div>
                    <label class="text-xs font-black uppercase tracking-wider text-slate-500">Nomor Faktur (Auto)</label>
                    <input type="text" value="{{ $suggestedInvoiceNumber }}" readonly
                           class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm font-bold text-slate-600 outline-none cursor-not-allowed">
                    <p class="mt-1 text-[11px] text-slate-400">Nomor faktur berurutan otomatis</p>
                </div>

                {{-- Tanggal Transaksi --}}
                <div>
                    <label for="transaction_date" class="text-xs font-black uppercase tracking-wider text-slate-700">Tanggal Faktur <span class="text-[#D91B24]">*</span></label>
                    <input id="transaction_date" type="date" name="transaction_date"
                           value="{{ old('transaction_date', date('Y-m-d')) }}" required
                           class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none">
                </div>

                {{-- Termin / Jatuh Tempo --}}
                <div>
                    <label for="due_date" class="text-xs font-black uppercase tracking-wider text-slate-700">Tanggal Jatuh Tempo</label>
                    <input id="due_date" type="date" name="due_date"
                           value="{{ old('due_date', date('Y-m-d', strtotime('+30 days'))) }}"
                           class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none">
                    <div class="mt-1 flex gap-2 text-[11px]">
                        <button type="button" onclick="setDueDate(0)" class="text-blue-600 font-bold hover:underline">Cash/COD</button>
                        <span class="text-slate-300">·</span>
                        <button type="button" onclick="setDueDate(14)" class="text-blue-600 font-bold hover:underline">14 Hari</button>
                        <span class="text-slate-300">·</span>
                        <button type="button" onclick="setDueDate(30)" class="text-blue-600 font-bold hover:underline">30 Hari</button>
                    </div>
                </div>

                {{-- Nama Pelanggan / Toko --}}
                <div>
                    <label for="customer_name" class="text-xs font-black uppercase tracking-wider text-slate-700">Nama Toko / Pelanggan <span class="text-[#D91B24]">*</span></label>
                    <input id="customer_name" type="text" name="customer_name"
                           value="{{ old('customer_name') }}" placeholder="Contoh: Bengkel Cat Maju Jaya" required
                           class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none">
                </div>

                {{-- Telepon / WA --}}
                <div>
                    <label for="customer_phone" class="text-xs font-black uppercase tracking-wider text-slate-700">Telepon / WhatsApp</label>
                    <input id="customer_phone" type="text" name="customer_phone"
                           value="{{ old('customer_phone') }}" placeholder="Contoh: 08123456789"
                           class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none">
                </div>

                {{-- Sales Person --}}
                <div>
                    <label for="sales_person" class="text-xs font-black uppercase tracking-wider text-slate-700">Salesman / PIC</label>
                    <input id="sales_person" type="text" name="sales_person"
                           value="{{ old('sales_person') }}" placeholder="Nama sales penanggung jawab"
                           class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none">
                </div>

                {{-- Alamat Pengiriman --}}
                <div class="sm:col-span-2">
                    <label for="customer_address" class="text-xs font-black uppercase tracking-wider text-slate-700">Alamat Pengiriman / Workshop</label>
                    <input id="customer_address" type="text" name="customer_address"
                           value="{{ old('customer_address') }}" placeholder="Jalan, Kota, Kabupaten"
                           class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none">
                </div>

                {{-- Metode Pembayaran --}}
                <div>
                    <label for="payment_method" class="text-xs font-black uppercase tracking-wider text-slate-700">Metode Pembayaran</label>
                    <select id="payment_method" name="payment_method"
                            class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B2D6B] outline-none">
                        <option value="Transfer Bank (BCA)">Transfer Bank (BCA PT APS)</option>
                        <option value="Transfer Bank (Mandiri)">Transfer Bank (Mandiri)</option>
                        <option value="Tunai / Cash">Tunai / Cash</option>
                        <option value="Cek / Bilyet Giro">Cek / Bilyet Giro</option>
                    </select>
                </div>

                {{-- Status Pembayaran Awal --}}
                <div>
                    <label for="status" class="text-xs font-black uppercase tracking-wider text-slate-700">Status Pembayaran</label>
                    <select id="status" name="status"
                            class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-bold focus:border-[#0B2D6B] outline-none">
                        <option value="Belum Lunas" @selected(old('status') === 'Belum Lunas')>Belum Lunas (Tempo)</option>
                        <option value="Lunas" @selected(old('status') === 'Lunas')>Lunas (Sudah Dibayar)</option>
                        <option value="Pending" @selected(old('status') === 'Pending')>Pending / Menunggu Konfirmasi</option>
                    </select>
                </div>

                {{-- Catatan --}}
                <div class="sm:col-span-2">
                    <label for="notes" class="text-xs font-black uppercase tracking-wider text-slate-700">Catatan Khusus Faktur</label>
                    <input id="notes" type="text" name="notes"
                           value="{{ old('notes') }}" placeholder="Misal: Nomor PO pelanggan, plat nomor armada pengantar, dll."
                           class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none">
                </div>
            </div>
        </div>

        {{-- Section 2: Item Barang --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="mb-4 flex flex-col gap-3 border-b border-slate-100 pb-3 sm:flex-row sm:items-center sm:justify-between">
                <h2 class="text-base font-black text-[#0B2D6B] flex items-center gap-2">
                    <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-[#0B2D6B] text-white text-xs">2</span>
                    Daftar Item Produk &amp; Pelapis Cat
                </h2>
                <div class="flex flex-wrap items-center gap-2">
                    <div class="flex flex-wrap items-center gap-2 rounded-xl border border-blue-200 bg-blue-50/70 px-3 py-1.5">
                        <span class="text-[11px] font-black uppercase tracking-wide text-[#0B2D6B]">Harga Wilayah:</span>
                        <select id="price-region" onchange="onPriceRegionChange()"
                                class="min-w-[170px] rounded-lg border border-blue-200 bg-white pl-3 pr-8 py-1.5 text-xs font-bold text-slate-800 outline-none focus:border-[#0B2D6B]">
                            <option value="jatim">Jawa Timur (Normal)</option>
                            <option value="bali">Bali (+5%)</option>
                            <option value="custom">Custom (+%)</option>
                        </select>
                        <div id="custom-markup-wrap" class="hidden items-center gap-1">
                            <span class="text-xs font-bold text-[#0B2D6B]">+</span>
                            <input type="number" id="custom-markup-percent" value="5" min="0" step="0.5"
                                   oninput="applyPriceRegionToAllRows()"
                                   class="w-16 rounded-lg border border-blue-200 bg-white px-2 py-1 text-right text-xs font-bold text-slate-800 outline-none focus:border-[#0B2D6B]">
                            <span class="text-xs font-bold text-[#0B2D6B]">%</span>
                        </div>
                    </div>
                    <button type="button" id="add-row"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-[#0B2D6B] px-4 py-2 text-xs font-black text-white hover:bg-[#09245a] transition">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Baris
                    </button>
                </div>
            </div>

            {{-- Quick Add 1-Set (ltset) Helper --}}
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2 rounded-xl border border-slate-200 bg-slate-50/80 px-3.5 py-2.5">
                <div class="flex flex-wrap items-center gap-2 flex-1 min-w-[240px]">
                    <span class="text-[11px] font-black uppercase tracking-wide text-[#0B2D6B]">Tambah Paket Set (ltset):</span>
                    <select id="set-package-select" onchange="onSetPackageSelect()"
                            class="min-w-[220px] flex-1 max-w-md rounded-lg border border-slate-300 bg-white pl-3 pr-8 py-1.5 text-xs font-bold text-slate-800 outline-none focus:border-[#0B2D6B]">
                        <option value="">-- Pilih Paket Set (otomatis masuk komponen + hardener) --</option>
                        <option value="epoxy_filler_ef">HUBER Epoxy Filler (4:1) Grey 009 — 1.00 ltset (Rp 101.000)</option>
                        <option value="epoxy_primer_1l">HUBER Epoxy Primer (4:1) Grey 009 — 1.00 ltset (Rp 116.000)</option>
                        <option value="epoxy_primer_025l">HUBER Epoxy Primer (4:1) Grey 009 — 0.25 ltset (Rp 38.000)</option>
                        <option value="epoxy_fd">HUBER Epoxy Primer FAST DRY (4:1) — 1.00 ltset (Rp 122.000)</option>
                        <option value="pu_qs_401">HUBER PU Primer QUICK SAND (4:1) — 1.00 ltset (Rp 124.000)</option>
                        <option value="clear_lc_001">HUBER Clear LC 001 (4:1) — 1.00 ltset (Rp 126.000)</option>
                        <option value="clear_gp_101">HUBER Clear GP 101 (4:1) — 1.00 ltset (Rp 143.000)</option>
                        <option value="clear_ms_201">HUBER Clear MS 201 (2:1) — 1.50 ltset (Rp 240.000)</option>
                        <option value="pu_clear_doff">Huber PU Clear Doff KL (4:1) — 1.00 ltset (Rp 182.000)</option>
                    </select>
                    <input type="number" id="set-package-qty" value="1" min="1"
                           class="w-16 rounded-lg border border-slate-300 bg-white px-2 py-1.5 text-right text-xs font-bold text-slate-800 outline-none focus:border-[#0B2D6B]" title="Jumlah Set">
                    <input type="number" id="set-package-price" min="0" step="any" placeholder="Harga/Set (Rp)"
                           class="w-32 rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-right text-xs font-bold text-slate-800 outline-none focus:border-[#0B2D6B]" title="Harga per 1 Set (bisa diubah sendiri)">
                    <button type="button" onclick="addProductSetPackage()"
                            class="rounded-lg bg-[#D91B24] px-3 py-1.5 text-xs font-black text-white hover:bg-red-700 transition">
                        + Tambah Set
                    </button>
                </div>
                <span class="text-[11px] text-slate-500">Saat dicetak otomatis digabung menjadi 1 baris <strong>ltset</strong>.</span>
            </div>

            <div class="overflow-x-auto rounded-xl border border-slate-200">
                <table class="min-w-full divide-y divide-slate-200" id="items-table">
                    <thead class="bg-slate-50">
                        <tr class="text-left text-xs font-black uppercase tracking-wide text-slate-500">
                            <th class="px-4 py-3 min-w-[260px]">Produk &amp; Ukuran</th>
                            <th class="px-3 py-3 text-right w-24">Stok</th>
                            <th class="px-3 py-3 text-right w-24">Qty (pcs)</th>
                            <th class="px-4 py-3 text-right w-40">Harga Jual (Rp)</th>
                            <th class="px-4 py-3 text-right w-44">Subtotal</th>
                            <th class="px-3 py-3 text-center w-12"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100" id="items-body"></tbody>
                </table>
            </div>

            {{-- Summary Financial Calculation --}}
            <div class="mt-6 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between border-t border-slate-100 pt-6">
                <div class="max-w-xs text-xs text-slate-500 leading-relaxed">
                    <p class="font-bold text-slate-700 mb-1">Informasi Perhitungan:</p>
                    <p>• Total faktur dihitung langsung dari subtotal barang dikurangi diskon.</p>
                    <p>• Stok produk akan otomatis dikurangi dari gudang saat faktur disimpan.</p>
                </div>

                <div class="w-full max-w-sm rounded-xl bg-slate-50 p-5 border border-slate-200/80">
                    <dl class="space-y-3 text-sm">
                        <div class="flex justify-between text-slate-600">
                            <dt>Subtotal Barang</dt>
                            <dd id="subtotal" class="tabular-nums font-bold text-slate-800">Rp 0</dd>
                        </div>
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between text-slate-600 gap-2">
                                <dt>Potongan Diskon</dt>
                                <dd class="flex items-center gap-1.5">
                                    <select id="discount_type" name="discount_type"
                                            class="rounded-lg border border-slate-300 bg-white px-2 py-1 text-xs font-bold text-slate-700 outline-none focus:border-[#0B2D6B]">
                                        <option value="nominal" @selected(old('discount_type', 'nominal') === 'nominal')>Rp</option>
                                        <option value="percent" @selected(old('discount_type') === 'percent')>%</option>
                                    </select>
                                    <input id="discount" type="number" min="0" step="any" name="discount"
                                           value="{{ old('discount', 0) }}"
                                           class="w-28 rounded-lg border border-slate-300 px-3 py-1 text-right text-sm font-bold text-slate-800 outline-none focus:border-[#0B2D6B]">
                                </dd>
                            </div>
                            <div class="flex flex-wrap items-center justify-between gap-2 text-[11px]">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <button type="button" onclick="applyPercentDiscount(0)" class="rounded bg-slate-200/80 px-2 py-0.5 font-bold text-slate-600 hover:bg-slate-300">0%</button>
                                    <button type="button" onclick="applyPercentDiscount(5)" class="rounded bg-blue-100 px-2 py-0.5 font-bold text-[#0B2D6B] hover:bg-blue-200">5%</button>
                                    <button type="button" onclick="applyPercentDiscount(8)" class="rounded bg-[#D91B24] px-2.5 py-0.5 font-black text-white ring-2 ring-red-200 shadow-sm hover:bg-red-700" title="Diskon Rekomendasi 8%">8%</button>
                                    <button type="button" onclick="applyPercentDiscount(10)" class="rounded bg-blue-100 px-2 py-0.5 font-bold text-[#0B2D6B] hover:bg-blue-200">10%</button>
                                    <button type="button" onclick="applyPercentDiscount(15)" class="rounded bg-blue-100 px-2 py-0.5 font-bold text-[#0B2D6B] hover:bg-blue-200">15%</button>
                                </div>
                                <span id="discount-amount-preview" class="font-bold text-[#D91B24] tabular-nums"></span>
                            </div>
                        </div>
                        <div class="flex justify-between border-t border-slate-200 pt-3 text-base">
                            <dt class="font-black text-[#0B2D6B]">Total Faktur</dt>
                            <dd id="grand-total" class="tabular-nums font-black text-xl text-[#0B2D6B]">Rp 0</dd>
                        </div>
                    </dl>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="mt-8 flex justify-end gap-3 border-t border-slate-100 pt-6">
                <a href="{{ route('invoices.index') }}"
                   class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#D91B24] px-6 py-2.5 text-sm font-black text-white hover:bg-red-700 transition shadow-sm">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    Terbitkan Faktur Invoice
                </button>
            </div>
        </div>
    </form>
</div>

{{-- Floating Searchable Product Dropdown --}}
<div id="product-dropdown"
     class="fixed z-50 hidden max-h-64 overflow-y-auto rounded-xl border border-slate-200 bg-white shadow-2xl divide-y divide-slate-100">
</div>

<script>
    const products = @json($products);
    const productsById = Object.fromEntries(products.map(p => [String(p.id), p]));
    let rowIdx = 0;
    let activeSearchRow = null;

    function setDueDate(days) {
        const transInput = document.getElementById('transaction_date');
        const dueInput = document.getElementById('due_date');
        const baseDate = transInput.value ? new Date(transInput.value) : new Date();
        baseDate.setDate(baseDate.getDate() + days);
        dueInput.value = baseDate.toISOString().split('T')[0];
    }

    function addRow(focusSearch = false) {
        const tbody = document.getElementById('items-body');
        const currentIdx = rowIdx;
        const tr = document.createElement('tr');
        tr.className = 'text-sm text-slate-700';
        tr.id = `row-${currentIdx}`;

        tr.innerHTML = `
            <td class="px-4 py-3">
                <input type="hidden" name="items[${currentIdx}][product_id]" id="product-id-${currentIdx}">
                <div class="relative">
                    <input type="text"
                           id="product-search-${currentIdx}"
                           autocomplete="off"
                           placeholder="Ketik nama, ukuran, atau SKU..."
                           onfocus="openProductDropdown(${currentIdx})"
                           oninput="onProductSearchInput(${currentIdx})"
                           onkeydown="onProductSearchKeydown(event, ${currentIdx})"
                           onblur="scheduleCloseProductDropdown()"
                           class="w-full rounded-xl border border-slate-300 bg-white pl-3 pr-8 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#0B2D6B] outline-none">
                    <span class="pointer-events-none absolute inset-y-0 right-2.5 flex items-center text-slate-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </span>
                </div>
            </td>
            <td class="px-3 py-3 text-right tabular-nums text-xs font-bold text-slate-500" id="stock-${currentIdx}">
                —
            </td>
            <td class="px-3 py-3 text-right">
                <input type="number" min="1" value="1" name="items[${currentIdx}][quantity]" required
                       oninput="calcRow(${currentIdx})"
                       class="w-20 rounded-xl border border-slate-300 px-2 py-1.5 text-right text-sm font-bold tabular-nums focus:border-[#0B2D6B] outline-none">
            </td>
            <td class="px-4 py-3 text-right">
                <input type="number" min="0" step="any" name="items[${currentIdx}][price]"
                       oninput="calcRow(${currentIdx})"
                       class="w-32 rounded-xl border border-slate-300 px-3 py-1.5 text-right text-sm font-bold tabular-nums focus:border-[#0B2D6B] outline-none" id="price-${currentIdx}">
            </td>
            <td class="px-4 py-3 text-right font-black tabular-nums text-slate-800" id="subtotal-${currentIdx}">
                Rp 0
            </td>
            <td class="px-3 py-3 text-center">
                <button type="button" onclick="removeRow(${currentIdx})"
                        class="rounded-lg p-1 text-slate-400 hover:bg-red-50 hover:text-[#D91B24] transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </td>
        `;

        tbody.appendChild(tr);
        rowIdx++;

        if (focusSearch) {
            setTimeout(() => document.getElementById(`product-search-${currentIdx}`)?.focus(), 20);
        }

        return currentIdx;
    }

    function removeRow(idx) {
        const row = document.getElementById(`row-${idx}`);
        if (row) row.remove();
        hideProductDropdown();
        calcTotals();
    }

    function resolveRegionPrice(product) {
        if (!product) return 0;
        const basePrice = parseFloat(product.selling_price) || 0;
        const baliPrice = (product.bali_price && parseFloat(product.bali_price) > 0)
            ? parseFloat(product.bali_price)
            : Math.round(basePrice * 1.05);
        const region = document.getElementById('price-region')?.value || 'jatim';

        if (region === 'bali') {
            return baliPrice;
        }
        if (region === 'custom') {
            const pct = parseFloat(document.getElementById('custom-markup-percent')?.value) || 0;
            return Math.round(basePrice * (1 + Math.max(0, pct) / 100));
        }
        return basePrice;
    }

    function onPriceRegionChange() {
        const region = document.getElementById('price-region')?.value || 'jatim';
        const customWrap = document.getElementById('custom-markup-wrap');
        if (customWrap) {
            customWrap.classList.toggle('hidden', region !== 'custom');
            customWrap.classList.toggle('flex', region === 'custom');
        }
        applyPriceRegionToAllRows();
    }

    function applyPriceRegionToAllRows() {
        document.querySelectorAll('#items-body tr').forEach(tr => {
            const rowId = tr.id.replace('row-', '');
            const productId = document.getElementById(`product-id-${rowId}`)?.value;
            const product = productId ? productsById[String(productId)] : null;
            if (product) {
                const priceInput = document.getElementById(`price-${rowId}`);
                if (priceInput) {
                    priceInput.value = resolveRegionPrice(product);
                    calcRow(rowId);
                }
            }
        });
    }

    function filterProducts(query) {
        const q = (query || '').trim().toLowerCase();
        if (!q) return products.slice(0, 30);
        const terms = q.split(/\s+/);

        const scored = [];
        for (const p of products) {
            const name = (p.name || '').toLowerCase();
            const size = (p.size || '').toLowerCase();
            const brand = (p.brand || '').toLowerCase();
            const sku = (p.sku || '').toLowerCase();
            const category = (p.category || '').toLowerCase();
            const hay = `${name} ${size} ${brand} ${sku} ${category}`;

            if (!terms.every(t => hay.includes(t))) continue;

            let score = 4;
            if (name.startsWith(q)) score = 0;
            else if (name.includes(q)) score = 1;
            else if (terms.every(t => name.includes(t))) score = 2;
            else if (terms.some(t => sku.includes(t) || brand.includes(t) || size.includes(t))) score = 3;

            scored.push({ p, score });
        }

        scored.sort((a, b) => a.score - b.score || (a.p.name || '').localeCompare(b.p.name || ''));
        return scored.slice(0, 30).map(item => item.p);
    }

    let dropdownCloseTimer = null;

    function openProductDropdown(idx) {
        clearTimeout(dropdownCloseTimer);
        activeSearchRow = idx;
        renderProductDropdown(idx);
    }

    function onProductSearchInput(idx) {
        const hiddenId = document.getElementById(`product-id-${idx}`);
        if (hiddenId) hiddenId.value = '';
        openProductDropdown(idx);
    }

    function onProductSearchKeydown(event, idx) {
        if (event.key === 'Enter') {
            event.preventDefault();
            const searchEl = document.getElementById(`product-search-${idx}`);
            const matches = filterProducts(searchEl?.value || '');
            if (matches.length > 0) {
                selectProductForRow(idx, matches[0].id);
            }
        } else if (event.key === 'Escape') {
            hideProductDropdown();
        }
    }

    function scheduleCloseProductDropdown() {
        dropdownCloseTimer = setTimeout(hideProductDropdown, 180);
    }

    function hideProductDropdown() {
        const dd = document.getElementById('product-dropdown');
        if (dd) dd.classList.add('hidden');
        activeSearchRow = null;
    }

    function renderProductDropdown(idx) {
        const input = document.getElementById(`product-search-${idx}`);
        const dd = document.getElementById('product-dropdown');
        if (!input || !dd) return;

        const rect = input.getBoundingClientRect();
        dd.style.left = `${rect.left}px`;
        dd.style.top = `${rect.bottom + 4}px`;
        dd.style.width = `${Math.max(rect.width, 300)}px`;

        const matches = filterProducts(input.value);
        if (matches.length === 0) {
            dd.innerHTML = '<div class="px-4 py-3 text-xs font-semibold text-slate-400">Produk tidak ditemukan. Coba kata kunci lain.</div>';
        } else {
            dd.innerHTML = matches.map(p => {
                const price = resolveRegionPrice(p);
                return `
                    <button type="button"
                            onmousedown="event.preventDefault(); selectProductForRow(${idx}, ${p.id})"
                            class="flex w-full items-center justify-between gap-3 px-3.5 py-2.5 text-left hover:bg-blue-50 transition">
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-slate-900 truncate">${escapeHtml(p.name)} <span class="text-[#0B2D6B]">(${escapeHtml(p.size || '-')})</span></p>
                            <p class="text-[11px] text-slate-400 truncate">${escapeHtml(p.brand || '')}${p.sku ? ' · SKU: ' + escapeHtml(p.sku) : ''} · Stok: ${p.stock || 0} pcs</p>
                        </div>
                        <span class="shrink-0 text-xs font-black tabular-nums text-[#0B2D6B]">Rp ${price.toLocaleString('id-ID')}</span>
                    </button>
                `;
            }).join('');
        }
        dd.classList.remove('hidden');
    }

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function selectProductForRow(idx, productId) {
        const product = productsById[String(productId)];
        if (!product) return;

        const hiddenId = document.getElementById(`product-id-${idx}`);
        const searchEl = document.getElementById(`product-search-${idx}`);
        if (hiddenId) hiddenId.value = product.id;
        if (searchEl) searchEl.value = `${product.name} (${product.size || '-'})`;

        const price = resolveRegionPrice(product);
        document.getElementById(`price-${idx}`).value = price || 0;
        document.getElementById(`stock-${idx}`).innerText = `${product.stock || 0} pcs`;
        calcRow(idx);
        hideProductDropdown();
        if (typeof saveInvoiceDraft === 'function') saveInvoiceDraft();
    }

    function findProductByKeywords(mustInclude, mustExclude = []) {
        return products.find(p => {
            const hay = `${p.name || ''} ${p.size || ''}`.toLowerCase();
            return mustInclude.every(k => hay.includes(k)) && mustExclude.every(k => !hay.includes(k));
        }) || null;
    }

    const SET_PACKAGE_DEFS = {
        epoxy_filler_ef: [['filler ef', '0.8'], ['hardener'], ['filler ef', 'hardener', '0.2'], []],
        epoxy_primer_1l: [['epoxy primer', '0.8'], ['hardener', 'fd', 'filler'], ['epoxy', 'hardener', '0.2'], ['fd', 'filler']],
        epoxy_primer_025l: [['epoxy primer', '0.2'], ['hardener', 'fd', 'filler'], ['epoxy', 'hardener', '0.05'], ['fd', 'filler']],
        epoxy_fd: [['epoxy fd', '0.8'], ['hardener'], ['epoxy fd', 'hardener', '0.2'], []],
        pu_qs_401: [['qs 401', '0.8'], ['hardener'], ['qs 401', 'hardener', '0.2'], []],
        clear_lc_001: [['lc 001', '0.8'], ['hardener'], ['lc 001', 'hardener', '0.2'], []],
        clear_gp_101: [['gp 101', '0.8'], ['hardener'], ['gp 101', 'hardener', '0.2'], []],
        clear_ms_201: [['ms 201', '1 lt'], ['hardener'], ['ms 201', 'hardener', '0.5'], []],
        pu_clear_doff: [['clear doff', '0.8'], ['hardener'], ['clear doff', 'hardener', '0.2'], []],
    };

    function resolveSetPackagePair(key) {
        const def = SET_PACKAGE_DEFS[key];
        if (!def) return null;
        const baseProd = findProductByKeywords(def[0], def[1]);
        const hardProd = findProductByKeywords(def[2], def[3] || []);
        if (!baseProd || !hardProd) return null;
        return { baseProd, hardProd };
    }

    function onSetPackageSelect() {
        const key = document.getElementById('set-package-select')?.value || '';
        const priceEl = document.getElementById('set-package-price');
        if (!priceEl) return;
        const pair = resolveSetPackagePair(key);
        if (!pair) {
            priceEl.value = '';
            return;
        }
        priceEl.value = resolveRegionPrice(pair.baseProd) + resolveRegionPrice(pair.hardProd);
    }

    function addProductSetPackage() {
        const key = document.getElementById('set-package-select')?.value || '';
        const qty = Math.max(1, parseInt(document.getElementById('set-package-qty')?.value || '1', 10));
        if (!key) {
            window.showToast?.({ type: 'warning', title: 'Pilih Paket Set', message: 'Silakan pilih paket set terlebih dahulu.' });
            return;
        }

        const pair = resolveSetPackagePair(key);
        if (!pair) {
            window.showToast?.({ type: 'warning', title: 'Perhatian', message: 'Komponen set belum lengkap di daftar produk.' });
            return;
        }
        const { baseProd, hardProd } = pair;

        const defaultHardPrice = resolveRegionPrice(hardProd);
        const defaultSetPrice = resolveRegionPrice(baseProd) + defaultHardPrice;
        const rawSetPrice = parseFloat(document.getElementById('set-package-price')?.value);
        const targetSetPrice = (!isNaN(rawSetPrice) && rawSetPrice >= 0) ? rawSetPrice : defaultSetPrice;

        const hardPrice = targetSetPrice >= defaultHardPrice ? defaultHardPrice : 0;
        const basePrice = Math.max(0, targetSetPrice - hardPrice);

        // Remove single empty placeholder row if untouched
        const rows = document.querySelectorAll('#items-body tr');
        if (rows.length === 1) {
            const rId = rows[0].id.replace('row-', '');
            if (!document.getElementById(`product-id-${rId}`)?.value) {
                rows[0].remove();
            }
        }

        [
            { prod: baseProd, price: basePrice },
            { prod: hardProd, price: hardPrice },
        ].forEach(({ prod, price }) => {
            const newIdx = addRow(false);
            selectProductForRow(newIdx, prod.id);
            const tr = document.getElementById(`row-${newIdx}`);
            const qtyInput = tr?.querySelector('input[name*="[quantity]"]');
            if (qtyInput) qtyInput.value = qty;
            const priceInput = document.getElementById(`price-${newIdx}`);
            if (priceInput) priceInput.value = price;
            calcRow(newIdx);
        });

        document.getElementById('set-package-select').value = '';
        const priceEl = document.getElementById('set-package-price');
        if (priceEl) priceEl.value = '';
        if (typeof saveInvoiceDraft === 'function') saveInvoiceDraft();
    }

    function calcRow(idx) {
        const tr = document.getElementById(`row-${idx}`);
        if (!tr) return;
        const qty = parseFloat(tr.querySelector('input[name*="[quantity]"]').value) || 0;
        const price = parseFloat(document.getElementById(`price-${idx}`).value) || 0;
        const sub = qty * price;
        document.getElementById(`subtotal-${idx}`).innerText = `Rp ${sub.toLocaleString('id-ID')}`;
        calcTotals();
    }

    function calcTotals() {
        let subtotal = 0;
        const tbody = document.getElementById('items-body');
        tbody.querySelectorAll('tr').forEach(tr => {
            const qty = parseFloat(tr.querySelector('input[name*="[quantity]"]')?.value) || 0;
            const price = parseFloat(tr.querySelector('input[name*="[price]"]')?.value) || 0;
            subtotal += (qty * price);
        });

        const rawDiscount = parseFloat(document.getElementById('discount').value) || 0;
        const discountType = document.getElementById('discount_type')?.value || 'nominal';
        const discount = discountType === 'percent'
            ? Math.round(subtotal * Math.min(100, Math.max(0, rawDiscount)) / 100)
            : Math.min(subtotal, Math.max(0, rawDiscount));

        const grand = Math.max(0, subtotal - discount);

        const discountPreview = document.getElementById('discount-amount-preview');
        if (discountPreview) {
            discountPreview.textContent = discount > 0 ? `- Rp ${discount.toLocaleString('id-ID')}` : '';
        }

        document.getElementById('subtotal').innerText = `Rp ${subtotal.toLocaleString('id-ID')}`;
        document.getElementById('grand-total').innerText = `Rp ${grand.toLocaleString('id-ID')}`;
    }

    function applyPercentDiscount(pct) {
        const typeEl = document.getElementById('discount_type');
        const inputEl = document.getElementById('discount');
        if (typeEl && inputEl) {
            typeEl.value = 'percent';
            inputEl.value = pct;
            calcTotals();
        }
    }

    document.getElementById('add-row').addEventListener('click', () => addRow(true));
    document.getElementById('discount').addEventListener('input', calcTotals);
    document.getElementById('discount_type')?.addEventListener('change', calcTotals);

    document.getElementById('invoice-form')?.addEventListener('submit', (e) => {
        const rows = document.querySelectorAll('#items-body tr');
        for (const tr of rows) {
            const rowId = tr.id.replace('row-', '');
            const hiddenId = document.getElementById(`product-id-${rowId}`);
            const searchEl = document.getElementById(`product-search-${rowId}`);
            if (!hiddenId || !hiddenId.value) {
                e.preventDefault();
                searchEl?.focus();
                openProductDropdown(rowId);
                return;
            }
        }
    });

    window.addEventListener('resize', hideProductDropdown);
    window.addEventListener('scroll', (e) => {
        const dd = document.getElementById('product-dropdown');
        if (dd && !dd.contains(e.target)) {
            hideProductDropdown();
        }
    }, true);

    const customerSelect = document.getElementById('customer_select');
    const saveCustomerWrap = document.getElementById('save-customer-wrap');

    function applySelectedCustomer(isInitial = false) {
        if (!customerSelect) return;
        const opt = customerSelect.selectedOptions[0];
        const hasCustomer = customerSelect.value !== '';

        if (saveCustomerWrap) {
            saveCustomerWrap.classList.toggle('hidden', hasCustomer);
        }

        if (hasCustomer && opt) {
            document.getElementById('customer_name').value = opt.dataset.name || '';
            document.getElementById('customer_phone').value = opt.dataset.phone || '';
            document.getElementById('customer_address').value = opt.dataset.address || '';
            document.getElementById('sales_person').value = opt.dataset.sales || '';
        } else if (!isInitial) {
            document.getElementById('customer_name').value = '';
            document.getElementById('customer_phone').value = '';
            document.getElementById('customer_address').value = '';
            document.getElementById('sales_person').value = '';
        }
    }

    customerSelect?.addEventListener('change', () => applySelectedCustomer(false));
    if (customerSelect && customerSelect.value !== '') {
        applySelectedCustomer(true);
    }

    // ===== AUTO-DRAFT (localStorage) =====
    const DRAFT_KEY = 'aps_invoice_draft_v1';
    let isRestoringDraft = false;

    function collectInvoiceDraft() {
        const items = [];
        document.querySelectorAll('#items-body tr').forEach(tr => {
            const rowId = tr.id.replace('row-', '');
            const productId = document.getElementById(`product-id-${rowId}`)?.value || '';
            const qty = tr.querySelector('input[name*="[quantity]"]')?.value || '1';
            const price = document.getElementById(`price-${rowId}`)?.value || '';
            if (productId || price) {
                items.push({ product_id: productId, quantity: qty, price });
            }
        });

        return {
            customer_id: document.getElementById('customer_select')?.value || '',
            customer_name: document.getElementById('customer_name')?.value || '',
            customer_phone: document.getElementById('customer_phone')?.value || '',
            customer_address: document.getElementById('customer_address')?.value || '',
            sales_person: document.getElementById('sales_person')?.value || '',
            transaction_date: document.getElementById('transaction_date')?.value || '',
            due_date: document.getElementById('due_date')?.value || '',
            payment_method: document.getElementById('payment_method')?.value || '',
            status: document.getElementById('status')?.value || '',
            notes: document.getElementById('notes')?.value || '',
            price_region: document.getElementById('price-region')?.value || 'jatim',
            custom_markup_percent: document.getElementById('custom-markup-percent')?.value || '5',
            discount_type: document.getElementById('discount_type')?.value || 'nominal',
            discount: document.getElementById('discount')?.value || '0',
            items,
        };
    }

    function saveInvoiceDraft() {
        if (isRestoringDraft) return;
        try {
            const draft = collectInvoiceDraft();
            const hasMeaningfulData = Boolean(
                draft.customer_id ||
                draft.customer_name.trim() ||
                draft.notes.trim() ||
                draft.items.some(i => i.product_id)
            );
            if (hasMeaningfulData) {
                localStorage.setItem(DRAFT_KEY, JSON.stringify(draft));
            }
        } catch (e) {}
    }

    function clearInvoiceDraft(resetForm = false) {
        try {
            localStorage.removeItem(DRAFT_KEY);
        } catch (e) {}
        const banner = document.getElementById('draft-banner');
        if (banner) {
            banner.classList.add('hidden');
            banner.classList.remove('flex');
        }
        if (resetForm) {
            window.location.href = "{{ route('invoices.create') }}";
        }
    }

    function restoreInvoiceDraft() {
        const hasValidationErrors = {{ $errors->any() ? 'true' : 'false' }};
        if (hasValidationErrors) return false;

        let raw = null;
        try {
            raw = localStorage.getItem(DRAFT_KEY);
        } catch (e) {}
        if (!raw) return false;

        let draft = null;
        try {
            draft = JSON.parse(raw);
        } catch (e) {
            return false;
        }
        if (!draft || typeof draft !== 'object') return false;

        const hasMeaningfulData = Boolean(
            draft.customer_id ||
            (draft.customer_name || '').trim() ||
            (draft.notes || '').trim() ||
            (Array.isArray(draft.items) && draft.items.some(i => i.product_id))
        );
        if (!hasMeaningfulData) return false;

        isRestoringDraft = true;
        try {
            if (draft.customer_id && customerSelect) {
                customerSelect.value = draft.customer_id;
                applySelectedCustomer(true);
            }
            const setVal = (id, val) => {
                const el = document.getElementById(id);
                if (el && val !== undefined && val !== null && val !== '') el.value = val;
            };
            setVal('customer_name', draft.customer_name);
            setVal('customer_phone', draft.customer_phone);
            setVal('customer_address', draft.customer_address);
            setVal('sales_person', draft.sales_person);
            setVal('transaction_date', draft.transaction_date);
            setVal('due_date', draft.due_date);
            setVal('payment_method', draft.payment_method);
            setVal('status', draft.status);
            setVal('notes', draft.notes);
            setVal('price-region', draft.price_region);
            setVal('custom-markup-percent', draft.custom_markup_percent);
            if (draft.price_region === 'custom') {
                const customWrap = document.getElementById('custom-markup-wrap');
                if (customWrap) {
                    customWrap.classList.remove('hidden');
                    customWrap.classList.add('flex');
                }
            }
            setVal('discount_type', draft.discount_type);
            if (draft.discount !== undefined) {
                const discEl = document.getElementById('discount');
                if (discEl) discEl.value = draft.discount;
            }

            if (Array.isArray(draft.items) && draft.items.length > 0) {
                document.getElementById('items-body').innerHTML = '';
                rowIdx = 0;
                draft.items.forEach(item => {
                    const current = rowIdx;
                    addRow(false);
                    if (item.product_id && productsById[String(item.product_id)]) {
                        selectProductForRow(current, item.product_id);
                    }
                    const tr = document.getElementById(`row-${current}`);
                    const qtyInput = tr?.querySelector('input[name*="[quantity]"]');
                    if (qtyInput && item.quantity) qtyInput.value = item.quantity;
                    const priceInput = document.getElementById(`price-${current}`);
                    if (priceInput && item.price !== '') priceInput.value = item.price;
                    calcRow(current);
                });
            } else {
                addRow(false);
            }

            calcTotals();
            const banner = document.getElementById('draft-banner');
            if (banner) {
                banner.classList.remove('hidden');
                banner.classList.add('flex');
            }
            return true;
        } finally {
            isRestoringDraft = false;
        }
    }

    const invoiceForm = document.getElementById('invoice-form');
    invoiceForm?.addEventListener('input', saveInvoiceDraft);
    invoiceForm?.addEventListener('change', saveInvoiceDraft);

    if (!restoreInvoiceDraft()) {
        addRow(false);
    }
</script>
@endsection
