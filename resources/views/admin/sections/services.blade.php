<div class="mb-5">
    <h2 class="text-xl font-bold">Layanan</h2>
    <p class="text-sm text-slate-500">Atur empat kartu layanan yang tampil di landing page.</p>
</div>
<div class="space-y-6">
    @foreach (data_get($page, 'services') as $index => $service)
        <div class="rounded-[24px] border border-slate-200 p-5">
            <div class="mb-4 flex items-center justify-between gap-4">
                <h3 class="font-semibold">Service {{ $index + 1 }}</h3>
                <input type="hidden" name="services[{{ $index }}][theme]" value="{{ $service['theme'] }}">
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">{{ $service['theme'] }}</span>
            </div>
            <div class="grid gap-4 lg:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-semibold">Index</label>
                    <input name="services[{{ $index }}][index]" value="{{ old('services.'.$index.'.index', $service['index']) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold">Tag</label>
                    <input name="services[{{ $index }}][tag]" value="{{ old('services.'.$index.'.tag', $service['tag']) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                </div>
                <div class="lg:col-span-2">
                    <label class="mb-2 block text-sm font-semibold">Title</label>
                    <input name="services[{{ $index }}][title]" value="{{ old('services.'.$index.'.title', $service['title']) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                </div>
                <div class="lg:col-span-2">
                    <label class="mb-2 block text-sm font-semibold">Copy</label>
                    <textarea name="services[{{ $index }}][copy]" rows="2" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">{{ old('services.'.$index.'.copy', $service['copy']) }}</textarea>
                </div>
                @foreach ($service['bullets'] as $bulletIndex => $bullet)
                    <div>
                        <label class="mb-2 block text-sm font-semibold">Bullet {{ $bulletIndex + 1 }}</label>
                        <input name="services[{{ $index }}][bullets][{{ $bulletIndex }}]" value="{{ old('services.'.$index.'.bullets.'.$bulletIndex, $bullet) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                    </div>
                @endforeach
                <div>
                    <label class="mb-2 block text-sm font-semibold">CTA label</label>
                    <input name="services[{{ $index }}][cta_label]" value="{{ old('services.'.$index.'.cta_label', $service['cta_label']) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold">CTA URL</label>
                    <input name="services[{{ $index }}][cta_url]" value="{{ old('services.'.$index.'.cta_url', $service['cta_url']) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                </div>
            </div>
        </div>
    @endforeach
</div>
