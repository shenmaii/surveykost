@extends('admin.layout')

@section('title', 'Edit ' . $sectionMeta['title'] . ' - CekKos')
@section('header-title', 'Edit ' . $sectionMeta['title'])
@section('header-subtitle', 'Ubah isi section ini lalu simpan. Sidebar di kiri membantu kamu pindah ke section lain dengan cepat.')

@section('content')
    @if ($errors->any())
        <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            Ada input yang belum benar. Cek lagi bagian yang ditandai.
        </div>
    @endif

    <section class="mb-6 rounded-[28px] border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-blue-600">Section editor</p>
                <h1 class="mt-2 font-[Sora] text-2xl font-bold tracking-tight">{{ $sectionMeta['title'] }}</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">{{ $sectionMeta['description'] }}</p>
            </div>
            <span class="rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-600">Section: {{ $section }}</span>
        </div>
    </section>

    <form method="POST" action="{{ route('admin.landing-page.update', $section) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <section class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-sm">
            @includeWhen($section === 'hero', 'admin.sections.hero', ['page' => $page])
            @includeWhen($section === 'services', 'admin.sections.services', ['page' => $page])
            @includeWhen($section === 'process', 'admin.sections.process', ['page' => $page])
            @includeWhen($section === 'proof', 'admin.sections.proof', ['page' => $page])
            @includeWhen($section === 'closing', 'admin.sections.closing', ['page' => $page])
        </section>

        <div class="flex flex-wrap items-center justify-between gap-3 pb-10">
            <a href="{{ route('admin.landing-page.index') }}" class="rounded-full border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:border-blue-200 hover:bg-blue-50">Kembali ke dashboard</a>
            <button type="submit" class="rounded-full bg-gradient-to-r from-blue-600 to-emerald-500 px-6 py-3.5 font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:-translate-y-0.5">Simpan section</button>
        </div>
    </form>
@endsection
