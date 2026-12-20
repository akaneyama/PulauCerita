@extends('layouts.admin')

@section('title', 'Analisis Butir Soal')
@section('header', 'Analisis Butir Soal')
@section('subheader', 'Lihat persentase benar dan kategori tingkat kesukaran setiap soal untuk kebutuhan bab hasil skripsi')

@section('content')
<div class="space-y-5">
    <div class="rounded-2xl bg-white p-4 shadow-sm border border-slate-200">
        <form method="GET" class="flex flex-wrap items-center gap-2">
            <select name="stage_id" onchange="this.form.submit()" class="rounded-xl border border-slate-300 px-3 py-2 text-xs font-bold">
                <option value="">Semua Stage</option>
                @foreach($stages as $st)
                    <option value="{{ $st->id }}" {{ $stageId === $st->id ? 'selected' : '' }}>
                        Stage {{ $st->order_number }} — {{ $st->location_name }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="rounded-2xl bg-white shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs font-extrabold uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Stage</th>
                        <th class="px-4 py-3">Pertanyaan</th>
                        <th class="px-4 py-3 text-center">Dijawab</th>
                        <th class="px-4 py-3 text-center">Benar</th>
                        <th class="px-4 py-3 text-center">% Benar</th>
                        <th class="px-4 py-3 text-center">Kategori</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-semibold">
                    @forelse($rows as $row)
                        <tr>
                            <td class="px-5 py-3 text-xs whitespace-nowrap font-bold text-slate-600">
                                {{ $row->question?->stage?->location_name ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-xs font-bold text-slate-800 max-w-md">
                                {{ $row->question?->question_text }}
                            </td>
                            <td class="px-4 py-3 text-center font-bold">{{ $row->total_answered }}</td>
                            <td class="px-4 py-3 text-center font-bold text-emerald-700">{{ $row->correct_count }}</td>
                            <td class="px-4 py-3 text-center font-display font-bold text-slate-900">{{ $row->accuracy }}%</td>
                            <td class="px-4 py-3 text-center">
                                <span class="rounded-full px-2.5 py-0.5 text-[10px] font-extrabold {{ $row->category === 'Mudah' ? 'bg-emerald-100 text-emerald-700' : ($row->category === 'Sedang' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-700') }}">
                                    {{ $row->category }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-sm font-bold text-slate-400">
                                Belum ada data jawaban siswa untuk dianalisis.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
