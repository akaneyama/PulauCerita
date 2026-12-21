@extends('layouts.game')

@section('title', 'Kuis ' . $stage->location_name)

@section('background_layer')
    <div class="pointer-events-none fixed inset-0 z-0 overflow-hidden">
        <img src="{{ asset(\App\Models\GameSetting::activeMap()['file']) }}" alt=""
            class="h-full w-full scale-105 object-cover blur-[6px] opacity-55">
        <div class="absolute inset-0 bg-gradient-to-b from-sky-200/75 via-sky-100/70 to-emerald-100/80"></div>
    </div>
@endsection

@section('content')
<div class="mx-auto max-w-4xl px-4 pt-4 space-y-4">
    {{-- Progress & Timer Header --}}
    <div class="rounded-3xl bg-white/95 px-5 py-4 shadow-lg border-2 border-white backdrop-blur-md">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-2.5">
            <div class="flex items-center gap-3">
                <span class="badge-3d flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-sky-400 to-blue-600 text-white">
                    <i class="ph-duotone ph-exam text-2xl"></i>
                </span>
                <div>
                    <div class="font-display text-base sm:text-lg font-bold text-slate-900 leading-tight">{{ $stage->location_name }} — {{ $stage->title }}</div>
                    <div class="text-xs font-extrabold text-slate-500 flex flex-wrap items-center gap-2 mt-0.5">
                        <span id="question-counter">Soal 1 dari {{ count($quizItems) }}</span>
                        <span>•</span>
                        <span>{{ $student->display_name }}</span>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <div class="{{ \App\Models\GameSetting::appSettings()['show_timer'] ? 'inline-flex' : 'hidden' }} items-center gap-1.5 rounded-xl bg-sky-100 border border-sky-200 px-3 py-1.5 font-mono text-sm font-extrabold text-sky-900">
                    <i class="ph-duotone ph-timer text-lg text-sky-600"></i>
                    <span id="quiz-timer">00:00</span>
                </div>
                <span class="inline-flex items-center gap-1 rounded-xl bg-emerald-100 border border-emerald-200 px-3 py-1.5 text-xs font-extrabold text-emerald-800">
                    <i class="ph-duotone ph-check-square text-base text-emerald-600"></i>
                    <span id="answered-count">0</span>/{{ count($quizItems) }}
                </span>
            </div>
        </div>
        <div class="h-3.5 w-full overflow-hidden rounded-full bg-slate-200">
            <div id="quiz-progress-bar" class="h-full rounded-full bg-gradient-to-r from-emerald-400 to-teal-500 transition-all duration-300" style="width: {{ count($quizItems) > 0 ? round(100 / count($quizItems)) : 0 }}%"></div>
        </div>
    </div>

    {{-- Collapsible Stimulus Drawer (Lihat Lagi Video / Cerita tanpa kehilangan jawaban!) --}}
    @if(($stage->video_type === 'youtube' && $stage->youtube_embed_url) || ($stage->video_type === 'upload' && $stage->video_path) || $stage->material_content)
        <div class="rounded-3xl bg-white/95 border-2 border-amber-200 shadow-md overflow-hidden backdrop-blur-md">
            <button type="button" id="toggle-stimulus-btn"
                class="w-full flex items-center justify-between gap-3 px-5 py-3 text-left font-display text-sm sm:text-base font-bold text-amber-950 bg-amber-50/85 hover:bg-amber-100/85 transition cursor-pointer">
                <span class="inline-flex items-center gap-2">
                    <i class="ph-duotone ph-{{ $stage->video_type !== 'none' ? 'film-reel' : 'book-open-text' }} text-xl text-amber-600"></i>
                    <span>{{ $stage->video_type !== 'none' ? 'Lihat Lagi Video Stimulus' : 'Baca Lagi Cerita / Materi Stimulus' }}</span>
                </span>
                <span id="toggle-stimulus-label" class="inline-flex items-center gap-1 rounded-full bg-white border border-amber-300 px-3 py-0.5 text-xs font-extrabold text-amber-800">
                    Buka <i class="ph-bold ph-caret-down"></i>
                </span>
            </button>

            <div id="stimulus-panel" class="hidden border-t border-amber-200 p-5 space-y-4">
                @if($stage->video_type === 'youtube' && $stage->youtube_embed_url)
                    <div class="overflow-hidden rounded-2xl border-2 border-slate-200 bg-black aspect-video">
                        <iframe class="h-full w-full" src="{{ $stage->youtube_embed_url }}"
                            title="Video Stimulus {{ $stage->title }}" frameborder="0" allowfullscreen></iframe>
                    </div>
                @elseif($stage->video_type === 'upload' && $stage->video_path)
                    <div class="overflow-hidden rounded-2xl border-2 border-slate-200 bg-black aspect-video">
                        <video controls class="h-full w-full">
                            <source src="{{ asset('storage/' . $stage->video_path) }}">
                        </video>
                    </div>
                @endif

                @if($stage->material_content)
                    <div class="prose max-w-none space-y-2 text-sm font-semibold leading-relaxed text-slate-700">
                        {!! Str::markdown($stage->material_content) !!}
                    </div>
                @endif
            </div>
        </div>
    @endif

    <form id="quiz-form" action="{{ route('game.quiz.submit', $stage) }}" method="POST">
        @csrf
        <input type="hidden" name="duration_seconds" id="duration_seconds" value="0">

        @foreach($quizItems as $index => $item)
            @php $q = $item['question']; @endphp
            <section class="quiz-slide {{ $index === 0 ? '' : 'hidden' }} card-game-shadow rounded-[2rem] bg-white/95 p-5 sm:p-8 border-4 border-white space-y-5 backdrop-blur-md"
                data-index="{{ $index }}">

                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-sky-100 border border-sky-200 px-3.5 py-1 text-xs font-extrabold text-sky-800">
                        <i class="ph-duotone ph-question text-base text-sky-600"></i>
                        Pertanyaan #{{ $index + 1 }}
                    </span>
                    <span class="inline-flex items-center gap-1 text-xs font-bold text-slate-400">
                        <i class="ph-duotone ph-lightbulb text-amber-500"></i>
                        Pembahasan muncul setelah semua soal selesai
                    </span>
                </div>

                {{-- Optional Narrative Reading Passage --}}
                @if($q->narrative_text)
                    <div class="rounded-2xl border-2 border-amber-200 bg-amber-50/85 p-4 sm:p-5">
                        <div class="mb-1.5 flex items-center gap-1.5 text-xs font-extrabold uppercase tracking-wider text-amber-800">
                            <i class="ph-duotone ph-book-open-text text-base text-amber-600"></i>
                            Bacalah Teks Cerita Berikut
                        </div>
                        <p class="text-sm sm:text-base font-semibold leading-relaxed text-slate-800 whitespace-pre-line">{{ $q->narrative_text }}</p>
                    </div>
                @endif

                {{-- Optional Question Image --}}
                @if($q->image_path)
                    <div class="overflow-hidden rounded-2xl border-2 border-slate-200 bg-slate-50 text-center">
                        <img src="{{ asset('storage/' . $q->image_path) }}" alt="Gambar soal {{ $index + 1 }}"
                            class="mx-auto max-h-72 w-auto object-contain">
                    </div>
                @endif

                {{-- Optional Question Video --}}
                @if($q->video_type === 'youtube' && $q->youtube_embed_url)
                    <div class="overflow-hidden rounded-2xl border-2 border-slate-200 bg-black aspect-video">
                        <iframe class="h-full w-full" src="{{ $q->youtube_embed_url }}"
                            title="Video soal {{ $index + 1 }}" frameborder="0" allowfullscreen></iframe>
                    </div>
                @elseif($q->video_type === 'upload' && $q->video_path)
                    <div class="overflow-hidden rounded-2xl border-2 border-slate-200 bg-black aspect-video">
                        <video controls class="h-full w-full">
                            <source src="{{ asset('storage/' . $q->video_path) }}">
                        </video>
                    </div>
                @endif

                {{-- Question Prompt --}}
                <h2 class="font-display text-xl sm:text-2xl font-bold leading-snug text-slate-900">
                    {{ $q->question_text }}
                </h2>

                {{-- Shuffled Options A-D --}}
                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach($item['options'] as $opt)
                        <label class="cursor-pointer block">
                            <input type="radio"
                                name="answers[{{ $q->id }}]"
                                value="{{ $opt['original_letter'] }}"
                                class="peer sr-only quiz-radio"
                                data-slide="{{ $index }}">
                            <div class="flex h-full items-center gap-3 rounded-2xl border-2 border-slate-200 bg-slate-50 p-4 text-left font-bold text-slate-800 transition hover:border-sky-400 hover:bg-sky-50 hover:-translate-y-0.5 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:ring-4 peer-checked:ring-emerald-200"
                                onclick="window.GameSFX && GameSFX.select()">
                                <span class="badge-3d flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white border border-slate-200 font-display text-base font-bold text-sky-700">
                                    {{ $opt['display_label'] }}
                                </span>
                                <span class="text-sm sm:text-base leading-snug">{{ $opt['text'] }}</span>
                            </div>
                        </label>
                    @endforeach
                </div>

                {{-- Free Back / Next / Submit Navigation --}}
                <div class="flex items-center justify-between gap-3 pt-4 border-t border-slate-100">
                    <button type="button"
                        class="btn-prev inline-flex items-center gap-1.5 rounded-2xl bg-slate-100 border border-slate-200 px-5 py-3 text-sm font-extrabold text-slate-700 hover:bg-slate-200 transition cursor-pointer {{ $index === 0 ? 'invisible' : '' }}">
                        <i class="ph-bold ph-arrow-left"></i> Sebelumnya
                    </button>

                    @if($index < count($quizItems) - 1)
                        <button type="button"
                            class="btn-next inline-flex items-center gap-1.5 rounded-2xl bg-gradient-to-r from-sky-500 to-blue-600 px-6 py-3 font-display text-base font-bold text-white shadow-md hover:scale-105 transition cursor-pointer">
                            Selanjutnya <i class="ph-bold ph-arrow-right"></i>
                        </button>
                    @else
                        <button type="submit" id="btn-submit-quiz"
                            class="btn-game-3d inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-emerald-500 to-teal-500 px-7 py-3.5 font-display text-base font-bold text-white cursor-pointer">
                            <i class="ph-fill ph-check-circle text-xl"></i>
                            Selesai &amp; Lihat Nilai!
                        </button>
                    @endif
                </div>
            </section>
        @endforeach

        {{-- Clickable Question Dots Indicator --}}
        <div class="mt-4 flex flex-wrap items-center justify-center gap-2">
            @foreach($quizItems as $index => $item)
                <button type="button"
                    class="quiz-dot flex h-10 w-10 items-center justify-center rounded-xl border-2 text-xs font-extrabold transition cursor-pointer {{ $index === 0 ? 'border-sky-500 bg-sky-500 text-white shadow-md' : 'border-white bg-white/85 text-slate-600 hover:bg-white' }}"
                    data-target="{{ $index }}">
                    {{ $index + 1 }}
                </button>
            @endforeach
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const slides = Array.from(document.querySelectorAll('.quiz-slide'));
    const dots = Array.from(document.querySelectorAll('.quiz-dot'));
    const counter = document.getElementById('question-counter');
    const progressBar = document.getElementById('quiz-progress-bar');
    const timerEl = document.getElementById('quiz-timer');
    const durationInput = document.getElementById('duration_seconds');
    const answeredEl = document.getElementById('answered-count');
    const total = slides.length;
    let current = 0;
    let elapsedSeconds = 0;

    const timerInterval = setInterval(() => {
        elapsedSeconds++;
        const m = String(Math.floor(elapsedSeconds / 60)).padStart(2, '0');
        const s = String(elapsedSeconds % 60).padStart(2, '0');
        timerEl.textContent = `${m}:${s}`;
        durationInput.value = String(elapsedSeconds);
    }, 1000);

    function isAnswered(idx) {
        return slides[idx].querySelector('input.quiz-radio:checked') !== null;
    }

    function updateStatus() {
        const answeredCount = slides.filter((_, i) => isAnswered(i)).length;
        answeredEl.textContent = String(answeredCount);

        dots.forEach((dot, i) => {
            if (i === current) {
                dot.className = 'quiz-dot flex h-10 w-10 items-center justify-center rounded-xl border-2 text-xs font-extrabold transition cursor-pointer border-sky-500 bg-sky-500 text-white shadow-md scale-105';
            } else if (isAnswered(i)) {
                dot.className = 'quiz-dot flex h-10 w-10 items-center justify-center rounded-xl border-2 text-xs font-extrabold transition cursor-pointer border-emerald-400 bg-emerald-100 text-emerald-800';
            } else {
                dot.className = 'quiz-dot flex h-10 w-10 items-center justify-center rounded-xl border-2 text-xs font-extrabold transition cursor-pointer border-white bg-white/85 text-slate-600 hover:bg-white';
            }
        });
    }

    function showSlide(idx) {
        current = Math.max(0, Math.min(total - 1, idx));
        slides.forEach((s, i) => s.classList.toggle('hidden', i !== current));
        counter.textContent = `Soal ${current + 1} dari ${total}`;
        progressBar.style.width = `${Math.round(((current + 1) / total) * 100)}%`;
        updateStatus();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    document.querySelectorAll('.btn-next').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (window.GameSFX) GameSFX.click();
            showSlide(current + 1);
        });
    });

    document.querySelectorAll('.btn-prev').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (window.GameSFX) GameSFX.click();
            showSlide(current - 1);
        });
    });

    dots.forEach((dot) => {
        dot.addEventListener('click', () => {
            if (window.GameSFX) GameSFX.click();
            showSlide(parseInt(dot.dataset.target, 10));
        });
    });

    document.querySelectorAll('.quiz-radio').forEach((radio) => {
        radio.addEventListener('change', updateStatus);
    });

    const quizForm = document.getElementById('quiz-form');
    quizForm.addEventListener('submit', (e) => {
        if (quizForm.dataset.swalConfirmed === '1') {
            return;
        }
        const unanswered = slides.filter((_, i) => !isAnswered(i)).length;
        if (unanswered > 0 && window.Swal) {
            e.preventDefault();
            window.Swal.fire({
                title: 'Ada Soal Belum Dijawab',
                text: `Masih ada ${unanswered} soal yang belum kamu jawab. Tetap kirim sekarang dan lihat pembahasan?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Kirim Sekarang',
                cancelButtonText: 'Cek Lagi',
                reverseButtons: true,
                customClass: {
                    popup: 'pc-swal-popup',
                    title: 'pc-swal-title',
                    confirmButton: 'rounded-xl bg-emerald-600 hover:bg-emerald-700 px-5 py-2.5 text-sm font-extrabold text-white shadow cursor-pointer mx-1',
                    cancelButton: 'rounded-xl bg-slate-100 border border-slate-200 px-5 py-2.5 text-sm font-extrabold text-slate-700 hover:bg-slate-200 cursor-pointer mx-1',
                },
            }).then((result) => {
                if (result.isConfirmed) {
                    clearInterval(timerInterval);
                    durationInput.value = String(Math.max(1, elapsedSeconds));
                    if (window.GameSFX) GameSFX.star();
                    quizForm.dataset.swalConfirmed = '1';
                    quizForm.submit();
                }
            });
            return;
        }
        clearInterval(timerInterval);
        durationInput.value = String(Math.max(1, elapsedSeconds));
        if (window.GameSFX) GameSFX.star();
    });

    const stimBtn = document.getElementById('toggle-stimulus-btn');
    const stimPanel = document.getElementById('stimulus-panel');
    const stimLabel = document.getElementById('toggle-stimulus-label');
    if (stimBtn && stimPanel) {
        stimBtn.addEventListener('click', () => {
            if (window.GameSFX) GameSFX.click();
            const isHidden = stimPanel.classList.toggle('hidden');
            stimLabel.innerHTML = isHidden
                ? 'Buka <i class="ph-bold ph-caret-down"></i>'
                : 'Tutup <i class="ph-bold ph-caret-up"></i>';
        });
    }
});
</script>
@endpush
@endsection
