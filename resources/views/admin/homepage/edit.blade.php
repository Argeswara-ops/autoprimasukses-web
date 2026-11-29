@extends('layouts.admin')

@section('content')
<div class="mx-auto max-w-5xl">
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-black uppercase tracking-[0.25em] text-[#D91B24]">Website Publik</p>
            <h1 class="mt-1 text-3xl font-black text-[#0B2D6B]">Pengaturan Beranda Web</h1>
            <p class="mt-1 text-sm text-slate-500">Atur konten halaman utama website publik PT Auto Prima Sukses secara langsung.</p>
        </div>
        <a href="{{ route('home') }}" target="_blank"
           class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs font-black text-[#0B2D6B] hover:bg-slate-50 transition">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
            </svg>
            Lihat Beranda Web
        </a>
    </div>

    <form action="{{ route('homepage.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- 1. HERO & KONTAK --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="mb-5 border-b border-slate-100 pb-3">
                <p class="text-xs font-black uppercase tracking-widest text-[#D91B24]">Bagian 1</p>
                <h2 class="text-lg font-black text-[#0B2D6B]">Hero Banner &amp; Kontak Utama</h2>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="text-sm font-black text-slate-700">Badge Atas Hero</label>
                    <input type="text" name="hero_badge" value="{{ old('hero_badge', $setting->hero_badge) }}" required
                           class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none">
                </div>
                <div>
                    <label class="text-sm font-black text-slate-700">Judul Hero (Baris Putih)</label>
                    <input type="text" name="hero_title" value="{{ old('hero_title', $setting->hero_title) }}" required
                           class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none">
                </div>
                <div>
                    <label class="text-sm font-black text-slate-700">Judul Hero (Sorotan Merah)</label>
                    <input type="text" name="hero_title_highlight" value="{{ old('hero_title_highlight', $setting->hero_title_highlight) }}" required
                           class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none">
                </div>
                <div class="sm:col-span-2">
                    <label class="text-sm font-black text-slate-700">Deskripsi Hero</label>
                    <textarea name="hero_description" rows="3" required
                              class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none">{{ old('hero_description', $setting->hero_description) }}</textarea>
                </div>
                <div>
                    <label class="text-sm font-black text-slate-700">Teks Tombol Utama</label>
                    <input type="text" name="hero_primary_cta_text" value="{{ old('hero_primary_cta_text', $setting->hero_primary_cta_text) }}" required
                           class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none">
                </div>
                <div>
                    <label class="text-sm font-black text-slate-700">Teks Tombol Sekunder</label>
                    <input type="text" name="hero_secondary_cta_text" value="{{ old('hero_secondary_cta_text', $setting->hero_secondary_cta_text) }}" required
                           class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none">
                </div>
                <div>
                    <label class="text-sm font-black text-slate-700">Email Kontak</label>
                    <input type="email" name="contact_email" value="{{ old('contact_email', $setting->contact_email) }}" required
                           class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none">
                </div>
                <div>
                    <label class="text-sm font-black text-slate-700">Nomor WhatsApp Sales</label>
                    <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $setting->whatsapp_number) }}"
                           placeholder="cth: 6281234567890"
                           class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none">
                    <p class="mt-1 text-xs text-slate-400">Gunakan kode negara (62...) tanpa tanda + atau spasi.</p>
                </div>
                <div class="sm:col-span-2 flex flex-col gap-4 sm:flex-row sm:items-center">
                    <div class="h-24 w-32 shrink-0 overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-2 flex items-center justify-center">
                        <img src="{{ $setting->hero_image_url }}" alt="Hero Image" class="max-h-full max-w-full object-contain">
                    </div>
                    <div class="flex-1">
                        <label class="text-sm font-black text-slate-700">Logo / Gambar Kartu Hero (Opsional)</label>
                        <input type="file" name="hero_image" accept="image/*"
                               class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
                    </div>
                </div>
            </div>
        </section>

        {{-- 2. KEUNGGULAN (3 KARTU) --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="mb-5 border-b border-slate-100 pb-3">
                <p class="text-xs font-black uppercase tracking-widest text-[#D91B24]">Bagian 2</p>
                <h2 class="text-lg font-black text-[#0B2D6B]">3 Kartu Keunggulan Perusahaan</h2>
            </div>

            <div class="grid gap-4 md:grid-cols-3">
                @foreach($setting->highlights as $idx => $highlight)
                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4 space-y-3">
                    <p class="text-xs font-black uppercase tracking-wider text-slate-400">Keunggulan #{{ $idx + 1 }}</p>
                    <div>
                        <label class="text-xs font-bold text-slate-700">Judul</label>
                        <input type="text" name="highlights[{{ $idx }}][title]"
                               value="{{ old("highlights.{$idx}.title", $highlight['title'] ?? '') }}" required
                               class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-[#0B2D6B] outline-none">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-700">Deskripsi</label>
                        <textarea name="highlights[{{ $idx }}][description]" rows="3" required
                                  class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-[#0B2D6B] outline-none">{{ old("highlights.{$idx}.description", $highlight['description'] ?? '') }}</textarea>
                    </div>
                </div>
                @endforeach
            </div>
        </section>

        {{-- 3. FILOSOFI & VISI --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="mb-5 border-b border-slate-100 pb-3">
                <p class="text-xs font-black uppercase tracking-widest text-[#D91B24]">Bagian 3</p>
                <h2 class="text-lg font-black text-[#0B2D6B]">Filosofi &amp; Visi Perusahaan</h2>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="space-y-4">
                    <div>
                        <label class="text-sm font-black text-slate-700">Label Filosofi</label>
                        <input type="text" name="philosophy_label" value="{{ old('philosophy_label', $setting->philosophy_label) }}" required
                               class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B2D6B] outline-none">
                    </div>
                    <div>
                        <label class="text-sm font-black text-slate-700">Kutipan Filosofi (Indonesia)</label>
                        <textarea name="philosophy_quote" rows="3" required
                                  class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B2D6B] outline-none">{{ old('philosophy_quote', $setting->philosophy_quote) }}</textarea>
                    </div>
                    <div>
                        <label class="text-sm font-black text-slate-700">Sub-kutipan (Inggris)</label>
                        <input type="text" name="philosophy_subquote" value="{{ old('philosophy_subquote', $setting->philosophy_subquote) }}"
                               class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B2D6B] outline-none">
                    </div>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="text-sm font-black text-slate-700">Label Visi</label>
                        <input type="text" name="vision_label" value="{{ old('vision_label', $setting->vision_label) }}" required
                               class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B2D6B] outline-none">
                    </div>
                    <div>
                        <label class="text-sm font-black text-slate-700">Teks Visi Perusahaan</label>
                        <textarea name="vision_text" rows="6" required
                                  class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B2D6B] outline-none">{{ old('vision_text', $setting->vision_text) }}</textarea>
                    </div>
                </div>
            </div>
        </section>

        {{-- 4. MISI PERUSAHAAN --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="mb-5 border-b border-slate-100 pb-3">
                <p class="text-xs font-black uppercase tracking-widest text-[#D91B24]">Bagian 4</p>
                <h2 class="text-lg font-black text-[#0B2D6B]">Misi Perusahaan</h2>
            </div>

            <div class="mb-5 grid gap-4 sm:grid-cols-3">
                <div>
                    <label class="text-xs font-bold text-slate-700">Label Misi</label>
                    <input type="text" name="mission_label" value="{{ old('mission_label', $setting->mission_label) }}" required
                           class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0B2D6B] outline-none">
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-700">Judul Misi</label>
                    <input type="text" name="mission_title" value="{{ old('mission_title', $setting->mission_title) }}" required
                           class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0B2D6B] outline-none">
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-700">Subjudul Misi</label>
                    <input type="text" name="mission_subtitle" value="{{ old('mission_subtitle', $setting->mission_subtitle) }}"
                           class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0B2D6B] outline-none">
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach($setting->missions as $idx => $mission)
                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4 space-y-2.5">
                    <div class="flex items-center gap-2">
                        <input type="text" name="missions[{{ $idx }}][number]"
                               value="{{ old("missions.{$idx}.number", $mission['number'] ?? sprintf('%02d', $idx + 1)) }}" required
                               class="w-14 rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-center text-xs font-black text-[#D91B24] outline-none">
                        <input type="text" name="missions[{{ $idx }}][title]"
                               value="{{ old("missions.{$idx}.title", $mission['title'] ?? '') }}" required
                               class="flex-1 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm font-bold text-slate-800 outline-none">
                    </div>
                    <textarea name="missions[{{ $idx }}][description]" rows="3" required
                              class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-600 outline-none">{{ old("missions.{$idx}.description", $mission['description'] ?? '') }}</textarea>
                </div>
                @endforeach
            </div>
        </section>

        {{-- 5. FIVE CORE VALUES --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="mb-5 border-b border-slate-100 pb-3">
                <p class="text-xs font-black uppercase tracking-widest text-[#D91B24]">Bagian 5</p>
                <h2 class="text-lg font-black text-[#0B2D6B]">Five Core Values</h2>
            </div>

            <div class="mb-5 grid gap-4 sm:grid-cols-3">
                <div>
                    <label class="text-xs font-bold text-slate-700">Label Core Values</label>
                    <input type="text" name="values_label" value="{{ old('values_label', $setting->values_label) }}" required
                           class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0B2D6B] outline-none">
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-700">Judul Core Values</label>
                    <input type="text" name="values_title" value="{{ old('values_title', $setting->values_title) }}" required
                           class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0B2D6B] outline-none">
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-700">Subjudul Core Values</label>
                    <input type="text" name="values_subtitle" value="{{ old('values_subtitle', $setting->values_subtitle) }}"
                           class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0B2D6B] outline-none">
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                @foreach($setting->core_values as $idx => $val)
                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4 space-y-2.5">
                    <input type="text" name="core_values[{{ $idx }}][title]"
                           value="{{ old("core_values.{$idx}.title", $val['title'] ?? '') }}" required
                           class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-center text-xs font-black uppercase tracking-wider text-[#0B2D6B] outline-none">
                    <textarea name="core_values[{{ $idx }}][description]" rows="3" required
                              class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-xs text-slate-600 outline-none">{{ old("core_values.{$idx}.description", $val['description'] ?? '') }}</textarea>
                </div>
                @endforeach
            </div>
        </section>

        {{-- 6. CTA KATALOG BAWAH --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="mb-5 border-b border-slate-100 pb-3">
                <p class="text-xs font-black uppercase tracking-widest text-[#D91B24]">Bagian 6</p>
                <h2 class="text-lg font-black text-[#0B2D6B]">Banner Ajakan Kemitraan (CTA Bawah)</h2>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="text-sm font-black text-slate-700">Badge CTA</label>
                    <input type="text" name="cta_badge" value="{{ old('cta_badge', $setting->cta_badge) }}" required
                           class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm outline-none">
                </div>
                <div>
                    <label class="text-sm font-black text-slate-700">Judul CTA</label>
                    <input type="text" name="cta_title" value="{{ old('cta_title', $setting->cta_title) }}" required
                           class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm outline-none">
                </div>
                <div class="sm:col-span-2">
                    <label class="text-sm font-black text-slate-700">Deskripsi CTA</label>
                    <textarea name="cta_description" rows="2" required
                              class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm outline-none">{{ old('cta_description', $setting->cta_description) }}</textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="text-sm font-black text-slate-700">Teks Tombol Katalog</label>
                    <input type="text" name="cta_button_text" value="{{ old('cta_button_text', $setting->cta_button_text) }}" required
                           class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm outline-none">
                </div>
            </div>
        </section>

        {{-- 7. HALAMAN KATALOG PUBLIK --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="mb-5 border-b border-slate-100 pb-3">
                <p class="text-xs font-black uppercase tracking-widest text-[#D91B24]">Bagian 7</p>
                <h2 class="text-lg font-black text-[#0B2D6B]">Header Halaman Katalog Publik</h2>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="text-sm font-black text-slate-700">Badge Atas Katalog</label>
                    <input type="text" name="catalog_badge" value="{{ old('catalog_badge', $setting->catalog_badge) }}" required
                           class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm outline-none">
                </div>
                <div>
                    <label class="text-sm font-black text-slate-700">Judul Halaman Katalog</label>
                    <input type="text" name="catalog_title" value="{{ old('catalog_title', $setting->catalog_title) }}" required
                           class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm outline-none">
                </div>
                <div class="sm:col-span-2">
                    <label class="text-sm font-black text-slate-700">Deskripsi Katalog</label>
                    <textarea name="catalog_description" rows="2" required
                              class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm outline-none">{{ old('catalog_description', $setting->catalog_description) }}</textarea>
                </div>
            </div>
        </section>

        {{-- 8. FOOTER & IDENTITAS PERUSAHAAN --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="mb-5 border-b border-slate-100 pb-3">
                <p class="text-xs font-black uppercase tracking-widest text-[#D91B24]">Bagian 8</p>
                <h2 class="text-lg font-black text-[#0B2D6B]">Footer &amp; Identitas Perusahaan</h2>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="text-sm font-black text-slate-700">Nama Perusahaan</label>
                    <input type="text" name="company_name" value="{{ old('company_name', $setting->company_name) }}" required
                           class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm outline-none">
                </div>
                <div>
                    <label class="text-sm font-black text-slate-700">Tagline Singkat</label>
                    <input type="text" name="company_tagline" value="{{ old('company_tagline', $setting->company_tagline) }}" required
                           class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm outline-none">
                </div>
                <div class="sm:col-span-2">
                    <label class="text-sm font-black text-slate-700">Slogan / Kutipan Footer</label>
                    <input type="text" name="footer_quote" value="{{ old('footer_quote', $setting->footer_quote) }}"
                           class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm outline-none">
                </div>
                <div>
                    <label class="text-sm font-black text-slate-700">Domain Website</label>
                    <input type="text" name="website_domain" value="{{ old('website_domain', $setting->website_domain) }}" required
                           class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm outline-none">
                </div>
                <div>
                    <label class="text-sm font-black text-slate-700">Alamat / Wilayah Kantor</label>
                    <input type="text" name="office_address" value="{{ old('office_address', $setting->office_address) }}" required
                           class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm outline-none">
                </div>
                <div class="sm:col-span-2">
                    <label class="text-sm font-black text-slate-700">Teks Copyright Footer</label>
                    <input type="text" name="footer_copyright" value="{{ old('footer_copyright', $setting->footer_copyright) }}" required
                           class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm outline-none">
                </div>
            </div>
        </section>

        <div class="flex justify-end gap-3 pb-6">
            <button type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-[#0B2D6B] px-6 py-3 text-sm font-black text-white shadow-md hover:bg-[#09245a] transition">
                Simpan Pengaturan Beranda
            </button>
        </div>
    </form>
</div>
@endsection
