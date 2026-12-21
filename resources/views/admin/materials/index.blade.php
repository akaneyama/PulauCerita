@extends('layouts.admin')

@section('title', 'Tema Materi')
@section('header', 'Kelola Tema Materi (Multi-Materi)')
@section('subheader', 'Buat beberapa paket materi berbeda — masing-masing punya stage dan bank soal sendiri')

@section('content')
<div class="space-y-6">
    {{-- Create Material Form --}}
    <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-200/90">
        <h2 class="font-display text-lg font-bold text-slate-900 mb-4 flex items-center gap-2">
            <i class="ph-duotone ph-plus-circle text-2xl text-emerald-600"></i>
            Buat Tema Materi Baru
        </h2>
        <form action="{{ route('admin.materials.store') }}" method="POST" class="grid gap-4 md:grid-cols-12 items-end">
            @csrf
            <div class="md:col-span-4">
                <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Judul Tema Materi</label>
                <input type="text" name="title" required placeholder="Contoh: Cerita Rakyat Timun Mas"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-bold outline-none focus:border-emerald-500">
            </div>
            <div class="md:col-span-5">
                <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Deskripsi Singkat (Opsional)</label>
                <input type="text" name="description" placeholder="Fokus pembelajaran tema ini..."
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold outline-none focus:border-emerald-500">
            </div>
            <div class="md:col-span-3 flex items-center gap-3">
                <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-extrabold text-white shadow hover:bg-emerald-700 cursor-pointer">
                    <i class="ph-bold ph-plus"></i> Tambah Tema
                </button>
            </div>
        </form>
    </div>

    {{-- Materials Grid --}}
    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        @forelse($materials as $material)
            <div class="rounded-2xl bg-white p-5 shadow-sm border-2 transition flex flex-col {{ $material->is_default ? 'border-emerald-500 ring-4 ring-emerald-100' : 'border-slate-200 hover:border-sky-300' }}">
                <div class="flex items-start justify-between gap-2">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $material->is_default ? 'bg-emerald-100 text-emerald-600' : 'bg-sky-100 text-sky-600' }}">
                            <i class="ph-duotone ph-books text-2xl"></i>
                        </span>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-1.5">
                                @if($material->is_default)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-600 px-2 py-0.5 text-[10px] font-extrabold text-white">
                                        <i class="ph-fill ph-check-circle"></i> Utama
                                    </span>
                                @endif
                                <span class="rounded-full px-2 py-0.5 text-[10px] font-extrabold {{ $material->is_active ? 'bg-sky-100 text-sky-700' : 'bg-slate-200 text-slate-600' }}">
                                    {{ $material->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                            <h3 class="mt-1 font-display text-lg font-bold text-slate-900 leading-tight truncate">{{ $material->title }}</h3>
                        </div>
                    </div>
                </div>

                <p class="mt-3 text-xs font-semibold text-slate-600 flex-1">
                    {{ $material->description ?: 'Belum ada deskripsi singkat untuk tema materi ini.' }}
                </p>

                <div class="mt-4 grid grid-cols-2 gap-2 rounded-xl bg-slate-50 border border-slate-100 p-3 text-xs font-bold text-slate-600">
                    <div>Jumlah Stage: <span class="text-slate-900">{{ $material->stages_count }}</span></div>
                    <div>Siswa / Tim: <span class="text-slate-900">{{ $material->students_count }}</span></div>
                </div>

                <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-3">
                    <div class="flex items-center gap-1.5">
                        <a href="{{ route('admin.stages.index', ['material_id' => $material->id]) }}"
                            class="inline-flex items-center gap-1 rounded-lg bg-sky-100 px-2.5 py-1.5 text-xs font-extrabold text-sky-800 hover:bg-sky-200">
                            <i class="ph-duotone ph-flag-banner"></i> Stage
                        </a>
                        <a href="{{ route('admin.questions.index', ['material_id' => $material->id]) }}"
                            class="inline-flex items-center gap-1 rounded-lg bg-violet-100 px-2.5 py-1.5 text-xs font-extrabold text-violet-800 hover:bg-violet-200">
                            <i class="ph-duotone ph-note-pencil"></i> Soal
                        </a>
                    </div>

                    <div class="flex items-center gap-1">
                        @if(!$material->is_default)
                            <form action="{{ route('admin.materials.default', $material) }}" method="POST" class="inline">
                                @csrf @method('PATCH')
                                <button type="submit" class="inline-flex items-center gap-1 rounded-lg bg-emerald-100 px-2.5 py-1.5 text-xs font-extrabold text-emerald-800 hover:bg-emerald-200 cursor-pointer" title="Jadikan Tema Utama">
                                    <i class="ph-bold ph-star"></i>
                                </button>
                            </form>
                        @endif

                        <form action="{{ route('admin.materials.duplicate', $material) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-1 rounded-lg bg-amber-100 px-2.5 py-1.5 text-xs font-extrabold text-amber-800 hover:bg-amber-200 cursor-pointer" title="Duplikat Tema beserta Stage & Soal">
                                <i class="ph-bold ph-copy"></i>
                            </button>
                        </form>

                        @if(!$material->is_default)
                            <form action="{{ route('admin.materials.toggle', $material) }}" method="POST" class="inline">
                                @csrf @method('PATCH')
                                <button type="submit" class="inline-flex items-center rounded-lg bg-slate-100 px-2.5 py-1.5 text-xs font-extrabold text-slate-700 hover:bg-slate-200 cursor-pointer" title="Aktif/Nonaktifkan">
                                    <i class="ph-bold ph-power"></i>
                                </button>
                            </form>
                            <form action="{{ route('admin.materials.destroy', $material) }}" method="POST" class="inline"
                                onsubmit="return confirm('Hapus tema materi ini beserta semua stage & soal di dalamnya?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="inline-flex items-center rounded-lg bg-rose-100 px-2.5 py-1.5 text-xs font-extrabold text-rose-700 hover:bg-rose-200 cursor-pointer" title="Hapus Tema">
                                    <i class="ph-bold ph-trash"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="md:col-span-2 xl:col-span-3 rounded-2xl bg-white p-10 text-center border border-slate-200 text-sm font-bold text-slate-400">
                Belum ada tema materi. Tambahkan tema materi pertama di form atas.
            </div>
        @endforelse
    </div>

    <div>{{ $materials->links() }}</div>
</div>
@endsection
