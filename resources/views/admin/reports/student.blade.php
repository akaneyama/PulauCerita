@extends('layouts.admin')

@section('title', 'Detail Siswa — ' . $student->display_name)
@section('header', 'Detail Progres: ' . $student->display_name)
@section('subheader', 'Kelas ' . $student->grade . ' • Absen #' . $student->attendance_number . ' • Mode ' . $student->mode_label . ' • Sesi: ' . ($student->gameSession?->code ?? 'UMUM'))

@section('content')
<div class="space-y-5">
    <a href="{{ route('admin.reports.index') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-white border border-slate-200 px-3.5 py-2 text-xs font-extrabold text-slate-700 hover:bg-slate-50">
        <i class="ph-bold ph-arrow-left"></i> Kembali ke Rekap
    </a>

    @forelse($student->attempts as $attempt)
        <div class="rounded-2xl bg-white p-5 shadow-sm border border-slate-200 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-3">
                <div>
                    <div class="text-xs font-extrabold uppercase text-slate-400">{{ $attempt->completed_at?->format('d M Y H:i') }}</div>
                    <h3 class="font-display text-lg font-bold text-slate-900 flex items-center gap-2">
                        <i class="ph-duotone ph-flag-banner text-emerald-600"></i>
                        Stage {{ $attempt->stage->order_number }} — {{ $attempt->stage->location_name }}
                    </h3>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-right">
                        <div class="text-[10px] font-extrabold uppercase text-slate-400">Waktu</div>
                        <div class="inline-flex items-center gap-1 text-sm font-extrabold text-sky-700">
                            <i class="ph-duotone ph-timer"></i> {{ $attempt->formatted_duration }}
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-[10px] font-extrabold uppercase text-slate-400">Skor</div>
                        <div class="font-display text-2xl font-bold text-emerald-600">{{ $attempt->score }}</div>
                    </div>
                    <div class="text-lg whitespace-nowrap">
                        @for($i = 1; $i <= 3; $i++)
                            <i class="ph-fill ph-star {{ $i <= $attempt->stars ? 'text-amber-400' : 'text-slate-200' }}"></i>
                        @endfor
                    </div>
                </div>
            </div>

            <div class="grid gap-2">
                @foreach($attempt->answers as $idx => $ans)
                    <div class="rounded-xl border px-3.5 py-2.5 text-xs font-semibold {{ $ans->is_correct ? 'border-emerald-200 bg-emerald-50/50' : 'border-rose-200 bg-rose-50/50' }}">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-bold text-slate-800">{{ $idx + 1 }}. {{ $ans->question->question_text }}</span>
                            <span class="shrink-0 inline-flex items-center gap-1 font-extrabold {{ $ans->is_correct ? 'text-emerald-700' : 'text-rose-700' }}">
                                <i class="ph-bold {{ $ans->is_correct ? 'ph-check' : 'ph-x' }}"></i>
                                {{ $ans->is_correct ? 'Benar' : 'Salah' }}
                            </span>
                        </div>
                        <div class="mt-1 text-slate-600">
                            Jawaban siswa: <strong>{{ $ans->selected_option ?? '-' }}</strong>
                            @if(!$ans->is_correct)
                                • Kunci: <strong class="text-emerald-700">{{ $ans->question->correct_option }}</strong>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <div class="rounded-2xl bg-white p-10 text-center border border-slate-200 text-sm font-bold text-slate-400">
            Siswa ini belum menyelesaikan kuis apa pun.
        </div>
    @endforelse
</div>
@endsection
