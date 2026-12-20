@extends('layouts.admin')

@section('title', 'Sesi Online')
@section('header', 'Kelola Kode Sesi Online')
@section('subheader', 'Buat kode ruang agar siswa bisa bermain bersama di Mode Online dan terkelompokkan otomatis')

@section('content')
<div class="grid gap-6 lg:grid-cols-12">
    <div class="lg:col-span-4">
        <div class="rounded-2xl bg-white p-5 shadow-sm border border-slate-200">
            <h2 class="font-display text-lg font-bold text-slate-900 mb-4 flex items-center gap-2">
                <i class="ph-duotone ph-plus-circle text-xl text-emerald-600"></i>
                Buat Sesi Baru
            </h2>
            <form action="{{ route('admin.sessions.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Kode Sesi</label>
                    <input type="text" name="code" value="{{ old('code') }}" required
                        placeholder="Contoh: 5A-PRE"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-extrabold uppercase outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Nama Sesi</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        placeholder="Contoh: Kelas 5A - Uji Coba Awal"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-bold outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Keterangan (Opsional)</label>
                    <textarea name="description" rows="2"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm font-semibold outline-none focus:border-emerald-500">{{ old('description') }}</textarea>
                </div>
                <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-extrabold text-white hover:bg-emerald-700 cursor-pointer">
                    <i class="ph-bold ph-floppy-disk"></i> Simpan Kode Sesi
                </button>
            </form>
        </div>
    </div>

    <div class="lg:col-span-8">
        <div class="rounded-2xl bg-white shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-extrabold uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Kode</th>
                            <th class="px-4 py-3">Nama Sesi</th>
                            <th class="px-4 py-3 text-center">Siswa</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-semibold">
                        @forelse($sessions as $s)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-3">
                                    <span class="rounded-lg bg-sky-100 px-2.5 py-1 font-mono text-xs font-extrabold text-sky-900">{{ $s->code }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-bold text-slate-900">{{ $s->name }}</div>
                                    @if($s->description)
                                        <div class="text-xs text-slate-500">{{ $s->description }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center font-bold text-slate-700">{{ $s->students_count }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="rounded-full px-2.5 py-0.5 text-[10px] font-extrabold {{ $s->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                                        {{ $s->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right space-x-1 whitespace-nowrap">
                                    <a href="{{ route('admin.reports.index', ['session_id' => $s->id]) }}"
                                        class="inline-flex items-center gap-1 rounded-lg bg-sky-100 px-2.5 py-1 text-xs font-extrabold text-sky-800 hover:bg-sky-200">
                                        <i class="ph-bold ph-chart-line-up"></i> Rekap
                                    </a>
                                    <form action="{{ route('admin.sessions.toggle', $s) }}" method="POST" class="inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="inline-flex items-center gap-1 rounded-lg bg-amber-100 px-2.5 py-1 text-xs font-extrabold text-amber-800 hover:bg-amber-200 cursor-pointer">
                                            <i class="ph-bold ph-power"></i> {{ $s->is_active ? 'Matikan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.sessions.destroy', $s) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Hapus sesi ini? Data siswa tetap tersimpan sebagai Umum.')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="inline-flex items-center rounded-lg bg-rose-100 px-2.5 py-1 text-xs font-extrabold text-rose-700 hover:bg-rose-200 cursor-pointer" title="Hapus">
                                            <i class="ph-bold ph-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-sm font-bold text-slate-400">
                                    Belum ada sesi online.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
