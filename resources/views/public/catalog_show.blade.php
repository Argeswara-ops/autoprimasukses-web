@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-5xl space-y-8">
    {{-- Top Navigation --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <a href="{{ route('catalog') }}"
           class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-[#0B2D6B] transition">
            ← Kembali ke Katalog Produk
        </a>
        @auth
        <a href="{{ route('products.edit', $product) }}"
           class="inline-flex items-center gap-1.5 rounded-xl bg-amber-50 border border-amber-200 px-3.5 py-2 text-xs font-bold text-amber-800 hover:bg-amber-100 transition">
            Edit Rincian &amp; Pengetahuan Produk
        </a>
        @endauth
    </div>

    {{-- Main Product Card --}}
    <div class="grid gap-8 rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm sm:p-10 lg:grid-cols-[0.85fr_1.15fr]">
        {{-- Foto Produk --}}
        <div class="flex flex-col items-center justify-center rounded-2xl border border-slate-200 bg-slate-50 p-6">
            <img src="{{ $product->image_url }}" alt="{{ $product->catalog_series }}"
                 class="max-h-80 w-full object-contain">
            <div class="mt-5 flex flex-wrap justify-center gap-2">
                <span class="rounded-full bg-[#0B2D6B] px-3 py-1 text-xs font-bold text-white">
                    {{ $product->brand ?: 'Huber' }}
                </span>
                <span class="rounded-full bg-blue-50 border border-blue-200 px-3 py-1 text-xs font-semibold text-[#0B2D6B]">
                    {{ $product->catalog_category }}
                </span>
            </div>
            <p class="mt-3 text-center text-[11px] font-medium text-slate-400">
                {{ $huberGuide['manufacturer'] }}
            </p>
        </div>

        {{-- Rincian & Pengetahuan Resmi Huber --}}
        <div class="flex flex-col justify-between space-y-6">
            <div class="space-y-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#D91B24]">Detail &amp; Pengetahuan Produk</p>
                    <h1 class="mt-1.5 text-2xl font-extrabold tracking-tight text-[#0B2D6B] sm:text-3xl leading-snug">
                        {{ $product->catalog_series }}
                    </h1>
                </div>

                {{-- Segmen, Tipe, Rasio --}}
                <div class="grid gap-3 sm:grid-cols-3">
                    <div class="rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Segmen</p>
                        <p class="mt-0.5 text-xs font-bold text-slate-800">{{ $huberGuide['segment'] }}</p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Tipe Sistem</p>
                        <p class="mt-0.5 text-xs font-bold text-slate-800">{{ $huberGuide['type'] }}</p>
                    </div>
                    <div class="rounded-xl border border-blue-100 bg-blue-50/70 px-3.5 py-2.5">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#0B2D6B]">Rasio Campuran</p>
                        <p class="mt-0.5 text-xs font-bold text-[#0B2D6B]">{{ $huberGuide['ratio'] }}</p>
                    </div>
                </div>

                {{-- Deskripsi & Keunggulan --}}
                <div class="rounded-2xl border border-slate-200/80 bg-slate-50/70 p-4 space-y-2">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Rincian &amp; Keunggulan</p>
                    @if(!empty($product->description))
                        <p class="text-sm leading-relaxed text-slate-700 whitespace-pre-line">{{ $product->description }}</p>
                    @endif
                    <ul class="space-y-1.5 text-sm leading-relaxed text-slate-700">
                        @foreach($huberGuide['highlights'] as $hl)
                        <li class="flex items-start gap-2">
                            <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-[#D91B24]"></span>
                            <span>{{ $hl }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Data Teknis & Pengetahuan Custom --}}
                @if(!empty($huberGuide['technical']) || !empty($product->product_knowledge))
                <div class="rounded-2xl border border-blue-100 bg-blue-50/50 p-4 space-y-3">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#0B2D6B]">Data Teknis &amp; Panduan Aplikasi</p>
                    @if(!empty($huberGuide['technical']))
                    <div class="grid gap-2 sm:grid-cols-2">
                        @foreach($huberGuide['technical'] as $tech)
                        <div class="rounded-xl border border-blue-100 bg-white px-3.5 py-2.5">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">{{ $tech['label'] }}</p>
                            <p class="mt-0.5 text-xs font-semibold leading-relaxed text-slate-700">{{ $tech['value'] }}</p>
                        </div>
                        @endforeach
                    </div>
                    @endif
                    @if(!empty($product->product_knowledge))
                    <div class="rounded-xl border border-blue-100 bg-white px-3.5 py-3 text-xs leading-relaxed text-slate-700 whitespace-pre-line">{{ $product->product_knowledge }}</div>
                    @endif
                </div>
                @endif
            </div>

            {{-- CTA WhatsApp --}}
            <div class="flex flex-wrap gap-3 pt-2">
                <a href="{{ $setting->whatsappUrl('Halo '.$setting->company_name.', saya ingin menanyakan penawaran & stok untuk '.$product->catalog_series) }}"
                   target="_blank" rel="noopener"
                   class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-6 py-3 text-sm font-bold text-white shadow-md hover:bg-emerald-700 transition">
                    Ajukan Penawaran via WhatsApp
                </a>
                <a href="mailto:{{ $setting->contact_email }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                    Tanya via Email
                </a>
            </div>
        </div>
    </div>

    {{-- SARAN PASANGAN PRODUK & MEREK KOMPATIBEL --}}
    @if(!empty($huberGuide['recommendations']))
    <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#D91B24]">Rekomendasi Sistem Cat</p>
        <h2 class="mt-1 text-xl font-extrabold text-[#0B2D6B]">Saran Pasangan Produk Saat Memakai {{ $product->catalog_series }}</h2>
        <p class="mt-1 text-sm text-slate-500">Agar hasil pengecatan optimal, tahan lama, dan tidak bermasalah, kombinasikan dengan produk Huber berikut:</p>

        <div class="mt-5 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @foreach($huberGuide['recommendations'] as $rec)
            <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-slate-50/70 p-4">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="rounded-full bg-[#0B2D6B]/10 px-2.5 py-0.5 text-[11px] font-bold text-[#0B2D6B]">
                            {{ $rec['role'] }}
                        </span>
                        <span class="text-[11px] font-semibold text-slate-500">{{ $rec['segment_type'] }}</span>
                    </div>
                    <h3 class="mt-2.5 text-base font-extrabold text-slate-900">{{ $rec['name'] }}</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-600">{{ $rec['reason'] }}</p>
                </div>

                @if($rec['product'])
                <a href="{{ route('catalog.show', $rec['product']) }}"
                   class="mt-4 inline-flex items-center justify-between rounded-xl border border-blue-200 bg-white px-3.5 py-2 text-xs font-bold text-[#0B2D6B] hover:bg-[#0B2D6B] hover:text-white transition">
                    <span>Lihat Produk Ini</span>
                    <span>→</span>
                </a>
                @endif
            </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- URUTAN 6 LAPISAN SISTEM CAT HUBER --}}
    <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#D91B24]">Automotive Refinish Coating System</p>
        <h2 class="mt-1 text-xl font-extrabold text-[#0B2D6B]">Urutan Lapisan Pengecatan (Bawah ke Atas)</h2>

        <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($huberGuide['layers'] as $layer)
            @php($isCurrent = $layer['step'] === $huberGuide['active_step'])
            <div class="rounded-2xl border p-4 transition {{ $isCurrent ? 'border-[#D91B24] bg-red-50/50 ring-2 ring-[#D91B24]/20' : 'border-slate-200 bg-slate-50/60' }}">
                <div class="flex items-center justify-between gap-2">
                    <span class="inline-flex h-6 w-6 items-center justify-center rounded-full text-xs font-bold {{ $isCurrent ? 'bg-[#D91B24] text-white' : 'bg-[#0B2D6B] text-white' }}">
                        {{ $layer['step'] }}
                    </span>
                    @if($isCurrent)
                    <span class="rounded-full bg-[#D91B24] px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white">
                        Posisi Produk Ini
                    </span>
                    @endif
                </div>
                <h3 class="mt-2.5 text-sm font-extrabold text-slate-900">{{ $layer['title'] }}</h3>
                <p class="mt-1 text-xs leading-relaxed text-slate-600">{{ $layer['products'] }}</p>
            </div>
            @endforeach
        </div>
    </section>

    {{-- TABEL VARIAN UKURAN & KEMASAN --}}
    <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#D91B24]">Spesifikasi Kemasan</p>
        <h2 class="mt-1 text-xl font-extrabold text-[#0B2D6B]">Varian Ukuran &amp; Isi Dus Tersedia</h2>

        <div class="mt-5 overflow-x-auto rounded-xl border border-slate-200">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Nama Produk</th>
                        <th class="px-4 py-3">SKU</th>
                        <th class="px-4 py-3">Ukuran</th>
                        <th class="px-4 py-3 text-right">Isi / Dus</th>
                        <th class="px-4 py-3">Satuan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($variants as $v)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-4 py-3 font-semibold text-slate-800">{{ $v->name }}</td>
                        <td class="px-4 py-3 text-xs text-slate-500">{{ $v->sku ?: '—' }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full border border-blue-200 bg-blue-50 px-2.5 py-0.5 text-xs font-bold text-[#0B2D6B]">
                                {{ $v->size }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right font-semibold tabular-nums text-slate-700">{{ $v->box_content }} pcs/dus</td>
                        <td class="px-4 py-3 text-slate-600">{{ $v->price_unit ?: 'pcs' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- KESELAMATAN & CATATAN DATA --}}
    <div class="grid gap-6 {{ !empty($huberGuide['data_notes']) ? 'lg:grid-cols-2' : '' }}">
        <section class="rounded-2xl border border-amber-200 bg-amber-50/60 p-6">
            <p class="text-xs font-bold uppercase tracking-wider text-amber-800">Keselamatan Kerja (APD &amp; Ventilasi)</p>
            <ul class="mt-3 space-y-2 text-xs leading-relaxed text-amber-900">
                @foreach($huberGuide['safety'] as $s)
                <li class="flex items-start gap-2">
                    <span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-amber-600"></span>
                    <span>{{ $s }}</span>
                </li>
                @endforeach
            </ul>
        </section>

        @if(!empty($huberGuide['data_notes']))
        <section class="rounded-2xl border border-slate-200 bg-slate-50 p-6">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-600">Catatan Data Dokumen</p>
            <ul class="mt-3 space-y-2 text-xs leading-relaxed text-slate-600">
                @foreach($huberGuide['data_notes'] as $note)
                <li class="flex items-start gap-2">
                    <span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-slate-500"></span>
                    <span>{{ $note }}</span>
                </li>
                @endforeach
            </ul>
        </section>
        @endif
    </div>
</div>
@endsection
