<div class="mb-5">
    <h2 class="text-xl font-bold">Bukti & FAQ</h2>
    <p class="text-sm text-slate-500">Testimoni, keunggulan, dan pertanyaan yang sering muncul.</p>
</div>
<div class="grid gap-6 lg:grid-cols-2">
    <div class="space-y-4 rounded-[24px] border border-slate-200 p-5">
        <h3 class="font-semibold">Testimoni</h3>
        @foreach (data_get($page, 'testimonials') as $index => $testimonial)
            <div class="space-y-3 rounded-2xl border border-slate-200 p-4">
                <div>
                    <label class="mb-2 block text-sm font-semibold">Text</label>
                    <textarea name="testimonials[{{ $index }}][text]" rows="3" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">{{ old('testimonials.'.$index.'.text', $testimonial['text']) }}</textarea>
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold">Name</label>
                        <input name="testimonials[{{ $index }}][name]" value="{{ old('testimonials.'.$index.'.name', $testimonial['name']) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold">Role</label>
                        <input name="testimonials[{{ $index }}][role]" value="{{ old('testimonials.'.$index.'.role', $testimonial['role']) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="space-y-4">
        <div class="rounded-[24px] border border-slate-200 p-5">
            <h3 class="font-semibold">Facts</h3>
            <div class="mt-4 space-y-4">
                @foreach (data_get($page, 'facts') as $index => $fact)
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-semibold">Title</label>
                            <input name="facts[{{ $index }}][title]" value="{{ old('facts.'.$index.'.title', $fact['title']) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-semibold">Description</label>
                            <input name="facts[{{ $index }}][description]" value="{{ old('facts.'.$index.'.description', $fact['description']) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-[24px] border border-slate-200 p-5">
            <h3 class="font-semibold">FAQ</h3>
            <div class="mt-4 space-y-4">
                @foreach (data_get($page, 'faq') as $index => $faq)
                    <div class="space-y-3 rounded-2xl border border-slate-200 p-4">
                        <div>
                            <label class="mb-2 block text-sm font-semibold">Question</label>
                            <input name="faq[{{ $index }}][question]" value="{{ old('faq.'.$index.'.question', $faq['question']) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-semibold">Answer</label>
                            <textarea name="faq[{{ $index }}][answer]" rows="2" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">{{ old('faq.'.$index.'.answer', $faq['answer']) }}</textarea>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
