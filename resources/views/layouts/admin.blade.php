<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin APS | PT Auto Prima Sukses</title>
    <link rel="icon" href="{{ asset('images/logo-aps.jpeg') }}" type="image/jpeg">

    {{-- Google Font: Plus Jakarta Sans --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Chart.js for interactive analytics --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen overflow-x-hidden bg-slate-100/80 font-sans text-slate-800 antialiased" x-data="{ mobileNavOpen: false }">
    <div class="flex min-h-screen w-full overflow-x-hidden">

        {{-- ===== DESKTOP SIDEBAR ===== --}}
        <aside class="fixed inset-y-0 left-0 z-40 hidden w-64 xl:w-72 flex-col bg-[#0B2D6B] text-white shadow-2xl lg:flex">
            {{-- Brand Header --}}
            <a href="{{ route('dashboard') }}" class="flex h-24 items-center gap-3.5 border-b border-white/10 px-6 transition hover:bg-white/5">
                <div class="rounded-xl bg-white p-1.5 shadow-md shrink-0">
                    <img src="{{ asset('images/logo-aps.jpeg') }}" alt="APS Logo" class="h-11 w-11 object-contain">
                </div>
                <div class="overflow-hidden">
                    <p class="font-extrabold text-sm tracking-tight text-white truncate">PT Auto Prima Sukses</p>
                    <p class="mt-0.5 text-[11px] font-semibold text-blue-200 tracking-wider uppercase">Sistem Operasional</p>
                </div>
            </a>

            {{-- Navigation Menu --}}
            <nav class="admin-sidebar-scroll flex-1 space-y-1.5 px-4 py-6 overflow-y-auto">
                <p class="px-3 pb-2 text-[10px] font-extrabold uppercase tracking-[0.2em] text-blue-300/80">Menu Utama</p>

                {{-- Dashboard --}}
                <a href="{{ route('dashboard') }}"
                   class="group flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-bold transition {{ request()->routeIs('dashboard') ? 'bg-white text-[#0B2D6B] shadow-md shadow-black/10' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0 transition {{ request()->routeIs('dashboard') ? 'text-[#0B2D6B]' : 'text-blue-200 group-hover:text-white' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                {{-- Produk & Stok --}}
                <a href="{{ route('products.index') }}"
                   class="group flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-bold transition {{ request()->routeIs('products.*') ? 'bg-white text-[#0B2D6B] shadow-md shadow-black/10' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0 transition {{ request()->routeIs('products.*') ? 'text-[#0B2D6B]' : 'text-blue-200 group-hover:text-white' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <span>Produk &amp; Stok</span>
                </a>

                {{-- Faktur & Invoice --}}
                <a href="{{ route('invoices.index') }}"
                   class="group flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-bold transition {{ request()->routeIs('invoices.*') ? 'bg-white text-[#0B2D6B] shadow-md shadow-black/10' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0 transition {{ request()->routeIs('invoices.*') ? 'text-[#0B2D6B]' : 'text-blue-200 group-hover:text-white' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Faktur &amp; Invoice</span>
                </a>

                {{-- Laporan Sales --}}
                <a href="{{ route('sales_report.index') }}"
                   class="group flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-bold transition {{ request()->routeIs('sales_report.*') ? 'bg-white text-[#0B2D6B] shadow-md shadow-black/10' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0 transition {{ request()->routeIs('sales_report.*') ? 'text-[#0B2D6B]' : 'text-blue-200 group-hover:text-white' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <span>Laporan Sales</span>
                </a>

                {{-- Pelanggan / Bengkel --}}
                <a href="{{ route('customers.index') }}"
                   class="group flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-bold transition {{ request()->routeIs('customers.*') ? 'bg-white text-[#0B2D6B] shadow-md shadow-black/10' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0 transition {{ request()->routeIs('customers.*') ? 'text-[#0B2D6B]' : 'text-blue-200 group-hover:text-white' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Pelanggan / Bengkel</span>
                </a>

                {{-- Suggest PO Jatim --}}
                <a href="{{ route('purchase_orders.index') }}"
                   class="group flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-bold transition {{ request()->routeIs('purchase_orders.*') ? 'bg-white text-[#0B2D6B] shadow-md shadow-black/10' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0 transition {{ request()->routeIs('purchase_orders.*') ? 'text-[#0B2D6B]' : 'text-blue-200 group-hover:text-white' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    <span>Suggest PO Jatim</span>
                </a>

                <p class="px-3 pt-5 pb-2 text-[10px] font-extrabold uppercase tracking-[0.2em] text-blue-300/80">Tampilan Luar</p>

                {{-- Pengaturan Beranda --}}
                <a href="{{ route('homepage.edit') }}"
                   class="group flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-bold transition {{ request()->routeIs('homepage.*') ? 'bg-white text-[#0B2D6B] shadow-md shadow-black/10' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0 transition {{ request()->routeIs('homepage.*') ? 'text-[#0B2D6B]' : 'text-blue-200 group-hover:text-white' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    <span>Pengaturan Beranda</span>
                </a>

                {{-- Kelola Katalog & Brand --}}
                <a href="{{ route('catalog_manager.index') }}"
                   class="group flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-bold transition {{ request()->routeIs('catalog_manager.*') ? 'bg-white text-[#0B2D6B] shadow-md shadow-black/10' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0 transition {{ request()->routeIs('catalog_manager.*') ? 'text-[#0B2D6B]' : 'text-blue-200 group-hover:text-white' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>Kelola Katalog &amp; Brand</span>
                </a>

                {{-- Website Publik --}}
                <a href="{{ route('catalog') }}" target="_blank"
                   class="group flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-bold text-blue-100 hover:bg-white/10 hover:text-white transition">
                    <svg class="h-5 w-5 shrink-0 text-blue-200 group-hover:text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    <span>Katalog Publik</span>
                </a>

                @if(auth()->user()?->isSuperAdmin())
                <p class="px-3 pt-5 pb-2 text-[10px] font-extrabold uppercase tracking-[0.2em] text-blue-300/80">Pengaturan Akses</p>
                <a href="{{ route('admin_users.index') }}"
                   class="group flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-bold transition {{ request()->routeIs('admin_users.*') ? 'bg-white text-[#0B2D6B] shadow-md shadow-black/10' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0 transition {{ request()->routeIs('admin_users.*') ? 'text-[#0B2D6B]' : 'text-blue-200 group-hover:text-white' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    <span>Kelola User Admin</span>
                </a>
                @endif
            </nav>

            {{-- Sidebar Footer with User Profile and Logout Button with SVG Icon --}}
            <div class="border-t border-white/10 bg-[#082252]/50 p-4">
                {{-- User Badge --}}
                <div class="flex items-center gap-3 px-2 py-2">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/10 text-white font-black text-sm border border-white/15 shrink-0">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="overflow-hidden flex-1">
                        <p class="text-xs font-bold text-white truncate">{{ auth()->user()->name ?? 'Administrator' }}</p>
                        <div class="flex items-center gap-1.5 mt-0.5">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                            <p class="text-[10px] font-semibold text-blue-200">Online · {{ auth()->user()->role_label ?? 'Admin' }}</p>
                        </div>
                    </div>
                </div>

                {{-- Logout Form with Confirmation UI --}}
                <form id="logout-form-desktop" method="POST" action="{{ route('logout') }}" class="mt-2.5">
                    @csrf
                    <button type="button"
                            onclick="confirmAction({
                                title: 'Konfirmasi Keluar',
                                message: 'Apakah Anda yakin ingin keluar dari sesi sistem operasional PT Auto Prima Sukses?',
                                confirmText: 'Ya, Keluar',
                                cancelText: 'Batal',
                                type: 'warning',
                                formId: 'logout-form-desktop'
                            })"
                            class="group flex w-full items-center justify-between rounded-xl border border-red-400/20 bg-red-500/10 px-3.5 py-2.5 text-xs font-bold text-red-200 hover:border-red-400/40 hover:bg-red-500/25 hover:text-white transition duration-150">
                        <div class="flex items-center gap-2.5">
                            {{-- Logout SVG Icon --}}
                            <svg class="h-4 w-4 text-red-300 transition group-hover:text-white group-hover:-translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span>Keluar dari Sistem</span>
                        </div>
                        <span class="text-[10px] uppercase tracking-wider text-red-300/80 group-hover:text-white font-extrabold">Exit</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- ===== MOBILE DRAWER SIDEBAR ===== --}}
        <div x-show="mobileNavOpen" x-cloak class="fixed inset-0 z-50 lg:hidden">
            <div x-show="mobileNavOpen" x-transition.opacity @click="mobileNavOpen = false"
                 class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs"></div>
            <aside x-show="mobileNavOpen"
                   x-transition:enter="transition ease-out duration-200 transform"
                   x-transition:enter-start="-translate-x-full"
                   x-transition:enter-end="translate-x-0"
                   x-transition:leave="transition ease-in duration-150 transform"
                   x-transition:leave-start="translate-x-0"
                   x-transition:leave-end="-translate-x-full"
                   class="relative flex h-full w-72 max-w-[85vw] flex-col bg-[#0B2D6B] text-white shadow-2xl">
                <div class="flex h-16 items-center justify-between border-b border-white/10 px-4">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                        <div class="rounded-lg bg-white p-1 shrink-0">
                            <img src="{{ asset('images/logo-aps.jpeg') }}" alt="APS Logo" class="h-8 w-8 object-contain">
                        </div>
                        <div class="min-w-0">
                            <p class="font-extrabold text-xs tracking-tight text-white truncate">PT Auto Prima Sukses</p>
                            <p class="text-[10px] font-semibold text-blue-200 uppercase">Admin Panel</p>
                        </div>
                    </a>
                    <button type="button" @click="mobileNavOpen = false"
                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-white/10 text-white hover:bg-white/20">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <nav class="admin-sidebar-scroll flex-1 space-y-1 px-3 py-4 overflow-y-auto">
                    <p class="px-3 pb-1.5 text-[10px] font-extrabold uppercase tracking-[0.2em] text-blue-300/80">Menu Utama</p>
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-bold {{ request()->routeIs('dashboard') ? 'bg-white text-[#0B2D6B]' : 'text-blue-100 hover:bg-white/10' }}">Dashboard</a>
                    <a href="{{ route('products.index') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-bold {{ request()->routeIs('products.*') ? 'bg-white text-[#0B2D6B]' : 'text-blue-100 hover:bg-white/10' }}">Produk &amp; Stok</a>
                    <a href="{{ route('invoices.index') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-bold {{ request()->routeIs('invoices.*') ? 'bg-white text-[#0B2D6B]' : 'text-blue-100 hover:bg-white/10' }}">Faktur &amp; Invoice</a>
                    <a href="{{ route('sales_report.index') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-bold {{ request()->routeIs('sales_report.*') ? 'bg-white text-[#0B2D6B]' : 'text-blue-100 hover:bg-white/10' }}">Laporan Sales</a>
                    <a href="{{ route('customers.index') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-bold {{ request()->routeIs('customers.*') ? 'bg-white text-[#0B2D6B]' : 'text-blue-100 hover:bg-white/10' }}">Pelanggan / Bengkel</a>
                    <a href="{{ route('purchase_orders.index') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-bold {{ request()->routeIs('purchase_orders.*') ? 'bg-white text-[#0B2D6B]' : 'text-blue-100 hover:bg-white/10' }}">Suggest PO Jatim</a>

                    <p class="px-3 pt-4 pb-1.5 text-[10px] font-extrabold uppercase tracking-[0.2em] text-blue-300/80">Tampilan Luar</p>
                    <a href="{{ route('homepage.edit') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-bold {{ request()->routeIs('homepage.*') ? 'bg-white text-[#0B2D6B]' : 'text-blue-100 hover:bg-white/10' }}">Pengaturan Beranda</a>
                    <a href="{{ route('catalog_manager.index') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-bold {{ request()->routeIs('catalog_manager.*') ? 'bg-white text-[#0B2D6B]' : 'text-blue-100 hover:bg-white/10' }}">Kelola Katalog &amp; Brand</a>
                    <a href="{{ route('catalog') }}" target="_blank" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-bold text-blue-100 hover:bg-white/10">Katalog Publik ↗</a>

                    @if(auth()->user()?->isSuperAdmin())
                    <p class="px-3 pt-4 pb-1.5 text-[10px] font-extrabold uppercase tracking-[0.2em] text-blue-300/80">Pengaturan Akses</p>
                    <a href="{{ route('admin_users.index') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-bold {{ request()->routeIs('admin_users.*') ? 'bg-white text-[#0B2D6B]' : 'text-blue-100 hover:bg-white/10' }}">Kelola User Admin</a>
                    @endif
                </nav>

                <div class="border-t border-white/10 bg-[#082252]/60 p-4">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/10 text-white font-black text-sm border border-white/15 shrink-0">
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-bold text-white truncate">{{ auth()->user()->name ?? 'Administrator' }}</p>
                            <p class="text-[10px] font-semibold text-blue-200">{{ auth()->user()->role_label ?? 'Admin' }}</p>
                        </div>
                    </div>
                    <form id="logout-form-drawer" method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="button"
                                onclick="confirmAction({
                                    title: 'Konfirmasi Keluar',
                                    message: 'Apakah Anda yakin ingin keluar dari sesi sistem operasional PT Auto Prima Sukses?',
                                    confirmText: 'Ya, Keluar',
                                    cancelText: 'Batal',
                                    type: 'warning',
                                    formId: 'logout-form-drawer'
                                })"
                                class="flex w-full items-center justify-center gap-2 rounded-xl border border-red-400/30 bg-red-500/15 px-3 py-2 text-xs font-bold text-red-100 hover:bg-red-500/30">
                            Keluar dari Sistem
                        </button>
                    </form>
                </div>
            </aside>
        </div>

        {{-- ===== MAIN CONTENT AREA ===== --}}
        <div class="w-full min-w-0 lg:pl-64 xl:pl-72 flex flex-col min-h-screen">
            {{-- Top Header --}}
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-2 border-b border-slate-200/80 bg-white/95 px-3 sm:px-4 backdrop-blur lg:px-8">
                <div class="flex items-center gap-2 min-w-0 lg:hidden">
                    <button type="button" @click="mobileNavOpen = true"
                            class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-slate-50 text-[#0B2D6B] hover:bg-slate-100"
                            aria-label="Buka Menu">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 min-w-0">
                        <img src="{{ asset('images/logo-aps.jpeg') }}" alt="APS Logo" class="h-8 w-8 shrink-0 rounded-lg bg-white object-contain p-0.5 border border-slate-200">
                        <span class="font-extrabold text-sm text-[#0B2D6B] truncate">PT APS</span>
                    </a>
                </div>
                <div class="hidden sm:flex items-center gap-2 text-xs font-semibold text-slate-500">
                    <span class="inline-block h-2 w-2 rounded-full bg-emerald-500"></span>
                    <span>Sistem Operasional PT Auto Prima Sukses</span>
                </div>
                <div class="flex items-center gap-3">
                    {{-- Notification Bell --}}
                    @php
                        $notifItems = $adminNotifications ?? [];
                        $notifInitialUnread = $adminUnreadCount ?? 0;
                    @endphp
                    <div class="relative"
                         x-data="{
                            open: false,
                            items: @js($notifItems),
                            get unreadCount() {
                                return this.items.filter(i => !i.read).length;
                            },
                            async postNotif(url, payload) {
                                try {
                                    await fetch(url, {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || '',
                                            'Accept': 'application/json',
                                        },
                                        body: JSON.stringify(payload),
                                    });
                                } catch (e) {}
                            },
                            markAllRead() {
                                const keys = this.items.map(i => i.key);
                                this.items = this.items.map(i => ({ ...i, read: true }));
                                this.postNotif('{{ route('notifications.read_all') }}', { keys });
                            },
                            dismissOne(key) {
                                this.items = this.items.filter(i => i.key !== key);
                                this.postNotif('{{ route('notifications.dismiss') }}', { key });
                            },
                            dismissAll() {
                                const keys = this.items.map(i => i.key);
                                this.items = [];
                                this.postNotif('{{ route('notifications.dismiss_all') }}', { keys });
                            }
                         }"
                         @click.outside="open = false">
                        <button type="button" @click="open = !open"
                                class="relative inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-slate-50/70 text-slate-600 hover:bg-slate-100 hover:text-[#0B2D6B] transition"
                                title="Notifikasi Jatuh Tempo & Akun">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            <span x-show="unreadCount > 0" x-cloak
                                  x-text="unreadCount > 99 ? '99+' : unreadCount"
                                  class="absolute -right-1 -top-1 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-[#D91B24] px-1 text-[10px] font-black text-white">
                            </span>
                        </button>

                        <div x-show="open" x-cloak x-transition
                             class="fixed inset-x-3 top-16 sm:absolute sm:inset-x-auto sm:right-0 sm:top-auto sm:mt-2 sm:w-96 rounded-2xl border border-slate-200 bg-white shadow-2xl z-50 overflow-hidden">
                            <div class="flex items-center justify-between gap-2 border-b border-slate-100 bg-slate-50 px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <p class="text-xs font-black uppercase tracking-wider text-[#0B2D6B]">Notifikasi Sistem</p>
                                    <span class="rounded-full bg-blue-100 px-2 py-0.5 text-[10px] font-bold text-[#0B2D6B]"
                                          x-text="items.length + ' info'"></span>
                                </div>
                                <div class="flex items-center gap-2" x-show="items.length > 0">
                                    <button type="button" @click="markAllRead()" x-show="unreadCount > 0"
                                            class="text-[11px] font-bold text-[#0B2D6B] hover:underline">
                                        Tandai baca semua
                                    </button>
                                    <button type="button" @click="dismissAll()"
                                            class="text-[11px] font-bold text-[#D91B24] hover:underline">
                                        Hapus semua
                                    </button>
                                </div>
                            </div>

                            <div class="max-h-96 overflow-y-auto divide-y divide-slate-100">
                                <template x-for="item in items" :key="item.key">
                                    <div class="flex items-start justify-between gap-2 px-4 py-3 hover:bg-slate-50 transition"
                                         :class="item.read ? 'opacity-65 bg-white' : 'bg-blue-50/25'">
                                        <a :href="item.url" class="min-w-0 flex-1">
                                            <div class="flex items-center gap-1.5">
                                                <span x-show="!item.read" class="h-1.5 w-1.5 shrink-0 rounded-full bg-[#D91B24]"></span>
                                                <p class="text-[10px] font-black uppercase tracking-wider"
                                                   :class="item.group === 'due' ? 'text-[#D91B24]' : 'text-[#0B2D6B]'"
                                                   x-text="item.group_label"></p>
                                            </div>
                                            <p class="mt-0.5 text-xs font-bold text-slate-900 truncate" x-text="item.title"></p>
                                            <p class="text-[11px] text-slate-500 truncate" x-text="item.subtitle"></p>
                                        </a>
                                        <div class="flex shrink-0 items-center gap-1.5">
                                            <span class="rounded-full px-2 py-0.5 text-[10px] font-black"
                                                  :class="item.badge_class"
                                                  x-text="item.badge"></span>
                                            <button type="button" @click.stop="dismissOne(item.key)"
                                                    title="Hapus notifikasi ini"
                                                    class="inline-flex h-6 w-6 items-center justify-center rounded-md text-slate-400 hover:bg-red-50 hover:text-[#D91B24] transition">
                                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </template>

                                <div x-show="items.length === 0" class="px-4 py-8 text-center text-xs font-semibold text-slate-400">
                                    Tidak ada notifikasi jatuh tempo atau akun baru.
                                </div>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('home') }}" target="_blank"
                       class="inline-flex shrink-0 items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50/50 px-2.5 sm:px-3 py-1.5 text-xs font-bold text-[#0B2D6B] hover:bg-slate-100 transition">
                        <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        <span class="hidden sm:inline">Website Publik</span>
                        <span class="sm:hidden">Web</span>
                    </a>
                </div>
            </header>

            {{-- Mobile Sub-Navigation --}}
            <nav class="flex gap-2 overflow-x-auto border-b border-slate-200 bg-white px-4 py-2.5 lg:hidden">
                <a href="{{ route('dashboard') }}" class="shrink-0 rounded-lg px-3 py-1.5 text-xs font-bold {{ request()->routeIs('dashboard') ? 'bg-[#0B2D6B] text-white' : 'bg-slate-100 text-slate-600' }}">Dashboard</a>
                <a href="{{ route('products.index') }}" class="shrink-0 rounded-lg px-3 py-1.5 text-xs font-bold {{ request()->routeIs('products.*') ? 'bg-[#0B2D6B] text-white' : 'bg-slate-100 text-slate-600' }}">Produk</a>
                <a href="{{ route('invoices.index') }}" class="shrink-0 rounded-lg px-3 py-1.5 text-xs font-bold {{ request()->routeIs('invoices.*') ? 'bg-[#0B2D6B] text-white' : 'bg-slate-100 text-slate-600' }}">Invoice</a>
                <a href="{{ route('sales_report.index') }}" class="shrink-0 rounded-lg px-3 py-1.5 text-xs font-bold {{ request()->routeIs('sales_report.*') ? 'bg-[#0B2D6B] text-white' : 'bg-slate-100 text-slate-600' }}">Laporan Sales</a>
                <a href="{{ route('customers.index') }}" class="shrink-0 rounded-lg px-3 py-1.5 text-xs font-bold {{ request()->routeIs('customers.*') ? 'bg-[#0B2D6B] text-white' : 'bg-slate-100 text-slate-600' }}">Pelanggan</a>
                <a href="{{ route('purchase_orders.index') }}" class="shrink-0 rounded-lg px-3 py-1.5 text-xs font-bold {{ request()->routeIs('purchase_orders.*') ? 'bg-[#0B2D6B] text-white' : 'bg-slate-100 text-slate-600' }}">Suggest PO</a>
                <a href="{{ route('homepage.edit') }}" class="shrink-0 rounded-lg px-3 py-1.5 text-xs font-bold {{ request()->routeIs('homepage.*') ? 'bg-[#0B2D6B] text-white' : 'bg-slate-100 text-slate-600' }}">Beranda</a>
                <a href="{{ route('catalog_manager.index') }}" class="shrink-0 rounded-lg px-3 py-1.5 text-xs font-bold {{ request()->routeIs('catalog_manager.*') ? 'bg-[#0B2D6B] text-white' : 'bg-slate-100 text-slate-600' }}">Katalog</a>
                @if(auth()->user()?->isSuperAdmin())
                <a href="{{ route('admin_users.index') }}" class="shrink-0 rounded-lg px-3 py-1.5 text-xs font-bold {{ request()->routeIs('admin_users.*') ? 'bg-[#0B2D6B] text-white' : 'bg-slate-100 text-slate-600' }}">User Admin</a>
                @endif
                <form id="logout-form-mobile" method="POST" action="{{ route('logout') }}" class="shrink-0">
                    @csrf
                    <button type="button"
                            onclick="confirmAction({
                                title: 'Konfirmasi Keluar',
                                message: 'Apakah Anda yakin ingin keluar dari sistem operasional PT Auto Prima Sukses?',
                                confirmText: 'Ya, Keluar',
                                cancelText: 'Batal',
                                type: 'warning',
                                formId: 'logout-form-mobile'
                            })"
                            class="inline-flex items-center gap-1 rounded-lg bg-red-50 border border-red-200 px-3 py-1.5 text-xs font-bold text-[#D91B24]">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Keluar
                    </button>
                </form>
            </nav>

            {{-- Main Content --}}
            <main class="flex-1 min-w-0 p-4 sm:p-6 lg:p-8">
                @if(session('success'))
                    <div x-data="{ show: true }" x-show="show" x-transition.duration.300ms
                         class="mb-6 flex items-center justify-between gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 font-semibold text-emerald-800 shadow-sm">
                        <div class="flex items-center gap-3">
                            <svg class="h-5 w-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" @click="show = false" class="text-emerald-500 hover:text-emerald-700 p-1 rounded-lg">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                @endif
                @if($errors->any())
                    <div x-data="{ show: true }" x-show="show" x-transition.duration.300ms
                         class="mb-6 flex items-center justify-between gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 font-semibold text-red-800 shadow-sm">
                        <div class="flex items-center gap-3">
                            <svg class="h-5 w-5 text-red-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ $errors->first() }}</span>
                        </div>
                        <button type="button" @click="show = false" class="text-red-500 hover:text-red-700 p-1 rounded-lg">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    {{-- Global Confirmation Modal & Floating Toast Notification --}}
    <x-confirm-dialog />
    <x-toast-notification />

    @stack('scripts')
</body>
</html>
