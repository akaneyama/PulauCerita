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
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased"
    data-flash-success="{{ session('success') ?? '' }}"
    data-flash-info="{{ session('info') ?? '' }}"
    data-flash-error="{{ $errors->any() ? $errors->first() : '' }}">
    {{-- Mobile Sidebar Overlay Backdrop --}}
    <div id="sidebar-backdrop" class="fixed inset-0 z-40 hidden bg-slate-900/55 backdrop-blur-xs lg:hidden" aria-hidden="true"></div>

    <div class="flex min-h-screen">
        {{-- Unified Sidebar (Slide-over Drawer on Mobile, Static on Desktop) --}}
        <aside id="admin-sidebar"
            class="fixed inset-y-0 left-0 z-50 flex w-72 max-w-[85vw] -translate-x-full flex-col border-r border-slate-800 bg-slate-900 text-slate-100 shadow-2xl transition-transform duration-200 ease-out lg:sticky lg:top-0 lg:h-screen lg:z-auto lg:w-64 lg:translate-x-0 lg:shadow-none">
            {{-- Brand + Mobile Close Button --}}
            <div class="flex items-center justify-between gap-2 border-b border-slate-800/80 px-5 py-4">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="badge-3d flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 text-white shrink-0">
                        <i class="ph-duotone ph-map-trifold text-2xl"></i>
                    </div>
                    <div class="leading-tight min-w-0">
                        <div class="font-display text-lg font-bold text-white truncate">Pulau Cerita</div>
                        <!-- <div class="mt-0.5 text-[10px] font-extrabold uppercase tracking-wider text-emerald-400">Panel Guru PGSD</div> gausah ya-->
                    </div>
                </div>
                <button type="button" id="close-sidebar-btn"
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-800 text-slate-300 hover:bg-slate-700 hover:text-white transition cursor-pointer lg:hidden"
                    aria-label="Tutup menu sidebar">
                    <i class="ph-bold ph-x text-lg"></i>
                </button>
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
                        <a href="{{ route('admin.users.index') }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ request()->routeIs('admin.users.*') ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <i class="ph-duotone ph-users-four text-xl shrink-0"></i>
                            <span>Kelola Admin</span>
                        </a>
                        <a href="{{ route('admin.logs.index') }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ request()->routeIs('admin.logs.*') ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <i class="ph-duotone ph-clock-counter-clockwise text-xl shrink-0"></i>
                            <span>Log Aktivitas</span>
                        </a>
                    </div>
                </div>
            </nav>

            {{-- Footer Actions --}}
            <div class="border-t border-slate-800/80 p-3 space-y-2">
                <div class="flex items-center gap-2.5 rounded-xl bg-slate-800/70 px-3 py-2 text-xs font-bold text-slate-200 lg:hidden">
                    <i class="ph-duotone ph-chalkboard-teacher text-lg text-emerald-400 shrink-0"></i>
                    <span class="truncate">{{ auth()->user()->name ?? 'Admin' }}</span>
                </div>

                <div class="px-2 pt-0.5 text-[10px] font-extrabold uppercase tracking-widest text-slate-500">Akses Cepat</div>
                <a href="{{ route('game.landing') }}" target="_blank"
                    class="flex items-center justify-center gap-2 rounded-xl bg-slate-800 px-3 py-2.5 text-xs font-extrabold text-sky-300 hover:bg-slate-700 transition">
                    <i class="ph-duotone ph-game-controller text-lg"></i> Buka Halaman Game
                </a>
                <form action="{{ route('admin.logout') }}" method="POST"
                    onsubmit="return confirm('Yakin ingin keluar dari dashboard admin?')">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-2 rounded-xl bg-rose-500/20 border border-rose-500/30 px-3 py-2.5 text-xs font-extrabold text-rose-200 hover:bg-rose-600 hover:border-rose-600 hover:text-white transition cursor-pointer">
                        <i class="ph-bold ph-sign-out text-base"></i> Keluar Admin
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content Area --}}
        <div class="flex flex-1 flex-col min-w-0">
            <header class="sticky top-0 z-30 flex items-center justify-between gap-3 border-b border-slate-200 bg-white/95 px-4 sm:px-5 py-3 backdrop-blur-md">
                <div class="flex items-center gap-3 min-w-0">
                    {{-- Mobile Hamburger Button --}}
                    <button type="button" id="open-sidebar-btn"
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-slate-100 text-slate-700 hover:bg-slate-200 transition cursor-pointer lg:hidden"
                        aria-label="Buka menu navigasi">
                        <i class="ph-bold ph-list text-xl"></i>
                    </button>

                    <div class="min-w-0">
                        <h1 class="font-display text-lg sm:text-xl font-bold text-slate-900 leading-tight truncate">@yield('header', 'Dashboard')</h1>
                        <p class="hidden sm:block text-xs font-semibold text-slate-500 truncate">@yield('subheader', 'Kelola permainan petualangan literasi naratif')</p>
                    </div>
                </div>

                <div class="flex items-center gap-2 shrink-0">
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

                    <form action="{{ route('admin.logout') }}" method="POST" class="lg:hidden"
                        onsubmit="return confirm('Yakin ingin keluar dari dashboard admin?')">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-extrabold text-rose-700 hover:bg-rose-600 hover:border-rose-600 hover:text-white transition cursor-pointer">
                            <i class="ph-bold ph-sign-out text-base"></i>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-5 lg:p-7 max-w-[1400px] w-full mx-auto">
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
                        <h3 class="font-display text-lg font-bold text-slate-900">Panduan Cepat Guru</h3>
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
        // Mobile Sidebar Drawer
        const sidebar = document.getElementById('admin-sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        const openSidebarBtn = document.getElementById('open-sidebar-btn');
        const closeSidebarBtn = document.getElementById('close-sidebar-btn');

        function openSidebar() {
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function closeSidebar() {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        if (openSidebarBtn) openSidebarBtn.addEventListener('click', openSidebar);
        if (closeSidebarBtn) closeSidebarBtn.addEventListener('click', closeSidebar);
        if (backdrop) backdrop.addEventListener('click', closeSidebar);

        // Teacher Guide Modal
        const modal = document.getElementById('guide-modal');
        const openGuideBtn = document.getElementById('open-guide-btn');
        const closeGuideBtn = document.getElementById('close-guide-btn');

        function closeGuide() {
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        if (openGuideBtn && modal) {
            openGuideBtn.addEventListener('click', () => {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            });
        }
        if (closeGuideBtn) closeGuideBtn.addEventListener('click', closeGuide);
        if (modal) {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) closeGuide();
            });
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeSidebar();
                closeGuide();
            }
        });
    });
    </script>

    @stack('scripts')
</body>
</html>
