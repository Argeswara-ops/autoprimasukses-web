@extends('layouts.app')

@section('content')

{{-- Search Header --}}
<section class="aps-hero-enter rounded-[2rem] bg-[#0B2D6B] px-6 py-12 text-white sm:px-10">
    <p class="text-xs font-bold uppercase tracking-[0.25em] text-blue-200">{{ $setting->catalog_badge }}</p>
    <h1 class="mt-3 text-4xl font-black">{{ $setting->catalog_title }}</h1>
    <p class="mt-2 text-blue-100 text-sm">{{ $setting->catalog_description }}</p>
    <form method="GET" action="{{ route('catalog') }}" class="mt-7 flex flex-col gap-3 sm:max-w-3xl sm:flex-row">
        <input type="search" name="search" value="{{ $search }}"
               placeholder="Cari seri, produk, atau ukuran..."
               class="min-w-0 flex-1 rounded-xl border-0 px-5 py-3.5 text-slate-900 placeholder:text-slate-400 text-sm shadow-sm focus:ring-2 focus:ring-[#D91B24] outline-none">
        <input type="hidden" name="category" value="{{ $category }}">
        <input type="hidden" name="brand" value="{{ $brand }}">
        <button type="submit"
                class="rounded-xl bg-[#D91B24] px-6 py-3.5 text-sm font-black text-white hover:bg-red-700 transition shadow-sm">
            Cari Produk
        </button>
    </form>
</section>

{{-- Category & Brand Filter --}}
<section class="mt-6 space-y-3">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('catalog', ['brand' => $brand, 'search' => $search]) }}"
               class="rounded-xl border px-4 py-2.5 text-sm font-black transition
               {{ $category === '' ? 'border-[#0B2D6B] bg-[#0B2D6B] text-white shadow-sm' : 'border-slate-200 bg-white text-slate-600 hover:border-[#0B2D6B] hover:text-[#0B2D6B]' }}">
                Semua Kategori
            </a>
            @foreach(['Clearcoats & Hardener','Primer & Epoxy','Basecoat & Top Coat','Thinner & Degreaser'] as $item)
            <a href="{{ route('catalog', ['category' => $item, 'brand' => $brand, 'search' => $search]) }}"
               class="rounded-xl border px-4 py-2.5 text-sm font-black transition
               {{ $category === $item ? 'border-[#D91B24] bg-[#D91B24] text-white shadow-sm' : 'border-slate-200 bg-white text-slate-600 hover:border-[#D91B24] hover:text-[#D91B24]' }}">
                {{ $item }}
            </a>
            @endforeach
        </div>
        @auth
        <a href="{{ route('catalog_manager.index') }}"
           class="inline-flex items-center gap-1.5 rounded-xl bg-amber-50 border border-amber-200 px-4 py-2.5 text-xs font-black text-amber-800 hover:bg-amber-100 transition">
            Kelola Katalog &amp; Brand →
        </a>
        @endauth
    </div>

    @if($brands->count() > 0)
    <div class="flex flex-wrap items-center gap-2">
        <span class="text-xs font-black uppercase tracking-wider text-slate-400 mr-1">Brand:</span>
        <a href="{{ route('catalog', ['category' => $category, 'search' => $search]) }}"
           class="rounded-full border px-3.5 py-1 text-xs font-bold transition
           {{ $brand === '' ? 'border-[#0B2D6B] bg-[#0B2D6B] text-white' : 'border-slate-200 bg-white text-slate-600 hover:border-[#0B2D6B]' }}">
            Semua Brand
        </a>
        @foreach($brands as $b)
        <a href="{{ route('catalog', ['brand' => $b->name, 'category' => $category, 'search' => $search]) }}"
           class="rounded-full border px-3.5 py-1 text-xs font-bold transition
           {{ $brand === $b->name ? 'border-[#D91B24] bg-[#D91B24] text-white' : 'border-slate-200 bg-white text-slate-600 hover:border-[#D91B24]' }}">
            {{ $b->name }}
        </a>
        @endforeach
    </div>
    @endif
</section>

{{-- Results --}}
<section class="mt-8 space-y-8">
    @forelse($catalog as $categoryName => $seriesList)
    <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm sm:p-8 hover:shadow-md transition">
        <div class="mb-2 flex items-center gap-3">
            <span class="inline-block h-1.5 w-8 rounded-full bg-[#D91B24]"></span>
            <h2 class="text-xl font-black text-[#0B2D6B]">{{ $categoryName }}</h2>
        </div>
        <p class="text-xs text-slate-400 mb-5 ml-11">{{ $seriesList->count() }} seri tersedia</p>
        <div class="mt-4 grid gap-4 lg:grid-cols-2">
            @foreach($seriesList as $seriesName => $items)
            <a href="{{ route('catalog.show', $items->first()) }}"
               class="group flex flex-col justify-between rounded-2xl border border-slate-200 bg-slate-50 p-5 hover:-translate-y-1 hover:border-[#0B2D6B] hover:bg-blue-50/40 hover:shadow-md transition duration-200 cursor-pointer">
                <div>
                    <div class="flex items-start gap-4">
                        @php($catalogImage = $items->first(fn ($item) => $item->image && ! str_starts_with($item->image, 'images/')) ?? $items->first(fn ($item) => $item->image) ?? $items->first())
                        <div class="flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-slate-200 bg-white">
                            @if($catalogImage)
                                <img src="{{ $catalogImage->image_url }}"
                                     alt="{{ $seriesName }}"
                                     class="h-full w-full object-contain p-2 transition group-hover:scale-105">
                            @else
                                <svg class="h-10 w-10 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-start justify-between gap-3">
                                <h3 class="font-extrabold text-slate-900 group-hover:text-[#0B2D6B] transition">{{ $seriesName }}</h3>
                                <span class="shrink-0 rounded-full bg-[#0B2D6B]/10 px-2.5 py-1 text-xs font-bold text-[#0B2D6B]">
                                    {{ $items->pluck('size')->unique()->count() }} ukuran
                                </span>
                            </div>

                            {{-- Size badges --}}
                            <div class="mt-3 flex flex-wrap gap-2">
                                @foreach($items->pluck('size')->unique() as $size)
                                <span class="rounded-full border border-blue-200 bg-white px-3 py-1 text-xs font-bold text-[#0B2D6B] shadow-sm">
                                    {{ $size }}
                                </span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Box info & Knowledge snippet --}}
                    <div class="mt-4 rounded-xl border border-slate-200/80 bg-white px-3.5 py-2.5">
                        <div class="flex items-center justify-between gap-2 text-xs text-slate-500">
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="h-3.5 w-3.5 text-[#0B2D6B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                                Kemasan: <strong class="text-slate-700">{{ $items->pluck('box_content')->filter()->unique()->implode(' / ') ?: '—' }} pcs/dus</strong>
                            </span>
                            <span class="text-[11px] font-bold text-[#0B2D6B] group-hover:text-[#D91B24] transition">
                                Detail &amp; Saran →
                            </span>
                        </div>
                        <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-slate-600">
                            {{ $items->first()->display_description }}
                        </p>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @empty
    <div class="rounded-2xl border border-slate-200 bg-white p-12 text-center shadow-sm">
        <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>
        <p class="font-bold text-slate-500">Produk tidak ditemukan untuk pencarian "<em>{{ $search }}</em>".</p>
        <a href="{{ route('catalog') }}" class="mt-4 inline-block text-sm font-black text-[#0B2D6B] hover:underline">Lihat semua produk →</a>
    </div>
    @endforelse
</section>

@endsection
