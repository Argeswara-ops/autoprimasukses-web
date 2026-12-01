@extends('layouts.admin')

@section('content')
<div class="mx-auto max-w-3xl">
    <div class="mb-6">
        <p class="text-xs font-black uppercase tracking-[0.25em] text-[#D91B24]">Mitra &amp; Pelanggan</p>
        <h1 class="mt-1 text-3xl font-black text-[#0B2D6B]">Edit Pelanggan</h1>
        <p class="mt-1 text-sm text-slate-500">{{ $customer->name }}</p>
    </div>

    <form action="{{ route('customers.update', $customer) }}" method="POST" autocomplete="off"
          class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        @csrf @method('PUT')
        @include('customers._form')
        <div class="mt-6 flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">
            <a href="{{ route('customers.index') }}"
               class="inline-flex items-center justify-center rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50 transition">Batal</a>
            <button type="submit"
                    class="inline-flex items-center justify-center rounded-xl bg-[#0B2D6B] px-5 py-2.5 text-sm font-black text-white hover:bg-[#09245a] transition shadow-sm">
                Update Pelanggan
            </button>
        </div>
    </form>
</div>
@endsection
