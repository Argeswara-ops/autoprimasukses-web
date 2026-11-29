@extends('layouts.admin')

@section('content')
<div class="mx-auto max-w-3xl">
    <div class="mb-6">
        <p class="text-xs font-black uppercase tracking-[0.25em] text-[#D91B24]">Inventaris</p>
        <h1 class="mt-1 text-3xl font-black text-[#0B2D6B]">Tambah Produk</h1>
    </div>

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data"
          class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        @csrf
        @include('products._form')
        <div class="mt-6 flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">
            <a href="{{ route('products.index') }}"
               class="inline-flex items-center justify-center rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50 transition">Batal</a>
            <button type="submit"
                    class="inline-flex items-center justify-center rounded-xl bg-[#0B2D6B] px-5 py-2.5 text-sm font-black text-white hover:bg-[#09245a] transition shadow-sm">
                Simpan Produk
            </button>
        </div>
    </form>
</div>
@endsection
