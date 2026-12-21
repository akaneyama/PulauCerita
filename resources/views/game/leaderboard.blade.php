@extends('layouts.game')

@section('title', 'Papan Peringkat')

@section('background_layer')
    <div class="pointer-events-none fixed inset-0 z-0 overflow-hidden">
        <img src="{{ asset(\App\Models\GameSetting::activeMap()['file']) }}" alt=""
            class="h-full w-full scale-105 object-cover blur-[6px] opacity-55">
        <div class="absolute inset-0 bg-gradient-to-b from-sky-200/75 via-amber-100/55 to-emerald-100/80"></div>
    </div>
@endsection

@section('content')
@php
    $baseQuery = array_filter([
        'material_id' => $materialId ?? null,
        'stage_id' => $stageId,
        'scope' => $scope,
        'period' => $period,
        'mode' => $mode ?? null,
        'grade' => $grade ?? null,
    ]);
    $periodLabels = [
        'today' => 'Hari Ini',
        'week' => 'Minggu Ini',
        'all' => 'Semua Waktu',
    ];
    $leaderboardDataUrl = route('game.leaderboard.data', $baseQuery);
@endphp

<div class="mx-auto max-w-5xl px-4 pt-5 space-y-5">
    {{-- Header --}}
    <div class="card-game-shadow rounded-3xl bg-white/95 p-5 sm:p-6 border-4 border-white backdrop-blur-md flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3.5">
            <span class="badge-3d flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 text-white">
                <i class="ph-duotone ph-trophy text-3xl"></i>
            </span>
            <div>
                <div class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 border border-amber-200 px-2.5 py-0.5 text-[10px] font-extrabold text-amber-900">
                    <span class="h-2 w-2 rounded-full bg-emerald-500 animate-ping"></span>
                    Live • {{ $periodLabels[$period] ?? 'Hari Ini' }}
                </div>
                <h1 class="mt-1 font-display text-2xl sm:text-3xl font-bold text-slate-900 leading-tight">Papan Peringkat Juara</h1>
                <p class="text-xs font-bold text-slate-500">Urutan: <strong>Skor Tertinggi</strong> dulu, lalu <strong>Waktu Tercepat</strong> jika skor sama.</p>
            </div>
        </div>

        <div class="text-right">
            @if($myRank)
                <div class="rounded-2xl bg-emerald-50 border-2 border-emerald-200 px-4 py-2">
                    <div class="text-[10px] font-extrabold uppercase text-emerald-700">Peringkatmu</div>
                    <div class="font-display text-3xl font-bold text-emerald-700">#{{ $myRank }}</div>
                </div>
            @endif
            <div id="last-updated" class="mt-1 text-[10px] font-bold text-slate-400">Live update tiap 5 dtk</div>
        </div>
    </div>

    {{-- Period Tabs + Filter Bar --}}
    <div class="rounded-3xl bg-white/95 p-4 shadow-md border-2 border-white space-y-3 backdrop-blur-md">
        {{-- Period Tabs --}}
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div class="inline-flex rounded-2xl bg-slate-100 p-1 gap-1">
                @foreach($periodLabels as $pKey => $pLabel)
                    <a href="{{ route('game.leaderboard', array_merge($baseQuery, ['period' => $pKey])) }}"
                        class="inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-extrabold transition {{ $period === $pKey ? 'bg-gradient-to-r from-amber-400 to-orange-500 text-white shadow' : 'text-slate-600 hover:bg-white' }}">
                        <i class="ph-duotone {{ $pKey === 'today' ? 'ph-sun' : ($pKey === 'week' ? 'ph-calendar-blank' : 'ph-infinity') }} text-base"></i>
                        {{ $pLabel }}
                    </a>
                @endforeach
            </div>

            @if($student?->game_session_id)
                <div class="inline-flex rounded-xl bg-sky-50 border border-sky-200 p-1 gap-1">
                    <a href="{{ route('game.leaderboard', array_merge($baseQuery, ['scope' => 'session'])) }}"
                        class="rounded-lg px-3 py-1.5 text-xs font-extrabold {{ $scope === 'session' ? 'bg-sky-600 text-white' : 'text-sky-800' }}">
                        Sesi {{ $student->gameSession?->code }}
                    </a>
                    <a href="{{ route('game.leaderboard', array_merge($baseQuery, ['scope' => 'all'])) }}"
                        class="rounded-lg px-3 py-1.5 text-xs font-extrabold {{ $scope === 'all' ? 'bg-sky-600 text-white' : 'text-sky-800' }}">
                        Semua
                    </a>
                </div>
            @endif
        </div>

        {{-- Secondary Filters: Mode, Grade, Stage, Material --}}
        <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-slate-100">
            {{-- Mode Filter --}}
            <form method="GET" action="{{ route('game.leaderboard') }}" class="flex flex-wrap items-center gap-2 w-full">
                <input type="hidden" name="period" value="{{ $period }}">
                <input type="hidden" name="scope" value="{{ $scope }}">
                @if($materialId)
                    <input type="hidden" name="material_id" value="{{ $materialId }}">
                @endif

                <select name="mode" onchange="this.form.submit()"
                    class="rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-xs font-extrabold text-slate-700 outline-none focus:border-emerald-500">
                    <option value="">Semua Mode</option>
                    <option value="solo" {{ $mode === 'solo' ? 'selected' : '' }}>Solo</option>
                    <option value="group" {{ $mode === 'group' ? 'selected' : '' }}>Kelompok (2 Orang)</option>
                    <option value="online" {{ $mode === 'online' ? 'selected' : '' }}>Online</option>
                </select>

                <select name="grade" onchange="this.form.submit()"
                    class="rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-xs font-extrabold text-slate-700 outline-none focus:border-emerald-500">
                    <option value="">Semua Kelas</option>
                    <option value="4" {{ $grade === '4' ? 'selected' : '' }}>Kelas 4 SD</option>
                    <option value="5" {{ $grade === '5' ? 'selected' : '' }}>Kelas 5 SD</option>
                </select>

                <select name="stage_id" onchange="this.form.submit()"
                    class="rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-xs font-extrabold text-slate-700 outline-none focus:border-emerald-500">
                    <option value="">Semua Stage</option>
                    @foreach($stages as $st)
                        <option value="{{ $st->id }}" {{ (int) $stageId === $st->id ? 'selected' : '' }}>
                            Stage {{ $st->order_number }} — {{ $st->location_name }}
                        </option>
                    @endforeach
                </select>

                @if(isset($materials) && $materials->count() > 1)
                    <select name="material_id" onchange="this.form.submit()"
                        class="rounded-xl border border-violet-300 bg-violet-50 px-3 py-2 text-xs font-extrabold text-violet-900 outline-none">
                        @foreach($materials as $m)
                            <option value="{{ $m->id }}" {{ (int) ($materialId ?? 0) === $m->id ? 'selected' : '' }}>
                                {{ $m->title }}
                            </option>
                        @endforeach
                    </select>
                @endif
            </form>
        </div>
    </div>

    {{-- Top 3 Podium --}}
    <div id="podium-section" class="grid gap-3 sm:grid-cols-3">
        @foreach($rankings->take(3) as $row)
            <div class="rounded-3xl border-4 p-5 text-center shadow-lg {{ $row['rank'] === 1 ? 'border-amber-300 bg-gradient-to-b from-amber-50 to-white' : ($row['rank'] === 2 ? 'border-slate-300 bg-gradient-to-b from-slate-50 to-white' : 'border-orange-300 bg-gradient-to-b from-orange-50 to-white') }}">
                <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-2xl text-white shadow {{ $row['rank'] === 1 ? 'bg-amber-400' : ($row['rank'] === 2 ? 'bg-slate-400' : 'bg-orange-400') }}">
                    <i class="ph-fill {{ $row['rank'] === 1 ? 'ph-crown' : 'ph-medal' }} text-2xl"></i>
                </div>
                <div class="mx-auto mt-2 flex h-16 w-16 items-center justify-center overflow-hidden rounded-2xl {{ $row['student']->avatar_meta['bg'] }} text-3xl shadow-md border-2 border-white">
                    @if($row['student']->avatar_url)
                        <img src="{{ $row['student']->avatar_url }}" alt="{{ $row['student']->avatar_meta['label'] }}" class="h-full w-full object-cover">
                    @else
                        <i class="ph-duotone ph-user text-slate-600"></i>
                    @endif
                </div>
                <div class="mt-2 font-display text-lg font-bold text-slate-900 truncate">{{ $row['student']->display_name }}</div>
                <div class="text-[11px] font-bold text-slate-500">{{ $row['student']->mode_label }} • Kelas {{ $row['student']->grade }}</div>
                <div class="mt-3 flex items-center justify-center gap-2 text-xs font-extrabold">
                    <span class="rounded-xl bg-emerald-100 px-3 py-1 text-emerald-800">Skor {{ $row['score'] }}</span>
                    <span class="inline-flex items-center gap-1 rounded-xl bg-sky-100 px-3 py-1 text-sky-800">
                        <i class="ph-duotone ph-timer"></i> {{ $row['formatted_duration'] }}
                    </span>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Full Ranking List (Mobile Cards + Desktop Table) --}}
    <div class="grid gap-3 md:hidden">
        @forelse($rankings as $row)
            <div class="rounded-2xl border-2 p-3.5 shadow-sm flex items-center gap-3 {{ $student && $row['student']->id === $student->id ? 'border-emerald-400 bg-emerald-50' : 'border-white bg-white/95' }}">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl font-display text-sm font-bold {{ $row['rank'] === 1 ? 'bg-amber-400 text-white' : ($row['rank'] === 2 ? 'bg-slate-400 text-white' : ($row['rank'] === 3 ? 'bg-orange-400 text-white' : 'bg-slate-100 text-slate-700')) }}">
                    #{{ $row['rank'] }}
                </span>
                <span class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-xl {{ $row['student']->avatar_meta['bg'] }}">
                    @if($row['student']->avatar_url)
                        <img src="{{ $row['student']->avatar_url }}" alt="" class="h-full w-full object-cover">
                    @else
                        <i class="ph-duotone ph-user text-slate-600"></i>
                    @endif
                </span>
                <div class="min-w-0 flex-1">
                    <div class="truncate text-sm font-extrabold text-slate-900">{{ $row['student']->display_name }}</div>
                    <div class="text-[11px] font-bold text-slate-500">{{ $row['student']->mode_label }} • Kls {{ $row['student']->grade }} • {{ $row['formatted_duration'] }}</div>
                </div>
                <div class="text-right shrink-0">
                    <div class="font-display text-xl font-bold text-emerald-700">{{ $row['score'] }}</div>
                    <div class="text-[10px] font-extrabold text-amber-500 inline-flex items-center gap-0.5">
                        <i class="ph-fill ph-star"></i> {{ $row['stars'] }}
                    </div>
                </div>
            </div>
        @empty
            <div class="rounded-2xl bg-white/95 p-8 text-center border-2 border-white text-sm font-bold text-slate-400">
                Belum ada juara untuk {{ strtolower($periodLabels[$period] ?? 'hari ini') }}. Yuk jadi yang pertama!
            </div>
        @endforelse
    </div>

    <div class="hidden md:block rounded-3xl bg-white/95 shadow-xl border-2 border-white overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs font-extrabold uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5 text-center w-20">Rank</th>
                        <th class="px-4 py-3.5">Pemain / Kelompok</th>
                        <th class="px-4 py-3.5">Mode</th>
                        <th class="px-4 py-3.5 text-center">Bintang</th>
                        <th class="px-4 py-3.5 text-center">Skor</th>
                        <th class="px-4 py-3.5 text-center">Waktu</th>
                    </tr>
                </thead>
                <tbody id="leaderboard-body" class="divide-y divide-slate-100 font-bold">
                    @forelse($rankings as $row)
                        <tr class="{{ $student && $row['student']->id === $student->id ? 'bg-emerald-50' : 'hover:bg-slate-50' }}">
                            <td class="px-5 py-3 text-center font-display text-base">
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl {{ $row['rank'] === 1 ? 'bg-amber-400 text-white' : ($row['rank'] === 2 ? 'bg-slate-400 text-white' : ($row['rank'] === 3 ? 'bg-orange-400 text-white' : 'bg-slate-100 text-slate-700')) }}">
                                    {{ $row['rank'] }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2.5">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-xl {{ $row['student']->avatar_meta['bg'] }}">
                                        @if($row['student']->avatar_url)
                                            <img src="{{ $row['student']->avatar_url }}" alt="" class="h-full w-full object-cover">
                                        @else
                                            <i class="ph-duotone ph-user text-slate-600"></i>
                                        @endif
                                    </span>
                                    <div>
                                        <div class="text-slate-900">
                                            {{ $row['student']->display_name }}
                                            @if($student && $row['student']->id === $student->id)
                                                <span class="ml-1 rounded bg-emerald-600 px-1.5 py-0.5 text-[9px] text-white">Kamu</span>
                                            @endif
                                        </div>
                                        <div class="text-[11px] text-slate-400">Kelas {{ $row['student']->grade }} • Absen #{{ $row['student']->attendance_number }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $row['student']->mode_label }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center gap-1 text-amber-500">
                                    <i class="ph-fill ph-star"></i> {{ $row['stars'] }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center font-display text-lg text-emerald-700">{{ $row['score'] }}</td>
                            <td class="px-4 py-3 text-center text-xs font-extrabold text-sky-700">
                                <span class="inline-flex items-center gap-1">
                                    <i class="ph-duotone ph-timer"></i> {{ $row['formatted_duration'] }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-sm font-bold text-slate-400">
                                Belum ada juara untuk {{ strtolower($periodLabels[$period] ?? 'hari ini') }}. Yuk jadi yang pertama!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const body = document.getElementById('leaderboard-body');
    const updatedEl = document.getElementById('last-updated');
    const url = @json($leaderboardDataUrl);

    async function refreshBoard() {
        if (!body) return;
        try {
            const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();
            if (updatedEl) updatedEl.textContent = `Diperbarui ${data.updated_at}`;

            if (!data.rankings.length) return;
            body.innerHTML = data.rankings.map((r) => {
                const rankCls = r.rank === 1 ? 'bg-amber-400 text-white' : (r.rank === 2 ? 'bg-slate-400 text-white' : (r.rank === 3 ? 'bg-orange-400 text-white' : 'bg-slate-100 text-slate-700'));
                return `
                    <tr class="${r.is_me ? 'bg-emerald-50' : 'hover:bg-slate-50'}">
                        <td class="px-5 py-3 text-center font-display text-base">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl ${rankCls}">${r.rank}</span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2.5">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-xl ${r.avatar_bg}">${r.avatar_url ? `<img src="${r.avatar_url}" class="h-full w-full object-cover" alt="">` : '<i class="ph-duotone ph-user text-slate-600"></i>'}</span>
                                <div>
                                    <div class="text-slate-900">
                                        ${r.display_name}
                                        ${r.is_me ? '<span class="ml-1 rounded bg-emerald-600 px-1.5 py-0.5 text-[9px] text-white">Kamu</span>' : ''}
                                    </div>
                                    <div class="text-[11px] text-slate-400">Kelas ${r.grade}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-600">${r.mode_label}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="inline-flex items-center gap-1 text-amber-500"><i class="ph-fill ph-star"></i> ${r.stars}</span>
                        </td>
                        <td class="px-4 py-3 text-center font-display text-lg text-emerald-700">${r.score}</td>
                        <td class="px-4 py-3 text-center text-xs font-extrabold text-sky-700">
                            <span class="inline-flex items-center gap-1"><i class="ph-duotone ph-timer"></i> ${r.formatted_duration}</span>
                        </td>
                    </tr>
                `;
            }).join('');
        } catch (e) {}
    }

    setInterval(refreshBoard, 5000);
});
</script>
@endpush
@endsection
