<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label class="text-sm font-black text-slate-700">Nama Bengkel / Toko / Dealer <span class="text-[#D91B24]">*</span></label>
        <input type="text" name="name" value="{{ old('name', $customer->name ?? '') }}" required
               autocomplete="nope" data-lpignore="true"
               placeholder="Contoh: Bengkel Cat Maju Jaya"
               class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B2D6B] focus:ring-4 focus:ring-blue-100 outline-none">
    </div>
    <div>
        <label class="text-sm font-black text-slate-700">Tipe Mitra <span class="text-[#D91B24]">*</span></label>
        <select name="type" required
                class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 focus:border-[#0B2D6B] outline-none">
            @foreach($types as $t)
                <option value="{{ $t }}" @selected(old('type', $customer->type ?? 'Bengkel') === $t)>{{ $t }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="text-sm font-black text-slate-700">Telepon / WhatsApp</label>
        <input type="text" name="phone" value="{{ old('phone', $customer->phone ?? '') }}"
               autocomplete="nope" data-lpignore="true"
               placeholder="08123456789"
               class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B2D6B] outline-none">
    </div>
    <div>
        <label class="text-sm font-black text-slate-700">Salesman / PIC</label>
        <input type="text" name="sales_person" value="{{ old('sales_person', $customer->sales_person ?? '') }}"
               autocomplete="nope" data-lpignore="true"
               placeholder="Nama sales penanggung jawab"
               class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B2D6B] outline-none">
    </div>
    <div class="sm:col-span-2">
        <label class="text-sm font-black text-slate-700">Alamat Lengkap</label>
        <input type="text" name="address" value="{{ old('address', $customer->address ?? '') }}"
               autocomplete="nope" data-lpignore="true"
               placeholder="Jalan, Kecamatan, Kota/Kabupaten"
               class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B2D6B] outline-none">
    </div>
    <div class="sm:col-span-2">
        <label class="text-sm font-black text-slate-700">Catatan</label>
        <textarea name="notes" rows="2" placeholder="Catatan tambahan (opsional)"
                  class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B2D6B] outline-none">{{ old('notes', $customer->notes ?? '') }}</textarea>
    </div>
</div>
