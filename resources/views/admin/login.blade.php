<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Admin Login - CekKos</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=sora:400,500,600,700,800&display=swap" rel="stylesheet" />
        <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-950 text-slate-100">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(37,99,235,.28),_transparent_35%),radial-gradient(circle_at_bottom_right,_rgba(22,163,74,.22),_transparent_30%)]"></div>
        <main class="relative flex min-h-screen items-center justify-center px-4 py-10">
            <div class="w-full max-w-md rounded-[28px] border border-white/10 bg-white/95 p-8 text-slate-900 shadow-2xl shadow-slate-950/40 backdrop-blur-xl">
                <div class="mb-8 text-center">
                    <div class="mx-auto mb-4 grid h-14 w-14 place-items-center rounded-2xl bg-gradient-to-br from-blue-600 to-emerald-500 text-white shadow-lg shadow-blue-500/20">
                        <svg viewBox="0 0 48 48" class="h-7 w-7" aria-hidden="true">
                            <path d="M12 31c4.5-7.5 11-12 20-13.5" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
                            <circle cx="33" cy="16" r="5" fill="currentColor"/>
                            <path d="M15 36h18" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h1 class="font-[Sora] text-2xl font-bold tracking-tight">Admin CekKos</h1>
                    <p class="mt-2 text-sm text-slate-500">Masukkan username dan password untuk mengubah landing page.</p>
                </div>

                @if ($errors->any())
                    <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        {{ $errors->first('username') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.store') }}" class="space-y-5">
                    @csrf
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700" for="username">Username admin</label>
                        <input id="username" name="username" type="text" value="{{ old('username') }}" required class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-slate-900 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10" placeholder="Masukkan username">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700" for="password">Password admin</label>
                        <input id="password" name="password" type="password" required class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-slate-900 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10" placeholder="Masukkan password">
                    </div>
                    <button type="submit" class="w-full rounded-full bg-gradient-to-r from-blue-600 to-emerald-500 px-5 py-3.5 font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:-translate-y-0.5">Masuk ke Admin</button>
                </form>

                <p class="mt-6 text-center text-xs text-slate-500">WhatsApp utama tetap: 6281234567890</p>
            </div>
        </main>
    </body>
</html>
