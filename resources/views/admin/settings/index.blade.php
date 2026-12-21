@extends('layouts.admin')

@section('title', 'Pengaturan Game')
@section('header', 'Pengaturan Game & Sistem')
@section('subheader', 'Atur suara, mode bermain yang diizinkan, fitur siswa, dan aturan kuis dari satu tempat')

@section('content')
<form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
    @csrf
    @method('PUT')

    {{-- Section 1: Identitas Aplikasi --}}
    <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-200/90 space-y-4">
        <div class="flex items-center gap-3 border-b border-slate-100 pb-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-100 text-sky-600">
                <i class="ph-duotone ph-identification-card text-2xl"></i>
            </span>
            <div>
                <h2 class="font-display text-lg font-bold text-slate-900">Identitas Aplikasi &amp; Sekolah</h2>
                <p class="text-xs font-semibold text-slate-500">Nama game tampil di halaman siswa, nama sekolah tampil di sertifikat.</p>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
            <div>
                <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Nama Game</label>
                <input type="text" name="app_name" value="{{ old('app_name', $settings['app_name']) }}" required
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-bold outline-none focus:border-emerald-500">
            </div>
            <div>
                <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Subjudul Game</label>
                <input type="text" name="app_subtitle" value="{{ old('app_subtitle', $settings['app_subtitle']) }}" required
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-bold outline-none focus:border-emerald-500">
            </div>
            <div>
                <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Nama Sekolah (Opsional)</label>
                <input type="text" name="school_name" value="{{ old('school_name', $settings['school_name']) }}"
                    placeholder="Contoh: SD Negeri 1 Harapan"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-bold outline-none focus:border-emerald-500">
            </div>
        </div>
    </div>

    {{-- Section 2: Mode Bermain yang Diizinkan --}}
    <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-200/90 space-y-4">
        <div class="flex items-center gap-3 border-b border-slate-100 pb-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                <i class="ph-duotone ph-game-controller text-2xl"></i>
            </span>
            <div>
                <h2 class="font-display text-lg font-bold text-slate-900">Mode Bermain yang Diizinkan</h2>
                <p class="text-xs font-semibold text-slate-500">Minimal 1 mode harus aktif. Mode yang dimatikan otomatis tersembunyi di halaman siswa.</p>
            </div>
        </div>

        <div class="grid gap-3 md:grid-cols-3">
            @foreach([
                ['key' => 'allow_solo', 'title' => 'Main Solo', 'desc' => 'Siswa bermain sendiri tanpa kode guru.', 'icon' => 'ph-user-circle', 'color' => 'emerald'],
                ['key' => 'allow_group', 'title' => 'Main Berkelompok', 'desc' => '2 siswa bekerja sama dalam 1 perangkat.', 'icon' => 'ph-users-three', 'color' => 'amber'],
                ['key' => 'allow_online', 'title' => 'Main Online (Kode)', 'desc' => 'Masuk ruang lobi memakai kode sesi guru.', 'icon' => 'ph-broadcast', 'color' => 'sky'],
            ] as $item)
                <label class="flex items-start justify-between gap-3 rounded-2xl border border-slate-200 bg-slate-50/70 p-4 cursor-pointer hover:border-{{ $item['color'] }}-400 transition">
                    <div class="flex items-start gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-{{ $item['color'] }}-100 text-{{ $item['color'] }}-600">
                            <i class="ph-duotone {{ $item['icon'] }} text-2xl"></i>
                        </span>
                        <div>
                            <div class="text-sm font-extrabold text-slate-900">{{ $item['title'] }}</div>
                            <div class="text-[11px] font-semibold text-slate-500">{{ $item['desc'] }}</div>
                        </div>
                    </div>
                    <div class="relative inline-flex items-center shrink-0 mt-1">
                        <input type="checkbox" name="{{ $item['key'] }}" value="1" class="peer sr-only"
                            {{ old($item['key'], $settings[$item['key']]) ? 'checked' : '' }}>
                        <div class="h-6 w-11 rounded-full bg-slate-300 transition peer-checked:bg-emerald-600 after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow after:transition-all peer-checked:after:translate-x-5"></div>
                    </div>
                </label>
            @endforeach
        </div>
    </div>

    {{-- Section 3: Suara & Fitur Tampilan Siswa --}}
    <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-200/90 space-y-4">
        <div class="flex items-center gap-3 border-b border-slate-100 pb-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
                <i class="ph-duotone ph-sliders-horizontal text-2xl"></i>
            </span>
            <div>
                <h2 class="font-display text-lg font-bold text-slate-900">Suara &amp; Fitur Pengalaman Siswa</h2>
                <p class="text-xs font-semibold text-slate-500">Kontrol efek suara, peringkat, pembahasan, dan sertifikat.</p>
            </div>
        </div>

        <div class="grid gap-3 md:grid-cols-2">
            @foreach([
                ['key' => 'allow_sound', 'title' => 'Izinkan Efek Suara (SFX)', 'desc' => 'Bunyi klik, pilih jawaban, bintang, dan musik kemenangan.', 'icon' => 'ph-speaker-high'],
                ['key' => 'show_leaderboard', 'title' => 'Tampilkan Papan Peringkat', 'desc' => 'Tampilkan leaderboard di halaman depan, navbar, dan hasil kuis.', 'icon' => 'ph-trophy'],
                ['key' => 'show_explanations', 'title' => 'Tampilkan Pembahasan Jawaban', 'desc' => 'Munculkan penjelasan benar/salah di akhir setiap stage.', 'icon' => 'ph-lightbulb'],
                ['key' => 'allow_retry', 'title' => 'Izinkan Siswa Mengulang Kuis', 'desc' => 'Tampilkan tombol Ulangi Kuis di halaman hasil.', 'icon' => 'ph-arrows-clockwise'],
                ['key' => 'show_timer', 'title' => 'Tampilkan Timer Kecepatan', 'desc' => 'Munculkan stopwatch saat siswa mengerjakan soal kuis.', 'icon' => 'ph-timer'],
                ['key' => 'enable_certificate', 'title' => 'Aktifkan Sertifikat Penutup', 'desc' => 'Berikan sertifikat cetak setelah semua stage selesai.', 'icon' => 'ph-certificate'],
            ] as $item)
                <label class="flex items-center justify-between gap-4 rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3.5 cursor-pointer hover:border-emerald-300 transition">
                    <div class="flex items-center gap-3 min-w-0">
                        <i class="ph-duotone {{ $item['icon'] }} text-2xl text-slate-600 shrink-0"></i>
                        <div class="min-w-0">
                            <div class="text-sm font-extrabold text-slate-900">{{ $item['title'] }}</div>
                            <div class="text-[11px] font-semibold text-slate-500">{{ $item['desc'] }}</div>
                        </div>
                    </div>
                    <div class="relative inline-flex items-center shrink-0">
                        <input type="checkbox" name="{{ $item['key'] }}" value="1" class="peer sr-only"
                            {{ old($item['key'], $settings[$item['key']]) ? 'checked' : '' }}>
                        <div class="h-6 w-11 rounded-full bg-slate-300 transition peer-checked:bg-emerald-600 after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow after:transition-all peer-checked:after:translate-x-5"></div>
                    </div>
                </label>
            @endforeach
        </div>
    </div>

    {{-- Section 4: Aturan Kuis & Peta --}}
    <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-200/90 space-y-4">
        <div class="flex items-center gap-3 border-b border-slate-100 pb-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-100 text-violet-600">
                <i class="ph-duotone ph-shuffle text-2xl"></i>
            </span>
            <div>
                <h2 class="font-display text-lg font-bold text-slate-900">Aturan Kuis &amp; Progres Peta</h2>
                <p class="text-xs font-semibold text-slate-500">Sesuaikan pengacakan soal serta apakah stage terbuka berurutan.</p>
            </div>
        </div>

        <div class="grid gap-3 md:grid-cols-2">
            @foreach([
                ['key' => 'shuffle_questions', 'title' => 'Acak Urutan Soal', 'desc' => 'Setiap percobaan kuis menarik urutan soal berbeda.', 'icon' => 'ph-shuffle'],
                ['key' => 'shuffle_options', 'title' => 'Acak Urutan Opsi A–D', 'desc' => 'Posisi pilihan jawaban diacak pada tiap soal.', 'icon' => 'ph-arrows-down-up'],
                ['key' => 'sequential_stages', 'title' => 'Stage Terbuka Berurutan', 'desc' => 'Jika mati, semua stage langsung bisa dibuka bebas.', 'icon' => 'ph-lock-key'],
                ['key' => 'allow_student_pick_material', 'title' => 'Siswa Bebas Pilih Tema Materi', 'desc' => 'Jika mati, semua siswa otomatis masuk ke Tema Utama.', 'icon' => 'ph-books'],
                ['key' => 'show_system_logs', 'title' => 'Tampilkan Log Sistem (Laravel Daily)', 'desc' => 'Jika mati, tab log error server disembunyikan dari halaman Log Aktivitas.', 'icon' => 'ph-terminal-window'],
            ] as $item)
                <label class="flex items-start justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50/50 p-4 cursor-pointer hover:border-violet-300 transition">
                    <div class="flex items-start gap-2.5">
                        <i class="ph-duotone {{ $item['icon'] }} text-2xl text-violet-600 shrink-0"></i>
                        <div>
                            <div class="text-sm font-extrabold text-slate-900">{{ $item['title'] }}</div>
                            <div class="text-[11px] font-semibold text-slate-500">{{ $item['desc'] }}</div>
                        </div>
                    </div>
                    <div class="relative inline-flex items-center shrink-0 mt-0.5">
                        <input type="checkbox" name="{{ $item['key'] }}" value="1" class="peer sr-only"
                            {{ old($item['key'], $settings[$item['key']]) ? 'checked' : '' }}>
                        <div class="h-6 w-11 rounded-full bg-slate-300 transition peer-checked:bg-emerald-600 after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow after:transition-all peer-checked:after:translate-x-5"></div>
                    </div>
                </label>
            @endforeach
        </div>
    </div>

    <div class="flex items-center justify-end gap-3 pt-1">
        <button type="submit"
            class="inline-flex items-center gap-2 rounded-2xl bg-emerald-600 px-7 py-3.5 font-display text-base font-bold text-white shadow-lg shadow-emerald-600/25 hover:bg-emerald-700 transition cursor-pointer">
            <i class="ph-bold ph-floppy-disk text-xl"></i>
            Simpan Semua Pengaturan
        </button>
    </div>
</form>
@endsection
