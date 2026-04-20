<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Admin Editor - CekKos</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=sora:400,500,600,700,800&display=swap" rel="stylesheet" />
        <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 text-slate-900">
        <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/90 backdrop-blur-xl">
            <div class="mx-auto flex w-full max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                <div>
                    <p class="font-[Sora] text-lg font-bold tracking-tight">CekKos Admin</p>
                    <p class="text-sm text-slate-500">Ubah section landing page dari sini.</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('home') }}" class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-blue-200 hover:bg-blue-50">Lihat website</a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700" type="submit">Logout</button>
                    </form>
                </div>
            </div>
        </header>

        <main class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    Ada input yang belum benar. Cek lagi bagian yang ditandai.
                </div>
            @endif

            <form method="POST" action="{{ route('admin.landing-page.update') }}" class="space-y-6">
                @csrf
                @method('PUT')

                <section class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="mb-5">
                        <h2 class="text-xl font-bold">Brand & Hero</h2>
                        <p class="text-sm text-slate-500">Edit bagian paling atas landing page.</p>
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
                </section>

                <section class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="mb-5">
                        <h2 class="text-xl font-bold">Stats & Panel</h2>
                        <p class="text-sm text-slate-500">Konten ringkas di bawah hero.</p>
                    </div>
                    <div class="grid gap-6 lg:grid-cols-2">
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
                </section>

                <section class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="mb-5">
                        <h2 class="text-xl font-bold">Layanan</h2>
                        <p class="text-sm text-slate-500">Empat kartu layanan di landing page.</p>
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
                </section>

                <section class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="mb-5">
                        <h2 class="text-xl font-bold">Process, Steps, Testimoni, Fakta, FAQ</h2>
                        <p class="text-sm text-slate-500">Bagian isi pendukung landing page.</p>
                    </div>
                    <div class="grid gap-6 lg:grid-cols-2">
                        <div class="space-y-5">
                            <div class="rounded-[24px] border border-slate-200 p-5">
                                <h3 class="mb-4 font-semibold">Process section</h3>
                                <div class="space-y-4">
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
                            </div>

                            <div class="rounded-[24px] border border-slate-200 p-5">
                                <h3 class="mb-4 font-semibold">Steps</h3>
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

                        <div class="space-y-5">
                            <div class="rounded-[24px] border border-slate-200 p-5">
                                <h3 class="mb-4 font-semibold">Testimoni</h3>
                                <div class="space-y-4">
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
                            </div>

                            <div class="rounded-[24px] border border-slate-200 p-5">
                                <h3 class="mb-4 font-semibold">Facts</h3>
                                <div class="space-y-4">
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
                                <h3 class="mb-4 font-semibold">FAQ</h3>
                                <div class="space-y-4">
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
                </section>

                <section class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="mb-5">
                        <h2 class="text-xl font-bold">Closing & Footer</h2>
                        <p class="text-sm text-slate-500">Penutup, CTA, dan info kontak.</p>
                    </div>
                    <div class="grid gap-6 lg:grid-cols-2">
                        <div class="space-y-4">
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
                        <div class="space-y-4">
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
                                    <label class="mb-2 block text-sm font-semibold">WhatsApp</label>
                                    <input name="footer[whatsapp]" value="{{ old('footer.whatsapp', data_get($page, 'footer.whatsapp')) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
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
                </section>

                <div class="flex justify-end pb-10">
                    <button type="submit" class="rounded-full bg-gradient-to-r from-blue-600 to-emerald-500 px-6 py-3.5 font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:-translate-y-0.5">Simpan perubahan</button>
                </div>
            </form>
        </main>
    </body>
</html>
