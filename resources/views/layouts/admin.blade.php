<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin') — Pulau Cerita</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Nunito:wght@500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
    <div class="flex min-h-screen">
        {{-- Grouped Modern Sidebar --}}
        <aside class="hidden w-64 shrink-0 flex-col bg-slate-900 text-slate-100 lg:flex border-r border-slate-800">
            {{-- Brand --}}
            <div class="flex items-center gap-3 border-b border-slate-800/80 px-5 py-5">
                <div class="badge-3d flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 text-white shrink-0">
                    <i class="ph-duotone ph-map-trifold text-2xl"></i>
                </div>
                <div class="leading-tight">
                    <div class="font-display text-lg font-bold text-white">Pulau Cerita</div>
                    <!-- <div class="mt-0.5 text-[10px] font-extrabold uppercase tracking-wider text-emerald-400">Panel Guru PGSD</div> gausah ya -->
                </div>
            </div>

            {{-- Grouped Navigation --}}
            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-5 text-sm font-bold">
                {{-- Group 1: Utama --}}
                <div>
                    <div class="px-3 mb-2 text-[10px] font-extrabold uppercase tracking-widest text-slate-500">Utama</div>
                    <div class="space-y-1">
                        <a href="{{ route('admin.dashboard') }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <i class="ph-duotone ph-squares-four text-xl shrink-0"></i>
                            <span>Dashboard</span>
                        </a>
                    </div>
                </div>

                {{-- Group 2: Konten Game --}}
                <div>
                    <div class="px-3 mb-2 text-[10px] font-extrabold uppercase tracking-widest text-slate-500">Konten Game</div>
                    <div class="space-y-1">
                        <a href="{{ route('admin.maps.index') }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ request()->routeIs('admin.maps.*') ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <i class="ph-duotone ph-island text-xl shrink-0"></i>
                            <span>Tema Peta &amp; Video</span>
                        </a>
                        <a href="{{ route('admin.materials.index') }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ request()->routeIs('admin.materials.*') ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <i class="ph-duotone ph-books text-xl shrink-0"></i>
                            <span>Tema Materi</span>
                        </a>
                        <a href="{{ route('admin.stages.index') }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ request()->routeIs('admin.stages.*') ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <i class="ph-duotone ph-flag-banner text-xl shrink-0"></i>
                            <span>Kelola Stage</span>
                        </a>
                        <a href="{{ route('admin.questions.index') }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ request()->routeIs('admin.questions.*') ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <i class="ph-duotone ph-note-pencil text-xl shrink-0"></i>
                            <span>Bank Soal</span>
                        </a>
                    </div>
                </div>

                {{-- Group 3: Sesi & Laporan --}}
                <div>
                    <div class="px-3 mb-2 text-[10px] font-extrabold uppercase tracking-widest text-slate-500">Sesi &amp; Laporan</div>
                    <div class="space-y-1">
                        <a href="{{ route('admin.sessions.index') }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ request()->routeIs('admin.sessions.*') ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <i class="ph-duotone ph-key text-xl shrink-0"></i>
                            <span>Sesi Online</span>
                        </a>
                        <a href="{{ route('admin.reports.index') }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ request()->routeIs('admin.reports.index') || request()->routeIs('admin.reports.student') ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <i class="ph-duotone ph-chart-line-up text-xl shrink-0"></i>
                            <span>Rekap Nilai</span>
                        </a>
                        <a href="{{ route('admin.reports.item-analysis') }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ request()->routeIs('admin.reports.item-analysis') ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <i class="ph-duotone ph-flask text-xl shrink-0"></i>
                            <span>Analisis Butir Soal</span>
                        </a>
                    </div>
                </div>

                {{-- Group 4: Sistem --}}
                <div>
                    <div class="px-3 mb-2 text-[10px] font-extrabold uppercase tracking-widest text-slate-500">Sistem</div>
                    <div class="space-y-1">
                        <a href="{{ route('admin.settings.index') }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ request()->routeIs('admin.settings.*') ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <i class="ph-duotone ph-gear text-xl shrink-0"></i>
                            <span>Pengaturan</span>
                        </a>
                    </div>
                </div>
            </nav>

            {{-- Footer Actions --}}
            <div class="border-t border-slate-800/80 p-3 space-y-1.5">
                <div class="px-2 pb-1 text-[10px] font-extrabold uppercase tracking-widest text-slate-500">Akses Cepat</div>
                <a href="{{ route('game.landing') }}" target="_blank"
                    class="flex items-center justify-center gap-2 rounded-xl bg-slate-800 px-3 py-2.5 text-xs font-extrabold text-sky-300 hover:bg-slate-700 transition">
                    <i class="ph-duotone ph-game-controller text-lg"></i> Buka Halaman Game
                </a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-2 rounded-xl bg-rose-500/15 px-3 py-2.5 text-xs font-extrabold text-rose-300 hover:bg-rose-600 hover:text-white transition cursor-pointer">
                        <i class="ph-bold ph-sign-out text-base"></i> Keluar Admin
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content Area --}}
        <div class="flex flex-1 flex-col min-w-0">
            <header class="sticky top-0 z-30 flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 bg-white/95 px-5 py-3.5 backdrop-blur-md">
                <div>
                    <h1 class="font-display text-xl font-bold text-slate-900 leading-tight">@yield('header', 'Dashboard')</h1>
                    <p class="text-xs font-semibold text-slate-500">@yield('subheader', 'Kelola permainan petualangan literasi naratif')</p>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" id="open-guide-btn"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-sky-50 border border-sky-200 px-3 py-2 text-xs font-extrabold text-sky-800 hover:bg-sky-100 transition cursor-pointer"
                        title="Lihat Panduan Penggunaan Guru">
                        <i class="ph-duotone ph-question text-lg text-sky-600"></i>
                        <span class="hidden sm:inline">Panduan</span>
                    </button>
                    <div class="hidden sm:flex items-center gap-2 rounded-xl bg-slate-100 border border-slate-200 px-3 py-2 text-xs font-extrabold text-slate-700">
                        <i class="ph-duotone ph-chalkboard-teacher text-lg text-emerald-600"></i>
                        <span>{{ auth()->user()->name ?? 'Admin' }}</span>
                    </div>
                    <form action="{{ route('admin.logout') }}" method="POST" class="lg:hidden">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1 rounded-xl bg-rose-100 px-3 py-2 text-xs font-extrabold text-rose-700">
                            <i class="ph-bold ph-sign-out"></i>
                        </button>
                    </form>
                </div>
            </header>

            {{-- Mobile Nav --}}
            <nav class="flex gap-1.5 overflow-x-auto border-b border-slate-200 bg-white px-4 py-2 text-xs font-bold lg:hidden">
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1 whitespace-nowrap rounded-lg px-3 py-1.5 {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700' }}"><i class="ph-duotone ph-squares-four"></i> Dashboard</a>
                <a href="{{ route('admin.maps.index') }}" class="inline-flex items-center gap-1 whitespace-nowrap rounded-lg px-3 py-1.5 {{ request()->routeIs('admin.maps.*') ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700' }}"><i class="ph-duotone ph-island"></i> Peta</a>
                <a href="{{ route('admin.materials.index') }}" class="inline-flex items-center gap-1 whitespace-nowrap rounded-lg px-3 py-1.5 {{ request()->routeIs('admin.materials.*') ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700' }}"><i class="ph-duotone ph-books"></i> Materi</a>
                <a href="{{ route('admin.stages.index') }}" class="inline-flex items-center gap-1 whitespace-nowrap rounded-lg px-3 py-1.5 {{ request()->routeIs('admin.stages.*') ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700' }}"><i class="ph-duotone ph-flag-banner"></i> Stage</a>
                <a href="{{ route('admin.questions.index') }}" class="inline-flex items-center gap-1 whitespace-nowrap rounded-lg px-3 py-1.5 {{ request()->routeIs('admin.questions.*') ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700' }}"><i class="ph-duotone ph-note-pencil"></i> Soal</a>
                <a href="{{ route('admin.sessions.index') }}" class="inline-flex items-center gap-1 whitespace-nowrap rounded-lg px-3 py-1.5 {{ request()->routeIs('admin.sessions.*') ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700' }}"><i class="ph-duotone ph-key"></i> Sesi</a>
                <a href="{{ route('admin.reports.index') }}" class="inline-flex items-center gap-1 whitespace-nowrap rounded-lg px-3 py-1.5 {{ request()->routeIs('admin.reports.index') ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700' }}"><i class="ph-duotone ph-chart-line-up"></i> Nilai</a>
                <a href="{{ route('admin.reports.item-analysis') }}" class="inline-flex items-center gap-1 whitespace-nowrap rounded-lg px-3 py-1.5 {{ request()->routeIs('admin.reports.item-analysis') ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700' }}"><i class="ph-duotone ph-flask"></i> Butir</a>
                <a href="{{ route('admin.settings.index') }}" class="inline-flex items-center gap-1 whitespace-nowrap rounded-lg px-3 py-1.5 {{ request()->routeIs('admin.settings.*') ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700' }}"><i class="ph-duotone ph-gear"></i> Setelan</a>
            </nav>

            <main class="flex-1 p-5 lg:p-7 max-w-[1400px] w-full mx-auto">
                @if(session('success'))
                    <div class="mb-5 flex items-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-800">
                        <i class="ph-fill ph-check-circle text-xl text-emerald-600 shrink-0"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                        <div class="font-extrabold mb-1 flex items-center gap-1.5">
                            <i class="ph-fill ph-warning-circle text-lg"></i>
                            Periksa kembali input berikut:
                        </div>
                        <ul class="list-disc pl-5 space-y-0.5 font-semibold">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    {{-- Sleek Teacher Guide Modal (triggered by header ? Panduan icon) --}}
    <div id="guide-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-sm">
        <div class="w-full max-w-lg rounded-3xl bg-white p-6 shadow-2xl border border-slate-200 space-y-5">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-100 text-sky-600">
                        <i class="ph-duotone ph-book-open-text text-2xl"></i>
                    </span>
                    <div>
                        <!-- tanpa guru -->
                        <h3 class="font-display text-lg font-bold text-slate-900">Panduan Cepat</h3> 
                        <p class="text-xs font-semibold text-slate-500">3 langkah mudah mengelola Pulau Cerita</p>
                    </div>
                </div>
                <button type="button" id="close-guide-btn" class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200 cursor-pointer">
                    <i class="ph-bold ph-x"></i>
                </button>
            </div>

            <div class="space-y-3">
                <a href="{{ route('admin.stages.index') }}" class="flex items-start gap-3 rounded-2xl border border-slate-200 p-3.5 hover:border-emerald-400 hover:bg-emerald-50/40 transition">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700 font-display font-bold">1</span>
                    <div>
                        <div class="text-sm font-extrabold text-slate-900">Atur Stage, Video &amp; Posisi Pin</div>
                        <p class="text-xs font-semibold text-slate-500">Unggah 1 video cerita rakyat di Stage 1, lalu tap langsung gambar peta untuk mengatur pin &amp; belokan jalur.</p>
                    </div>
                </a>
                <a href="{{ route('admin.questions.index') }}" class="flex items-start gap-3 rounded-2xl border border-slate-200 p-3.5 hover:border-amber-400 hover:bg-amber-50/40 transition">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-amber-100 text-amber-800 font-display font-bold">2</span>
                    <div>
                        <div class="text-sm font-extrabold text-slate-900">Pilih &amp; Aktifkan Soal</div>
                        <p class="text-xs font-semibold text-slate-500">Gunakan tombol sakelar 1-klik <strong>Aktif / Nonaktif</strong> di Bank Soal. Hanya soal aktif yang dikerjakan siswa.</p>
                    </div>
                </a>
                <a href="{{ route('admin.reports.index') }}" class="flex items-start gap-3 rounded-2xl border border-slate-200 p-3.5 hover:border-sky-400 hover:bg-sky-50/40 transition">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-sky-100 text-sky-700 font-display font-bold">3</span>
                    <div>
                        <div class="text-sm font-extrabold text-slate-900">Pantau Nilai &amp; Export Excel</div>
                        <p class="text-xs font-semibold text-slate-500">Filter hasil siswa berdasarkan kelas, sesi online, atau mode main, lalu unduh CSV siap buka di Microsoft Excel.</p>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const modal = document.getElementById('guide-modal');
        const openBtn = document.getElementById('open-guide-btn');
        const closeBtn = document.getElementById('close-guide-btn');
        if (!modal || !openBtn || !closeBtn) return;

        function close() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
        openBtn.addEventListener('click', () => {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });
        closeBtn.addEventListener('click', close);
        modal.addEventListener('click', (e) => {
            if (e.target === modal) close();
        });
    });
    </script>

    @stack('scripts')
</body>
</html>
