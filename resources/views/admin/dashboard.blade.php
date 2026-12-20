@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('header', 'Ringkasan Penelitian & Game')
@section('subheader', 'Pantau progres siswa, statistik nilai, dan performa setiap stage')

@section('content')
@php
    $totalStarsCount = max(1, ($starDistribution[3] ?? 0) + ($starDistribution[2] ?? 0) + ($starDistribution[1] ?? 0));
@endphp
<div class="space-y-6">
    {{-- KPI Cards --}}
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl bg-white p-5 shadow-sm border border-slate-200/90 hover:border-sky-300 transition">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <div class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Total Siswa / Tim</div>
                    <div class="mt-1.5 font-display text-3xl font-bold text-slate-900">{{ $totalStudents }}</div>
                    <div class="mt-1 text-xs font-bold text-slate-500">{{ $totalSessions }} sesi ruang online</div>
                </div>
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-sky-100 text-sky-600">
                    <i class="ph-duotone ph-student text-2xl"></i>
                </span>
            </div>
        </div>

        <div class="rounded-2xl bg-white p-5 shadow-sm border border-slate-200/90 hover:border-violet-300 transition">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <div class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Bank Soal</div>
                    <div class="mt-1.5 font-display text-3xl font-bold text-slate-900">{{ $totalQuestions }}</div>
                    <div class="mt-1 text-xs font-bold text-slate-500">Tersebar di {{ $totalStages }} stage</div>
                </div>
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-100 text-violet-600">
                    <i class="ph-duotone ph-note-pencil text-2xl"></i>
                </span>
            </div>
        </div>

        <div class="rounded-2xl bg-white p-5 shadow-sm border border-slate-200/90 hover:border-emerald-300 transition">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <div class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Rata-rata Skor</div>
                    <div class="mt-1.5 font-display text-3xl font-bold text-emerald-600">{{ $avgScore }}</div>
                    <div class="mt-1 text-xs font-bold text-slate-500">Max {{ $highestScore }} • Min {{ $lowestScore }}</div>
                </div>
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                    <i class="ph-duotone ph-chart-bar text-2xl"></i>
                </span>
            </div>
        </div>

        <div class="rounded-2xl bg-white p-5 shadow-sm border border-slate-200/90 hover:border-amber-300 transition">
            <div class="flex items-center justify-between gap-2 mb-2.5">
                <div class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Distribusi Bintang</div>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-100 text-amber-500">
                    <i class="ph-fill ph-star text-lg"></i>
                </span>
            </div>
            <div class="space-y-1.5 text-[11px] font-extrabold text-slate-600">
                @foreach([3 => ['label' => '3 Bintang', 'color' => 'bg-amber-400'], 2 => ['label' => '2 Bintang', 'color' => 'bg-sky-400'], 1 => ['label' => '1 Bintang', 'color' => 'bg-slate-300']] as $stNum => $meta)
                    @php
                        $cnt = $starDistribution[$stNum] ?? 0;
                        $pct = round(($cnt / $totalStarsCount) * 100);
                    @endphp
                    <div class="flex items-center gap-2">
                        <span class="w-16 text-slate-600">{{ $meta['label'] }}</span>
                        <div class="h-2 flex-1 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full {{ $meta['color'] }}" style="width: {{ $pct }}%"></div>
                        </div>
                        <span class="w-5 text-right text-slate-800">{{ $cnt }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Stage Performance Visual Bars + Hardest Questions --}}
    <div class="grid gap-6 lg:grid-cols-12">
        <div class="lg:col-span-7 rounded-2xl bg-white p-5 shadow-sm border border-slate-200/90">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-display text-lg font-bold text-slate-900 flex items-center gap-2">
                    <i class="ph-duotone ph-flag-banner text-2xl text-emerald-600"></i>
                    Performa Rata-rata Tiap Stage
                </h2>
                <a href="{{ route('admin.stages.index') }}" class="text-xs font-extrabold text-emerald-600 hover:underline inline-flex items-center gap-1">
                    Kelola Stage <i class="ph-bold ph-arrow-right"></i>
                </a>
            </div>
            <div class="space-y-3">
                @foreach($stages as $row)
                    @php
                        $st = $row['stage'];
                        $stageIcon = $st->video_type !== 'none' || $st->order_number === 1
                            ? 'ph-film-reel'
                            : ($st->order_number === 2 ? 'ph-book-open-text' : 'ph-trophy');
                    @endphp
                    <div class="rounded-xl border border-slate-200 bg-slate-50/60 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-2.5">
                            <div class="flex items-center gap-3">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white border border-slate-200 text-emerald-600 shadow-sm">
                                    <i class="ph-duotone {{ $stageIcon }} text-xl"></i>
                                </span>
                                <div>
                                    <div class="text-[10px] font-extrabold uppercase text-slate-400">Stage {{ $st->order_number }} • {{ $st->location_name }}</div>
                                    <div class="text-sm font-bold text-slate-900">{{ $st->title }}</div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2.5 text-right">
                                <span class="rounded-lg bg-emerald-100 px-2.5 py-1 font-display text-sm font-bold text-emerald-800">
                                    Avg {{ $row['avg_score'] }}
                                </span>
                                <span class="text-xs font-extrabold text-slate-500">{{ $row['attempts_count'] }} main</span>
                            </div>
                        </div>
                        <div class="h-2.5 w-full overflow-hidden rounded-full bg-slate-200">
                            <div class="h-full rounded-full bg-gradient-to-r from-emerald-400 to-teal-500 transition-all"
                                style="width: {{ min(100, max(0, $row['avg_score'])) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-5 rounded-2xl bg-white p-5 shadow-sm border border-slate-200/90">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-display text-lg font-bold text-slate-900 flex items-center gap-2">
                    <i class="ph-duotone ph-flask text-2xl text-rose-500"></i>
                    Soal Paling Menantang
                </h2>
                <a href="{{ route('admin.reports.item-analysis') }}" class="text-xs font-extrabold text-emerald-600 hover:underline inline-flex items-center gap-1">
                    Detail <i class="ph-bold ph-arrow-right"></i>
                </a>
            </div>
            @if($hardestQuestions->isEmpty())
                <div class="rounded-xl bg-slate-50 border border-dashed border-slate-200 p-10 text-center">
                    <i class="ph-duotone ph-chart-line text-4xl text-slate-300"></i>
                    <p class="mt-2 text-sm font-bold text-slate-400">Belum ada data jawaban siswa.</p>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($hardestQuestions as $item)
                        <div class="rounded-xl border border-slate-200 p-3">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <span class="rounded bg-slate-100 px-2 py-0.5 text-[10px] font-extrabold text-slate-600">
                                    {{ $item->question?->stage?->location_name ?? 'Stage' }}
                                </span>
                                <span class="text-xs font-extrabold {{ $item->accuracy < 50 ? 'text-rose-600' : 'text-amber-600' }}">
                                    {{ $item->accuracy }}% benar
                                </span>
                            </div>
                            <p class="text-xs font-bold text-slate-700 line-clamp-2">{{ $item->question?->question_text }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Recent Attempts Table --}}
    <div class="rounded-2xl bg-white shadow-sm border border-slate-200/90 overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 border-b border-slate-200">
            <h2 class="font-display text-lg font-bold text-slate-900 flex items-center gap-2">
                <i class="ph-duotone ph-clock-counter-clockwise text-2xl text-sky-600"></i>
                Aktivitas Bermain Terbaru
            </h2>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.reports.export') }}"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-3.5 py-2 text-xs font-extrabold text-white hover:bg-emerald-700 transition">
                    <i class="ph-bold ph-download-simple text-sm"></i> Export CSV
                </a>
                <a href="{{ route('admin.reports.index') }}"
                    class="inline-flex items-center gap-1 rounded-xl bg-slate-100 px-3.5 py-2 text-xs font-extrabold text-slate-700 hover:bg-slate-200 transition">
                    Semua Rekap <i class="ph-bold ph-arrow-right"></i>
                </a>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs font-extrabold uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Siswa / Tim</th>
                        <th class="px-4 py-3">Kelas / Sesi</th>
                        <th class="px-4 py-3">Stage</th>
                        <th class="px-4 py-3">Skor &amp; Waktu</th>
                        <th class="px-4 py-3">Bintang</th>
                        <th class="px-4 py-3">Waktu Main</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-semibold">
                    @forelse($recentAttempts as $att)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3 font-bold text-slate-900">
                                <a href="{{ route('admin.reports.student', $att->student) }}" class="hover:text-emerald-600 hover:underline">
                                    {{ $att->student->display_name }}
                                </a>
                                <span class="ml-1 rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-bold text-slate-600">{{ $att->student->mode_label }}</span>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <span class="rounded bg-sky-100 px-2 py-0.5 font-extrabold text-sky-800">Kls {{ $att->student->grade }}</span>
                                <span class="ml-1 text-slate-500">{{ $att->student->gameSession?->code ?? 'UMUM' }}</span>
                            </td>
                            <td class="px-4 py-3 text-xs font-bold text-slate-700">
                                S{{ $att->stage->order_number }} — {{ $att->stage->location_name }}
                            </td>
                            <td class="px-4 py-3 font-display font-bold text-emerald-700">
                                {{ $att->score }}
                                <span class="ml-1 inline-flex items-center gap-0.5 text-[10px] font-bold text-sky-600">
                                    <i class="ph-duotone ph-timer"></i> {{ $att->formatted_duration }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @for($i = 1; $i <= 3; $i++)
                                    <i class="ph-fill ph-star {{ $i <= $att->stars ? 'text-amber-400' : 'text-slate-200' }}"></i>
                                @endfor
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-400">{{ $att->completed_at?->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-sm font-bold text-slate-400">
                                Belum ada siswa yang menyelesaikan kuis.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
