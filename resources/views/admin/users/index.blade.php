@extends('layouts.admin')

@section('content')
<div>
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-black uppercase tracking-[0.25em] text-[#D91B24]">Khusus Admin Utama</p>
            <h1 class="mt-1 text-3xl font-black text-[#0B2D6B]">Kelola User Admin</h1>
            <p class="mt-1 text-sm text-slate-500">Atur akun Admin Utama dan Admin Biasa yang memiliki akses ke panel operasional.</p>
        </div>
        <a href="{{ route('admin_users.create') }}"
           class="inline-flex shrink-0 items-center gap-2 rounded-xl bg-[#0B2D6B] px-4 py-2.5 text-sm font-black text-white shadow-sm hover:bg-[#09245a] transition">
            + Tambah Admin
        </a>
    </div>

    @if($pendingCount > 0)
    <div class="mb-5 flex items-center justify-between rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-amber-900">
        <div>
            <p class="text-sm font-black">{{ $pendingCount }} akun baru menunggu persetujuan Anda</p>
            <p class="text-xs text-amber-700">Klik tombol <strong>Setujui</strong> pada baris di bawah untuk mengizinkan masuk sebagai Admin Biasa.</p>
        </div>
    </div>
    @endif

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr class="text-left text-xs font-black uppercase tracking-wide text-slate-500 whitespace-nowrap">
                        <th class="px-5 py-3">Nama</th>
                        <th class="px-5 py-3">Email</th>
                        <th class="px-5 py-3">Role / Hak Akses</th>
                        <th class="px-5 py-3">Status Persetujuan</th>
                        <th class="px-5 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($users as $user)
                    <tr class="text-sm text-slate-700 hover:bg-slate-50/70 transition">
                        <td class="px-5 py-4 font-bold text-slate-900">
                            <div class="flex items-center gap-2.5">
                                @if($user->avatar)
                                    <img src="{{ $user->avatar }}" alt="{{ $user->name }}" class="h-8 w-8 rounded-full border border-slate-200 object-cover">
                                @endif
                                <div>
                                    <span>{{ $user->name }}</span>
                                    @if($user->id === auth()->id())
                                        <span class="ml-1.5 rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-bold text-emerald-700">Anda</span>
                                    @endif
                                    @if($user->google_id)
                                        <span class="ml-1.5 rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-500">Google</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4 text-slate-600">{{ $user->email }}</td>
                        <td class="px-5 py-4 whitespace-nowrap">
                            @if($user->isSuperAdmin())
                                <span class="rounded-full border border-red-200 bg-red-50 px-3 py-1 text-xs font-bold text-[#D91B24]">
                                    Admin Utama (Full + Kelola User)
                                </span>
                            @else
                                <span class="rounded-full border border-blue-200 bg-blue-50 px-3 py-1 text-xs font-bold text-[#0B2D6B]">
                                    Admin Biasa (Operasional)
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap">
                            @if($user->isApproved())
                                <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-bold text-emerald-700">Disetujui</span>
                            @elseif($user->approval_status === 'pending')
                                <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-bold text-amber-800">Menunggu Persetujuan</span>
                            @else
                                <span class="rounded-full bg-red-100 px-2.5 py-1 text-xs font-bold text-[#D91B24]">Ditolak</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-2">
                                @if(! $user->isApproved())
                                <form action="{{ route('admin_users.approve', $user) }}" method="POST" class="inline">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                            class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-emerald-700 transition">
                                        Setujui
                                    </button>
                                </form>
                                @endif
                                @if($user->approval_status === 'pending')
                                <form action="{{ route('admin_users.reject', $user) }}" method="POST" class="inline">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                            class="rounded-lg bg-amber-100 px-3 py-1.5 text-xs font-bold text-amber-800 hover:bg-amber-200 transition">
                                        Tolak
                                    </button>
                                </form>
                                @endif
                                <a href="{{ route('admin_users.edit', $user) }}"
                                   class="rounded-lg bg-[#0B2D6B]/10 px-3 py-1.5 text-xs font-bold text-[#0B2D6B] hover:bg-[#0B2D6B] hover:text-white transition">
                                    Edit
                                </a>
                                @if($user->id !== auth()->id())
                                <form action="{{ route('admin_users.destroy', $user) }}" method="POST" id="delete-admin-{{ $user->id }}" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="button"
                                            onclick="confirmAction({
                                                title: 'Hapus Akun {{ addslashes($user->name) }}?',
                                                message: 'Akun admin ini tidak akan bisa login lagi ke sistem.',
                                                confirmText: 'Ya, Hapus',
                                                cancelText: 'Batal',
                                                type: 'danger',
                                                formId: 'delete-admin-{{ $user->id }}'
                                            })"
                                            class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-bold text-[#D91B24] hover:bg-[#D91B24] hover:text-white transition">
                                        Hapus
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
