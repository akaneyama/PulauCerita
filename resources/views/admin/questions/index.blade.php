@extends('layouts.admin')

@section('title', 'Bank Soal')
@section('header', 'Bank Soal Pilihan Ganda')
@section('subheader', 'Aktifkan atau nonaktifkan soal yang ingin dikerjakan siswa dengan 1 klik')

@section('content')
<div class="space-y-5">
    {{-- Teacher-Friendly Guide Banner --}}
    <div class="flex items-start gap-3 rounded-2xl border border-sky-200 bg-sky-50/90 px-4 py-3.5 text-xs sm:text-sm font-semibold text-sky-950">
        <i class="ph-duotone ph-info text-2xl text-sky-600 shrink-0 mt-0.5"></i>
        <div>
            <strong>Cara Kerja Soal di Game:</strong> Siswa hanya akan mengerjakan soal yang berstatus
            <span class="rounded bg-emerald-100 px-1.5 py-0.5 font-extrabold text-emerald-800">Aktif</span>
            (diambil acak sesuai jumlah soal per stage). Jika ingin menyimpan soal cadangan atau memakai soal berbeda di pertemuan lain, cukup klik tombol
            <strong>Aktif / Nonaktif</strong> di setiap kartu soal — tidak perlu dihapus!
        </div>
    </div>

    {{-- Material Filter (when multiple materials exist) --}}
    @if(isset($materials) && $materials->count() > 1)
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.questions.index', array_filter(['status' => $status, 'search' => $search])) }}"
                class="inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-extrabold transition {{ !$materialId ? 'bg-violet-600 text-white shadow' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }}">
                <i class="ph-duotone ph-books text-base"></i> Semua Tema Materi
            </a>
            @foreach($materials as $m)
                <a href="{{ route('admin.questions.index', array_filter(['material_id' => $m->id, 'status' => $status, 'search' => $search])) }}"
                    class="inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-extrabold transition {{ $materialId === $m->id ? 'bg-violet-600 text-white shadow' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }}">
                    {{ $m->title }}
                </a>
            @endforeach
        </div>
    @endif

    {{-- Stage Tabs with Active/Total Counts --}}
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.questions.index', array_filter(['status' => $status, 'search' => $search])) }}"
            class="inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-extrabold transition {{ !$stageId ? 'bg-slate-900 text-white shadow' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }}">
            <i class="ph-duotone ph-stack text-base"></i>
            Semua Stage
        </a>
        @foreach($stages as $st)
            <a href="{{ route('admin.questions.index', array_filter(['stage_id' => $st->id, 'status' => $status, 'search' => $search])) }}"
                class="inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-extrabold transition {{ $stageId === $st->id ? 'bg-emerald-600 text-white shadow' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }}">
                <span>S{{ $st->order_number }} {{ $st->location_name }}</span>
                <span class="rounded-full px-2 py-0.5 text-[10px] {{ $stageId === $st->id ? 'bg-white/20 text-white' : 'bg-emerald-50 text-emerald-700' }}">
                    {{ $st->active_questions_count }}/{{ $st->questions_count }}
                </span>
            </a>
        @endforeach
    </div>

    {{-- Filters, Bulk Toggles & Add Button --}}
    <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-white p-4 shadow-sm border border-slate-200">
        <form method="GET" class="flex flex-wrap items-center gap-2">
            @if($stageId)
                <input type="hidden" name="stage_id" value="{{ $stageId }}">
            @endif
            <select name="status" onchange="this.form.submit()"
                class="rounded-xl border border-slate-300 px-3 py-2 text-xs font-bold outline-none focus:border-emerald-500">
                <option value="">Semua Status</option>
                <option value="active" {{ ($status ?? '') === 'active' ? 'selected' : '' }}>Hanya Aktif</option>
                <option value="inactive" {{ ($status ?? '') === 'inactive' ? 'selected' : '' }}>Hanya Nonaktif</option>
            </select>
            <div class="relative">
                <i class="ph-bold ph-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari soal atau cerita..."
                    class="rounded-xl border border-slate-300 pl-8 pr-3 py-2 text-xs font-bold outline-none focus:border-emerald-500">
            </div>
            <button type="submit" class="rounded-xl bg-slate-800 px-3.5 py-2 text-xs font-extrabold text-white cursor-pointer hover:bg-slate-700">Cari</button>
        </form>

        <div class="flex flex-wrap items-center gap-2">
            @if($stageId)
                <form action="{{ route('admin.questions.bulk-toggle') }}" method="POST" class="inline">
                    @csrf
                    <input type="hidden" name="stage_id" value="{{ $stageId }}">
                    <input type="hidden" name="action" value="activate">
                    <button type="submit"
                        class="inline-flex items-center gap-1 rounded-xl bg-emerald-50 border border-emerald-200 px-3 py-2 text-xs font-extrabold text-emerald-800 hover:bg-emerald-100 cursor-pointer">
                        <i class="ph-bold ph-checks"></i> Aktifkan Semua
                    </button>
                </form>
                <form action="{{ route('admin.questions.bulk-toggle') }}" method="POST" class="inline"
                    onsubmit="return confirm('Nonaktifkan semua soal di stage ini? Siswa tidak bisa mengerjakan kuis sampai ada soal yang diaktifkan.')">
                    @csrf
                    <input type="hidden" name="stage_id" value="{{ $stageId }}">
                    <input type="hidden" name="action" value="deactivate">
                    <button type="submit"
                        class="inline-flex items-center gap-1 rounded-xl bg-slate-100 border border-slate-200 px-3 py-2 text-xs font-extrabold text-slate-700 hover:bg-slate-200 cursor-pointer">
                        <i class="ph-bold ph-eye-slash"></i> Nonaktifkan Semua
                    </button>
                </form>
            @endif

            <a href="{{ route('admin.questions.create', $stageId ? ['stage_id' => $stageId] : []) }}"
                class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-4 py-2 text-xs font-extrabold text-white shadow hover:bg-emerald-700 transition">
                <i class="ph-bold ph-plus"></i> Tambah Soal Baru
            </a>
        </div>
    </div>

    {{-- Question Cards --}}
    <div class="space-y-3">
        @forelse($questions as $q)
            <div class="rounded-2xl bg-white p-5 shadow-sm border-2 transition {{ $q->is_active ? 'border-slate-200 hover:border-emerald-300' : 'border-dashed border-slate-300 bg-slate-50/70 opacity-85' }}">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2 text-[11px] font-extrabold">
                        <span class="inline-flex items-center gap-1 rounded-full bg-sky-100 px-2.5 py-0.5 text-sky-800">
                            <i class="ph-duotone ph-flag-banner"></i>
                            S{{ $q->stage->order_number }} {{ $q->stage->location_name }}
                        </span>
                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-0.5 text-emerald-800">
                            <i class="ph-bold ph-check"></i> Kunci: {{ $q->correct_option }}
                        </span>
                        @if($q->narrative_text)
                            <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2.5 py-0.5 text-amber-800">
                                <i class="ph-duotone ph-book-open-text"></i> Teks Naratif
                            </span>
                        @endif
                        @if($q->image_path)
                            <span class="inline-flex items-center gap-1 rounded-full bg-pink-100 px-2.5 py-0.5 text-pink-800">
                                <i class="ph-duotone ph-image"></i> Gambar
                            </span>
                        @endif
                        @if($q->video_type !== 'none')
                            <span class="inline-flex items-center gap-1 rounded-full bg-violet-100 px-2.5 py-0.5 text-violet-800">
                                <i class="ph-duotone ph-film-reel"></i> Video ({{ strtoupper($q->video_type) }})
                            </span>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        {{-- 1-Click Toggle Active/Inactive --}}
                        <form action="{{ route('admin.questions.toggle', $q) }}" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                class="inline-flex items-center gap-1.5 rounded-xl border px-3 py-1.5 text-xs font-extrabold transition cursor-pointer {{ $q->is_active ? 'bg-emerald-50 border-emerald-300 text-emerald-800 hover:bg-emerald-100' : 'bg-slate-200 border-slate-300 text-slate-700 hover:bg-slate-300' }}"
                                title="Klik untuk mengubah status soal">
                                <i class="ph-fill {{ $q->is_active ? 'ph-toggle-right text-emerald-600' : 'ph-toggle-left text-slate-500' }} text-lg"></i>
                                {{ $q->is_active ? 'Aktif' : 'Nonaktif' }}
                            </button>
                        </form>

                        <a href="{{ route('admin.questions.edit', $q) }}"
                            class="inline-flex items-center gap-1 rounded-xl bg-amber-100 border border-amber-200 px-3 py-1.5 text-xs font-extrabold text-amber-800 hover:bg-amber-200">
                            <i class="ph-bold ph-pencil-simple"></i> Edit
                        </a>
                        <form action="{{ route('admin.questions.destroy', $q) }}" method="POST"
                            onsubmit="return confirm('Hapus soal ini secara permanen? (Tips: pakai tombol Nonaktif jika hanya ingin menyembunyikan)')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center gap-1 rounded-xl bg-rose-100 border border-rose-200 px-3 py-1.5 text-xs font-extrabold text-rose-700 hover:bg-rose-200 cursor-pointer">
                                <i class="ph-bold ph-trash"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>

                @if($q->narrative_text)
                    <p class="mt-2.5 rounded-xl bg-amber-50/70 border border-amber-100 px-3.5 py-2 text-xs font-semibold text-slate-700 line-clamp-2">
                        {{ $q->narrative_text }}
                    </p>
                @endif

                <div class="mt-2.5 font-bold text-slate-900">{{ $q->question_text }}</div>

                <div class="mt-3 grid gap-2 sm:grid-cols-2 text-xs font-semibold">
                    @foreach(['A', 'B', 'C', 'D'] as $opt)
                        <div class="rounded-lg border px-3 py-1.5 {{ $q->correct_option === $opt ? 'border-emerald-300 bg-emerald-50 text-emerald-900 font-extrabold' : 'border-slate-200 bg-slate-50 text-slate-600' }}">
                            {{ $opt }}. {{ $q->getOptionText($opt) }}
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="rounded-2xl bg-white p-10 text-center border border-slate-200 text-sm font-bold text-slate-400">
                <i class="ph-duotone ph-note-blank text-4xl text-slate-300"></i>
                <p class="mt-2">Belum ada soal yang cocok dengan filter ini.</p>
            </div>
        @endforelse
    </div>

    <div>{{ $questions->links() }}</div>
</div>
@endsection
