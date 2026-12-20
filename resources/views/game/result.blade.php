@extends('layouts.game')

@section('title', 'Hasil Kuis — ' . $attempt->stage->location_name)
@section('body_attrs', 'data-play-fanfare="1"')

@section('background_layer')
    <div class="pointer-events-none fixed inset-0 z-0 overflow-hidden">
        <img src="{{ asset(\App\Models\GameSetting::activeMap()['file']) }}" alt=""
            class="h-full w-full scale-105 object-cover blur-[6px] opacity-55">
        <div class="absolute inset-0 bg-gradient-to-b from-sky-200/70 via-amber-100/60 to-emerald-100/80"></div>
        <i class="ph-fill ph-sparkle absolute top-28 left-[10%] text-3xl text-amber-300 animate-sparkle hidden md:block"></i>
        <i class="ph-fill ph-sparkle absolute top-40 right-[10%] text-2xl text-white animate-sparkle hidden md:block" style="animation-delay: 0.8s"></i>
    </div>
@endsection

@section('content')
<div class="mx-auto max-w-4xl px-4 pt-6 space-y-6">
    {{-- Celebration Hero Card --}}
    <div class="card-game-shadow rounded-[2rem] bg-white/95 p-6 sm:p-10 text-center border-4 border-white backdrop-blur-md">
        <div class="badge-3d mx-auto flex h-20 w-20 items-center justify-center rounded-3xl animate-float-slow text-white
            {{ $attempt->stars === 3 ? 'bg-gradient-to-br from-amber-400 to-orange-500' : ($attempt->stars === 2 ? 'bg-gradient-to-br from-sky-400 to-blue-600' : 'bg-gradient-to-br from-emerald-400 to-teal-500') }}">
            @if($attempt->stars === 3)
                <i class="ph-duotone ph-trophy text-5xl"></i>
            @elseif($attempt->stars === 2)
                <i class="ph-duotone ph-medal text-5xl"></i>
            @else
                <i class="ph-duotone ph-plant text-5xl"></i>
            @endif
        </div>

        <h1 class="mt-4 font-display text-3xl sm:text-4xl font-bold text-slate-900">
            @if($attempt->stars === 3)
                Hebat Sekali, {{ $student->display_name }}!
            @elseif($attempt->stars === 2)
                Bagus Banget, {{ $student->display_name }}!
            @else
                Tetap Semangat, {{ $student->display_name }}!
            @endif
        </h1>

        <p class="mt-1.5 text-sm font-bold text-slate-500">
            Mode {{ $student->mode_label }} •
            <strong>Stage {{ $attempt->stage->order_number }} — {{ $attempt->stage->location_name }}</strong>
        </p>

        {{-- Stars --}}
        <div class="my-5 flex items-center justify-center gap-2 text-5xl">
            @for($i = 1; $i <= 3; $i++)
                <i class="ph-fill ph-star {{ $i <= $attempt->stars ? 'text-amber-400 drop-shadow-md' : 'text-slate-200' }}"></i>
            @endfor
        </div>

        {{-- Score Stats Grid --}}
        <div class="mx-auto grid max-w-xl grid-cols-2 sm:grid-cols-4 gap-3">
            <div class="rounded-2xl bg-sky-50 border-2 border-sky-200 p-3.5">
                <i class="ph-duotone ph-chart-bar text-2xl text-sky-600"></i>
                <div class="text-[10px] font-extrabold uppercase text-sky-700 mt-0.5">Skor Akhir</div>
                <div class="font-display text-3xl font-bold text-sky-900">{{ $attempt->score }}</div>
            </div>
            <div class="rounded-2xl bg-emerald-50 border-2 border-emerald-200 p-3.5">
                <i class="ph-duotone ph-check-circle text-2xl text-emerald-600"></i>
                <div class="text-[10px] font-extrabold uppercase text-emerald-700 mt-0.5">Jawaban Benar</div>
                <div class="font-display text-3xl font-bold text-emerald-700">{{ $attempt->correct_count }}/{{ $attempt->total_questions }}</div>
            </div>
            <div class="rounded-2xl bg-amber-50 border-2 border-amber-200 p-3.5">
                <i class="ph-duotone ph-timer text-2xl text-amber-600"></i>
                <div class="text-[10px] font-extrabold uppercase text-amber-700 mt-0.5">Waktu</div>
                <div class="font-display text-2xl sm:text-3xl font-bold text-amber-700">{{ $attempt->formatted_duration }}</div>
            </div>
            <div class="rounded-2xl bg-violet-50 border-2 border-violet-200 p-3.5">
                <i class="ph-duotone ph-crown text-2xl text-violet-600"></i>
                <div class="text-[10px] font-extrabold uppercase text-violet-700 mt-0.5">Peringkat</div>
                <div class="font-display text-3xl font-bold text-violet-700">#{{ $myRankRow['rank'] ?? '-' }}</div>
            </div>
        </div>

        {{-- Action Buttons --}}
        @php $rs = \App\Models\GameSetting::appSettings(); @endphp
        <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
            @if($rs['allow_retry'])
                <a href="{{ route('game.quiz', $attempt->stage) }}" data-sfx="click"
                    class="inline-flex items-center gap-1.5 rounded-2xl bg-slate-100 border border-slate-200 px-5 py-3 font-display text-sm sm:text-base font-bold text-slate-700 hover:bg-slate-200 transition">
                    <i class="ph-bold ph-arrows-clockwise"></i> Ulangi Kuis
                </a>
            @endif

            @if($nextStage)
                <a href="{{ route('game.stage', $nextStage) }}" data-sfx="click"
                    class="btn-game-3d inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-emerald-500 to-teal-500 px-6 py-3 font-display text-sm sm:text-base font-bold text-white">
                    Lanjut ke {{ $nextStage->location_name }} <i class="ph-bold ph-arrow-right"></i>
                </a>
            @elseif($allCompleted && $rs['enable_certificate'])
                <a href="{{ route('game.certificate') }}" data-sfx="click"
                    class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-amber-400 to-orange-500 px-6 py-3 font-display text-sm sm:text-base font-bold text-white shadow-lg shadow-amber-500/30 hover:scale-105 transition">
                    <i class="ph-duotone ph-certificate text-xl"></i> Ambil Sertifikatku!
                </a>
            @endif

            @if($rs['show_leaderboard'])
                <a href="{{ route('game.leaderboard', ['stage_id' => $attempt->stage_id]) }}" data-sfx="click"
                    class="inline-flex items-center gap-1.5 rounded-2xl bg-amber-100 border border-amber-200 px-5 py-3 font-display text-sm sm:text-base font-bold text-amber-900 hover:bg-amber-200 transition">
                    <i class="ph-duotone ph-trophy text-lg text-amber-600"></i> Peringkat Stage
                </a>
            @endif

            <a href="{{ route('game.map') }}" data-sfx="click"
                class="inline-flex items-center gap-1.5 rounded-2xl bg-sky-100 border border-sky-200 px-5 py-3 font-display text-sm sm:text-base font-bold text-sky-800 hover:bg-sky-200 transition">
                <i class="ph-duotone ph-map-trifold text-lg text-sky-600"></i> Peta
            </a>
        </div>
    </div>

    {{-- Full Answer Review & Pembahasan (Muncul di Akhir Stage) --}}
    @if($rs['show_explanations'])
    <div class="rounded-[2rem] bg-white/95 p-6 sm:p-8 shadow-xl border-4 border-white backdrop-blur-md space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-4">
            <h2 class="font-display text-2xl font-bold text-slate-900 flex items-center gap-2.5">
                <span class="badge-3d flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-sky-400 to-blue-600 text-white">
                    <i class="ph-duotone ph-book-open-text text-xl"></i>
                </span>
                Pembahasan Lengkap Jawaban
            </h2>
            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-extrabold text-slate-600">
                {{ $attempt->answers->count() }} Soal
            </span>
        </div>

        <div class="space-y-4">
            @foreach($attempt->answers as $idx => $ans)
                @php $q = $ans->question; @endphp
                <div class="rounded-2xl border-2 p-4 sm:p-5 transition {{ $ans->is_correct ? 'border-emerald-200 bg-emerald-50/60' : 'border-rose-200 bg-rose-50/60' }}">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-start gap-2.5">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg font-display text-xs font-bold {{ $ans->is_correct ? 'bg-emerald-500 text-white' : 'bg-rose-500 text-white' }}">
                                {{ $idx + 1 }}
                            </span>
                            <div class="text-sm sm:text-base font-extrabold text-slate-900 leading-snug">
                                {{ $q->question_text }}
                            </div>
                        </div>
                        <span class="shrink-0 inline-flex items-center gap-1 rounded-full px-3 py-1 text-xs font-extrabold {{ $ans->is_correct ? 'bg-emerald-500 text-white' : 'bg-rose-500 text-white' }}">
                            <i class="ph-bold {{ $ans->is_correct ? 'ph-check' : 'ph-x' }}"></i>
                            {{ $ans->is_correct ? 'Benar' : 'Belum Tepat' }}
                        </span>
                    </div>

                    <div class="mt-3 pl-9 grid gap-1.5 text-xs sm:text-sm font-bold">
                        <div class="text-slate-600">
                            Jawabanmu:
                            <span class="{{ $ans->is_correct ? 'text-emerald-700' : 'text-rose-700' }}">
                                {{ $ans->selected_option ? $q->getOptionText($ans->selected_option) : 'Tidak dijawab' }}
                            </span>
                        </div>
                        @if(!$ans->is_correct)
                            <div class="text-emerald-700">
                                Jawaban yang benar: <span>{{ $q->getOptionText($q->correct_option) }}</span>
                            </div>
                        @endif
                    </div>

                    @if($q->explanation)
                        <div class="mt-3 ml-9 flex items-start gap-2 rounded-xl bg-white/90 px-4 py-2.5 text-xs sm:text-sm font-bold text-slate-700 border border-slate-200 shadow-sm">
                            <i class="ph-duotone ph-lightbulb text-xl text-amber-500 shrink-0 mt-0.5"></i>
                            <span><strong>Penjelasan:</strong> {{ $q->explanation }}</span>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
