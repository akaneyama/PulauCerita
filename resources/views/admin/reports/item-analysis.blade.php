@extends('layouts.admin')

@section('title', 'Analisis Butir Soal')
@section('header', 'Analisis Butir Soal')
@section('subheader', 'Lihat persentase benar dan tingkat kesukaran setiap soal untuk kebutuhan bab hasil skripsi')

@section('content')
<div class="space-y-5">
    <div class="rounded-2xl bg-white p-4 shadow-sm border border-slate-200">
        <form method="GET" class="flex flex-col sm:flex-row sm:items-center gap-2">
            <label class="text-xs font-extrabold uppercase text-slate-500">Filter Stage:</label>
            <select name="stage_id" onchange="this.form.submit()" class="w-full sm:w-auto rounded-xl border border-slate-300 px-3 py-2 text-xs font-bold outline-none focus:border-emerald-500">
                <option value="">Semua Stage</option>
                @foreach($stages as $st)
                    <option value="{{ $st->id }}" {{ $stageId === $st->id ? 'selected' : '' }}>
                        Stage {{ $st->order_number }} — {{ $st->location_name }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    {{-- Mobile Card List --}}
    <div class="grid gap-3 md:hidden">
        @forelse($rows as $row)
            <div class="rounded-2xl bg-white p-4 shadow-sm border border-slate-200 space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <span class="inline-flex items-center gap-1 rounded-full bg-sky-100 px-2.5 py-0.5 text-[10px] font-extrabold text-sky-800">
                        <i class="ph-duotone ph-flag-banner"></i>
                        {{ $row->question?->stage?->location_name ?? '-' }}
                    </span>
                    <span class="rounded-full px-2.5 py-0.5 text-[10px] font-extrabold {{ $row->category === 'Mudah' ? 'bg-emerald-100 text-emerald-700' : ($row->category === 'Sedang' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-700') }}">
                        {{ $row->category }}
                    </span>
                </div>

                <p class="text-xs font-bold text-slate-800 leading-relaxed">
                    {{ $row->question?->question_text }}
                </p>

                <div class="grid grid-cols-3 gap-2 rounded-xl bg-slate-50 p-2.5 text-center text-xs">
                    <div>
                        <div class="text-[10px] font-bold text-slate-400">Dijawab</div>
                        <div class="font-display font-bold text-slate-800">{{ $row->total_answered }}</div>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-slate-400">Benar</div>
                        <div class="font-display font-bold text-emerald-700">{{ $row->correct_count }}</div>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-slate-400">Akurasi</div>
                        <div class="font-display font-bold text-slate-900">{{ $row->accuracy }}%</div>
                    </div>
                </div>

                <div class="h-2 w-full overflow-hidden rounded-full bg-slate-100">
                    <div class="h-full rounded-full {{ $row->category === 'Mudah' ? 'bg-emerald-500' : ($row->category === 'Sedang' ? 'bg-amber-400' : 'bg-rose-500') }}"
                        style="width: {{ min(100, max(0, $row->accuracy)) }}%"></div>
                </div>
            </div>
        @empty
            <div class="rounded-2xl bg-white p-8 text-center border border-slate-200 text-sm font-bold text-slate-400">
                Belum ada data jawaban siswa untuk dianalisis.
            </div>
        @endforelse
    </div>

    {{-- Desktop Table --}}
    <div class="hidden md:block rounded-2xl bg-white shadow-sm border border-slate-200 overflow-hidden">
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
                        <tr class="hover:bg-slate-50">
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
                            <td colspan="6" class="px-5 py-10 text-center text-sm font-bold text-slate-400">
                                Belum ada data jawaban siswa untuk dianalisis.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $rows->links() }}</div>
</div>
@endsection
