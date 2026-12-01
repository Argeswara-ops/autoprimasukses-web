<x-guest-layout>
    <div class="rounded-2xl border border-slate-200 bg-white p-7 shadow-sm sm:p-8">
        {{-- Brand Header --}}
        <div class="flex items-center gap-3 border-b border-slate-100 pb-5">
            <img src="{{ asset('images/logo-aps.jpeg') }}" alt="PT Auto Prima Sukses"
                 class="h-12 w-12 rounded-lg border border-slate-200 bg-white object-contain p-1">
            <div>
                <h1 class="text-lg font-extrabold text-[#0B2D6B] leading-tight">Masuk Admin</h1>
                <p class="text-xs text-slate-500">PT Auto Prima Sukses</p>
            </div>
        </div>

        {{-- Status / Error --}}
        <x-auth-session-status class="mt-4" :status="session('status')" />

        @if(session('error'))
        <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs font-semibold text-[#D91B24]">
            {{ session('error') }}
        </div>
        @endif

        {{-- Login Form --}}
        <form method="POST" action="{{ route('login') }}" autocomplete="off" class="mt-5 space-y-4" x-data="{ showPassword: false }">
            @csrf

            <div>
                <label for="email" class="block text-xs font-bold text-slate-700">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="off"
                       class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 outline-none focus:border-[#0B2D6B] focus:ring-2 focus:ring-blue-100">
                <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs" />
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-slate-700">Kata Sandi</label>
                <div class="relative mt-1.5">
                    <input id="password" :type="showPassword ? 'text' : 'password'" type="password" name="password" required autocomplete="new-password"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 pr-11 text-sm text-slate-800 outline-none focus:border-[#0B2D6B] focus:ring-2 focus:ring-blue-100">
                    <button type="button" @click="showPassword = !showPassword"
                            :class="showPassword ? 'bg-red-50 text-[#D91B24] hover:bg-red-100' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 hover:text-[#0B2D6B]'"
                            class="absolute right-1.5 top-1/2 -translate-y-1/2 flex h-8 w-8 items-center justify-center rounded-lg transition"
                            aria-label="Tampilkan atau sembunyikan kata sandi"
                            title="Tampilkan / Sembunyikan Kata Sandi">
                        <svg x-show="!showPassword" class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                        <svg x-show="showPassword" x-cloak class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                        </svg>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs" />
            </div>

            <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember"
                       class="h-4 w-4 rounded border-slate-300 text-[#0B2D6B] focus:ring-[#0B2D6B]">
                <span class="text-xs text-slate-600">Ingat sesi saya</span>
            </label>

            <button type="submit"
                    class="w-full rounded-xl bg-[#0B2D6B] px-4 py-2.5 text-sm font-bold text-white hover:bg-[#09245a] transition">
                Masuk
            </button>
        </form>

        {{-- Google OAuth --}}
        <div class="mt-4">
            <a href="{{ route('auth.google') }}"
               class="flex w-full items-center justify-center gap-2.5 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                <svg class="h-4 w-4" viewBox="0 0 24 24">
                    <path fill="#EA4335" d="M12 10.2v3.9h5.5c-.2 1.3-1.5 3.8-5.5 3.8-3.3 0-6-2.7-6-6s2.7-6 6-6c1.9 0 3.1.8 3.9 1.5l2.6-2.5C16.9 3.4 14.7 2.5 12 2.5 6.8 2.5 2.5 6.8 2.5 12s4.3 9.5 9.5 9.5c5.5 0 9.1-3.8 9.1-9.2 0-.6-.1-1.1-.2-1.6H12z"/>
                </svg>
                <span>Masuk dengan Google</span>
            </a>
        </div>

        {{-- Footer --}}
        <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4 text-xs">
            <a href="{{ route('register') }}" class="font-bold text-[#0B2D6B] hover:underline">Daftar Akun</a>
            <a href="{{ route('home') }}" class="text-slate-500 hover:text-slate-800">← Kembali ke Web</a>
        </div>
    </div>
</x-guest-layout>
