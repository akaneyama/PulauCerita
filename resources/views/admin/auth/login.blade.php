<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Pulau Cerita</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Nunito:wght@500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative min-h-screen flex items-center justify-center p-4 overflow-x-hidden antialiased">
    {{-- Soft-blurred Active Map Artwork Backdrop --}}
    <div class="pointer-events-none fixed inset-0 z-0 overflow-hidden">
        <img src="{{ asset($activeMap['file']) }}" alt=""
            class="h-full w-full scale-105 object-cover blur-[6px] opacity-65">
        <div class="absolute inset-0 bg-gradient-to-br from-sky-900/55 via-sky-800/40 to-emerald-900/55"></div>
        <i class="ph-fill ph-sparkle absolute top-20 left-[12%] text-3xl text-amber-300/85 animate-sparkle hidden md:block"></i>
        <i class="ph-fill ph-sparkle absolute bottom-24 right-[14%] text-2xl text-white/90 animate-sparkle hidden md:block" style="animation-delay: 1s"></i>
    </div>

    <div class="relative z-10 w-full max-w-md card-game-shadow rounded-[2rem] bg-white/95 p-8 border-4 border-white backdrop-blur-md">
        <div class="text-center mb-6">
            <div class="badge-3d mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-400 via-orange-400 to-orange-500 text-white animate-float-slow">
                <i class="ph-duotone ph-chalkboard-teacher text-4xl"></i>
            </div>
            <h1 class="mt-4 font-display text-2xl font-bold text-slate-900">Dashboard Guru / Admin</h1>
            <p class="mt-0.5 text-xs font-bold text-slate-500">Pulau Cerita — Petualangan Literasi Naratif</p>
        </div>

        @if($errors->any())
            <div class="mb-4 rounded-2xl border-2 border-rose-200 bg-rose-50 px-4 py-3 text-xs font-bold text-rose-700 space-y-1">
                @foreach($errors->all() as $error)
                    <div class="flex items-center gap-1.5">
                        <i class="ph-fill ph-warning-circle text-base shrink-0"></i>
                        <span>{{ $error }}</span>
                    </div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600 mb-1">Email Admin</label>
                <div class="relative">
                    <i class="ph-duotone ph-envelope-simple absolute left-3.5 top-1/2 -translate-y-1/2 text-xl text-sky-600"></i>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                        placeholder="admin@pulaucerita.test"
                        class="w-full rounded-2xl border-2 border-slate-200 bg-slate-50 pl-11 pr-4 py-3 text-sm font-bold text-slate-800 outline-none focus:border-emerald-500 focus:bg-white transition">
                </div>
            </div>

            <div>
                <label for="password" class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600 mb-1">Password</label>
                <div class="relative">
                    <i class="ph-duotone ph-lock-key absolute left-3.5 top-1/2 -translate-y-1/2 text-xl text-emerald-600"></i>
                    <input type="password" id="password" name="password" required
                        placeholder="••••••••"
                        class="w-full rounded-2xl border-2 border-slate-200 bg-slate-50 pl-11 pr-4 py-3 text-sm font-bold text-slate-800 outline-none focus:border-emerald-500 focus:bg-white transition">
                </div>
            </div>

            <label class="flex items-center gap-2 text-xs font-bold text-slate-600 cursor-pointer">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                Ingat saya di perangkat ini
            </label>

            <button type="submit"
                class="btn-game-3d w-full inline-flex items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-emerald-500 to-teal-500 px-4 py-3.5 font-display text-base font-bold text-white cursor-pointer">
                <i class="ph-bold ph-sign-in text-xl"></i>
                Masuk Dashboard
            </button>
        </form>

        <div class="mt-6 flex items-center justify-center gap-1.5 rounded-2xl bg-sky-50 border border-sky-200 p-3 text-center text-[11px] font-bold text-sky-900">
            <i class="ph-duotone ph-info text-base text-sky-600 shrink-0"></i>
            <span>Default: <strong>admin@pulaucerita.test</strong> / <strong>password</strong></span>
        </div>

        <div class="mt-4 text-center">
            <a href="{{ route('game.landing') }}" class="inline-flex items-center gap-1.5 text-xs font-extrabold text-sky-700 hover:text-emerald-600 hover:underline transition">
                <i class="ph-bold ph-arrow-left"></i>
                Kembali ke Halaman Game Siswa
            </a>
        </div>
    </div>
</body>
</html>
