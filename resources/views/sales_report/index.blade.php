@extends('layouts.admin')

@section('content')
<div>
    {{-- Header --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-black uppercase tracking-[0.25em] text-[#D91B24]">Analitik &amp; Performa Tim</p>
            <h1 class="mt-1 text-2xl sm:text-3xl font-black text-[#0B2D6B]">Laporan Penjualan Sales</h1>
            <p class="mt-1 text-sm text-slate-500 font-medium">Pantau omzet, piutang, estimasi laba, dan rincian transaksi per salesman serta ekspor ke Excel.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @php
                $activeSalesLabel = match ($filters['sales_person']) {
                    '' => 'Semua Sales',
                    '__none__' => 'Direct / Tanpa Sales',
                    default => $filters['sales_person'],
                };
            @endphp
            <a href="{{ route('sales_report.export_excel', request()->query()) }}"
               class="inline-flex shrink-0 items-center gap-2 rounded-xl border border-emerald-600 bg-emerald-600 px-4 py-2.5 text-sm font-black text-white shadow-sm hover:bg-emerald-700 transition">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Export Excel ({{ $activeSalesLabel }})
            </a>
            <a href="{{ route('invoices.create') }}"
               class="inline-flex shrink-0 items-center gap-2 rounded-xl bg-[#0B2D6B] px-4 py-2.5 text-sm font-black text-white shadow-sm hover:bg-[#09245a] transition">
                + Buat Faktur
            </a>
        </div>
    </div>

    {{-- Summary KPI Cards --}}
    <div class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Omzet Penjualan</p>
            <p class="mt-2 text-2xl font-black text-[#0B2D6B] tabular-nums">Rp {{ number_format($summary['total_omzet'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs font-semibold text-slate-500">{{ $summary['invoice_count'] }} faktur tercatat</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-emerald-600">Terbayar (Lunas)</p>
            <p class="mt-2 text-2xl font-black text-emerald-700 tabular-nums">Rp {{ number_format($summary['paid_total'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs font-semibold text-slate-500">{{ $summary['paid_count'] }} faktur lunas</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-[#D91B24]">Piutang (Belum Lunas)</p>
            <p class="mt-2 text-2xl font-black text-[#D91B24] tabular-nums">Rp {{ number_format($summary['unpaid_total'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs font-semibold text-slate-500">{{ $summary['unpaid_count'] }} faktur belum lunas</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Estimasi Laba Kotor</p>
            <p class="mt-2 text-2xl font-black text-slate-900 tabular-nums">Rp {{ number_format($summary['total_profit'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs font-semibold text-slate-500">Berdasarkan harga beli Suggest PO</p>
        </div>
    </div>

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('sales_report.index') }}"
          class="mb-6 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:grid-cols-2 lg:grid-cols-[1.2fr_1fr_1fr_1fr_auto]">
        <div>
            <label class="block text-[11px] font-black uppercase tracking-wider text-slate-400 mb-1">Salesman</label>
            <select name="sales_person" onchange="this.form.submit()"
                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-semibold text-slate-700 focus:border-[#0B2D6B] outline-none cursor-pointer">
                <option value="">Semua Salesman</option>
                @foreach($salesmenOptions as $salesName)
                    <option value="{{ $salesName }}" @selected(mb_strtolower($filters['sales_person']) === mb_strtolower($salesName))>{{ $salesName }}</option>
                @endforeach
                <option value="__none__" @selected($filters['sales_person'] === '__none__')>Direct / Tanpa Sales</option>
            </select>
        </div>
        <div>
            <label class="block text-[11px] font-black uppercase tracking-wider text-slate-400 mb-1">Dari Tanggal</label>
            <input type="date" name="date_from" value="{{ $filters['date_from'] }}"
                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-700 focus:border-[#0B2D6B] outline-none">
        </div>
        <div>
            <label class="block text-[11px] font-black uppercase tracking-wider text-slate-400 mb-1">Sampai Tanggal</label>
            <input type="date" name="date_to" value="{{ $filters['date_to'] }}"
                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-700 focus:border-[#0B2D6B] outline-none">
        </div>
        <div>
            <label class="block text-[11px] font-black uppercase tracking-wider text-slate-400 mb-1">Status</label>
            <select name="status" onchange="this.form.submit()"
                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-semibold text-slate-700 focus:border-[#0B2D6B] outline-none cursor-pointer">
                <option value="">Semua Status</option>
                <option value="Lunas" @selected($filters['status'] === 'Lunas')>Lunas</option>
                <option value="Belum Lunas" @selected($filters['status'] === 'Belum Lunas')>Belum Lunas</option>
                <option value="Overdue" @selected($filters['status'] === 'Overdue')>Overdue</option>
            </select>
        </div>
        <div class="flex items-end gap-2">
            <button type="submit"
                    class="rounded-xl bg-[#0B2D6B] px-5 py-2.5 text-sm font-black text-white hover:bg-[#09245a] transition">
                Filter
            </button>
            @if(array_filter($filters))
                <a href="{{ route('sales_report.index') }}"
                   class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-bold text-slate-600 hover:bg-slate-50 transition">
                    Reset
                </a>
            @endif
        </div>
    </form>

    {{-- Rekap Per Salesman --}}
    <div class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 bg-slate-50 px-5 py-3.5 flex items-center justify-between gap-2">
            <div>
                <h2 class="text-sm font-black uppercase tracking-wider text-[#0B2D6B]">Rekapitulasi Per Salesman</h2>
                <p class="text-xs text-slate-500">Klik nama salesman untuk memfilter daftar faktur di bawah.</p>
            </div>
            <span class="rounded-full bg-blue-100 px-2.5 py-1 text-xs font-black text-[#0B2D6B]">{{ $salesmanRecap->count() }} Sales</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr class="text-left text-xs font-black uppercase tracking-wide text-slate-500 whitespace-nowrap">
                        <th class="px-5 py-3">Salesman</th>
                        <th class="px-5 py-3 text-center">Faktur</th>
                        <th class="px-5 py-3 text-center">Total Qty</th>
                        <th class="px-5 py-3 text-right">Omzet (Rp)</th>
                        <th class="px-5 py-3 text-right">Lunas (Rp)</th>
                        <th class="px-5 py-3 text-right">Piutang (Rp)</th>
                        <th class="px-5 py-3 text-right">Est. Laba (Rp)</th>
                        <th class="px-5 py-3 text-right">Kontribusi</th>
                        <th class="px-5 py-3 text-center">Ekspor</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($salesmanRecap as $recap)
                    <tr class="text-sm text-slate-700 hover:bg-blue-50/40 transition">
                        <td class="px-5 py-3.5 font-black">
                            <a href="{{ route('sales_report.index', array_merge(request()->except('page'), ['sales_person' => $recap['filter_value']])) }}"
                               class="text-[#0B2D6B] hover:text-[#D91B24] hover:underline">
                                {{ $recap['sales_person'] }}
                            </a>
                        </td>
                        <td class="px-5 py-3.5 text-center font-bold tabular-nums">{{ $recap['invoice_count'] }}</td>
                        <td class="px-5 py-3.5 text-center tabular-nums">{{ number_format($recap['total_qty']) }} pcs</td>
                        <td class="px-5 py-3.5 text-right font-black text-slate-900 tabular-nums whitespace-nowrap">Rp {{ number_format($recap['total_omzet'], 0, ',', '.') }}</td>
                        <td class="px-5 py-3.5 text-right font-bold text-emerald-700 tabular-nums whitespace-nowrap">Rp {{ number_format($recap['paid_total'], 0, ',', '.') }}</td>
                        <td class="px-5 py-3.5 text-right font-bold text-[#D91B24] tabular-nums whitespace-nowrap">Rp {{ number_format($recap['unpaid_total'], 0, ',', '.') }}</td>
                        <td class="px-5 py-3.5 text-right font-bold text-emerald-700 tabular-nums whitespace-nowrap">Rp {{ number_format($recap['estimated_profit'], 0, ',', '.') }}</td>
                        <td class="px-5 py-3.5 text-right font-black text-[#0B2D6B] tabular-nums">{{ number_format($recap['share_pct'], 1) }}%</td>
                        <td class="px-5 py-3.5 text-center whitespace-nowrap">
                            <a href="{{ route('sales_report.export_excel', array_merge(request()->except('page'), ['sales_person' => $recap['filter_value']])) }}"
                               class="inline-flex items-center gap-1 rounded-lg bg-emerald-50 border border-emerald-200 px-2.5 py-1 text-xs font-black text-emerald-700 hover:bg-emerald-600 hover:text-white transition">
                                Excel
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-5 py-8 text-center text-sm text-slate-400">Belum ada data penjualan pada filter ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Detail Faktur Penjualan --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 bg-slate-50 px-5 py-3.5">
            <h2 class="text-sm font-black uppercase tracking-wider text-[#0B2D6B]">Daftar Transaksi Faktur</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr class="text-left text-xs font-black uppercase tracking-wide text-slate-500 whitespace-nowrap">
                        <th class="px-5 py-3">No. Faktur &amp; Tanggal</th>
                        <th class="px-5 py-3">Pelanggan</th>
                        <th class="px-5 py-3">Salesman</th>
                        <th class="px-5 py-3 text-center">Qty</th>
                        <th class="px-5 py-3 text-right">Total (Rp)</th>
                        <th class="px-5 py-3 text-center">Status</th>
                        <th class="px-5 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($invoices as $inv)
                    <tr class="text-sm text-slate-700 hover:bg-slate-50/70 transition">
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            <p class="font-black text-slate-900">{{ $inv->invoice_number }}</p>
                            <p class="text-xs text-slate-500">{{ optional($inv->transaction_date ?? $inv->invoice_date)->format('d M Y') }}</p>
                        </td>
                        <td class="px-5 py-3.5 font-bold text-slate-800">{{ $inv->customer_name }}</td>
                        <td class="px-5 py-3.5">
                            <span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-bold text-[#0B2D6B]">
                                {{ trim((string) $inv->sales_person) !== '' ? $inv->sales_person : 'Direct / Kantor' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-center tabular-nums">{{ $inv->items->sum('quantity') }} pcs</td>
                        <td class="px-5 py-3.5 text-right font-black text-slate-900 tabular-nums whitespace-nowrap">
                            Rp {{ number_format($inv->grand_total ?: $inv->total, 0, ',', '.') }}
                        </td>
                        <td class="px-5 py-3.5 text-center whitespace-nowrap">
                            @if(strcasecmp((string) $inv->status, 'Lunas') === 0)
                                <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-black text-emerald-800">Lunas</span>
                            @elseif($inv->is_overdue)
                                <span class="rounded-full bg-red-100 px-2.5 py-1 text-xs font-black text-[#D91B24]">Overdue</span>
                            @else
                                <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-black text-amber-800">Belum Lunas</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-center whitespace-nowrap">
                            <a href="{{ route('invoices.show', $inv) }}"
                               class="rounded-lg bg-[#0B2D6B]/10 px-3 py-1.5 text-xs font-black text-[#0B2D6B] hover:bg-[#0B2D6B] hover:text-white transition">
                                Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-sm text-slate-400">Tidak ada transaksi ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($invoices->hasPages())
            <div class="border-t border-slate-100 px-5 py-3">
                {{ $invoices->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
