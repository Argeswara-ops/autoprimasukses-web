@extends('layouts.admin')

@section('content')
<div>
    {{-- Header --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-black uppercase tracking-[0.25em] text-[#D91B24]">Inventaris</p>
            <h1 class="mt-1 text-2xl sm:text-3xl font-black text-[#0B2D6B]">Daftar Produk</h1>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('products.export_excel', request()->query()) }}"
               class="inline-flex shrink-0 items-center gap-2 rounded-xl border border-emerald-600 bg-emerald-600 px-4 py-2.5 text-sm font-black text-white shadow-sm hover:bg-emerald-700 transition">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Export Excel
            </a>
            <a href="{{ route('products.stock_card_all', request()->query()) }}" target="_blank"
               class="inline-flex shrink-0 items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-black text-[#0B2D6B] shadow-sm hover:bg-slate-50 transition">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                Print Kartu Stok
            </a>
            <a href="{{ route('products.create') }}"
               class="inline-flex shrink-0 items-center gap-2 rounded-xl bg-[#0B2D6B] px-4 py-2.5 text-sm font-black text-white shadow-sm hover:bg-[#09245a] transition">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Produk
            </a>
        </div>
    </div>

    {{-- Quick Stock Status & Category Pills --}}
    <div class="mb-4 space-y-2.5">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('products.index', array_filter(request()->except('stock_status', 'page'))) }}"
               class="rounded-xl border px-3.5 py-2 text-xs font-bold transition {{ $stockStatus === '' ? 'border-[#0B2D6B] bg-[#0B2D6B] text-white shadow-sm' : 'border-slate-200 bg-white text-slate-600 hover:border-[#0B2D6B]' }}">
                Semua ({{ $totalCount }})
            </a>
            <a href="{{ route('products.index', array_merge(request()->except('page'), ['stock_status' => 'in_stock'])) }}"
               class="rounded-xl border px-3.5 py-2 text-xs font-bold transition {{ $stockStatus === 'in_stock' ? 'border-emerald-600 bg-emerald-600 text-white shadow-sm' : 'border-emerald-200 bg-emerald-50/70 text-emerald-800 hover:bg-emerald-100' }}">
                Ada Stok ({{ $inStockCount }})
            </a>
            <a href="{{ route('products.index', array_merge(request()->except('page'), ['stock_status' => 'low'])) }}"
               class="rounded-xl border px-3.5 py-2 text-xs font-bold transition {{ $stockStatus === 'low' ? 'border-amber-500 bg-amber-500 text-white shadow-sm' : 'border-amber-200 bg-amber-50/70 text-amber-800 hover:bg-amber-100' }}">
                Menipis ({{ $lowStockCount }})
            </a>
            <a href="{{ route('products.index', array_merge(request()->except('page'), ['stock_status' => 'empty'])) }}"
               class="rounded-xl border px-3.5 py-2 text-xs font-bold transition {{ $stockStatus === 'empty' ? 'border-[#D91B24] bg-[#D91B24] text-white shadow-sm' : 'border-red-200 bg-red-50/70 text-[#D91B24] hover:bg-red-100' }}">
                Kosong ({{ $emptyStockCount }})
            </a>
        </div>

        <div class="flex flex-wrap items-center gap-1.5">
            <a href="{{ route('products.index', array_filter(request()->except('category', 'page'))) }}"
               class="rounded-full border px-3 py-1 text-xs font-bold transition {{ !request('category') ? 'border-[#0B2D6B] bg-[#0B2D6B] text-white' : 'border-slate-200 bg-white text-slate-600 hover:border-[#0B2D6B]' }}">
                Semua Kategori
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('products.index', array_merge(request()->except('page'), ['category' => $cat])) }}"
                   class="rounded-full border px-3 py-1 text-xs font-bold transition {{ request('category') === $cat ? 'border-[#D91B24] bg-[#D91B24] text-white' : 'border-slate-200 bg-white text-slate-600 hover:border-[#D91B24]' }}">
                    {{ $cat }} ({{ $categoryCounts[$cat] ?? 0 }})
                </a>
            @endforeach
        </div>
    </div>

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('products.index') }}"
          class="mb-5 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-[minmax(180px,1.4fr)_140px_125px_125px_140px_115px_auto]">
        <input type="hidden" name="stock_status" value="{{ $stockStatus }}">
        
        {{-- Search Input with Left Icon --}}
        <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <input type="search" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama, merk, atau SKU..."
                   class="w-full rounded-xl border border-slate-300 pl-10 pr-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none transition">
        </div>

        {{-- Category Dropdown --}}
        <div class="relative">
            <select name="category"
                    class="w-full appearance-none rounded-xl border border-slate-300 bg-white pl-3.5 pr-9 py-2.5 text-sm font-semibold text-slate-700 focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none transition cursor-pointer">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                @endforeach
            </select>
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>
        </div>

        {{-- Brand Dropdown --}}
        <div class="relative">
            <select name="brand"
                    class="w-full appearance-none rounded-xl border border-slate-300 bg-white pl-3.5 pr-9 py-2.5 text-sm font-semibold text-slate-700 focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none transition cursor-pointer">
                <option value="">Semua Merk</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand }}" @selected(request('brand') === $brand)>{{ $brand }}</option>
                @endforeach
            </select>
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>
        </div>

        {{-- Size Dropdown --}}
        <div class="relative">
            <select name="size"
                    class="w-full appearance-none rounded-xl border border-slate-300 bg-white pl-3.5 pr-9 py-2.5 text-sm font-semibold text-slate-700 focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none transition cursor-pointer">
                <option value="">Semua Ukuran</option>
                @foreach($sizes as $size)
                    <option value="{{ $size }}" @selected(request('size') === $size)>{{ $size }}</option>
                @endforeach
            </select>
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>
        </div>

        {{-- Sort Dropdown --}}
        <div class="relative">
            <select name="sort"
                    class="w-full appearance-none rounded-xl border border-slate-300 bg-white pl-3.5 pr-9 py-2.5 text-sm font-semibold text-slate-700 focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none transition cursor-pointer">
                <option value="">Urut: Kategori</option>
                <option value="stock_desc" @selected($sort === 'stock_desc')>Stok Terbanyak</option>
                <option value="stock_asc" @selected($sort === 'stock_asc')>Stok Terendah</option>
            </select>
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>
        </div>

        {{-- Per Page Dropdown --}}
        <div class="relative">
            <select name="per_page"
                    class="w-full appearance-none rounded-xl border border-slate-300 bg-white pl-3.5 pr-9 py-2.5 text-sm font-semibold text-slate-700 focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none transition cursor-pointer">
                <option value="20" @selected(request('per_page', 20) == 20)>20 / hal</option>
                <option value="50" @selected(request('per_page') == 50)>50 / hal</option>
                <option value="100" @selected(request('per_page') == 100)>Semua (100)</option>
            </select>
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>
        </div>

        {{-- Filter & Reset Buttons --}}
        <div class="flex items-center gap-2">
            <button type="submit"
                    class="inline-flex items-center justify-center rounded-xl bg-[#D91B24] px-5 py-2.5 text-sm font-black text-white hover:bg-red-700 transition shadow-sm">
                Filter
            </button>
            @if(request('search') || request('category') || request('brand') || request('size') || $stockStatus !== '' || $sort !== '' || request('per_page') != 20)
            <a href="{{ route('products.index') }}"
               class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-bold text-slate-600 hover:bg-slate-50 transition"
               title="Reset Filter">
                Reset
            </a>
            @endif
        </div>
    </form>

    {{-- Mobile Cards (Responsive) --}}
    <div class="space-y-3 md:hidden">
        @forelse($products as $product)
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex items-start gap-3">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                     class="h-14 w-14 shrink-0 rounded-xl border border-slate-200 bg-white object-contain p-1">
                <div class="min-w-0 flex-1">
                    <p class="font-bold text-slate-900 leading-snug">{{ $product->name }}</p>
                    @if($product->sku)
                    <p class="mt-0.5 text-[11px] text-slate-400">SKU: {{ $product->sku }}</p>
                    @endif
                    <div class="mt-2 flex flex-wrap items-center gap-1.5">
                        @if($product->category)
                        <span class="rounded-full border border-blue-200 bg-blue-50 px-2 py-0.5 text-[11px] font-bold text-[#0B2D6B]">{{ $product->category }}</span>
                        @endif
                        @if($product->brand)
                        <span class="rounded-full border border-slate-200 bg-slate-50 px-2 py-0.5 text-[11px] font-bold text-slate-600">{{ $product->brand }}</span>
                        @endif
                        <span class="rounded-full border border-slate-200 bg-white px-2 py-0.5 text-[11px] font-bold text-slate-700">{{ $product->size }}</span>
                    </div>
                </div>
            </div>
            <div class="mt-3 grid grid-cols-3 gap-2 rounded-xl bg-slate-50 p-3 text-xs">
                <div>
                    <p class="text-[10px] font-bold uppercase text-slate-400">Stok</p>
                    <p class="mt-0.5 font-bold tabular-nums {{ $product->low_stock ? 'text-[#D91B24]' : 'text-slate-800' }}">{{ number_format($product->stock) }} pcs</p>
                    <p class="text-[11px] text-slate-400 tabular-nums">{{ $product->boxes }} dus</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold uppercase text-slate-400">Harga Jual</p>
                    <p class="mt-0.5 font-bold tabular-nums text-slate-800">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</p>
                    <p class="text-[11px] font-semibold text-[#0B2D6B] tabular-nums">Bali: Rp {{ number_format($product->effective_bali_price, 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold uppercase text-slate-400">Isi/Dus</p>
                    <p class="mt-0.5 font-bold tabular-nums text-slate-700">{{ $product->box_content }} pcs</p>
                </div>
            </div>
            <div class="mt-3 flex items-center justify-end gap-2">
                <a href="{{ route('products.stock_card', $product) }}" target="_blank"
                   class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-bold text-slate-700">Kartu Stok</a>
                <a href="{{ route('products.edit', $product) }}"
                   class="rounded-lg bg-[#0B2D6B]/10 px-3 py-1.5 text-xs font-bold text-[#0B2D6B]">Edit</a>
                <button type="button"
                        onclick="confirmAction({
                            title: 'Hapus Produk {{ addslashes($product->name) }}?',
                            message: 'Produk ini akan dihapus permanen dari basis data dan daftar stok gudang.',
                            confirmText: 'Ya, Hapus Produk',
                            cancelText: 'Batal',
                            type: 'danger',
                            formId: 'delete-product-{{ $product->id }}'
                        })"
                        class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-bold text-[#D91B24]">Hapus</button>
            </div>
        </div>
        @empty
        <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center text-sm text-slate-400">
            Belum ada produk terdaftar.
        </div>
        @endforelse
    </div>

    {{-- Desktop Table --}}
    <div class="hidden md:block overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr class="text-left text-xs font-black uppercase tracking-wide text-slate-500 whitespace-nowrap">
                        <th class="px-4 py-3 min-w-[240px]">Produk</th>
                        <th class="px-4 py-3">Kategori &amp; Merk</th>
                        <th class="px-4 py-3 text-center">Ukuran</th>
                        <th class="px-4 py-3 text-right">Stok</th>
                        <th class="px-4 py-3 text-right">Isi/Dus</th>
                        <th class="px-4 py-3 text-right">Harga Jual</th>
                        <th class="px-4 py-3 text-right">Harga Beli</th>
                        <th class="px-4 py-3 text-right">Margin</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($products as $product)
                    <tr class="text-sm text-slate-700 hover:bg-slate-50/70 transition align-middle">
                        <td class="px-4 py-3.5">
                            <div class="flex items-center gap-3">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                                     class="h-11 w-11 shrink-0 rounded-xl border border-slate-200 bg-white object-contain p-1">
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-900 leading-snug">{{ $product->name }}</p>
                                    @if($product->sku)
                                    <p class="mt-0.5 text-xs text-slate-400">SKU: {{ $product->sku }}</p>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3.5 whitespace-nowrap">
                            <div class="flex flex-wrap items-center gap-1.5">
                            @if($product->category)
                                @php
                                    $catColor = match($product->category) {
                                        'Clearcoats' => 'bg-blue-50 text-[#0B2D6B] border-blue-200/70',
                                        'Hardener' => 'bg-amber-50 text-amber-800 border-amber-200/70',
                                        'Primer' => 'bg-slate-100 text-slate-700 border-slate-200',
                                        'Basecoat' => 'bg-purple-50 text-purple-700 border-purple-200/70',
                                        'Thinner' => 'bg-teal-50 text-teal-800 border-teal-200/70',
                                        'Degreaser' => 'bg-emerald-50 text-emerald-800 border-emerald-200/70',
                                        default => 'bg-blue-50 text-[#0B2D6B] border-blue-200/70',
                                    };
                                @endphp
                                <span class="rounded-full border px-2.5 py-0.5 text-xs font-bold {{ $catColor }}">
                                    {{ $product->category }}
                                </span>
                            @endif
                            @if($product->brand)
                                <span class="rounded-full border border-slate-200 bg-white px-2.5 py-0.5 text-xs font-bold text-slate-600">
                                    {{ $product->brand }}
                                </span>
                            @endif
                            </div>
                        </td>
                        <td class="px-4 py-3.5 text-center whitespace-nowrap">
                            <span class="inline-flex items-center rounded-full border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-bold text-slate-700">{{ $product->size }}</span>
                        </td>
                        <td class="px-4 py-3.5 text-right whitespace-nowrap">
                            <span class="inline-flex items-center tabular-nums rounded-full px-2.5 py-0.5 text-xs font-bold {{ $product->low_stock ? 'bg-red-100 text-[#D91B24]' : 'bg-slate-100 text-slate-800' }}">
                                {{ number_format($product->stock) }} pcs
                            </span>
                            <p class="mt-1 tabular-nums text-right text-[11px] text-slate-400">{{ $product->boxes ?? floor($product->stock / max(1,$product->box_content)) }} dus</p>
                        </td>
                        <td class="px-4 py-3.5 tabular-nums text-right whitespace-nowrap text-slate-600">{{ $product->box_content }}</td>
                        <td class="px-4 py-3.5 tabular-nums text-right whitespace-nowrap">
                            <p class="font-bold text-slate-800">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</p>
                            <p class="mt-0.5 text-[11px] font-semibold text-[#0B2D6B]">Bali: Rp {{ number_format($product->effective_bali_price, 0, ',', '.') }}</p>
                        </td>
                        <td class="px-4 py-3.5 tabular-nums text-right whitespace-nowrap text-slate-600">Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3.5 text-right whitespace-nowrap">
                            <p class="tabular-nums font-bold {{ $product->margin_amount >= 0 ? 'text-emerald-700' : 'text-[#D91B24]' }}">
                                Rp {{ number_format($product->margin_amount, 0, ',', '.') }}
                            </p>
                            <p class="mt-0.5 tabular-nums text-[11px] text-slate-400">{{ number_format($product->margin_percent, 1, ',', '.') }}%</p>
                        </td>
                        <td class="px-4 py-3.5 text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('products.stock_card', $product) }}" target="_blank"
                                   class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-black text-slate-700 hover:bg-slate-100 transition">Kartu Stok</a>
                                <a href="{{ route('products.edit', $product) }}"
                                   class="rounded-lg bg-[#0B2D6B]/10 px-3 py-1.5 text-xs font-black text-[#0B2D6B] hover:bg-[#0B2D6B] hover:text-white transition">Edit</a>
                                <form action="{{ route('products.destroy', $product) }}" method="POST"
                                      id="delete-product-{{ $product->id }}" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="button"
                                            onclick="confirmAction({
                                                title: 'Hapus Produk {{ addslashes($product->name) }}?',
                                                message: 'Produk ini akan dihapus permanen dari basis data dan daftar stok gudang.',
                                                confirmText: 'Ya, Hapus Produk',
                                                cancelText: 'Batal',
                                                type: 'danger',
                                                formId: 'delete-product-{{ $product->id }}'
                                            })"
                                            class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-black text-[#D91B24] hover:bg-[#D91B24] hover:text-white transition">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-5 py-16 text-center">
                            <p class="text-slate-400 font-semibold">Belum ada produk terdaftar.</p>
                            <a href="{{ route('products.create') }}" class="mt-3 inline-block text-sm font-black text-[#0B2D6B] hover:underline">+ Tambah Produk Pertama</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination & Summary Footer --}}
        <div class="border-t border-slate-100 bg-slate-50/70 px-5 py-4">
            @if($products->hasPages())
                {{ $products->links() }}
            @else
                <div class="flex items-center justify-between text-xs text-slate-500 font-medium">
                    <p>Menampilkan seluruh <span class="font-bold text-slate-800">{{ $products->total() }}</span> produk.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
