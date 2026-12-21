@extends('layouts.admin')

@section('title', 'Kelola Stage & Peta')
@section('header', 'Kelola Stage & Peta Petualangan')
@section('subheader', 'Atur posisi pin (tap di peta), jalur belok-belok, video stimulus, dan cerita bacaan')

@section('content')
<div class="space-y-5">
    @if(isset($materials) && $materials->count() > 1)
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.stages.index') }}"
                class="inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-extrabold transition {{ !$materialId ? 'bg-slate-900 text-white shadow' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }}">
                <i class="ph-duotone ph-books text-base"></i> Semua Materi
            </a>
            @foreach($materials as $m)
                <a href="{{ route('admin.stages.index', ['material_id' => $m->id]) }}"
                    class="inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-extrabold transition {{ $materialId === $m->id ? 'bg-emerald-600 text-white shadow' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }}">
                    <span>{{ $m->title }}</span>
                    <span class="rounded-full px-2 py-0.5 text-[10px] {{ $materialId === $m->id ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $m->stages_count }}</span>
                </a>
            @endforeach
        </div>
    @endif

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="text-sm font-bold text-slate-600">Total <strong>{{ $stages->count() }}</strong> stage terdaftar di peta</div>
        <a href="{{ route('admin.stages.create', $materialId ? ['material_id' => $materialId] : []) }}"
            class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-extrabold text-white shadow hover:bg-emerald-700 transition">
            <i class="ph-bold ph-plus"></i> Tambah Stage Baru
        </a>
    </div>

    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        @foreach($stages as $stage)
            @php
                $activeCount = $stage->questions()->where('is_active', true)->count();
                $isLow = $activeCount < $stage->question_count;
                $stageIcon = $stage->video_type !== 'none' || $stage->order_number === 1
                    ? 'ph-film-reel'
                    : ($stage->order_number === 2 ? 'ph-book-open-text' : 'ph-trophy');
                $iconBg = $stage->order_number === 1
                    ? 'bg-emerald-100 text-emerald-600'
                    : ($stage->order_number === 2 ? 'bg-sky-100 text-sky-600' : 'bg-violet-100 text-violet-600');
            @endphp
            <div class="rounded-2xl bg-white p-5 shadow-sm border border-slate-200 hover:border-emerald-300 hover:shadow-md transition flex flex-col">
                <div class="flex items-start justify-between gap-2">
                    <div class="flex items-center gap-3">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $iconBg }}">
                            <i class="ph-duotone {{ $stageIcon }} text-2xl"></i>
                        </span>
                        <div>
                            <div class="text-[11px] font-extrabold uppercase text-slate-400">Stage {{ $stage->order_number }} • {{ $stage->location_name }}</div>
                            <h3 class="font-display text-lg font-bold text-slate-900 leading-tight">{{ $stage->title }}</h3>
                        </div>
                    </div>
                    <span class="rounded-full px-2.5 py-0.5 text-[10px] font-extrabold {{ $stage->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                        {{ $stage->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>

                <p class="mt-3 text-xs font-semibold text-slate-600 flex-1">{{ $stage->description }}</p>

                <div class="mt-4 grid grid-cols-2 gap-2 rounded-xl bg-slate-50 border border-slate-100 p-3 text-xs font-bold text-slate-600">
                    <div>Soal Aktif: <span class="{{ $isLow ? 'text-amber-600' : 'text-emerald-700' }}">{{ $activeCount }}/{{ $stage->questions_count }}</span></div>
                    <div>Tarik/Kuis: <span class="text-slate-900">{{ $stage->question_count }} acak</span></div>
                    <div>Video: <span class="uppercase text-sky-700">{{ $stage->video_type }}</span></div>
                    <div>Posisi Peta: <span class="text-slate-900">{{ $stage->map_x }}%, {{ $stage->map_y }}%</span></div>
                </div>

                @if($isLow)
                    <div class="mt-2.5 flex items-center gap-1.5 rounded-lg bg-amber-50 border border-amber-200 px-2.5 py-1.5 text-[11px] font-bold text-amber-800">
                        <i class="ph-fill ph-warning text-amber-500"></i>
                        Jumlah soal aktif kurang dari target {{ $stage->question_count }} soal/kuis.
                    </div>
                @endif

                <div class="mt-4 flex items-center justify-between gap-2 border-t border-slate-100 pt-3">
                    <a href="{{ route('admin.questions.index', ['stage_id' => $stage->id]) }}"
                        class="inline-flex items-center gap-1 text-xs font-extrabold text-sky-600 hover:underline">
                        <i class="ph-duotone ph-note-pencil text-base"></i> Kelola Soal ({{ $activeCount }})
                    </a>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.stages.edit', $stage) }}"
                            class="inline-flex items-center gap-1 rounded-lg bg-amber-100 border border-amber-200 px-3 py-1.5 text-xs font-extrabold text-amber-800 hover:bg-amber-200">
                            <i class="ph-bold ph-map-pin"></i> Edit
                        </a>
                        <form action="{{ route('admin.stages.destroy', $stage) }}" method="POST"
                            onsubmit="return confirm('Hapus stage ini beserta seluruh soal di dalamnya?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center gap-1 rounded-lg bg-rose-100 border border-rose-200 px-2.5 py-1.5 text-xs font-extrabold text-rose-700 hover:bg-rose-200 cursor-pointer" title="Hapus Stage">
                                <i class="ph-bold ph-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div>{{ $stages->links() }}</div>
</div>
@endsection
