@extends('layouts.admin')

@section('content')
<div>
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-black uppercase tracking-[0.25em] text-[#D91B24]">Mitra &amp; Pelanggan</p>
            <h1 class="mt-1 text-2xl sm:text-3xl font-black text-[#0B2D6B]">Daftar Pelanggan</h1>
            <p class="mt-1 text-sm text-slate-500">Simpan data bengkel, toko cat, dan dealer agar otomatis muncul saat membuat faktur.</p>
        </div>
        <a href="{{ route('customers.create') }}"
           class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-[#0B2D6B] px-4 py-2.5 text-sm font-black text-white shadow-sm hover:bg-[#09245a] transition">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Pelanggan
        </a>
    </div>

    <form method="GET" action="{{ route('customers.index') }}"
          class="mb-5 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:grid-cols-[1fr_180px_auto]">
        <input type="search" name="search" value="{{ $search }}"
               placeholder="Cari nama bengkel/toko, telepon, alamat, atau salesman..."
               class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-800 focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none">
        <select name="type"
                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-semibold text-slate-700 focus:border-[#0B2D6B] outline-none">
            <option value="">Semua Tipe</option>
            @foreach($types as $t)
                <option value="{{ $t }}" @selected($type === $t)>{{ $t }}</option>
            @endforeach
        </select>
        <div class="flex items-center gap-2">
            <button type="submit"
                    class="rounded-xl bg-[#D91B24] px-5 py-2.5 text-sm font-black text-white hover:bg-red-700 transition">
                Filter
            </button>
            @if($search !== '' || $type !== '')
                <a href="{{ route('customers.index') }}"
                   class="rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-bold text-slate-600 hover:bg-slate-50 transition">
                    Reset
                </a>
            @endif
        </div>
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr class="text-left text-xs font-black uppercase tracking-wide text-slate-500">
                        <th class="px-5 py-3">Nama Pelanggan</th>
                        <th class="px-5 py-3">Tipe</th>
                        <th class="px-5 py-3">Telepon / WA</th>
                        <th class="px-5 py-3">Alamat</th>
                        <th class="px-5 py-3">Sales PIC</th>
                        <th class="px-5 py-3 text-right">Order</th>
                        <th class="px-5 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($customers as $customer)
                    <tr class="text-sm text-slate-700 hover:bg-slate-50/70 transition">
                        <td class="px-5 py-4 font-black text-slate-900">{{ $customer->name }}</td>
                        <td class="px-5 py-4">
                            <span class="rounded-full border border-blue-200 bg-blue-50 px-2.5 py-1 text-xs font-bold text-[#0B2D6B]">
                                {{ $customer->type }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-slate-600">{{ $customer->phone ?: '—' }}</td>
                        <td class="px-5 py-4 text-xs text-slate-500 max-w-xs truncate">{{ $customer->address ?: '—' }}</td>
                        <td class="px-5 py-4 text-slate-600">{{ $customer->sales_person ?: '—' }}</td>
                        <td class="px-5 py-4 text-right">
                            <p class="font-bold text-slate-800 tabular-nums">{{ $customer->invoices_count }}x</p>
                            <p class="text-xs text-slate-400 tabular-nums">Rp {{ number_format($customer->invoices_sum_grand_total ?? 0, 0, ',', '.') }}</p>
                        </td>
                        <td class="px-5 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('invoices.create', ['customer_id' => $customer->id]) }}"
                                   class="rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-black text-emerald-700 hover:bg-emerald-600 hover:text-white transition">
                                    + Faktur
                                </a>
                                <a href="{{ route('customers.edit', $customer) }}"
                                   class="rounded-lg bg-[#0B2D6B]/10 px-3 py-1.5 text-xs font-black text-[#0B2D6B] hover:bg-[#0B2D6B] hover:text-white transition">
                                    Edit
                                </a>
                                <form action="{{ route('customers.destroy', $customer) }}" method="POST" id="delete-customer-{{ $customer->id }}" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="button"
                                            onclick="confirmAction({
                                                title: 'Hapus Pelanggan {{ addslashes($customer->name) }}?',
                                                message: 'Data pelanggan akan dihapus dari daftar, namun riwayat faktur lama tetap tersimpan.',
                                                confirmText: 'Ya, Hapus',
                                                cancelText: 'Batal',
                                                type: 'danger',
                                                formId: 'delete-customer-{{ $customer->id }}'
                                            })"
                                            class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-black text-[#D91B24] hover:bg-[#D91B24] hover:text-white transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-5 py-16 text-center">
                            <p class="text-slate-400 font-semibold">Belum ada pelanggan tersimpan.</p>
                            <a href="{{ route('customers.create') }}" class="mt-3 inline-block text-sm font-black text-[#0B2D6B] hover:underline">+ Tambah Pelanggan Pertama</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($customers->hasPages())
        <div class="border-t border-slate-100 bg-slate-50/70 px-5 py-4">
            {{ $customers->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
