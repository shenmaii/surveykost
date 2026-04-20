<div class="mb-5">
    <h2 class="text-xl font-bold">Brand & Hero</h2>
    <p class="text-sm text-slate-500">Edit identitas brand, hero utama, statistik, dan panel ringkasan.</p>
</div>
<div class="grid gap-4 lg:grid-cols-2">
    <div>
        <label class="mb-2 block text-sm font-semibold">Brand title</label>
        <input name="brand[title]" value="{{ old('brand.title', data_get($page, 'brand.title')) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
    </div>
    <div>
        <label class="mb-2 block text-sm font-semibold">Brand subtitle</label>
        <input name="brand[subtitle]" value="{{ old('brand.subtitle', data_get($page, 'brand.subtitle')) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
    </div>
    <div>
        <label class="mb-2 block text-sm font-semibold">Hero eyebrow</label>
        <input name="hero[eyebrow]" value="{{ old('hero.eyebrow', data_get($page, 'hero.eyebrow')) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
    </div>
    <div>
        <label class="mb-2 block text-sm font-semibold">Primary CTA label</label>
        <input name="hero[primary_cta_label]" value="{{ old('hero.primary_cta_label', data_get($page, 'hero.primary_cta_label')) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
    </div>
    <div>
        <label class="mb-2 block text-sm font-semibold">Primary CTA URL</label>
        <input name="hero[primary_cta_url]" value="{{ old('hero.primary_cta_url', data_get($page, 'hero.primary_cta_url')) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
    </div>
    <div>
        <label class="mb-2 block text-sm font-semibold">Secondary CTA label</label>
        <input name="hero[secondary_cta_label]" value="{{ old('hero.secondary_cta_label', data_get($page, 'hero.secondary_cta_label')) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
    </div>
    <div>
        <label class="mb-2 block text-sm font-semibold">Secondary CTA URL</label>
        <input name="hero[secondary_cta_url]" value="{{ old('hero.secondary_cta_url', data_get($page, 'hero.secondary_cta_url')) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
    </div>
    <div class="lg:col-span-2">
        <label class="mb-2 block text-sm font-semibold">Hero title</label>
        <textarea name="hero[title]" rows="3" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">{{ old('hero.title', data_get($page, 'hero.title')) }}</textarea>
    </div>
    <div class="lg:col-span-2">
        <label class="mb-2 block text-sm font-semibold">Hero lead</label>
        <textarea name="hero[lead]" rows="3" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">{{ old('hero.lead', data_get($page, 'hero.lead')) }}</textarea>
    </div>
</div>
<div class="mt-6 grid gap-6 lg:grid-cols-2">
    <div>
        <h3 class="mb-4 font-semibold">Stats</h3>
        <div class="space-y-4">
            @foreach (data_get($page, 'stats') as $index => $stat)
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold">Value {{ $index + 1 }}</label>
                        <input name="stats[{{ $index }}][value]" value="{{ old('stats.'.$index.'.value', $stat['value']) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold">Label {{ $index + 1 }}</label>
                        <input name="stats[{{ $index }}][label]" value="{{ old('stats.'.$index.'.label', $stat['label']) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <div>
        <h3 class="mb-4 font-semibold">Hero panel</h3>
        <div class="space-y-4">
            <div>
                <label class="mb-2 block text-sm font-semibold">Panel tag</label>
                <input name="panel[tag]" value="{{ old('panel.tag', data_get($page, 'panel.tag')) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold">Live label</label>
                <input name="panel[live_label]" value="{{ old('panel.live_label', data_get($page, 'panel.live_label')) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
            </div>
            @foreach (data_get($page, 'panel.items') as $index => $item)
                <div class="rounded-2xl border border-slate-200 p-4">
                    <p class="mb-3 text-sm font-semibold text-slate-500">Item {{ $index + 1 }}</p>
                    <div class="space-y-3">
                        <div>
                            <label class="mb-2 block text-sm font-semibold">Title</label>
                            <input name="panel[items][{{ $index }}][title]" value="{{ old('panel.items.'.$index.'.title', $item['title']) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-semibold">Description</label>
                            <input name="panel[items][{{ $index }}][description]" value="{{ old('panel.items.'.$index.'.description', $item['description']) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                        </div>
                    </div>
                </div>
            @endforeach
            @foreach (data_get($page, 'panel.footer') as $index => $item)
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold">Footer label {{ $index + 1 }}</label>
                        <input name="panel[footer][{{ $index }}][label]" value="{{ old('panel.footer.'.$index.'.label', $item['label']) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold">Footer value {{ $index + 1 }}</label>
                        <input name="panel[footer][{{ $index }}][value]" value="{{ old('panel.footer.'.$index.'.value', $item['value']) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
