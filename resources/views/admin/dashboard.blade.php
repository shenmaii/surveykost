@extends('admin.layout')

@section('title', 'Admin Dashboard - CekKos')
@section('header-title', 'Dashboard Overview')
@section('header-subtitle', 'Ringkasan isi landing page, pintasan edit, dan status struktur halaman dalam satu layar.')

@section('content')
    @php
        $serviceCount = count(data_get($page, 'services', []));
        $testimonialCount = count(data_get($page, 'testimonials', []));
        $faqCount = count(data_get($page, 'faq', []));
        $heroTitle = data_get($page, 'hero.title', 'Belum ada hero title');
        $closingTitle = data_get($page, 'closing.title', 'Belum ada closing title');
        $brandTitle = data_get($page, 'brand.title', 'CekKos');
        $closingLead = data_get($page, 'closing.lead', '');
    @endphp

    <section class="relative overflow-hidden rounded-[32px] border border-slate-200 bg-slate-950 text-white shadow-2xl shadow-slate-900/10">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(56,189,248,0.22),_transparent_34%),radial-gradient(circle_at_bottom_left,_rgba(16,185,129,0.22),_transparent_32%)]"></div>
        <div class="relative grid gap-6 p-7 lg:grid-cols-[1.35fr_0.65fr] lg:p-8">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.22em] text-cyan-300">Admin workspace</p>
                <h1 class="mt-3 max-w-2xl font-[Sora] text-3xl font-bold tracking-tight sm:text-4xl">Dashboard editorial untuk mengatur konten {{ $brandTitle }}</h1>
                <p class="mt-4 max-w-2xl text-sm leading-7 text-slate-300 sm:text-base">Pakai panel ini untuk melihat ringkasan isi, masuk ke section tertentu, dan memastikan struktur landing page tetap rapi sebelum dipublikasikan.</p>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('home') }}" class="rounded-full border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10">Lihat website</a>
                </div>
            </div>

            <div class="grid gap-3 rounded-[28px] border border-white/10 bg-white/5 p-4 backdrop-blur">
                <div class="rounded-2xl bg-white/10 p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-300">Hero headline</p>
                    <p class="mt-2 text-base font-semibold leading-6 text-white">{{ $heroTitle }}</p>
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div class="rounded-2xl bg-white/10 p-4 text-center">
                        <p class="text-2xl font-bold">{{ count($sections) }}</p>
                        <p class="mt-1 text-[11px] uppercase tracking-[0.2em] text-slate-300">Sections</p>
                    </div>
                    <div class="rounded-2xl bg-white/10 p-4 text-center">
                        <p class="text-2xl font-bold">{{ $serviceCount }}</p>
                        <p class="mt-1 text-[11px] uppercase tracking-[0.2em] text-slate-300">Layanan</p>
                    </div>
                    <div class="rounded-2xl bg-white/10 p-4 text-center">
                        <p class="text-2xl font-bold">{{ $testimonialCount }}</p>
                        <p class="mt-1 text-[11px] uppercase tracking-[0.2em] text-slate-300">Bukti</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="mt-6 grid gap-5 xl:grid-cols-[1.2fr_0.8fr]">
        <section class="rounded-[30px] border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-blue-600">Quick access</p>
                    <h2 class="mt-2 font-[Sora] text-2xl font-bold tracking-tight">Langsung masuk ke section yang paling sering diubah</h2>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600">
                    <p class="font-semibold text-slate-900">FAQ item</p>
                    <p>{{ $faqCount }} pertanyaan</p>
                </div>
            </div>

            <div class="mt-5 space-y-3">
                @foreach ($sections as $key => $section)
                    <a href="{{ route('admin.landing-page.edit', $key) }}" class="group flex items-center justify-between gap-4 rounded-3xl border border-slate-200 bg-slate-50 px-5 py-4 transition hover:-translate-y-0.5 hover:border-blue-200 hover:bg-white hover:shadow-lg hover:shadow-blue-500/10">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold text-slate-500">{{ strtoupper($key) }}</span>
                                <span class="text-xs font-semibold uppercase tracking-[0.18em] text-emerald-600">Ready</span>
                            </div>
                            <h3 class="mt-3 font-[Sora] text-lg font-bold tracking-tight text-slate-950">{{ $section['title'] }}</h3>
                            <p class="mt-1 text-sm leading-6 text-slate-500">{{ $section['description'] }}</p>
                        </div>
                        <div class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-blue-600 transition group-hover:translate-x-1">Buka</div>
                    </a>
                @endforeach
            </div>
        </section>

        <aside class="grid gap-5">
            <section class="rounded-[30px] border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-blue-600">Content snapshot</p>
                <h2 class="mt-2 font-[Sora] text-2xl font-bold tracking-tight">Preview singkat isi halaman</h2>

                <div class="mt-5 space-y-4">
                    <div class="rounded-3xl bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Brand</p>
                        <p class="mt-2 text-base font-semibold text-slate-950">{{ data_get($page, 'brand.title', 'CekKos') }}</p>
                        <p class="mt-1 text-sm leading-6 text-slate-500">{{ data_get($page, 'brand.subtitle', '') }}</p>
                    </div>
                    <div class="rounded-3xl bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Closing</p>
                        <p class="mt-2 text-base font-semibold text-slate-950">{{ $closingTitle }}</p>
                        <p class="mt-1 text-sm leading-6 text-slate-500">{{ $closingLead }}</p>
                    </div>
                </div>
            </section>

            <section class="rounded-[30px] border border-slate-200 bg-slate-950 p-6 text-white shadow-sm">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-cyan-300">Edit flow</p>
                <ol class="mt-4 space-y-4 text-sm leading-6 text-slate-300">
                    <li class="flex gap-3"><span class="mt-0.5 grid h-7 w-7 shrink-0 place-items-center rounded-full bg-white/10 text-xs font-bold text-white">1</span><span>Buka section dari sidebar kiri.</span></li>
                    <li class="flex gap-3"><span class="mt-0.5 grid h-7 w-7 shrink-0 place-items-center rounded-full bg-white/10 text-xs font-bold text-white">2</span><span>Ubah isi form di halaman section.</span></li>
                    <li class="flex gap-3"><span class="mt-0.5 grid h-7 w-7 shrink-0 place-items-center rounded-full bg-white/10 text-xs font-bold text-white">3</span><span>Simpan, lalu cek hasilnya di halaman utama.</span></li>
                </ol>
            </section>
        </aside>
    </div>
@endsection
