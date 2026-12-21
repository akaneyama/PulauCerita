@php
    $appSettings = \App\Models\GameSetting::appSettings();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $appSettings['app_name']) — {{ $appSettings['app_subtitle'] }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Nunito:wght@500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative min-h-screen bg-gradient-to-b from-sky-300 via-sky-100 to-emerald-100 text-slate-800 antialiased overflow-x-hidden" @yield('body_attrs')
    data-sound-disabled="{{ $appSettings['allow_sound'] ? '0' : '1' }}"
    data-flash-success="{{ session('success') ?? '' }}"
    data-flash-info="{{ session('info') ?? '' }}"
    data-flash-error="{{ $errors->any() ? $errors->first() : '' }}">
    {{-- Optional Illustrated Full-Page Background Layer --}}
    @yield('background_layer')

    {{-- Top Navbar --}}
    <header class="no-print sticky top-0 z-40 px-4 py-3">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-2 rounded-2xl bg-white/90 px-4 py-2.5 shadow-lg shadow-sky-900/12 backdrop-blur-md border-2 border-white">
            <a href="{{ session('student_id') ? route('game.map') : route('game.landing') }}" data-sfx="click" class="flex items-center gap-2.5 group">
                <span class="badge-3d flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 text-white group-hover:scale-105 transition">
                    <i class="ph-duotone ph-map-trifold text-2xl"></i>
                </span>
                <div class="leading-tight">
                    <div class="font-display text-lg font-bold text-sky-950">{{ $appSettings['app_name'] }}</div>
                    <div class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-600">{{ $appSettings['app_subtitle'] }}</div>
                </div>
            </a>

            <div class="flex items-center gap-1.5 sm:gap-2">
                @if($appSettings['show_leaderboard'])
                    <a href="{{ route('game.leaderboard') }}" data-sfx="click"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-amber-100 border border-amber-200 px-3 py-2 text-xs font-extrabold text-amber-900 hover:bg-amber-200 transition">
                        <i class="ph-duotone ph-trophy text-base text-amber-600"></i>
                        <span class="hidden sm:inline">Peringkat</span>
                    </a>
                @endif

                @if($appSettings['allow_sound'])
                    <button type="button" data-sfx-toggle aria-pressed="false"
                        class="flex items-center gap-1.5 rounded-xl bg-sky-100 border border-sky-200 px-3 py-2 text-xs font-extrabold text-sky-800 hover:bg-sky-200 transition cursor-pointer">
                        <i data-sfx-icon class="ph-duotone ph-speaker-high text-base text-sky-600"></i>
                        <span data-sfx-label class="hidden md:inline">Suara Aktif</span>
                    </button>
                @endif

                @if(session('student_id'))
                    <a href="{{ route('game.map') }}" data-sfx="click"
                        class="hidden sm:inline-flex items-center gap-1.5 rounded-xl bg-emerald-100 border border-emerald-200 px-3 py-2 text-xs font-extrabold text-emerald-800 hover:bg-emerald-200 transition">
                        <i class="ph-duotone ph-compass text-base text-emerald-600"></i>
                        Peta
                    </a>
                    <form action="{{ route('game.switch') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" data-sfx="click"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-rose-100 border border-rose-200 px-3 py-2 text-xs font-extrabold text-rose-700 hover:bg-rose-200 transition cursor-pointer">
                            <i class="ph-bold ph-arrows-counter-clockwise text-sm"></i>
                            <span class="hidden sm:inline">Ganti Pemain</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('admin.login') }}"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-slate-100 border border-slate-200 px-3 py-2 text-xs font-extrabold text-slate-700 hover:bg-slate-200 transition">
                        <i class="ph-duotone ph-chalkboard-teacher text-base text-slate-600"></i>
                        <span class="hidden sm:inline">Guru / Admin</span>
                    </a>
                @endif
            </div>
        </div>
    </header>

    @if(session('info'))
        <div class="no-print mx-auto mt-2 max-w-4xl px-4 relative z-20">
            <div class="flex items-center gap-2.5 rounded-2xl border-2 border-amber-300 bg-amber-50/95 px-4 py-3 text-sm font-bold text-amber-900 shadow-sm backdrop-blur-sm">
                <i class="ph-duotone ph-lightbulb text-2xl text-amber-500"></i>
                <span>{{ session('info') }}</span>
            </div>
        </div>
    @endif

    <main class="relative z-10 pb-12">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
