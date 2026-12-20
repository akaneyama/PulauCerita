@extends('layouts.game')

@section('title', 'Sertifikat Penjelajah Cerita')
@section('body_attrs', 'data-play-fanfare="1"')

@section('content')
<div class="mx-auto max-w-4xl px-4 pt-6 space-y-5">
    <div class="no-print flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('game.map') }}" data-sfx="click"
            class="inline-flex items-center gap-2 rounded-2xl bg-white/90 px-4 py-2 text-sm font-extrabold text-slate-700 shadow hover:bg-white transition">
            ← Kembali ke Peta
        </a>
        <button type="button" onclick="window.print()"
            class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-amber-500 to-orange-500 px-5 py-2.5 font-display text-sm font-bold text-white shadow-lg hover:scale-105 transition cursor-pointer">
            🖨️ Cetak / Simpan PDF
        </button>
    </div>

    {{-- Printable Certificate Card --}}
    <div class="relative overflow-hidden rounded-[2rem] border-8 border-amber-300 bg-gradient-to-br from-amber-50 via-white to-sky-50 p-8 sm:p-12 text-center shadow-2xl">
        <div class="inline-flex items-center gap-2 rounded-full bg-amber-200/70 px-4 py-1 text-xs font-extrabold uppercase tracking-widest text-amber-900">
            🏆 Penghargaan Petualangan Literasi Naratif
        </div>

        <h1 class="mt-4 font-display text-3xl sm:text-5xl font-bold text-sky-950">
            Sertifikat Penjelajah Cerita
        </h1>

        <p class="mt-3 text-sm sm:text-base font-bold text-slate-500">Diberikan dengan bangga kepada:</p>

        <div class="mt-3 flex flex-col items-center gap-2">
            <span class="flex h-24 w-24 items-center justify-center overflow-hidden rounded-full {{ $student->avatar_meta['bg'] }} text-5xl ring-4 {{ $student->avatar_meta['ring'] }} shadow-md">
                @if($student->avatar_url)
                    <img src="{{ $student->avatar_url }}" alt="{{ $student->avatar_meta['label'] }}" class="h-full w-full object-cover">
                @else
                    {{ $student->avatar_meta['emoji'] }}
                @endif
            </span>
            <div class="font-display text-3xl sm:text-4xl font-bold text-emerald-700 underline decoration-amber-400 decoration-4 underline-offset-8">
                {{ $student->display_name }}
            </div>
            <div class="mt-2 flex flex-wrap justify-center gap-2 text-xs font-extrabold text-slate-600">
                <span class="rounded-full bg-emerald-100 border border-emerald-200 px-3 py-1 text-emerald-800">{{ $student->mode_emoji }} Mode {{ $student->mode_label }}</span>
                <span class="rounded-full bg-white border border-slate-200 px-3 py-1">Kelas {{ $student->grade }} SD</span>
                <span class="rounded-full bg-white border border-slate-200 px-3 py-1">No. Absen #{{ $student->attendance_number }}</span>
                @if($student->gameSession)
                    <span class="rounded-full bg-white border border-slate-200 px-3 py-1">Sesi {{ $student->gameSession->code }}</span>
                @endif
                @if($myRank)
                    <span class="rounded-full bg-amber-100 border border-amber-300 px-3 py-1 text-amber-900">🏆 Peringkat #{{ $myRank }}</span>
                @endif
            </div>
        </div>

        <p class="mx-auto mt-6 max-w-xl text-sm sm:text-base font-semibold text-slate-600 leading-relaxed">
            Telah berhasil menuntaskan seluruh pos petualangan di <strong>Pulau Cerita</strong> — mulai dari memahami orientasi, menemukan konflik &amp; ide pokok, hingga mengambil resolusi dan amanat dalam teks naratif!
        </p>

        {{-- Summary Metrics --}}
        <div class="mx-auto mt-6 grid max-w-lg grid-cols-2 gap-4">
            <div class="rounded-2xl border-2 border-amber-200 bg-amber-50 p-4">
                <div class="text-xs font-extrabold uppercase text-amber-700">Total Bintang</div>
                <div class="mt-1 font-display text-3xl font-bold text-amber-500">⭐ {{ $totalStars }} / {{ $maxStars }}</div>
            </div>
            <div class="rounded-2xl border-2 border-emerald-200 bg-emerald-50 p-4">
                <div class="text-xs font-extrabold uppercase text-emerald-700">Rata-rata Skor</div>
                <div class="mt-1 font-display text-3xl font-bold text-emerald-700">{{ $avgScore }}</div>
            </div>
        </div>

        {{-- Per Stage Badges --}}
        <div class="mt-6 grid gap-3 sm:grid-cols-3">
            @foreach($stageSummaries as $item)
                <div class="rounded-2xl border border-slate-200 bg-white/90 p-3 text-center shadow-sm">
                    <div class="text-2xl">{{ $item['stage']->icon_emoji }}</div>
                    <div class="mt-1 font-display text-sm font-bold text-slate-800">{{ $item['stage']->location_name }}</div>
                    <div class="text-sm text-amber-400">
                        @for($i = 1; $i <= 3; $i++)
                            {{ $i <= $item['stars'] ? '★' : '☆' }}
                        @endfor
                    </div>
                    <div class="text-xs font-extrabold text-slate-500">Skor: {{ $item['best_score'] }} • ⏱️ {{ $item['duration_formatted'] }}</div>
                </div>
            @endforeach
        </div>

        <div class="mt-8 flex flex-col sm:flex-row items-center justify-between gap-4 border-t border-amber-200 pt-5 text-xs font-bold text-slate-500">
            <div>Tanggal Selesai: {{ now()->translatedFormat('d F Y') }}</div>
            <div class="font-display text-base text-amber-800">
                {{ \App\Models\GameSetting::appSettings()['school_name'] ?: \App\Models\GameSetting::appSettings()['app_name'] }}
            </div>
        </div>
    </div>
</div>
@endsection
