<div class="mb-5">
    <h2 class="text-xl font-bold">Process</h2>
    <p class="text-sm text-slate-500">Isi penjelasan kenapa dipilih dan alur kerja singkat.</p>
</div>
<div class="grid gap-6 lg:grid-cols-2">
    <div class="space-y-4 rounded-[24px] border border-slate-200 p-5">
        <h3 class="font-semibold">Process section</h3>
        <div>
            <label class="mb-2 block text-sm font-semibold">Eyebrow</label>
            <input name="process[eyebrow]" value="{{ old('process.eyebrow', data_get($page, 'process.eyebrow')) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
        </div>
        <div>
            <label class="mb-2 block text-sm font-semibold">Title</label>
            <input name="process[title]" value="{{ old('process.title', data_get($page, 'process.title')) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
        </div>
        <div>
            <label class="mb-2 block text-sm font-semibold">Lead</label>
            <textarea name="process[lead]" rows="3" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">{{ old('process.lead', data_get($page, 'process.lead')) }}</textarea>
        </div>
        @foreach (data_get($page, 'process.points') as $index => $point)
            <div>
                <label class="mb-2 block text-sm font-semibold">Point {{ $index + 1 }}</label>
                <input name="process[points][{{ $index }}]" value="{{ old('process.points.'.$index, $point) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
            </div>
        @endforeach
    </div>

    <div class="space-y-4 rounded-[24px] border border-slate-200 p-5">
        <h3 class="font-semibold">Steps</h3>
        <div class="space-y-4">
            @foreach (data_get($page, 'steps') as $index => $step)
                <div class="grid gap-3 sm:grid-cols-3">
                    <div>
                        <label class="mb-2 block text-sm font-semibold">Number</label>
                        <input name="steps[{{ $index }}][number]" value="{{ old('steps.'.$index.'.number', $step['number']) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-semibold">Title</label>
                        <input name="steps[{{ $index }}][title]" value="{{ old('steps.'.$index.'.title', $step['title']) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                    </div>
                    <div class="sm:col-span-3">
                        <label class="mb-2 block text-sm font-semibold">Description</label>
                        <textarea name="steps[{{ $index }}][description]" rows="2" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">{{ old('steps.'.$index.'.description', $step['description']) }}</textarea>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
