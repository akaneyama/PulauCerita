@extends('layouts.game')

@section('title', 'Prolog Cerita Rakyat')

@section('content')
<div class="mx-auto max-w-4xl px-4 pt-5 space-y-5">
    <div class="rounded-[2rem] bg-white p-6 sm:p-8 shadow-2xl shadow-sky-900/15 border-4 border-amber-200 space-y-6">
        {{-- Header --}}
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-5">
            <div class="flex items-center gap-3.5">
                <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 text-3xl shadow-md">
                    🎬
                </span>
                <div>
                    <div class="text-[11px] font-extrabold uppercase tracking-wider text-amber-700">Prolog • Sebelum Memasuki Stage 1</div>
                    <h1 class="font-display text-2xl sm:text-3xl font-bold text-slate-900 leading-tight">{{ $prolog['title'] }}</h1>
                    @if($prolog['subtitle'])
                        <p class="mt-0.5 text-xs sm:text-sm font-bold text-slate-500">{{ $prolog['subtitle'] }}</p>
                    @endif
                </div>
            </div>

            <div class="flex items-center gap-2 rounded-2xl bg-sky-50 border border-sky-200 px-3 py-2">
                <span class="h-8 w-8 overflow-hidden rounded-full {{ $student->avatar_meta['bg'] }} flex items-center justify-center text-lg">
                    @if($student->avatar_url)
                        <img src="{{ $student->avatar_url }}" alt="" class="h-full w-full object-cover">
                    @else
                        {{ $student->avatar_meta['emoji'] }}
                    @endif
                </span>
                <span class="text-xs font-extrabold text-sky-900">{{ $student->display_name }}</span>
            </div>
        </div>

        {{-- Audiovisual Player (YouTube / Local MP4 / Friendly Placeholder) --}}
        @if($prolog['video_type'] === 'youtube' && $prolog['youtube_embed_url'])
            <div class="overflow-hidden rounded-3xl border-4 border-slate-200 bg-black aspect-video shadow-xl">
                <iframe class="h-full w-full" src="{{ $prolog['youtube_embed_url'] }}"
                    title="{{ $prolog['title'] }}"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen></iframe>
            </div>
        @elseif($prolog['video_type'] === 'upload' && $prolog['video_path'])
            <div class="overflow-hidden rounded-3xl border-4 border-slate-200 bg-black aspect-video shadow-xl">
                <video controls class="h-full w-full">
                    <source src="{{ asset('storage/' . $prolog['video_path']) }}">
                    Browser kamu tidak mendukung pemutar video.
                </video>
            </div>
        @else
            <div class="relative overflow-hidden rounded-3xl border-4 border-amber-200 aspect-video bg-gradient-to-br from-sky-200 via-amber-100 to-emerald-100 flex flex-col items-center justify-center text-center p-6">
                <img src="{{ asset($activeMap['file']) }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-20">
                <div class="relative z-10 max-w-md space-y-2">
                    <div class="text-6xl animate-float-slow">🎥</div>
                    <h2 class="font-display text-2xl font-bold text-slate-900">Video Animasi Cerita Rakyat</h2>
                    <p class="text-sm font-bold text-slate-700">
                        Guru/Admin belum mengunggah video prolog (2–3 menit). Video bisa ditambahkan lewat menu <strong>Tema Peta &amp; Prolog</strong> di Dashboard Admin!
                    </p>
                </div>
            </div>
        @endif

        {{-- Mission Checklist Strip --}}
        <div class="rounded-2xl border-2 border-sky-200 bg-sky-50/80 p-5 space-y-3">
            <div class="font-display text-lg font-bold text-sky-950 flex items-center gap-2">
                <span>🔍</span> Hal yang Perlu Kamu Perhatikan:
            </div>
            @if($prolog['synopsis'])
                <p class="text-sm font-semibold text-slate-700 leading-relaxed">{{ $prolog['synopsis'] }}</p>
            @endif
            <div class="grid gap-2 sm:grid-cols-4 pt-1">
                <div class="rounded-xl bg-white border border-emerald-200 px-3 py-2 text-xs font-extrabold text-emerald-800 text-center">
                    1️⃣ Judul &amp; Tokoh
                </div>
                <div class="rounded-xl bg-white border border-sky-200 px-3 py-2 text-xs font-extrabold text-sky-800 text-center">
                    2️⃣ Alur Cerita
                </div>
                <div class="rounded-xl bg-white border border-amber-200 px-3 py-2 text-xs font-extrabold text-amber-800 text-center">
                    3️⃣ Permasalahan
                </div>
                <div class="rounded-xl bg-white border border-violet-200 px-3 py-2 text-xs font-extrabold text-violet-800 text-center">
                    4️⃣ Amanat Cerita
                </div>
            </div>
        </div>

        {{-- Continue to Map CTA --}}
        <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
            <span class="text-xs font-bold text-slate-400">Kamu bisa menonton ulang video ini kapan saja dari halaman peta!</span>
            <form action="{{ route('game.prolog.complete') }}" method="POST">
                @csrf
                <button type="submit" data-sfx="click"
                    class="rounded-2xl bg-gradient-to-r from-emerald-500 to-teal-500 px-8 py-4 font-display text-lg sm:text-xl font-bold text-white shadow-lg shadow-emerald-600/30 hover:scale-105 transition cursor-pointer">
                    Sudah Menonton! Masuk Peta 🗺️
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
