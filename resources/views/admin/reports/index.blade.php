@extends('layouts.admin')

@section('title', 'Rekap Nilai Siswa')
@section('header', 'Rekap Nilai & Progres Siswa')
@section('subheader', 'Filter berdasarkan tema materi, sesi online, kelas, atau mode main lalu unduh CSV untuk Excel')

@section('content')
<div class="space-y-5">
    {{-- Responsive Filters + Export --}}
    <div class="rounded-2xl bg-white p-4 shadow-sm border border-slate-200 space-y-3">
        <form method="GET" class="grid gap-2 sm:grid-cols-2 lg:flex lg:flex-wrap lg:items-center">
            @if(isset($materials) && $materials->count() > 1)
                <select name="material_id" class="w-full lg:w-auto rounded-xl border border-slate-300 px-3 py-2 text-xs font-bold">
                    <option value="">Semua Tema Materi</option>
                    @foreach($materials as $m)
                        <option value="{{ $m->id }}" {{ (int) ($materialId ?? 0) === $m->id ? 'selected' : '' }}>
                            {{ $m->title }}
                        </option>
                    @endforeach
                </select>
            @endif

            <select name="session_id" class="w-full lg:w-auto rounded-xl border border-slate-300 px-3 py-2 text-xs font-bold">
                <option value="">Semua Sesi</option>
                <option value="none" {{ $sessionId === 'none' ? 'selected' : '' }}>Tanpa Kode Sesi (Umum)</option>
                @foreach($sessions as $s)
                    <option value="{{ $s->id }}" {{ (string) $sessionId === (string) $s->id ? 'selected' : '' }}>
                        {{ $s->code }} — {{ $s->name }}
                    </option>
                @endforeach
            </select>

            <select name="grade" class="w-full lg:w-auto rounded-xl border border-slate-300 px-3 py-2 text-xs font-bold">
                <option value="">Semua Kelas</option>
                <option value="4" {{ $grade === '4' ? 'selected' : '' }}>Kelas 4</option>
                <option value="5" {{ $grade === '5' ? 'selected' : '' }}>Kelas 5</option>
            </select>

            <select name="mode" class="w-full lg:w-auto rounded-xl border border-slate-300 px-3 py-2 text-xs font-bold">
                <option value="">Semua Mode</option>
                <option value="solo" {{ ($mode ?? '') === 'solo' ? 'selected' : '' }}>Solo</option>
                <option value="group" {{ ($mode ?? '') === 'group' ? 'selected' : '' }}>Kelompok</option>
                <option value="online" {{ ($mode ?? '') === 'online' ? 'selected' : '' }}>Online</option>
            </select>

            <div class="relative w-full sm:col-span-2 lg:w-52">
                <i class="ph-bold ph-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama siswa..."
                    class="w-full rounded-xl border border-slate-300 pl-8 pr-3 py-2 text-xs font-bold">
            </div>

            <div class="flex gap-2 sm:col-span-2 lg:ml-auto">
                <button type="submit" class="flex-1 lg:flex-none inline-flex items-center justify-center gap-1 rounded-xl bg-slate-800 px-4 py-2 text-xs font-extrabold text-white cursor-pointer hover:bg-slate-700">
                    <i class="ph-bold ph-funnel"></i> Filter
                </button>
                <a href="{{ route('admin.reports.export', array_filter(['material_id' => $materialId ?? null, 'session_id' => $sessionId, 'grade' => $grade, 'mode' => $mode ?? null])) }}"
                    class="flex-1 lg:flex-none inline-flex items-center justify-center gap-1.5 rounded-xl bg-emerald-600 px-4 py-2 text-xs font-extrabold text-white shadow hover:bg-emerald-700 transition whitespace-nowrap">
                    <i class="ph-bold ph-download-simple text-sm"></i> Export CSV
                </a>
            </div>
        </form>
    </div>

    {{-- Mobile Card List --}}
    <div class="grid gap-3 lg:hidden">
        @forelse($students as $student)
            @php $scores = []; @endphp
            <div class="rounded-2xl bg-white p-4 shadow-sm border border-slate-200 space-y-3">
                <div class="flex items-start justify-between gap-2">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-xl {{ $student->avatar_meta['bg'] }}">
                            @if($student->avatar_url)
                                <img src="{{ $student->avatar_url }}" alt="" class="h-full w-full object-cover">
                            @else
                                <i class="ph-duotone ph-user text-slate-600 text-lg"></i>
                            @endif
                        </span>
                        <div class="min-w-0">
                            <div class="font-bold text-slate-900 truncate">{{ $student->display_name }}</div>
                            <div class="flex flex-wrap items-center gap-1.5 text-[10px] font-bold text-slate-500 mt-0.5">
                                <span class="rounded bg-sky-100 px-1.5 py-0.5 text-sky-800">Kls {{ $student->grade }} #{{ $student->attendance_number }}</span>
                                <span class="rounded bg-slate-100 px-1.5 py-0.5 text-slate-600">{{ $student->mode_label }}</span>
                                <span class="text-slate-400">{{ $student->gameSession?->code ?? 'UMUM' }}</span>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('admin.reports.student', $student) }}"
                        class="shrink-0 inline-flex items-center gap-1 rounded-lg bg-slate-100 px-2.5 py-1.5 text-xs font-extrabold text-slate-700">
                        <i class="ph-bold ph-eye"></i> Detail
                    </a>
                </div>

                <div class="grid grid-cols-3 gap-2">
                    @foreach($stages as $st)
                        @php
                            $best = $student->bestAttemptForStage($st->id);
                            if ($best) { $scores[] = $best->score; }
                        @endphp
                        <div class="rounded-xl bg-slate-50 border border-slate-100 p-2 text-center text-xs">
                            <div class="text-[10px] font-extrabold text-slate-400">S{{ $st->order_number }}</div>
                            @if($best)
                                <div class="font-display text-base font-bold text-slate-900 leading-tight">{{ $best->score }}</div>
                                <div class="text-[10px] text-sky-600 font-bold">{{ $best->formatted_duration }}</div>
                            @else
                                <div class="text-slate-300 font-bold">-</div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="flex items-center justify-between border-t border-slate-100 pt-2 text-xs font-bold">
                    <span class="text-slate-500">Rata-rata Skor</span>
                    <span class="font-display text-lg font-bold text-emerald-700">
                        {{ count($scores) > 0 ? round(array_sum($scores) / count($scores), 1) : '-' }}
                    </span>
                </div>
            </div>
        @empty
            <div class="rounded-2xl bg-white p-8 text-center border border-slate-200 text-sm font-bold text-slate-400">
                Belum ada data siswa.
            </div>
        @endforelse
    </div>

    {{-- Desktop Table --}}
    <div class="hidden lg:block rounded-2xl bg-white shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs font-extrabold uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Siswa / Kelompok</th>
                        <th class="px-4 py-3">Kelas / Absen</th>
                        <th class="px-4 py-3">Sesi</th>
                        @foreach($stages as $st)
                            <th class="px-3 py-3 text-center">S{{ $st->order_number }}</th>
                        @endforeach
                        <th class="px-4 py-3 text-center">Rata-rata</th>
                        <th class="px-4 py-3 text-right">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-semibold">
                    @forelse($students as $student)
                        @php $scores = []; @endphp
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3 font-bold text-slate-900">
                                <div class="flex items-center gap-2.5">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center overflow-hidden rounded-lg {{ $student->avatar_meta['bg'] }}">
                                        @if($student->avatar_url)
                                            <img src="{{ $student->avatar_url }}" alt="" class="h-full w-full object-cover">
                                        @else
                                            <i class="ph-duotone ph-user text-slate-600"></i>
                                        @endif
                                    </span>
                                    <div>
                                        <div>{{ $student->display_name }}</div>
                                        <span class="inline-flex items-center gap-1 rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-bold text-slate-600">
                                            <i class="ph-duotone {{ $student->play_mode === 'online' ? 'ph-broadcast' : ($student->play_mode === 'group' ? 'ph-users-three' : 'ph-user') }}"></i>
                                            {{ $student->mode_label }}
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <span class="rounded bg-sky-100 px-2 py-0.5 font-extrabold text-sky-800">Kls {{ $student->grade }}</span>
                                <span class="ml-1 text-slate-500">#{{ $student->attendance_number }}</span>
                            </td>
                            <td class="px-4 py-3 text-xs font-bold text-slate-600">
                                {{ $student->gameSession?->code ?? ($student->session_code_input ?: 'UMUM') }}
                            </td>
                            @foreach($stages as $st)
                                @php
                                    $best = $student->bestAttemptForStage($st->id);
                                    if ($best) { $scores[] = $best->score; }
                                @endphp
                                <td class="px-3 py-3 text-center text-xs whitespace-nowrap">
                                    @if($best)
                                        <div class="font-display font-bold text-slate-900">{{ $best->score }}</div>
                                        <div class="leading-none">
                                            @for($i = 1; $i <= 3; $i++)
                                                <i class="ph-fill ph-star {{ $i <= $best->stars ? 'text-amber-400' : 'text-slate-200' }}"></i>
                                            @endfor
                                        </div>
                                        <div class="text-[10px] text-sky-600 mt-0.5">{{ $best->formatted_duration }}</div>
                                    @else
                                        <span class="text-slate-300">-</span>
                                    @endif
                                </td>
                            @endforeach
                            <td class="px-4 py-3 text-center font-display font-bold text-emerald-700">
                                {{ count($scores) > 0 ? round(array_sum($scores) / count($scores), 1) : '-' }}
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('admin.reports.student', $student) }}"
                                    class="inline-flex items-center gap-1 rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-extrabold text-slate-700 hover:bg-slate-200">
                                    <i class="ph-bold ph-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ 5 + $stages->count() }}" class="px-5 py-10 text-center text-sm font-bold text-slate-400">
                                Belum ada data siswa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $students->links() }}</div>
</div>
@endsection
