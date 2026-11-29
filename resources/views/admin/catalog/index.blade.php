@extends('layouts.admin')

@section('content')
<div class="space-y-8">
    {{-- Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-black uppercase tracking-[0.25em] text-[#D91B24]">Website Publik</p>
            <h1 class="mt-1 text-3xl font-black text-[#0B2D6B]">Kelola Katalog &amp; Brand</h1>
            <p class="mt-1 text-sm text-slate-500">Tambah brand/merk baru, atur gambar produk di katalog, atau tambah produk baru langsung.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('catalog') }}" target="_blank"
               class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs font-black text-[#0B2D6B] hover:bg-slate-50 transition">
                Lihat Katalog Publik
            </a>
            <a href="{{ route('products.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-[#0B2D6B] px-4 py-2.5 text-xs font-black text-white shadow-sm hover:bg-[#09245a] transition">
                + Tambah Produk Baru
            </a>
        </div>
    </div>

    {{-- Section 1: Kelola Brand / Merk --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="mb-5 flex flex-col justify-between gap-2 border-b border-slate-100 pb-3 sm:flex-row sm:items-center">
            <div>
                <p class="text-xs font-black uppercase tracking-widest text-[#D91B24]">Brand / Merk Produk</p>
                <h2 class="text-lg font-black text-[#0B2D6B]">Daftar Brand di Katalog</h2>
            </div>
        </div>

        {{-- Form Tambah 1 Brand Baru --}}
        <form action="{{ route('catalog_manager.brands.store') }}" method="POST" enctype="multipart/form-data"
              class="mb-6 grid gap-3 rounded-xl border border-blue-100 bg-blue-50/60 p-4 sm:grid-cols-[1fr_1.2fr_1fr_auto] sm:items-end">
            @csrf
            <div>
                <label class="text-xs font-black text-[#0B2D6B]">Nama Brand Baru <span class="text-[#D91B24]">*</span></label>
                <input type="text" name="name" required placeholder="cth: Sikkens, Nippon, Duxone..."
                       class="mt-1 w-full rounded-xl border border-blue-200 bg-white px-3.5 py-2 text-sm outline-none focus:border-[#0B2D6B]">
            </div>
            <div>
                <label class="text-xs font-black text-[#0B2D6B]">Deskripsi Singkat</label>
                <input type="text" name="description" placeholder="Keterangan singkat brand (opsional)"
                       class="mt-1 w-full rounded-xl border border-blue-200 bg-white px-3.5 py-2 text-sm outline-none focus:border-[#0B2D6B]">
            </div>
            <div>
                <label class="text-xs font-black text-[#0B2D6B]">Logo / Foto Brand</label>
                <input type="file" name="image" accept="image/*"
                       class="mt-1 w-full rounded-xl border border-blue-200 bg-white px-3 py-1.5 text-xs">
            </div>
            <button type="submit"
                    class="rounded-xl bg-[#D91B24] px-5 py-2.5 text-xs font-black text-white hover:bg-red-700 transition">
                + Tambah Brand
            </button>
        </form>

        {{-- List Brands --}}
        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @foreach($brands as $brand)
            <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                <form action="{{ route('catalog_manager.brands.update', $brand) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                    @csrf @method('PUT')
                    <div class="flex items-center gap-3">
                        <img src="{{ $brand->image_url }}" alt="{{ $brand->name }}"
                             class="h-14 w-14 shrink-0 rounded-xl border border-slate-200 bg-white object-contain p-1">
                        <div class="min-w-0 flex-1">
                            <input type="text" name="name" value="{{ $brand->name }}" required
                                   class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-sm font-black text-slate-800 outline-none focus:border-[#0B2D6B]">
                            <p class="mt-1 text-[11px] font-semibold text-slate-500">{{ $brand->products_count }} produk terdaftar</p>
                        </div>
                    </div>
                    <input type="text" name="description" value="{{ $brand->description }}" placeholder="Deskripsi brand..."
                           class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-700 outline-none">
                    <div>
                        <label class="text-[11px] font-bold text-slate-500">Ganti Logo/Foto Brand:</label>
                        <input type="file" name="image" accept="image/*"
                               class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-2 py-1 text-xs">
                    </div>
                    <div class="flex items-center justify-between gap-2 pt-1">
                        <button type="submit"
                                class="rounded-lg bg-[#0B2D6B] px-3 py-1.5 text-xs font-black text-white hover:bg-[#09245a] transition">
                            Simpan Brand
                        </button>
                        <a href="{{ route('products.create', ['brand' => $brand->name]) }}"
                           class="rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-black text-emerald-700 hover:bg-emerald-600 hover:text-white transition">
                            + Produk {{ $brand->name }}
                        </a>
                    </div>
                </form>
                @if($brand->products_count === 0)
                <form action="{{ route('catalog_manager.brands.destroy', $brand) }}" method="POST" class="mt-2 text-right">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-[11px] font-bold text-[#D91B24] hover:underline">Hapus Brand</button>
                </form>
                @endif
            </div>
            @endforeach
        </div>
    </section>

    {{-- Section 2: Edit Gambar Produk di Katalog --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="mb-5 flex flex-col justify-between gap-3 border-b border-slate-100 pb-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-xs font-black uppercase tracking-widest text-[#D91B24]">Foto Produk Katalog</p>
                <h2 class="text-lg font-black text-[#0B2D6B]">Ganti Gambar Tiap Produk</h2>
            </div>

            <form method="GET" action="{{ route('catalog_manager.index') }}" class="flex flex-wrap gap-2">
                <select name="brand" onchange="this.form.submit()"
                        class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-bold text-slate-700 outline-none">
                    <option value="">Semua Brand</option>
                    @foreach($brands as $b)
                        <option value="{{ $b->name }}" @selected($brandFilter === $b->name)>{{ $b->name }}</option>
                    @endforeach
                </select>
                <select name="category" onchange="this.form.submit()"
                        class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-bold text-slate-700 outline-none">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" @selected($categoryFilter === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($products as $product)
            <div class="flex flex-col justify-between rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                <div class="flex items-start gap-3">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                         class="h-20 w-20 shrink-0 rounded-xl border border-slate-200 bg-white object-contain p-1.5">
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-black text-slate-900 leading-snug">{{ $product->name }}</p>
                        <div class="mt-1.5 flex flex-wrap gap-1">
                            <span class="rounded-full bg-blue-50 px-2 py-0.5 text-[10px] font-bold text-[#0B2D6B]">{{ $product->brand ?: 'Huber' }}</span>
                            <span class="rounded-full bg-slate-200/80 px-2 py-0.5 text-[10px] font-bold text-slate-700">{{ $product->category }}</span>
                            <span class="rounded-full bg-white border border-slate-200 px-2 py-0.5 text-[10px] font-bold text-slate-600">{{ $product->size }}</span>
                        </div>
                    </div>
                </div>

                <form action="{{ route('catalog_manager.products.image', $product) }}" method="POST" enctype="multipart/form-data"
                      class="mt-4 flex items-center gap-2 border-t border-slate-200 pt-3">
                    @csrf @method('PATCH')
                    <input type="file" name="image" accept="image/*" required
                           class="min-w-0 flex-1 rounded-lg border border-slate-300 bg-white px-2 py-1 text-xs">
                    <button type="submit"
                            class="shrink-0 rounded-lg bg-[#0B2D6B] px-3 py-1.5 text-xs font-black text-white hover:bg-[#09245a] transition">
                        Upload
                    </button>
                </form>
            </div>
            @endforeach
        </div>

        @if($products->hasPages())
        <div class="mt-6">
            {{ $products->links() }}
        </div>
        @endif
    </section>
</div>
@endsection
