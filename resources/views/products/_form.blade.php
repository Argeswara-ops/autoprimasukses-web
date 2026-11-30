@php
    $isEdit = isset($product);
    $currentCategory = old('category', $product->category ?? '');
    $currentBrand = old('brand', $product->brand ?? request('brand', 'Huber'));
    $currentSize = old('size', $product->size ?? '');
@endphp

<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label class="text-sm font-black text-slate-700">SKU / Kode Barang</label>
        <input type="text" name="sku" value="{{ old('sku', $product->sku ?? '') }}"
               placeholder="cth: APS-CLR-001"
               class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none">
    </div>

    {{-- Merk (Brand) --}}
    <div>
        <div class="flex items-center justify-between">
            <label class="text-sm font-black text-slate-700">Merk <span class="text-[#D91B24]">*</span></label>
            <button type="button" data-toggle-custom="brand"
                    class="text-[11px] font-bold text-[#0B2D6B] hover:underline">+ Merk Baru</button>
        </div>
        <select id="select-brand" name="brand" required
                class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none">
            <option value="">-- Pilih Merk --</option>
            @foreach($brands as $b)
                <option value="{{ $b }}" @selected($currentBrand === $b)>{{ $b }}</option>
            @endforeach
            @if($currentBrand && !$brands->contains($currentBrand))
                <option value="{{ $currentBrand }}" selected>{{ $currentBrand }}</option>
            @endif
        </select>
        <input type="text" id="custom-brand" placeholder="Ketik nama merk baru..."
               class="mt-2 hidden w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none">
    </div>

    <div class="sm:col-span-2">
        <label class="text-sm font-black text-slate-700">Nama Produk <span class="text-[#D91B24]">*</span></label>
        <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required
               placeholder="cth: Huber Clear MS 201 Clearcoat KTK 1 Lt 0000 - CLEAR"
               class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none">
    </div>

    {{-- Kategori / Jenis --}}
    <div>
        <div class="flex items-center justify-between">
            <label class="text-sm font-black text-slate-700">Kategori / Jenis <span class="text-[#D91B24]">*</span></label>
            <button type="button" data-toggle-custom="category"
                    class="text-[11px] font-bold text-[#0B2D6B] hover:underline">+ Kategori Baru</button>
        </div>
        <select id="select-category" name="category" required
                class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none">
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" @selected($currentCategory === $cat)>{{ $cat }}</option>
            @endforeach
            @if($currentCategory && !$categories->contains($currentCategory))
                <option value="{{ $currentCategory }}" selected>{{ $currentCategory }}</option>
            @endif
        </select>
        <input type="text" id="custom-category" placeholder="Ketik kategori baru..."
               class="mt-2 hidden w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none">
    </div>

    {{-- Ukuran --}}
    <div>
        <div class="flex items-center justify-between">
            <label class="text-sm font-black text-slate-700">Ukuran <span class="text-[#D91B24]">*</span></label>
            <button type="button" data-toggle-custom="size"
                    class="text-[11px] font-bold text-[#0B2D6B] hover:underline">+ Ukuran Baru</button>
        </div>
        <select id="select-size" name="size" required
                class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none">
            <option value="">-- Pilih Ukuran --</option>
            @foreach($sizes as $sz)
                <option value="{{ $sz }}" @selected($currentSize === $sz)>{{ $sz }}</option>
            @endforeach
            @if($currentSize && !$sizes->contains($currentSize))
                <option value="{{ $currentSize }}" selected>{{ $currentSize }}</option>
            @endif
        </select>
        <input type="text" id="custom-size" placeholder="cth: 2.5 Lt"
               class="mt-2 hidden w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none">
    </div>

    <div>
        <label class="text-sm font-black text-slate-700">Satuan Harga <span class="text-[#D91B24]">*</span></label>
        <select name="price_unit" required
                class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none">
            @foreach(['pcs', 'Liter', 'Set', 'Dus'] as $unit)
                <option value="{{ $unit }}" @selected(old('price_unit', $product->price_unit ?? 'Liter') === $unit)>
                    {{ $unit }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="text-sm font-black text-slate-700">{{ $isEdit ? 'Stok (pcs)' : 'Stok Awal (pcs)' }} <span class="text-[#D91B24]">*</span></label>
        <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" min="0" required
               class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm tabular-nums focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none">
        @if($isEdit)
            <p class="mt-1 text-xs text-slate-400">Setara ≈ {{ floor($product->stock / max(1, $product->box_content)) }} dus</p>
        @endif
    </div>

    <div>
        <label class="text-sm font-black text-slate-700">Isi per Dus (Suggest PO) <span class="text-[#D91B24]">*</span></label>
        <input type="number" name="box_content" value="{{ old('box_content', $product->box_content ?? 6) }}" min="1" required
               class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm tabular-nums focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none">
        <p class="mt-1 text-xs text-slate-400">Acuan konversi pcs ke dus pada perhitungan Suggest PO Jatim.</p>
    </div>

    <div>
        <label class="text-sm font-black text-slate-700">Harga Jual Jatim (Rp) <span class="text-[#D91B24]">*</span></label>
        <input type="number" id="selling-price" step="0.01" name="selling_price" value="{{ old('selling_price', $product->selling_price ?? '') }}" required
               oninput="const bp = document.getElementById('bali-price'); if (bp && !bp.dataset.manual) { bp.value = Math.round((parseFloat(this.value) || 0) * 1.05); }"
               class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm tabular-nums focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none">
    </div>

    <div>
        <div class="flex items-center justify-between">
            <label class="text-sm font-black text-slate-700">Harga Bali (+5% Jatim) (Rp)</label>
            <button type="button"
                    onclick="const sp = parseFloat(document.getElementById('selling-price').value) || 0; const bp = document.getElementById('bali-price'); bp.value = Math.round(sp * 1.05); delete bp.dataset.manual;"
                    class="text-[11px] font-bold text-[#0B2D6B] hover:underline">Hitung +5%</button>
        </div>
        <input type="number" id="bali-price" step="0.01" name="bali_price" value="{{ old('bali_price', $product->bali_price ?? (isset($product) ? round((float) $product->selling_price * 1.05) : '')) }}"
               oninput="this.dataset.manual = '1'"
               placeholder="Otomatis +5% dari harga Jatim"
               class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm tabular-nums focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none">
    </div>

    <div>
        <label class="text-sm font-black text-slate-700">Harga Beli / Modal (Rp) <span class="text-[#D91B24]">*</span></label>
        <input type="number" id="purchase-price" step="0.01" name="purchase_price" value="{{ old('purchase_price', $product->purchase_price ?? '') }}" required
               class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm tabular-nums focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none">
        <p class="mt-1 text-xs text-slate-400">Digunakan sebagai harga modal pada perhitungan biaya Suggest PO.</p>
    </div>

    <div class="sm:col-span-2 rounded-xl border border-emerald-100 bg-emerald-50 px-4 py-3">
        <div class="flex items-center justify-between gap-4 text-sm">
            <span class="font-bold text-emerald-800">Perkiraan Margin</span>
            <span id="margin-preview" class="font-black tabular-nums text-emerald-700">Rp 0 · 0,0%</span>
        </div>
    </div>

    <div class="sm:col-span-2 flex flex-col gap-4 rounded-xl border border-slate-200 bg-slate-50/70 p-4 sm:flex-row sm:items-center">
        <div class="flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-slate-200 bg-white p-2">
            <img id="product-image-preview"
                 src="{{ $isEdit ? $product->image_url : asset('images/catalog-huber/page-10.png') }}"
                 alt="Preview Foto Produk"
                 class="h-full w-full object-contain">
        </div>
        <div class="flex-1">
            <label class="text-sm font-black text-slate-700">Foto Produk</label>
            <p class="mt-0.5 text-xs text-slate-500">Jika tidak diunggah, sistem otomatis menggunakan foto standar sesuai jenis/kategori barang.</p>
            <input type="file" id="product-image-input" name="image" accept="image/*"
                   class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm">
        </div>
    </div>

    <div class="sm:col-span-2">
        <label class="text-sm font-black text-slate-700">Rincian / Deskripsi Produk (Tampil di Katalog)</label>
        <textarea name="description" rows="2"
                  placeholder="Jelaskan kegunaan singkat atau spesifikasi produk (opsional)..."
                  class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none">{{ old('description', $product->description ?? '') }}</textarea>
    </div>

    <div class="sm:col-span-2">
        <label class="text-sm font-black text-slate-700">Pengetahuan Produk (Fungsi, Rasio Campuran &amp; Cara Pakai)</label>
        <textarea name="product_knowledge" rows="4"
                  placeholder="Contoh:&#10;Fungsi: Clearcoat 2K kilap tinggi tahan UV.&#10;Rasio Campuran: 2:1 dengan Hardener + 10-20% PU Thinner.&#10;Aplikasi: Semprot 2 lapis merata dengan jeda 5-10 menit."
                  class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none">{{ old('product_knowledge', $product->product_knowledge ?? '') }}</textarea>
        <p class="mt-1 text-xs text-slate-400">Jika dikosongkan, sistem menampilkan panduan pengetahuan standar sesuai kategori produk.</p>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const selling = document.getElementById('selling-price');
        const purchase = document.getElementById('purchase-price');
        const preview = document.getElementById('margin-preview');

        function updateMargin() {
            const sellingValue = Number(selling?.value || 0);
            const purchaseValue = Number(purchase?.value || 0);
            const amount = sellingValue - purchaseValue;
            const percent = sellingValue > 0 ? (amount / sellingValue) * 100 : 0;
            preview.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(amount) + ' · ' + percent.toFixed(1).replace('.', ',') + '%';
            preview.classList.toggle('text-[#D91B24]', amount < 0);
            preview.classList.toggle('text-emerald-700', amount >= 0);
        }

        selling?.addEventListener('input', updateMargin);
        purchase?.addEventListener('input', updateMargin);
        updateMargin();

        // Toggle custom input for brand/category/size
        document.querySelectorAll('[data-toggle-custom]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const field = btn.dataset.toggleCustom;
                const selectEl = document.getElementById('select-' + field);
                const customEl = document.getElementById('custom-' + field);
                const usingCustom = !customEl.classList.contains('hidden');

                if (usingCustom) {
                    customEl.classList.add('hidden');
                    customEl.removeAttribute('name');
                    customEl.required = false;
                    selectEl.classList.remove('hidden');
                    selectEl.setAttribute('name', field);
                    selectEl.required = true;
                    btn.textContent = '+ ' + field.charAt(0).toUpperCase() + field.slice(1) + ' Baru';
                } else {
                    selectEl.classList.add('hidden');
                    selectEl.removeAttribute('name');
                    selectEl.required = false;
                    customEl.classList.remove('hidden');
                    customEl.setAttribute('name', field);
                    customEl.required = true;
                    customEl.focus();
                    btn.textContent = 'Pilih dari daftar';
                }
            });
        });

        // Live image preview
        const imageInput = document.getElementById('product-image-input');
        const imagePreview = document.getElementById('product-image-preview');
        imageInput?.addEventListener('change', function (e) {
            const file = e.target.files?.[0];
            if (file && imagePreview) {
                imagePreview.src = URL.createObjectURL(file);
            }
        });
    });
</script>
@endpush
