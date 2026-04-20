<div class="mb-5">
    <h2 class="text-xl font-bold">Closing & Footer</h2>
    <p class="text-sm text-slate-500">Ubah penutup CTA, kontak, dan info area layanan.</p>
</div>
<div class="grid gap-6 lg:grid-cols-2">
    <div class="space-y-4 rounded-[24px] border border-slate-200 p-5">
        <div>
            <label class="mb-2 block text-sm font-semibold">Closing eyebrow</label>
            <input name="closing[eyebrow]" value="{{ old('closing.eyebrow', data_get($page, 'closing.eyebrow')) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
        </div>
        <div>
            <label class="mb-2 block text-sm font-semibold">Closing title</label>
            <textarea name="closing[title]" rows="3" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">{{ old('closing.title', data_get($page, 'closing.title')) }}</textarea>
        </div>
        <div>
            <label class="mb-2 block text-sm font-semibold">Closing lead</label>
            <textarea name="closing[lead]" rows="3" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">{{ old('closing.lead', data_get($page, 'closing.lead')) }}</textarea>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-semibold">Primary label</label>
                <input name="closing[primary_label]" value="{{ old('closing.primary_label', data_get($page, 'closing.primary_label')) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold">Primary URL</label>
                <input name="closing[primary_url]" value="{{ old('closing.primary_url', data_get($page, 'closing.primary_url')) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold">Secondary label</label>
                <input name="closing[secondary_label]" value="{{ old('closing.secondary_label', data_get($page, 'closing.secondary_label')) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold">Secondary URL</label>
                <input name="closing[secondary_url]" value="{{ old('closing.secondary_url', data_get($page, 'closing.secondary_url')) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
            </div>
        </div>
    </div>

    <div class="space-y-4 rounded-[24px] border border-slate-200 p-5">
        <h3 class="font-semibold">Footer</h3>
        <div>
            <label class="mb-2 block text-sm font-semibold">Footer brand</label>
            <input name="footer[brand]" value="{{ old('footer.brand', data_get($page, 'footer.brand')) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
        </div>
        <div>
            <label class="mb-2 block text-sm font-semibold">Footer text</label>
            <textarea name="footer[text]" rows="3" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">{{ old('footer.text', data_get($page, 'footer.text')) }}</textarea>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-semibold">Contact title</label>
                <input name="footer[contact_title]" value="{{ old('footer.contact_title', data_get($page, 'footer.contact_title')) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold">WhatsApp number</label>
                <input name="footer[whatsapp]" value="{{ old('footer.whatsapp', data_get($page, 'footer.whatsapp')) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                <p class="mt-2 text-xs text-slate-500">Nomor ini dipakai untuk tombol WhatsApp di navbar, tombol pojok kanan bawah, dan kontak footer.</p>
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold">Hours</label>
                <input name="footer[hours]" value="{{ old('footer.hours', data_get($page, 'footer.hours')) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold">Area title</label>
                <input name="footer[area_title]" value="{{ old('footer.area_title', data_get($page, 'footer.area_title')) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
            </div>
            <div class="sm:col-span-2">
                <label class="mb-2 block text-sm font-semibold">Area</label>
                <input name="footer[area]" value="{{ old('footer.area', data_get($page, 'footer.area')) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
            </div>
        </div>
    </div>
</div>
