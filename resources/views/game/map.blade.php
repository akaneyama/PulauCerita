@extends('layouts.game')

@section('title', 'Peta Petualangan')

@section('content')
@php
    // Determine the student's current active stage (first unlocked & incomplete, otherwise last unlocked)
    $currentStageId = null;
    foreach ($stageCards as $c) {
        if ($c['is_unlocked'] && !$c['is_completed']) {
            $currentStageId = $c['stage']->id;
            break;
        }
    }
    if ($currentStageId === null && count($stageCards) > 0) {
        $currentStageId = $stageCards[count($stageCards) - 1]['stage']->id;
    }
@endphp

<div class="mx-auto max-w-6xl px-4 pt-4 space-y-5">
    {{-- Player HUD Bar --}}
    <div class="flex flex-wrap items-center justify-between gap-4 rounded-3xl bg-white/90 px-5 py-3.5 shadow-lg shadow-sky-900/10 border-2 border-white backdrop-blur-sm">
        <div class="flex items-center gap-3">
            <div class="h-14 w-14 overflow-hidden rounded-2xl {{ $student->avatar_meta['bg'] }} ring-4 {{ $student->avatar_meta['ring'] }} shadow-md flex items-center justify-center text-3xl">
                @if($student->avatar_url)
                    <img src="{{ $student->avatar_url }}" alt="{{ $student->avatar_meta['label'] }}" class="h-full w-full object-cover">
                @else
                    {{ $student->avatar_meta['emoji'] }}
                @endif
            </div>
            <div>
                <div class="font-display text-xl font-bold text-slate-900 leading-tight">{{ $student->display_name }}</div>
                <div class="flex flex-wrap items-center gap-2 text-xs font-extrabold text-slate-500 mt-0.5">
                    <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-emerald-800">{{ $student->mode_emoji }} {{ $student->mode_label }}</span>
                    <span class="rounded-full bg-sky-100 px-2.5 py-0.5 text-sky-800">Kelas {{ $student->grade }}</span>
                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-slate-700">Absen #{{ $student->attendance_number }}</span>
                    @if($student->gameSession)
                        <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-amber-800">Sesi: {{ $student->gameSession->code }}</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            @if(!empty($prolog['enabled']))
                <a href="{{ route('game.prolog') }}" data-sfx="click"
                    class="inline-flex items-center gap-1.5 rounded-2xl bg-sky-100 border border-sky-200 px-3.5 py-2 text-xs font-extrabold text-sky-900 hover:bg-sky-200 transition">
                    🎬 Tonton Ulang Cerita
                </a>
            @endif
            <div class="text-right">
                <div class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Koleksi Bintang</div>
                <div class="font-display text-2xl font-bold text-amber-500 flex items-center gap-1 justify-end">
                    ⭐ {{ $totalStars }} <span class="text-sm text-slate-400">/ {{ $maxStars }}</span>
                </div>
            </div>

            @if($allCompleted)
                <a href="{{ route('game.certificate') }}" data-sfx="click"
                    class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-amber-400 to-orange-500 px-4 py-2.5 font-display text-sm font-bold text-white shadow-lg shadow-amber-500/30 hover:scale-105 transition">
                    🏆 Ambil Sertifikat!
                </a>
            @endif
        </div>
    </div>

    {{-- Interactive 3D Stylized Illustrated Island Map --}}
    <div class="relative overflow-hidden rounded-[2rem] border-4 border-white shadow-2xl shadow-sky-900/25 bg-sky-300">
        <div class="relative aspect-[16/9] min-h-[300px] w-full select-none">
            {{-- Custom 3D Cartoon Island Artwork --}}
            <img src="{{ asset($activeMap['file']) }}"
                alt="Peta {{ $activeMap['name'] }}"
                class="h-full w-full object-cover">

            {{-- Soft Vignette + Animated Ambient Sparkles & Clouds --}}
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-sky-950/15 via-transparent to-sky-950/5"></div>
            <div class="pointer-events-none absolute top-[14%] left-[12%] text-2xl sm:text-3xl opacity-75 animate-cloud-drift">☁️</div>
            <div class="pointer-events-none absolute top-[10%] right-[24%] text-xl sm:text-2xl opacity-65 animate-cloud-drift" style="animation-delay: 2.2s">☁️</div>
            <div class="pointer-events-none absolute top-[40%] left-[44%] text-base sm:text-xl animate-sparkle">✨</div>
            <div class="pointer-events-none absolute top-[22%] right-[17%] text-base sm:text-xl animate-sparkle" style="animation-delay: 1s">✨</div>
            <div class="pointer-events-none absolute bottom-[26%] left-[32%] text-sm sm:text-lg animate-sparkle" style="animation-delay: 1.7s">✨</div>

            {{-- Smooth Winding Curved Adventure Path between Stages --}}
            @if(count($stageCards) > 1)
                @php
                    $curvedPath = \App\Models\Stage::buildCurvedPathSvg(collect($stageCards)->pluck('stage'));
                @endphp
                <svg viewBox="0 0 1000 562" class="pointer-events-none absolute inset-0 h-full w-full" preserveAspectRatio="none">
                    <path d="{{ $curvedPath }}" fill="none" stroke="rgba(255,255,255,0.55)" stroke-width="11" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="{{ $curvedPath }}" fill="none" stroke="#f59e0b" stroke-width="5" stroke-dasharray="12 12" stroke-linecap="round" stroke-linejoin="round" class="animate-dash-flow"/>
                </svg>
            @endif

            {{-- Floating Map Title Badge --}}
            <div class="absolute top-3 left-3 sm:top-4 sm:left-5 rounded-2xl bg-white/92 px-3.5 py-1.5 shadow-lg border-2 border-amber-200 backdrop-blur-sm">
                <div class="font-display text-sm sm:text-base font-bold text-amber-900">{{ $activeMap['emoji'] }} Peta {{ $activeMap['name'] }}</div>
            </div>

            {{-- Interactive Stage Pins + Student Avatar + Hover Tooltip --}}
            @foreach($stageCards as $card)
                @php
                    $st = $card['stage'];
                    $isCurrent = $st->id === $currentStageId;
                    $colorMap = [
                        'emerald' => 'from-emerald-400 to-emerald-600 border-white',
                        'amber' => 'from-amber-400 to-orange-500 border-white',
                        'violet' => 'from-violet-400 to-purple-600 border-white',
                        'sky' => 'from-sky-400 to-blue-600 border-white',
                        'rose' => 'from-rose-400 to-pink-600 border-white',
                        'orange' => 'from-orange-400 to-red-500 border-white',
                    ];
                    $grad = $colorMap[$st->theme_color] ?? $colorMap['emerald'];
                @endphp

                <div class="absolute -translate-x-1/2 -translate-y-1/2 z-20 group"
                     style="left: {{ $st->map_x }}%; top: {{ $st->map_y }}%;">

                    {{-- Student Avatar standing at the active stage --}}
                    @if($isCurrent)
                        <div class="pointer-events-none absolute -left-10 -top-6 sm:-left-14 sm:-top-8 z-30 flex flex-col items-center animate-avatar-bob">
                            <span class="flex h-11 w-11 sm:h-14 sm:w-14 items-center justify-center overflow-hidden rounded-full {{ $student->avatar_meta['bg'] }} text-2xl sm:text-3xl ring-4 {{ $student->avatar_meta['ring'] }} shadow-xl">
                                @if($student->avatar_url)
                                    <img src="{{ $student->avatar_url }}" alt="{{ $student->avatar_meta['label'] }}" class="h-full w-full object-cover">
                                @else
                                    {{ $student->avatar_meta['emoji'] }}
                                @endif
                            </span>
                            <span class="mt-0.5 rounded-full bg-slate-900/80 px-2 py-0.5 text-[9px] font-extrabold text-white shadow whitespace-nowrap">
                                Kamu di sini!
                            </span>
                        </div>
                    @endif

                    @if($card['is_unlocked'])
                        <a href="{{ route('game.stage', $st) }}" data-sfx="click"
                            class="relative flex flex-col items-center focus:outline-none">
                            {{-- Floating earned stars above completed pin --}}
                            @if($card['is_completed'])
                                <div class="mb-1 flex items-center gap-0.5 rounded-full bg-slate-900/70 px-2 py-0.5 text-xs sm:text-sm shadow backdrop-blur-sm">
                                    @for($i = 1; $i <= 3; $i++)
                                        <span class="{{ $i <= $card['stars'] ? 'text-amber-300 drop-shadow' : 'text-slate-400/50' }}">★</span>
                                    @endfor
                                </div>
                            @endif

                            {{-- Pulsing ring for next uncompleted stage --}}
                            @if(!$card['is_completed'])
                                <span class="absolute top-0 h-14 w-14 sm:h-18 sm:w-18 rounded-full bg-amber-300/80 animate-pulse-ring"></span>
                            @endif

                            <div class="relative flex h-14 w-14 sm:h-18 sm:w-18 items-center justify-center rounded-full border-4 bg-gradient-to-br {{ $grad }} text-2xl sm:text-3xl shadow-2xl shadow-slate-900/40 group-hover:scale-115 group-hover:-translate-y-1 transition duration-200">
                                {{ $st->icon_emoji }}
                                <span class="absolute -top-2 -right-2 flex h-6 w-6 sm:h-7 sm:w-7 items-center justify-center rounded-full bg-white text-xs font-black text-slate-900 shadow-md border border-slate-200">
                                    {{ $st->order_number }}
                                </span>
                            </div>

                            <div class="mt-1.5 whitespace-nowrap rounded-xl bg-white/95 px-2.5 sm:px-3 py-1 text-center shadow-xl border border-slate-100 group-hover:bg-amber-50 transition">
                                <div class="font-display text-[11px] sm:text-sm font-bold text-slate-900 leading-tight">{{ $st->location_name }}</div>
                                @if(!$card['is_completed'])
                                    <div class="text-[10px] font-extrabold text-emerald-600 leading-tight">MULAI ▶</div>
                                @endif
                            </div>

                            {{-- Hover Tooltip Card --}}
                            <div class="pointer-events-none absolute left-1/2 bottom-full mb-3 w-52 -translate-x-1/2 rounded-2xl border-2 border-amber-200 bg-white/95 p-3 text-left shadow-2xl opacity-0 scale-95 transition duration-200 group-hover:opacity-100 group-hover:scale-100 hidden sm:block z-40">
                                <div class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-600">Stage {{ $st->order_number }} • {{ $st->location_name }}</div>
                                <div class="font-display text-sm font-bold text-slate-900 leading-snug">{{ $st->title }}</div>
                                <p class="mt-1 text-[11px] font-semibold text-slate-600 line-clamp-2">{{ $st->description }}</p>
                                <div class="mt-2 flex items-center justify-between border-t border-slate-100 pt-1.5 text-[10px] font-extrabold text-slate-500">
                                    <span>{{ min($st->question_count, $card['question_bank_count']) }} soal acak</span>
                                    @if($card['best_attempt'])
                                        <span class="text-amber-600">Skor: {{ $card['best_attempt']->score }}</span>
                                    @else
                                        <span class="text-emerald-600">Klik untuk masuk!</span>
                                    @endif
                                </div>
                            </div>
                        </a>
                    @else
                        <button type="button" data-sfx="locked"
                            class="relative flex flex-col items-center opacity-85 cursor-not-allowed"
                            title="Selesaikan stage sebelumnya untuk membuka!">
                            <div class="relative flex h-12 w-12 sm:h-14 sm:w-14 items-center justify-center rounded-full border-4 border-white/80 bg-slate-500/90 text-xl sm:text-2xl shadow-xl grayscale">
                                {{ $st->icon_emoji }}
                                <span class="absolute -bottom-1 -right-1 flex h-6 w-6 items-center justify-center rounded-full bg-slate-900 text-[11px] text-white shadow">
                                    🔒
                                </span>
                            </div>
                            <div class="mt-1 whitespace-nowrap rounded-xl bg-slate-900/80 px-2.5 py-0.5 text-center text-white shadow backdrop-blur-sm">
                                <div class="font-display text-[11px] font-bold leading-tight">{{ $st->location_name }}</div>
                            </div>

                            {{-- Locked Tooltip --}}
                            <div class="pointer-events-none absolute left-1/2 bottom-full mb-2 w-44 -translate-x-1/2 rounded-xl bg-slate-900/90 px-3 py-2 text-center text-[11px] font-bold text-white shadow-xl opacity-0 transition group-hover:opacity-100 hidden sm:block z-40">
                                🔒 Selesaikan pos sebelumnya untuk membuka!
                            </div>
                        </button>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <!-- {{-- Stage Cards Summary Below Map (easy to tap on small screens too) gausah ya--}}
    <div class="grid gap-4 md:grid-cols-3">
        @foreach($stageCards as $card)
            @php $st = $card['stage']; @endphp
            <div class="rounded-3xl bg-white p-5 shadow-md border-2 {{ $card['is_unlocked'] ? 'border-emerald-200' : 'border-slate-200 opacity-75' }} flex flex-col">
                <div class="flex items-start justify-between gap-2">
                    <div class="flex items-center gap-3">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sky-50 text-3xl shadow-inner">{{ $st->icon_emoji }}</span>
                        <div>
                            <div class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Stage {{ $st->order_number }} • {{ $st->location_name }}</div>
                            <h3 class="font-display text-lg font-bold text-slate-900 leading-tight">{{ $st->title }}</h3>
                        </div>
                    </div>
                </div>

                <p class="mt-3 text-sm font-semibold text-slate-600 flex-1">{{ $st->description }}</p>

                <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3">
                    <div class="text-sm font-extrabold">
                        @if($card['is_completed'])
                            <span class="text-amber-500">
                                @for($i = 1; $i <= 3; $i++)
                                    {{ $i <= $card['stars'] ? '★' : '☆' }}
                                @endfor
                            </span>
                            <span class="ml-1 text-xs text-slate-500">Skor Terbaik: {{ $card['best_attempt']->score }}</span>
                        @elseif($card['is_unlocked'])
                            <span class="text-emerald-600">Siap dimainkan!</span>
                        @else
                            <span class="text-slate-400">🔒 Terkunci</span>
                        @endif
                    </div>

                    @if($card['is_unlocked'])
                        <a href="{{ route('game.stage', $st) }}" data-sfx="click"
                            class="rounded-xl bg-emerald-500 px-3.5 py-2 text-xs font-extrabold text-white hover:bg-emerald-600 transition">
                            {{ $card['is_completed'] ? 'Ulangi' : 'Masuk ▶' }}
                        </a>
                    @endif
                </div>
            </div>
        @endforeach
    </div> -->

    @if($allCompleted)
        <div class="rounded-3xl bg-gradient-to-r from-amber-400 via-yellow-300 to-orange-400 p-6 shadow-xl text-center border-4 border-white">
            <div class="text-5xl animate-float-slow">🎉🏆🎉</div>
            <h2 class="mt-2 font-display text-3xl font-bold text-amber-950">Selamat, Semua Stage Telah Selesai!</h2>
            <p class="mt-1 text-sm font-extrabold text-amber-900/90">Kamu berhasil mengumpulkan {{ $totalStars }} dari {{ $maxStars }} bintang di Pulau Cerita.</p>
            <a href="{{ route('game.certificate') }}" data-sfx="click"
                class="mt-4 inline-flex items-center gap-2 rounded-2xl bg-slate-900 px-6 py-3 font-display text-lg font-bold text-white shadow-lg hover:scale-105 transition">
                📜 Lihat & Cetak Sertifikatku
            </a>
        </div>
    @endif
</div>
@endsection
