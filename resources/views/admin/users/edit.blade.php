@extends('layouts.admin')

@section('content')
<div class="mx-auto max-w-2xl">
    <div class="mb-6">
        <p class="text-xs font-black uppercase tracking-[0.25em] text-[#D91B24]">Khusus Admin Utama</p>
        <h1 class="mt-1 text-3xl font-black text-[#0B2D6B]">Edit User Admin</h1>
        <p class="mt-1 text-sm text-slate-500">{{ $user->email }}</p>
    </div>

    <form action="{{ route('admin_users.update', $user) }}" method="POST"
          class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        @csrf @method('PUT')
        <div>
            <label class="text-sm font-black text-slate-700">Nama Lengkap <span class="text-[#D91B24]">*</span></label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                   class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm outline-none focus:border-[#0B2D6B]">
        </div>
        <div>
            <label class="text-sm font-black text-slate-700">Email Login <span class="text-[#D91B24]">*</span></label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                   class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm outline-none focus:border-[#0B2D6B]">
        </div>
        <div>
            <label class="text-sm font-black text-slate-700">Role / Hak Akses <span class="text-[#D91B24]">*</span></label>
            <select name="role" required
                    class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 outline-none focus:border-[#0B2D6B]">
                <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin Biasa (Bisa atur semua operasional, kecuali kelola user admin)</option>
                <option value="super_admin" @selected(old('role', $user->role) === 'super_admin')>Admin Utama (Akses penuh termasuk kelola user admin)</option>
            </select>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="text-sm font-black text-slate-700">Password Baru (Opsional)</label>
                <div class="relative mt-2">
                    <input type="password" id="edit-password" name="password" placeholder="Kosongkan jika tidak diubah"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 pr-11 text-sm outline-none focus:border-[#0B2D6B]">
                    <button type="button" onclick="togglePw('edit-password', this)" aria-label="Lihat Password"
                            class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-[#0B2D6B]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
            </div>
            <div>
                <label class="text-sm font-black text-slate-700">Konfirmasi Password Baru</label>
                <div class="relative mt-2">
                    <input type="password" id="edit-password-confirm" name="password_confirmation" placeholder="Ulangi password baru"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 pr-11 text-sm outline-none focus:border-[#0B2D6B]">
                    <button type="button" onclick="togglePw('edit-password-confirm', this)" aria-label="Lihat Konfirmasi Password"
                            class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-[#0B2D6B]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">
            <a href="{{ route('admin_users.index') }}"
               class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50 transition">Batal</a>
            <button type="submit"
                    class="rounded-xl bg-[#0B2D6B] px-5 py-2.5 text-sm font-black text-white hover:bg-[#09245a] transition">
                Update Admin
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function togglePw(id, btn) {
        const input = document.getElementById(id);
        if (!input) return;
        const isPw = input.type === 'password';
        input.type = isPw ? 'text' : 'password';
        btn.classList.toggle('text-[#D91B24]', isPw);
        btn.classList.toggle('text-slate-400', !isPw);
    }
</script>
@endpush
