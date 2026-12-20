@extends('layouts.admin')

@section('title', 'Tema Peta & Video')
@section('header', 'Galeri Peta, Upload Custom & Video Prolog')
@section('subheader', 'Pilih tema peta 3D Cartoon aktif atau unggah peta baru sesuai kebutuhan kelas')

@section('content')
<div class="space-y-8">
    {{-- Section 1: 4 Built-in Map Themes + Optional Custom Uploaded Map --}}
    <div class="space-y-4">
        <h2 class="font-display text-lg font-bold text-slate-900 flex items-center gap-2">
            <i class="ph-duotone ph-island text-2xl text-emerald-600"></i>
            Pilih Tema Peta Aktif
        </h2>
        <div class="grid gap-5 md:grid-cols-2">
            @foreach($maps as $key => $map)
                @php $isActive = $key === $activeKey; @endphp
                <div class="overflow-hidden rounded-2xl bg-white shadow-sm border-2 transition {{ $isActive ? 'border-emerald-500 ring-4 ring-emerald-100 shadow-md' : 'border-slate-200 hover:border-sky-300' }}">
                    <div class="relative aspect-[16/9] w-full overflow-hidden bg-sky-100">
                        <img src="{{ asset($map['file']) }}" alt="{{ $map['name'] }}" class="h-full w-full object-cover">
                        @if($isActive)
                            <span class="absolute top-3 right-3 inline-flex items-center gap-1 rounded-full bg-emerald-600 px-3 py-1 text-xs font-extrabold text-white shadow-lg">
                                <i class="ph-fill ph-check-circle"></i> Peta Aktif
                            </span>
                        @endif
                    </div>

                    <div class="p-5 flex flex-col gap-3">
                        <div>
                            <h3 class="font-display text-lg font-bold text-slate-900">{{ $map['name'] }}</h3>
                            <p class="mt-1 text-xs font-semibold text-slate-600">{{ $map['description'] }}</p>
                        </div>

                        @if($isActive)
                            <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-2.5 text-center text-xs font-extrabold text-emerald-800">
                                Sedang digunakan di Halaman Game Siswa
                            </div>
                        @else
                            <form action="{{ route('admin.maps.update') }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="map_theme" value="{{ $key }}">
                                <button type="submit"
                                    class="w-full rounded-xl bg-slate-900 px-4 py-2.5 text-xs font-extrabold text-white hover:bg-emerald-600 transition cursor-pointer">
                                    Aktifkan Peta Ini
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach

            @if($customMapPath)
                @php $isCustomActive = $activeKey === 'custom'; @endphp
                <div class="overflow-hidden rounded-2xl bg-white shadow-sm border-2 transition {{ $isCustomActive ? 'border-emerald-500 ring-4 ring-emerald-100 shadow-md' : 'border-slate-200' }}">
                    <div class="relative aspect-[16/9] w-full overflow-hidden bg-sky-100">
                        <img src="{{ asset('storage/' . $customMapPath) }}" alt="{{ $customMapName }}" class="h-full w-full object-cover">
                        @if($isCustomActive)
                            <span class="absolute top-3 right-3 inline-flex items-center gap-1 rounded-full bg-emerald-600 px-3 py-1 text-xs font-extrabold text-white shadow-lg">
                                <i class="ph-fill ph-check-circle"></i> Peta Aktif
                            </span>
                        @endif
                    </div>
                    <div class="p-5 flex flex-col gap-3">
                        <h3 class="font-display text-lg font-bold text-slate-900">{{ $customMapName }} (Custom)</h3>
                        @if(!$isCustomActive)
                            <form action="{{ route('admin.maps.update') }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="map_theme" value="custom">
                                <button type="submit" class="w-full rounded-xl bg-slate-900 px-4 py-2.5 text-xs font-extrabold text-white hover:bg-emerald-600 transition cursor-pointer">
                                    Aktifkan Peta Custom
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Section 2: Upload Custom Map Image --}}
    <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-200">
        <h2 class="font-display text-lg font-bold text-slate-900 flex items-center gap-2">
            <i class="ph-duotone ph-upload-simple text-2xl text-emerald-600"></i>
            Upload Peta Tema Baru (Custom)
        </h2>
        <p class="text-xs font-semibold text-slate-500 mb-4">Punya gambar peta sendiri (disarankan rasio 16:9) Upload di sini untuk langsung menggunakannya sebagai peta game.</p>

        <form action="{{ route('admin.maps.custom') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="grid gap-4 md:grid-cols-3 items-end">
                <div>
                    <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Nama Tema Peta</label>
                    <input type="text" name="custom_map_name" id="custom_map_name" required placeholder="Contoh: Desa Cerita Rakyat"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-bold outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">File Gambar (JPG/PNG/WebP)</label>
                    <input type="file" name="custom_map_file" id="custom_map_file" accept="image/*" required
                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-bold">
                </div>
                <button type="submit" class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-extrabold text-white shadow hover:bg-emerald-700 cursor-pointer">
                    <i class="ph-bold ph-upload-simple"></i> Upload &amp; Aktifkan
                </button>
            </div>

            {{-- Live Image Preview before Upload --}}
            <div id="custom_map_preview_box" class="hidden rounded-2xl border-2 border-dashed border-emerald-300 bg-emerald-50/40 p-3 space-y-2">
                <div class="flex items-center justify-between text-xs font-extrabold text-emerald-800 px-1">
                    <span class="inline-flex items-center gap-1.5">
                        <i class="ph-duotone ph-eye text-base text-emerald-600"></i>
                        Preview Peta Sebelum Diunggah (Rasio 16:9)
                    </span>
                    <span id="custom_map_file_info" class="text-[11px] font-bold text-slate-500"></span>
                </div>
                <div class="overflow-hidden rounded-xl border-2 border-white shadow-md bg-sky-100 aspect-[16/9] max-w-2xl">
                    <img id="custom_map_preview_img" src="" alt="Preview peta custom" class="h-full w-full object-cover">
                </div>
            </div>
        </form>
    </div>

    {{-- Section 3: Optional Prolog Video Cerita Rakyat --}}
    <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-200">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-5">
            <div>
                <h2 class="font-display text-lg font-bold text-slate-900 flex items-center gap-2">
                    <i class="ph-duotone ph-film-reel text-2xl text-amber-500"></i>
                    Video Prolog Opsional (Terpisah Sebelum Peta)
                </h2>
                <p class="text-xs font-semibold text-slate-500">Default nonaktif karena video stimulus utama berada langsung di dalam Stage 1.</p>
            </div>
            <span class="rounded-full px-3 py-1 text-xs font-extrabold {{ $prolog['enabled'] ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                {{ $prolog['enabled'] ? 'Aktif' : 'Nonaktif' }}
            </span>
        </div>

        <form action="{{ route('admin.maps.prolog') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <label class="flex items-center gap-2 text-sm font-bold text-slate-700">
                <input type="checkbox" name="prolog_enabled" value="1" class="rounded border-slate-300 text-emerald-600"
                    {{ old('prolog_enabled', $prolog['enabled']) ? 'checked' : '' }}>
                Aktifkan halaman Prolog terpisah sebelum siswa masuk ke peta
            </label>

            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Judul Prolog</label>
                    <input type="text" name="prolog_title" value="{{ old('prolog_title', $prolog['title']) }}" required
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-bold outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Subjudul Singkat</label>
                    <input type="text" name="prolog_subtitle" value="{{ old('prolog_subtitle', $prolog['subtitle']) }}"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold outline-none focus:border-emerald-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Petunjuk / Pengantar Siswa</label>
                <textarea name="prolog_synopsis" rows="2"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold outline-none focus:border-emerald-500">{{ old('prolog_synopsis', $prolog['synopsis']) }}</textarea>
            </div>

            <div class="grid gap-4 md:grid-cols-2 rounded-2xl bg-slate-50 border border-slate-200 p-4">
                <div>
                    <label class="block text-xs font-extrabold uppercase text-slate-700 mb-1">Sumber Video</label>
                    <select name="prolog_video_type" id="prolog_video_type"
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-bold">
                        <option value="none" {{ $prolog['video_type'] === 'none' ? 'selected' : '' }}>Belum ada video</option>
                        <option value="youtube" {{ $prolog['video_type'] === 'youtube' ? 'selected' : '' }}>Link YouTube (Embed)</option>
                        <option value="upload" {{ $prolog['video_type'] === 'upload' ? 'selected' : '' }}>Upload File MP4/WebM Lokal</option>
                    </select>
                </div>

                <div id="prolog_yt_box">
                    <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">URL YouTube</label>
                    <input type="url" name="prolog_video_url" value="{{ old('prolog_video_url', $prolog['video_url']) }}"
                        placeholder="https://www.youtube.com/watch?v=..."
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-semibold">
                </div>

                <div id="prolog_up_box">
                    <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Upload MP4/WebM (Maks 150 MB)</label>
                    <input type="file" name="prolog_video_file" accept="video/mp4,video/webm,video/ogg"
                        class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-bold">
                    @if($prolog['video_path'])
                        <p class="mt-1 text-xs font-bold text-emerald-700">Video tersimpan: {{ basename($prolog['video_path']) }}</p>
                    @endif
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-slate-900 px-6 py-2.5 text-sm font-extrabold text-white shadow hover:bg-emerald-600 transition cursor-pointer">
                    <i class="ph-bold ph-floppy-disk"></i> Simpan Pengaturan Prolog
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const sel = document.getElementById('prolog_video_type');
    const ytBox = document.getElementById('prolog_yt_box');
    const upBox = document.getElementById('prolog_up_box');
    function sync() {
        ytBox.classList.toggle('hidden', sel.value !== 'youtube');
        upBox.classList.toggle('hidden', sel.value !== 'upload');
    }
    sel.addEventListener('change', sync);
    sync();

    // Live preview for custom map upload
    const mapFileInput = document.getElementById('custom_map_file');
    const previewBox = document.getElementById('custom_map_preview_box');
    const previewImg = document.getElementById('custom_map_preview_img');
    const fileInfo = document.getElementById('custom_map_file_info');
    if (mapFileInput && previewBox && previewImg) {
        mapFileInput.addEventListener('change', () => {
            const file = mapFileInput.files && mapFileInput.files[0];
            if (!file) {
                previewBox.classList.add('hidden');
                previewImg.src = '';
                return;
            }
            previewImg.src = URL.createObjectURL(file);
            fileInfo.textContent = `${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)`;
            previewBox.classList.remove('hidden');
        });
    }
});
</script>
@endpush
@endsection
