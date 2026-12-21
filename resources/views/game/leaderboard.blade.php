@extends('layouts.game')

@section('title', 'Papan Peringkat')

@section('content')
<div class="mx-auto max-w-5xl px-4 pt-5 space-y-5">
    {{-- Header --}}
    <div class="rounded-3xl bg-white/95 p-6 shadow-xl border-2 border-white flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 px-3 py-0.5 text-[11px] font-extrabold text-amber-800">
                <span class="h-2 w-2 rounded-full bg-emerald-500 animate-ping"></span>
                Live Update Otomatis
            </div>
            <h1 class="mt-2 font-display text-3xl font-bold text-slate-900">🏆 Papan Peringkat Juara</h1>
            <p class="text-xs sm:text-sm font-bold text-slate-500">Diurutkan dari <strong>Skor Tertinggi</strong>, lalu <strong>Waktu Tercepat</strong> jika skor sama!</p>
        </div>

        <div class="text-right">
            @if($myRank)
                <div class="rounded-2xl bg-emerald-50 border-2 border-emerald-200 px-4 py-2">
                    <div class="text-[10px] font-extrabold uppercase text-emerald-700">Peringkatmu</div>
                    <div class="font-display text-3xl font-bold text-emerald-700">#{{ $myRank }}</div>
                </div>
            @endif
            <div id="last-updated" class="mt-1 text-[10px] font-bold text-slate-400">Live</div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2">
            @if(isset($materials) && $materials->count() > 1)
                @foreach($materials as $m)
                    <a href="{{ route('game.leaderboard', ['material_id' => $m->id, 'scope' => $scope]) }}"
                        class="rounded-xl px-3.5 py-2 text-xs font-extrabold transition {{ (int) ($materialId ?? 0) === $m->id ? 'bg-violet-600 text-white shadow' : 'bg-white text-slate-700 hover:bg-slate-100' }}">
                        {{ $m->title }}
                    </a>
                @endforeach
                <span class="w-px bg-slate-300 mx-1 hidden sm:block"></span>
            @endif
            <a href="{{ route('game.leaderboard', array_filter(['material_id' => $materialId ?? null, 'scope' => $scope])) }}"
                class="rounded-xl px-3.5 py-2 text-xs font-extrabold transition {{ !$stageId ? 'bg-slate-900 text-white shadow' : 'bg-white text-slate-700 hover:bg-slate-100' }}">
                Semua Stage
            </a>
            @foreach($stages as $st)
                <a href="{{ route('game.leaderboard', array_filter(['material_id' => $materialId ?? null, 'stage_id' => $st->id, 'scope' => $scope])) }}"
                    class="rounded-xl px-3.5 py-2 text-xs font-extrabold transition {{ $stageId === $st->id ? 'bg-slate-900 text-white shadow' : 'bg-white text-slate-700 hover:bg-slate-100' }}">
                    {{ $st->icon_emoji }} S{{ $st->order_number }}
                </a>
            @endforeach
        </div>

        @if($student?->game_session_id)
            <div class="flex gap-1.5 rounded-xl bg-white p-1 shadow-sm border border-slate-200">
                <a href="{{ route('game.leaderboard', ['stage_id' => $stageId, 'scope' => 'session']) }}"
                    class="rounded-lg px-3 py-1.5 text-xs font-extrabold {{ $scope === 'session' ? 'bg-sky-500 text-white' : 'text-slate-600' }}">
                    Sesi {{ $student->gameSession?->code }}
                </a>
                <a href="{{ route('game.leaderboard', ['stage_id' => $stageId, 'scope' => 'all']) }}"
                    class="rounded-lg px-3 py-1.5 text-xs font-extrabold {{ $scope === 'all' ? 'bg-sky-500 text-white' : 'text-slate-600' }}">
                    Semua Pemain
                </a>
            </div>
        @endif
    </div>

    {{-- Top 3 Podium --}}
    <div id="podium-section" class="grid gap-3 sm:grid-cols-3">
        @foreach($rankings->take(3) as $row)
            <div class="rounded-3xl border-4 p-5 text-center shadow-lg {{ $row['rank'] === 1 ? 'border-amber-300 bg-gradient-to-b from-amber-50 to-white' : ($row['rank'] === 2 ? 'border-slate-300 bg-gradient-to-b from-slate-50 to-white' : 'border-orange-300 bg-gradient-to-b from-orange-50 to-white') }}">
                <div class="text-4xl">{{ $row['rank'] === 1 ? '🥇' : ($row['rank'] === 2 ? '🥈' : '🥉') }}</div>
                <div class="mx-auto mt-2 flex h-16 w-16 items-center justify-center overflow-hidden rounded-2xl {{ $row['student']->avatar_meta['bg'] }} text-3xl shadow-md border-2 border-white">
                    @if($row['student']->avatar_url)
                        <img src="{{ $row['student']->avatar_url }}" alt="{{ $row['student']->avatar_meta['label'] }}" class="h-full w-full object-cover">
                    @else
                        {{ $row['student']->avatar_meta['emoji'] }}
                    @endif
                </div>
                <div class="mt-2 font-display text-lg font-bold text-slate-900 truncate">{{ $row['student']->display_name }}</div>
                <div class="text-[11px] font-bold text-slate-500">{{ $row['student']->mode_emoji }} {{ $row['student']->mode_label }} • Kelas {{ $row['student']->grade }}</div>
                <div class="mt-3 flex items-center justify-center gap-3 text-sm font-extrabold">
                    <span class="rounded-xl bg-emerald-100 px-3 py-1 text-emerald-800">Skor {{ $row['score'] }}</span>
                    <span class="rounded-xl bg-sky-100 px-3 py-1 text-sky-800">⏱️ {{ $row['formatted_duration'] }}</span>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Full Ranking Table --}}
    <div class="rounded-3xl bg-white shadow-xl border-2 border-white overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs font-extrabold uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5 text-center w-20">Rank</th>
                        <th class="px-4 py-3.5">Pemain / Kelompok</th>
                        <th class="px-4 py-3.5">Mode</th>
                        <th class="px-4 py-3.5 text-center">Bintang</th>
                        <th class="px-4 py-3.5 text-center">Skor</th>
                        <th class="px-4 py-3.5 text-center">⏱️ Waktu</th>
                    </tr>
                </thead>
                <tbody id="leaderboard-body" class="divide-y divide-slate-100 font-bold">
                    @forelse($rankings as $row)
                        <tr class="{{ $student && $row['student']->id === $student->id ? 'bg-emerald-50' : 'hover:bg-slate-50' }}">
                            <td class="px-5 py-3 text-center font-display text-lg">
                                @if($row['rank'] === 1) 🥇
                                @elseif($row['rank'] === 2) 🥈
                                @elseif($row['rank'] === 3) 🥉
                                @else #{{ $row['rank'] }}
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2.5">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-xl {{ $row['student']->avatar_meta['bg'] }} text-xl">
                                        @if($row['student']->avatar_url)
                                            <img src="{{ $row['student']->avatar_url }}" alt="" class="h-full w-full object-cover">
                                        @else
                                            {{ $row['student']->avatar_meta['emoji'] }}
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
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $row['student']->mode_emoji }} {{ $row['student']->mode_label }}</td>
                            <td class="px-4 py-3 text-center text-amber-500">⭐ {{ $row['stars'] }}</td>
                            <td class="px-4 py-3 text-center font-display text-lg text-emerald-700">{{ $row['score'] }}</td>
                            <td class="px-4 py-3 text-center text-xs font-extrabold text-sky-700">{{ $row['formatted_duration'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-sm font-bold text-slate-400">
                                Belum ada pemain yang menyelesaikan kuis. Yuk jadi yang pertama!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
@php
    $leaderboardDataUrl = route('game.leaderboard.data', array_filter([
        'material_id' => $materialId ?? null,
        'stage_id' => $stageId,
        'scope' => $scope,
    ]));
@endphp
<script>
document.addEventListener('DOMContentLoaded', () => {
    const body = document.getElementById('leaderboard-body');
    const updatedEl = document.getElementById('last-updated');
    const url = @json($leaderboardDataUrl);

    async function refreshBoard() {
        try {
            const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();
            updatedEl.textContent = `Diperbarui ${data.updated_at}`;

            if (!data.rankings.length) return;
            body.innerHTML = data.rankings.map((r) => {
                const medal = r.rank === 1 ? '🥇' : (r.rank === 2 ? '🥈' : (r.rank === 3 ? '🥉' : `#${r.rank}`));
                return `
                    <tr class="${r.is_me ? 'bg-emerald-50' : 'hover:bg-slate-50'}">
                        <td class="px-5 py-3 text-center font-display text-lg">${medal}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2.5">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-xl ${r.avatar_bg} text-xl">${r.avatar_url ? `<img src="${r.avatar_url}" class="h-full w-full object-cover" alt="">` : r.avatar_emoji}</span>
                                <div>
                                    <div class="text-slate-900">
                                        ${r.display_name}
                                        ${r.is_me ? '<span class="ml-1 rounded bg-emerald-600 px-1.5 py-0.5 text-[9px] text-white">Kamu</span>' : ''}
                                    </div>
                                    <div class="text-[11px] text-slate-400">Kelas ${r.grade}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-600">${r.mode_emoji} ${r.mode_label}</td>
                        <td class="px-4 py-3 text-center text-amber-500">⭐ ${r.stars}</td>
                        <td class="px-4 py-3 text-center font-display text-lg text-emerald-700">${r.score}</td>
                        <td class="px-4 py-3 text-center text-xs font-extrabold text-sky-700">${r.formatted_duration}</td>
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
