@extends('layouts.game')

@section('title', 'Stage ' . $stage->order_number . ' — ' . $stage->location_name)

@section('background_layer')
    <div class="pointer-events-none fixed inset-0 z-0 overflow-hidden">
        <img src="{{ asset(\App\Models\GameSetting::activeMap()['file']) }}" alt=""
            class="h-full w-full scale-105 object-cover blur-[6px] opacity-55">
        <div class="absolute inset-0 bg-gradient-to-b from-sky-200/75 via-sky-100/70 to-emerald-100/80"></div>
    </div>
@endsection

@section('content')
<div class="mx-auto max-w-4xl px-4 pt-5 space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('game.map') }}" data-sfx="click"
            class="inline-flex items-center gap-2 rounded-2xl bg-white/95 border border-white px-4 py-2 text-sm font-extrabold text-slate-700 shadow hover:bg-white transition">
            <i class="ph-bold ph-arrow-left text-sky-600"></i> Kembali ke Peta
        </a>
        <div class="inline-flex items-center gap-1.5 rounded-2xl bg-amber-100 border-2 border-amber-300 px-3.5 py-1.5 text-xs font-extrabold text-amber-900 shadow-sm">
            <i class="ph-fill ph-flag-banner text-amber-600"></i>
            Stage {{ $stage->order_number }} • {{ $stage->location_name }}
        </div>
    </div>

    {{-- Stage Header Card --}}
    <div class="card-game-shadow rounded-[2rem] bg-white/95 p-6 sm:p-8 border-4 border-white backdrop-blur-md">
        <div class="flex flex-wrap items-center gap-4 border-b border-slate-100 pb-5">
            <div class="badge-3d flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-400 to-teal-500 text-white">
                @if($stage->video_type !== 'none')
                    <i class="ph-duotone ph-film-reel text-4xl"></i>
                @elseif($stage->order_number === 2)
                    <i class="ph-duotone ph-book-open-text text-4xl"></i>
                @else
                    <i class="ph-duotone ph-trophy text-4xl"></i>
                @endif
            </div>
            <div class="flex-1 min-w-[200px]">
                <div class="text-xs font-extrabold uppercase tracking-wider text-emerald-600">{{ $stage->location_name }}</div>
                <h1 class="font-display text-2xl sm:text-3xl font-bold text-slate-900">{{ $stage->title }}</h1>
                @if($stage->description)
                    <p class="mt-1 text-sm font-semibold text-slate-600">{{ $stage->description }}</p>
                @endif
            </div>
            @if($bestAttempt)
                <div class="rounded-2xl bg-amber-50 border-2 border-amber-200 px-4 py-2 text-center shadow-sm">
                    <div class="text-[10px] font-extrabold uppercase text-amber-700">Skor Terbaik</div>
                    <div class="font-display text-2xl font-bold text-amber-600">{{ $bestAttempt->score }}</div>
                    <div class="text-sm text-amber-400">
                        @for($i = 1; $i <= 3; $i++)
                            <i class="ph-fill ph-star {{ $i <= $bestAttempt->stars ? 'text-amber-400' : 'text-slate-200' }}"></i>
                        @endfor
                    </div>
                </div>
            @endif
        </div>

        {{-- Video Explanation (YouTube or Local MP4) --}}
        @if($stage->video_type === 'youtube' && $stage->youtube_embed_url)
            <div class="mt-6">
                <div class="mb-2.5 flex items-center gap-2 font-display text-lg font-bold text-slate-900">
                    <i class="ph-duotone ph-film-reel text-2xl text-amber-500"></i>
                    Video Stimulus Cerita Rakyat
                </div>
                <div class="overflow-hidden rounded-3xl border-4 border-slate-200 bg-black aspect-video shadow-lg">
                    <iframe class="h-full w-full" src="{{ $stage->youtube_embed_url }}"
                        title="Video Penjelasan {{ $stage->title }}"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>
                </div>
            </div>
        @elseif($stage->video_type === 'upload' && $stage->video_path)
            <div class="mt-6">
                <div class="mb-2.5 flex items-center gap-2 font-display text-lg font-bold text-slate-900">
                    <i class="ph-duotone ph-film-reel text-2xl text-amber-500"></i>
                    Video Stimulus Cerita Rakyat
                </div>
                <div class="overflow-hidden rounded-3xl border-4 border-slate-200 bg-black aspect-video shadow-lg">
                    <video controls class="h-full w-full">
                        <source src="{{ asset('storage/' . $stage->video_path) }}">
                        Browser kamu tidak mendukung pemutar video.
                    </video>
                </div>
            </div>
        @endif

        {{-- Short Reading Material / Narrative Story Stimulus --}}
        @if($stage->material_content)
            <div class="mt-6 rounded-3xl bg-sky-50/85 border-2 border-sky-200 p-5 sm:p-6">
                <div class="mb-3 flex items-center gap-2 font-display text-lg font-bold text-sky-950">
                    <i class="ph-duotone ph-book-open-text text-2xl text-sky-600"></i>
                    {{ $stage->order_number === 2 ? 'Teks Bacaan Literasi Naratif' : 'Petunjuk & Materi Ringkas' }}
                </div>
                <div class="prose max-w-none space-y-2.5 text-sm sm:text-base font-semibold leading-relaxed text-slate-700">
                    {!! Str::markdown($stage->material_content) !!}
                </div>
            </div>
        @endif

        {{-- Quiz CTA --}}
        <div class="mt-7 flex flex-col sm:flex-row items-center justify-between gap-4 rounded-3xl bg-gradient-to-r from-emerald-50 to-teal-50 border-2 border-emerald-200 p-5">
            <div class="flex items-start gap-3">
                <span class="badge-3d flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-400 to-teal-500 text-white">
                    <i class="ph-duotone ph-target text-2xl"></i>
                </span>
                <div>
                    <div class="font-display text-xl font-bold text-emerald-950">Siap Tantangan Kuis?</div>
                    <p class="text-sm font-bold text-emerald-800/80">
                        Kerjakan <strong>{{ $questionCount }} soal pilihan ganda acak</strong> dulu — pembahasan lengkap muncul di akhir stage!
                    </p>
                </div>
            </div>

            @if($questionCount > 0)
                <a href="{{ route('game.quiz', $stage) }}" data-sfx="click"
                    class="btn-game-3d w-full sm:w-auto inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-2xl bg-gradient-to-r from-emerald-500 to-teal-500 px-7 py-3.5 font-display text-lg font-bold text-white">
                    <i class="ph-fill ph-play-circle text-2xl"></i>
                    Mulai Kuis!
                </a>
            @else
                <span class="rounded-2xl bg-slate-200 px-5 py-3 text-sm font-extrabold text-slate-600">
                    Soal belum tersedia
                </span>
            @endif
        </div>
    </div>
</div>
@endsection
