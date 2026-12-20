@extends('layouts.game')

@section('title', 'Lobi Online — ' . $session->code)

@section('content')
<div class="mx-auto max-w-4xl px-4 pt-6 space-y-6">
    <div class="rounded-[2rem] bg-white p-6 sm:p-8 shadow-2xl shadow-sky-900/15 border-4 border-sky-200 text-center">
        <span class="inline-flex items-center gap-1.5 rounded-full bg-sky-100 px-4 py-1 text-xs font-extrabold text-sky-800">
            <span class="h-2 w-2 rounded-full bg-emerald-500 animate-ping"></span>
            Lobi Online Aktif • Diperbarui Otomatis
        </span>

        <h1 class="mt-3 font-display text-3xl sm:text-4xl font-bold text-slate-900">
            {{ $session->name }}
        </h1>
        <p class="mt-1 text-sm font-bold text-slate-500">
            Kode Ruang:
            <span class="ml-1 rounded-xl bg-amber-100 px-3 py-1 font-mono text-lg font-extrabold text-amber-900 border border-amber-300">
                {{ $session->code }}
            </span>
        </p>

        <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
            <a href="{{ \App\Models\GameSetting::prologSettings()['enabled'] ? route('game.prolog') : route('game.map') }}" data-sfx="click"
                class="rounded-2xl bg-gradient-to-r from-emerald-500 to-teal-500 px-8 py-4 font-display text-xl font-bold text-white shadow-lg shadow-emerald-600/30 hover:scale-105 transition">
                Mulai Petualangan Sekarang! 🚀
            </a>
            <a href="{{ route('game.leaderboard', ['scope' => 'session']) }}" data-sfx="click"
                class="rounded-2xl bg-amber-100 px-5 py-4 font-display text-base font-bold text-amber-900 hover:bg-amber-200 transition">
                🏆 Peringkat Ruang
            </a>
        </div>
    </div>

    {{-- Live Peers List --}}
    <div class="rounded-3xl bg-white/95 p-6 shadow-lg border-2 border-white">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-display text-xl font-bold text-slate-900 flex items-center gap-2">
                <span>🧑‍🤝‍🧑</span> Teman di Lobi
            </h2>
            <span id="peer-count" class="rounded-full bg-emerald-100 px-3.5 py-1 text-xs font-extrabold text-emerald-800">
                {{ $peers->count() }} Pemain
            </span>
        </div>

        <div id="peers-grid" class="grid gap-3 sm:grid-cols-2 md:grid-cols-3">
            @foreach($peers as $p)
                <div class="flex items-center gap-3 rounded-2xl border-2 p-3 {{ $p->id === $student->id ? 'border-emerald-400 bg-emerald-50' : 'border-slate-200 bg-slate-50' }}">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-xl {{ $p->avatar_meta['bg'] }} text-2xl shadow-sm">
                        @if($p->avatar_url)
                            <img src="{{ $p->avatar_url }}" alt="{{ $p->avatar_meta['label'] }}" class="h-full w-full object-cover">
                        @else
                            {{ $p->avatar_meta['emoji'] }}
                        @endif
                    </span>
                    <div class="min-w-0">
                        <div class="truncate text-sm font-extrabold text-slate-900">
                            {{ $p->display_name }}
                            @if($p->id === $student->id)
                                <span class="ml-1 rounded bg-emerald-600 px-1.5 py-0.5 text-[9px] text-white">Kamu</span>
                            @endif
                        </div>
                        <div class="text-[11px] font-bold text-slate-500">
                            Kls {{ $p->grade }} • #{{ $p->attendance_number }} • {{ $p->mode_label }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const grid = document.getElementById('peers-grid');
    const countEl = document.getElementById('peer-count');

    async function refreshLobby() {
        try {
            const res = await fetch('{{ route('game.lobby.data') }}', { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();
            countEl.textContent = `${data.count} Pemain`;
            grid.innerHTML = data.peers.map((p) => `
                <div class="flex items-center gap-3 rounded-2xl border-2 p-3 ${p.is_me ? 'border-emerald-400 bg-emerald-50' : 'border-slate-200 bg-slate-50'}">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-xl ${p.avatar_bg} text-2xl shadow-sm">${p.avatar_url ? `<img src="${p.avatar_url}" class="h-full w-full object-cover" alt="">` : p.avatar_emoji}</span>
                    <div class="min-w-0">
                        <div class="truncate text-sm font-extrabold text-slate-900">
                            ${p.display_name}
                            ${p.is_me ? '<span class="ml-1 rounded bg-emerald-600 px-1.5 py-0.5 text-[9px] text-white">Kamu</span>' : ''}
                        </div>
                        <div class="text-[11px] font-bold text-slate-500">Kls ${p.grade} • #${p.attendance_number} • ${p.mode_label}</div>
                    </div>
                </div>
            `).join('');
        } catch (e) {}
    }

    setInterval(refreshLobby, 3000);
});
</script>
@endpush
@endsection
