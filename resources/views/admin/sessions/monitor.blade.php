@extends('layouts.admin')

@section('title', 'Monitor Live — ' . $gameSession->code)
@section('header', 'Monitor Live: ' . $gameSession->name)
@section('subheader', 'Tampilan ramah proyektor — kode ruang, peserta bergabung, dan peringkat sesi secara langsung')

@section('content')
@php
    $monitorDataUrl = route('admin.sessions.monitor.data', array_filter([
        'gameSession' => $gameSession->id,
        'stage_id' => $stageId,
    ]));
@endphp

<div class="space-y-5">
    {{-- Top Projector Banner: Big Session Code + Quick Controls --}}
    <div class="rounded-3xl bg-gradient-to-br from-slate-900 via-sky-950 to-emerald-950 p-5 sm:p-7 text-white shadow-xl">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">
            <div class="space-y-2">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/20 border border-emerald-400/40 px-3 py-1 text-[11px] font-extrabold text-emerald-300">
                        <span class="h-2 w-2 rounded-full bg-emerald-400 animate-ping"></span>
                        LIVE • Update otomatis tiap 3 detik
                    </span>
                    <span class="rounded-full px-2.5 py-1 text-[10px] font-extrabold {{ $gameSession->is_active ? 'bg-sky-500/20 text-sky-200 border border-sky-400/30' : 'bg-rose-500/20 text-rose-200 border border-rose-400/30' }}">
                        {{ $gameSession->is_active ? 'Ruang Terbuka' : 'Ruang Ditutup' }}
                    </span>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <span class="text-xs font-extrabold uppercase tracking-widest text-slate-300">Kode Ruang:</span>
                    <span id="session-code-text" class="rounded-2xl bg-amber-400 px-5 py-2 font-mono text-2xl sm:text-4xl font-black tracking-widest text-slate-950 shadow-lg">
                        {{ $gameSession->code }}
                    </span>
                    <button type="button" id="copy-code-btn"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-white/15 hover:bg-white/25 border border-white/25 px-3.5 py-2 text-xs font-extrabold text-white transition cursor-pointer">
                        <i class="ph-bold ph-copy"></i> Salin
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-2.5 sm:gap-3 text-center">
                <div class="rounded-2xl bg-white/10 border border-white/15 px-3.5 py-3">
                    <div class="text-[10px] font-extrabold uppercase text-sky-200">Bergabung</div>
                    <div id="stat-joined" class="font-display text-2xl sm:text-3xl font-bold">{{ $snapshot['total_joined'] }}</div>
                </div>
                <div class="rounded-2xl bg-white/10 border border-white/15 px-3.5 py-3">
                    <div class="text-[10px] font-extrabold uppercase text-emerald-200">Selesai</div>
                    <div id="stat-finished" class="font-display text-2xl sm:text-3xl font-bold text-emerald-300">{{ $snapshot['total_finished'] }}</div>
                </div>
                <div class="rounded-2xl bg-white/10 border border-white/15 px-3.5 py-3">
                    <div class="text-[10px] font-extrabold uppercase text-amber-200">Rata-rata</div>
                    <div id="stat-avg" class="font-display text-2xl sm:text-3xl font-bold text-amber-300">{{ $snapshot['avg_score'] }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Actions & Stage Filter --}}
    <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-white p-4 shadow-sm border border-slate-200">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.sessions.index') }}"
                class="inline-flex items-center gap-1 rounded-xl bg-slate-100 px-3 py-2 text-xs font-extrabold text-slate-700 hover:bg-slate-200">
                <i class="ph-bold ph-arrow-left"></i> Kembali
            </a>

            <a href="{{ route('admin.sessions.monitor', $gameSession) }}"
                class="rounded-xl px-3 py-2 text-xs font-extrabold transition {{ !$stageId ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Semua Stage
            </a>
            @foreach($stages as $st)
                <a href="{{ route('admin.sessions.monitor', ['gameSession' => $gameSession->id, 'stage_id' => $st->id]) }}"
                    class="rounded-xl px-3 py-2 text-xs font-extrabold transition {{ (int) $stageId === $st->id ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    S{{ $st->order_number }} — {{ $st->location_name }}
                </a>
            @endforeach
        </div>

        <div class="flex items-center gap-2">
            <span id="monitor-updated" class="text-[11px] font-bold text-slate-400">Diperbarui {{ $snapshot['updated_at'] }}</span>
            <a href="{{ route('admin.reports.export', ['session_id' => $gameSession->id]) }}"
                class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-3.5 py-2 text-xs font-extrabold text-white hover:bg-emerald-700 transition">
                <i class="ph-bold ph-download-simple"></i> Export CSV
            </a>
        </div>
    </div>

    {{-- Top 3 Podium --}}
    <div id="monitor-podium" class="grid gap-3 sm:grid-cols-3">
        @foreach(array_slice($snapshot['rankings'], 0, 3) as $row)
            <div class="rounded-3xl border-4 p-5 text-center shadow-md {{ $row['rank'] === 1 ? 'border-amber-300 bg-gradient-to-b from-amber-50 to-white' : ($row['rank'] === 2 ? 'border-slate-300 bg-gradient-to-b from-slate-50 to-white' : 'border-orange-300 bg-gradient-to-b from-orange-50 to-white') }}">
                <div class="mx-auto flex h-10 w-10 items-center justify-center rounded-xl text-white shadow {{ $row['rank'] === 1 ? 'bg-amber-400' : ($row['rank'] === 2 ? 'bg-slate-400' : 'bg-orange-400') }}">
                    <i class="ph-fill {{ $row['rank'] === 1 ? 'ph-crown' : 'ph-medal' }} text-xl"></i>
                </div>
                <div class="mt-2 font-display text-xl font-bold text-slate-900 truncate">{{ $row['display_name'] }}</div>
                <div class="text-[11px] font-bold text-slate-500">{{ $row['mode_label'] }} • Kls {{ $row['grade'] }}</div>
                <div class="mt-3 flex items-center justify-center gap-2 text-xs font-extrabold">
                    <span class="rounded-xl bg-emerald-100 px-3 py-1 text-emerald-800">Skor {{ $row['score'] }}</span>
                    <span class="inline-flex items-center gap-1 rounded-xl bg-sky-100 px-3 py-1 text-sky-800">
                        <i class="ph-duotone ph-timer"></i> {{ $row['formatted_duration'] }}
                    </span>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Live Rankings List --}}
    <div class="rounded-2xl bg-white shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-display text-base font-bold text-slate-900 flex items-center gap-2">
                <i class="ph-duotone ph-trophy text-xl text-amber-500"></i>
                Peringkat Live Sesi {{ $gameSession->code }}
            </h2>
            <span class="text-xs font-bold text-slate-400">Skor tertinggi → Waktu tercepat</span>
        </div>

        <div id="monitor-list" class="divide-y divide-slate-100">
            @forelse($snapshot['rankings'] as $row)
                <div class="flex items-center justify-between gap-3 px-4 sm:px-5 py-3 hover:bg-slate-50">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl font-display text-sm font-bold {{ $row['rank'] === 1 ? 'bg-amber-400 text-white' : ($row['rank'] === 2 ? 'bg-slate-400 text-white' : ($row['rank'] === 3 ? 'bg-orange-400 text-white' : 'bg-slate-100 text-slate-700')) }}">
                            #{{ $row['rank'] }}
                        </span>
                        <div class="min-w-0">
                            <a href="{{ $row['detail_url'] }}" class="font-bold text-sm sm:text-base text-slate-900 hover:text-emerald-600 hover:underline truncate block">
                                {{ $row['display_name'] }}
                            </a>
                            <div class="text-[11px] font-semibold text-slate-500">
                                {{ $row['mode_label'] }} • Kls {{ $row['grade'] }} • {{ $row['stages_done'] }} stage selesai
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 shrink-0 text-right">
                        <span class="hidden sm:inline-flex items-center gap-1 rounded-lg bg-amber-50 border border-amber-200 px-2.5 py-1 text-xs font-extrabold text-amber-600">
                            <i class="ph-fill ph-star"></i> {{ $row['stars'] }}
                        </span>
                        <span class="inline-flex items-center gap-1 rounded-lg bg-sky-50 border border-sky-200 px-2.5 py-1 text-xs font-extrabold text-sky-700">
                            <i class="ph-duotone ph-timer"></i> {{ $row['formatted_duration'] }}
                        </span>
                        <span class="min-w-[3.2rem] text-center font-display text-xl font-bold text-emerald-700">{{ $row['score'] }}</span>
                    </div>
                </div>
            @empty
                <div class="px-5 py-10 text-center text-sm font-bold text-slate-400">
                    Belum ada siswa yang menyelesaikan kuis di sesi ini. Bagikan kode <strong>{{ $gameSession->code }}</strong> ke siswa!
                </div>
            @endforelse
        </div>
    </div>

    {{-- Waiting / Still Working Strip --}}
    <div id="waiting-section" class="rounded-2xl bg-white p-5 shadow-sm border border-slate-200 {{ empty($snapshot['waiting']) ? 'hidden' : '' }}">
        <h3 class="font-display text-sm font-bold text-slate-700 mb-3 flex items-center gap-2">
            <i class="ph-duotone ph-hourglass text-lg text-sky-600"></i>
            Sudah Bergabung / Sedang Mengerjakan (<span id="stat-waiting">{{ $snapshot['total_waiting'] }}</span>)
        </h3>
        <div id="waiting-list" class="flex flex-wrap gap-2">
            @foreach($snapshot['waiting'] as $w)
                <span class="inline-flex items-center gap-1.5 rounded-full bg-sky-50 border border-sky-200 px-3 py-1 text-xs font-bold text-sky-900">
                    <i class="ph-duotone ph-user-circle text-sky-600"></i>
                    {{ $w['display_name'] }} (Kls {{ $w['grade'] }})
                </span>
            @endforeach
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const codeText = @json($gameSession->code);
    const dataUrl = @json($monitorDataUrl);
    const copyBtn = document.getElementById('copy-code-btn');

    if (copyBtn) {
        copyBtn.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(codeText);
                if (window.Toast) {
                    window.Toast.fire({ icon: 'success', title: `Kode ${codeText} disalin!` });
                }
            } catch (e) {}
        });
    }

    async function refreshMonitor() {
        try {
            const res = await fetch(dataUrl, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const d = await res.json();

            document.getElementById('stat-joined').textContent = d.total_joined;
            document.getElementById('stat-finished').textContent = d.total_finished;
            document.getElementById('stat-avg').textContent = d.avg_score;
            document.getElementById('monitor-updated').textContent = `Diperbarui ${d.updated_at}`;

            const podium = document.getElementById('monitor-podium');
            if (podium && d.rankings.length) {
                podium.innerHTML = d.rankings.slice(0, 3).map((r) => {
                    const border = r.rank === 1 ? 'border-amber-300 bg-gradient-to-b from-amber-50 to-white' : (r.rank === 2 ? 'border-slate-300 bg-gradient-to-b from-slate-50 to-white' : 'border-orange-300 bg-gradient-to-b from-orange-50 to-white');
                    const badge = r.rank === 1 ? 'bg-amber-400' : (r.rank === 2 ? 'bg-slate-400' : 'bg-orange-400');
                    const icon = r.rank === 1 ? 'ph-crown' : 'ph-medal';
                    return `
                        <div class="rounded-3xl border-4 p-5 text-center shadow-md ${border}">
                            <div class="mx-auto flex h-10 w-10 items-center justify-center rounded-xl text-white shadow ${badge}">
                                <i class="ph-fill ${icon} text-xl"></i>
                            </div>
                            <div class="mt-2 font-display text-xl font-bold text-slate-900 truncate">${r.display_name}</div>
                            <div class="text-[11px] font-bold text-slate-500">${r.mode_label} • Kls ${r.grade}</div>
                            <div class="mt-3 flex items-center justify-center gap-2 text-xs font-extrabold">
                                <span class="rounded-xl bg-emerald-100 px-3 py-1 text-emerald-800">Skor ${r.score}</span>
                                <span class="inline-flex items-center gap-1 rounded-xl bg-sky-100 px-3 py-1 text-sky-800">
                                    <i class="ph-duotone ph-timer"></i> ${r.formatted_duration}
                                </span>
                            </div>
                        </div>
                    `;
                }).join('');
            }

            const list = document.getElementById('monitor-list');
            if (list && d.rankings.length) {
                list.innerHTML = d.rankings.map((r) => {
                    const cls = r.rank === 1 ? 'bg-amber-400 text-white' : (r.rank === 2 ? 'bg-slate-400 text-white' : (r.rank === 3 ? 'bg-orange-400 text-white' : 'bg-slate-100 text-slate-700'));
                    return `
                        <div class="flex items-center justify-between gap-3 px-4 sm:px-5 py-3 hover:bg-slate-50">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl font-display text-sm font-bold ${cls}">#${r.rank}</span>
                                <div class="min-w-0">
                                    <a href="${r.detail_url}" class="font-bold text-sm sm:text-base text-slate-900 hover:text-emerald-600 hover:underline truncate block">${r.display_name}</a>
                                    <div class="text-[11px] font-semibold text-slate-500">${r.mode_label} • Kls ${r.grade} • ${r.stages_done} stage selesai</div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 shrink-0 text-right">
                                <span class="hidden sm:inline-flex items-center gap-1 rounded-lg bg-amber-50 border border-amber-200 px-2.5 py-1 text-xs font-extrabold text-amber-600">
                                    <i class="ph-fill ph-star"></i> ${r.stars}
                                </span>
                                <span class="inline-flex items-center gap-1 rounded-lg bg-sky-50 border border-sky-200 px-2.5 py-1 text-xs font-extrabold text-sky-700">
                                    <i class="ph-duotone ph-timer"></i> ${r.formatted_duration}
                                </span>
                                <span class="min-w-[3.2rem] text-center font-display text-xl font-bold text-emerald-700">${r.score}</span>
                            </div>
                        </div>
                    `;
                }).join('');
            }

            const wSec = document.getElementById('waiting-section');
            const wList = document.getElementById('waiting-list');
            const wCount = document.getElementById('stat-waiting');
            if (d.waiting && d.waiting.length) {
                wSec.classList.remove('hidden');
                wCount.textContent = d.total_waiting;
                wList.innerHTML = d.waiting.map((w) => `
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-sky-50 border border-sky-200 px-3 py-1 text-xs font-bold text-sky-900">
                        <i class="ph-duotone ph-user-circle text-sky-600"></i> ${w.display_name} (Kls ${w.grade})
                    </span>
                `).join('');
            } else {
                wSec.classList.add('hidden');
            }
        } catch (e) {}
    }

    setInterval(refreshMonitor, 3000);
});
</script>
@endpush
@endsection
