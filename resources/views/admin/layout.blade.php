<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Admin CekKos')</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=sora:400,500,600,700,800&display=swap" rel="stylesheet" />
        <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-100 text-slate-900">
        @php($navSections = $sections ?? [])
        <div class="min-h-screen lg:flex">
            <aside class="border-b border-slate-200 bg-slate-950 text-slate-100 lg:sticky lg:top-0 lg:h-screen lg:w-80 lg:border-b-0 lg:border-r lg:border-slate-800">
                <div class="flex h-full flex-col">
                    <div class="border-b border-white/10 px-6 py-6">
                        <a href="{{ route('admin.landing-page.index') }}" class="flex items-center gap-3">
                            <span class="grid h-12 w-12 place-items-center rounded-2xl bg-gradient-to-br from-blue-500 to-emerald-500 text-white shadow-lg shadow-blue-500/20">
                                <svg viewBox="0 0 48 48" class="h-6 w-6" aria-hidden="true">
                                    <path d="M12 31c4.5-7.5 11-12 20-13.5" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
                                    <circle cx="33" cy="16" r="5" fill="currentColor"/>
                                    <path d="M15 36h18" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
                                </svg>
                            </span>
                            <div>
                                <p class="font-[Sora] text-lg font-bold tracking-tight">CekKos Admin</p>
                                <p class="text-xs text-slate-400">Landing page manager</p>
                            </div>
                        </a>
                    </div>

                    <div class="flex-1 overflow-y-auto px-4 py-5">
                        <div class="mb-5 rounded-3xl border border-white/10 bg-white/5 p-4">
                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Workspace</p>
                            <p class="mt-2 text-sm leading-6 text-slate-300">Pilih section lalu edit isinya satu per satu. Sidebar ini dibuat supaya alurnya jelas dan tidak bingung.</p>
                        </div>

                        <nav class="space-y-2">
                            <a href="{{ route('admin.landing-page.index') }}" class="flex items-center justify-between rounded-2xl px-4 py-3 text-sm font-semibold transition {{ request()->routeIs('admin.landing-page.index') ? 'bg-gradient-to-r from-blue-500 to-emerald-500 text-white shadow-lg shadow-blue-500/20' : 'text-slate-300 hover:bg-white/8 hover:text-white' }}">
                                <span>Dashboard</span>
                                <span class="text-xs opacity-70">Home</span>
                            </a>
                            @foreach ($navSections as $key => $section)
                                <a href="{{ route('admin.landing-page.edit', $key) }}" class="flex items-center justify-between rounded-2xl px-4 py-3 text-sm font-semibold transition {{ request()->routeIs('admin.landing-page.edit') && request()->route('section') === $key ? 'bg-gradient-to-r from-blue-500 to-emerald-500 text-white shadow-lg shadow-blue-500/20' : 'text-slate-300 hover:bg-white/8 hover:text-white' }}">
                                    <span>{{ $section['title'] }}</span>
                                    <span class="text-xs uppercase tracking-[0.2em] opacity-70">{{ $key }}</span>
                                </a>
                            @endforeach
                        </nav>
                    </div>

                    <div class="border-t border-white/10 px-6 py-5 text-sm text-slate-400">
                        <p class="font-semibold text-slate-200">WhatsApp utama</p>
                        <p>6281234567890</p>
                    </div>
                </div>
            </aside>

            <div class="flex-1">
                <header class="border-b border-slate-200 bg-white/85 backdrop-blur-xl">
                    <div class="mx-auto flex w-full max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                        <div>
                            <p class="font-[Sora] text-lg font-bold tracking-tight">@yield('header-title', 'Dashboard')</p>
                            <p class="text-sm text-slate-500">@yield('header-subtitle', 'Kelola section landing page dengan sidebar.')</p>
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

                    @yield('content')
                </main>
            </div>
        </div>
    </body>
</html>
