@extends('layouts.admin')

@section('title', 'Log Aktivitas')
@section('header', 'Log Aktivitas & Sistem')
@section('subheader', 'Pantau riwayat login, perubahan pengaturan, aktivitas siswa, dan log error server')

@section('content')
<div class="space-y-5">
    {{-- Tabs --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.logs.index', ['tab' => 'activity']) }}"
                class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2 text-xs font-extrabold transition {{ $tab !== 'system' ? 'bg-slate-900 text-white shadow' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }}">
                <i class="ph-duotone ph-clock-counter-clockwise text-base"></i>
                Log Aktivitas ({{ $counts['all'] }})
            </a>
            @if($showSystemLogs)
                <a href="{{ route('admin.logs.index', ['tab' => 'system']) }}"
                    class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2 text-xs font-extrabold transition {{ $tab === 'system' ? 'bg-slate-900 text-white shadow' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }}">
                    <i class="ph-duotone ph-terminal-window text-base"></i>
                    Log Sistem (Daily)
                </a>
            @endif
        </div>

        @if($tab !== 'system' && $counts['all'] > 0)
            <form action="{{ route('admin.logs.clear') }}" method="POST"
                onsubmit="return confirm('Bersihkan seluruh riwayat log aktivitas?')">
                @csrf @method('DELETE')
                <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl bg-rose-50 border border-rose-200 px-3.5 py-2 text-xs font-extrabold text-rose-700 hover:bg-rose-100 cursor-pointer">
                    <i class="ph-bold ph-trash"></i> Bersihkan Log
                </button>
            </form>
        @endif
    </div>

    @if($tab === 'system' && $showSystemLogs)
        {{-- System Log Viewer (Daily Files) --}}
        <div class="rounded-2xl bg-slate-900 text-slate-100 p-4 sm:p-5 shadow-sm border border-slate-800 space-y-3">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs font-bold text-slate-400">
                <span class="inline-flex items-center gap-1.5">
                    <i class="ph-duotone ph-file-text text-base text-emerald-400"></i>
                    {{ $selectedLogFile ? "storage/logs/{$selectedLogFile} (150 baris terakhir)" : 'Belum ada file log harian' }}
                </span>

                @if(!empty($availableLogFiles))
                    <form method="GET" class="flex items-center gap-2">
                        <input type="hidden" name="tab" value="system">
                        <select name="file" onchange="this.form.submit()"
                            class="rounded-lg border border-slate-700 bg-slate-800 px-3 py-1.5 text-xs font-bold text-slate-100 outline-none focus:border-emerald-500">
                            @foreach($availableLogFiles as $lf)
                                <option value="{{ $lf }}" {{ $selectedLogFile === $lf ? 'selected' : '' }}>{{ $lf }}</option>
                            @endforeach
                        </select>
                    </form>
                @endif
            </div>

            @if(empty($systemLogLines))
                <div class="rounded-xl bg-slate-800/80 p-8 text-center text-sm font-bold text-emerald-400">
                    <i class="ph-duotone ph-check-circle text-3xl mb-1"></i>
                    <p>Tidak ada log error sistem saat ini — server berjalan bersih!</p>
                </div>
            @else
                <div class="max-h-[540px] overflow-auto rounded-xl bg-slate-950 p-3 font-mono text-[11px] leading-relaxed space-y-1">
                    @foreach($systemLogLines as $line)
                        <div class="break-all {{ str_contains($line, '.ERROR') || str_contains($line, 'Exception') ? 'text-rose-400' : (str_contains($line, '.WARNING') ? 'text-amber-300' : 'text-slate-300') }}">
                            {{ $line }}
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @else
        {{-- Category Chips & Search --}}
        <div class="rounded-2xl bg-white p-4 shadow-sm border border-slate-200 space-y-3">
            <div class="flex flex-wrap gap-1.5">
                @foreach([
                    '' => 'Semua (' . $counts['all'] . ')',
                    'auth' => 'Login/Logout (' . $counts['auth'] . ')',
                    'admin' => 'Admin (' . $counts['admin'] . ')',
                    'setting' => 'Pengaturan (' . $counts['setting'] . ')',
                    'student' => 'Siswa (' . $counts['student'] . ')',
                ] as $catKey => $catLabel)
                    <a href="{{ route('admin.logs.index', array_filter(['category' => $catKey, 'search' => $search])) }}"
                        class="rounded-full px-3 py-1 text-xs font-extrabold transition {{ ($category ?? '') === $catKey ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        {{ $catLabel }}
                    </a>
                @endforeach
            </div>

            <form method="GET" class="flex flex-col sm:flex-row gap-2">
                @if($category)
                    <input type="hidden" name="category" value="{{ $category }}">
                @endif
                <div class="relative flex-1">
                    <i class="ph-bold ph-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, aksi, atau keterangan..."
                        class="w-full rounded-xl border border-slate-300 pl-8 pr-3 py-2 text-xs font-bold outline-none focus:border-emerald-500">
                </div>
                <button type="submit" class="inline-flex items-center justify-center gap-1 rounded-xl bg-slate-800 px-4 py-2 text-xs font-extrabold text-white cursor-pointer hover:bg-slate-700">
                    <i class="ph-bold ph-funnel"></i> Cari
                </button>
            </form>
        </div>

        {{-- Responsive Log List (Cards on Mobile, Table on Desktop) --}}
        @php
            $badgeColors = [
                'auth' => 'bg-sky-100 text-sky-800',
                'admin' => 'bg-violet-100 text-violet-800',
                'setting' => 'bg-amber-100 text-amber-800',
                'student' => 'bg-emerald-100 text-emerald-800',
                'system' => 'bg-slate-200 text-slate-700',
            ];
        @endphp

        <div class="grid gap-3 md:hidden">
            @forelse($logs as $log)
                <div class="rounded-2xl bg-white p-4 shadow-sm border border-slate-200 space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <span class="rounded-full px-2.5 py-0.5 text-[10px] font-extrabold uppercase {{ $badgeColors[$log->category] ?? 'bg-slate-100 text-slate-700' }}">
                            {{ $log->category }}
                        </span>
                        <span class="text-[11px] font-semibold text-slate-400">{{ $log->created_at?->format('d M Y H:i') }}</span>
                    </div>
                    <div class="font-bold text-sm text-slate-900">{{ $log->action }}</div>
                    @if($log->description)
                        <p class="text-xs font-semibold text-slate-600">{{ $log->description }}</p>
                    @endif
                    <div class="flex items-center justify-between text-[11px] font-bold text-slate-500 border-t border-slate-100 pt-2">
                        <span class="truncate">{{ $log->actor_name ?: 'Sistem' }}</span>
                        <span class="font-mono text-slate-400">{{ $log->ip_address ?: '-' }}</span>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl bg-white p-8 text-center border border-slate-200 text-sm font-bold text-slate-400">
                    Belum ada catatan aktivitas.
                </div>
            @endforelse
        </div>

        <div class="hidden md:block rounded-2xl bg-white shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-extrabold uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Waktu</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Pelaku</th>
                            <th class="px-4 py-3">Aksi &amp; Keterangan</th>
                            <th class="px-4 py-3 text-right">IP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-semibold">
                        @forelse($logs as $log)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-3 text-xs text-slate-500 whitespace-nowrap">{{ $log->created_at?->format('d M Y H:i') }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full px-2.5 py-0.5 text-[10px] font-extrabold uppercase {{ $badgeColors[$log->category] ?? 'bg-slate-100 text-slate-700' }}">
                                        {{ $log->category }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-xs font-bold text-slate-800 whitespace-nowrap">{{ $log->actor_name ?: 'Sistem' }}</td>
                                <td class="px-4 py-3">
                                    <div class="text-xs font-extrabold text-slate-900">{{ $log->action }}</div>
                                    @if($log->description)
                                        <div class="text-xs text-slate-500">{{ $log->description }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right font-mono text-[11px] text-slate-400 whitespace-nowrap">{{ $log->ip_address ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-sm font-bold text-slate-400">
                                    Belum ada catatan aktivitas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $logs->links() }}</div>
    @endif
</div>
@endsection
