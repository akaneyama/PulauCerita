@extends('layouts.game')

@section('title', 'Mulai Petualangan')

@section('background_layer')
    {{-- Soft-blurred Active Map Artwork Backdrop + Bright Sky Gradient Veil --}}
    <div class="pointer-events-none fixed inset-0 z-0 overflow-hidden">
        <img src="{{ asset($activeMap['file']) }}" alt=""
            class="h-full w-full scale-105 object-cover blur-[5px] opacity-60">
        <div class="absolute inset-0 bg-gradient-to-b from-sky-200/75 via-sky-100/65 to-emerald-100/80"></div>
        {{-- Subtle ambient floating sparkles --}}
        <i class="ph-fill ph-sparkle absolute top-28 left-[8%] text-3xl text-amber-300/90 animate-sparkle hidden md:block"></i>
        <i class="ph-fill ph-sparkle absolute top-44 right-[7%] text-2xl text-white/95 animate-sparkle hidden md:block" style="animation-delay: 0.9s"></i>
        <i class="ph-fill ph-sparkle absolute bottom-24 left-[14%] text-2xl text-yellow-300/85 animate-sparkle hidden md:block" style="animation-delay: 1.6s"></i>
    </div>
@endsection

@section('content')
<div class="relative mx-auto max-w-6xl px-4 pt-5 space-y-7">
    <div class="grid items-start gap-7 lg:grid-cols-12">
        {{-- Left Hero Showcase --}}
        <div class="lg:col-span-6 space-y-5">
            <div class="text-center lg:text-left">
                <!-- jangan dipakai -->
                <!-- <span class="inline-flex items-center gap-2 rounded-full bg-white/90 border-2 border-amber-300 px-4 py-1.5 text-xs font-extrabold text-amber-900 shadow-md backdrop-blur-sm">
                    <i class="ph-fill ph-sparkle text-amber-500 text-sm"></i>
                    Bahasa Indonesia • Literasi Naratif Kelas 4 &amp; 5 SD
                </span> -->

                <h1 class="mt-4 font-display text-4xl sm:text-5xl font-bold leading-[1.12] text-sky-950 drop-shadow-[0_2px_0_rgba(255,255,255,0.9)]">
                    Petualangan Seru di <span class="text-emerald-600">{{ $activeMap['name'] }}!</span>
                </h1>

                <p class="mt-3 text-base font-bold text-sky-950/80 leading-relaxed max-w-xl mx-auto lg:mx-0">
                    Tonton animasi cerita rakyat, jelajahi 3 pos peta 3D, jawab kuis acak dengan <strong>pembahasan langsung</strong>, dan raih peringkat tercepat!
                </p>
            </div>

            {{-- Live Active Map Preview Card --}}
            <div class="relative overflow-hidden rounded-[2rem] border-4 border-white shadow-2xl shadow-sky-950/25 group">
                <img src="{{ asset($activeMap['file']) }}" alt="Peta {{ $activeMap['name'] }}"
                    class="aspect-[16/9] w-full object-cover group-hover:scale-105 transition duration-700">
                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-950/85 via-slate-900/35 to-transparent p-4 sm:p-5 flex items-end justify-between gap-2">
                    <div class="flex items-center gap-3">
                        <span class="badge-3d flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-400 to-teal-500 text-white">
                            <i class="ph-duotone ph-island text-2xl"></i>
                        </span>
                        <div>
                            <div class="text-[10px] font-extrabold uppercase tracking-wider text-amber-300">Peta Aktif Saat Ini</div>
                            <div class="font-display text-xl font-bold text-white leading-tight">{{ $activeMap['name'] }}</div>
                        </div>
                    </div>
                    <span class="inline-flex items-center gap-1 rounded-full bg-amber-400 px-3 py-1 text-xs font-extrabold text-amber-950 shadow">
                        <i class="ph-fill ph-flag-banner text-sm"></i> 3 Stage
                    </span>
                </div>
            </div>

            <!-- {{--gausah ya--}}
            <div class="grid grid-cols-3 gap-2.5">
                <div class="rounded-2xl bg-white/92 p-3 text-center shadow-md border-2 border-white backdrop-blur-sm">
                    <div class="badge-3d mx-auto flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-400 to-teal-500 text-white">
                        <i class="ph-duotone ph-film-reel text-2xl"></i>
                    </div>
                    <div class="mt-2 font-display text-xs font-bold text-slate-900">Stage 1</div>
                    <div class="text-[10px] font-bold text-slate-500">Video + Kuis</div>
                </div>
                <div class="rounded-2xl bg-white/92 p-3 text-center shadow-md border-2 border-white backdrop-blur-sm">
                    <div class="badge-3d mx-auto flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-sky-400 to-blue-500 text-white">
                        <i class="ph-duotone ph-book-open-text text-2xl"></i>
                    </div>
                    <div class="mt-2 font-display text-xs font-bold text-slate-900">Stage 2</div>
                    <div class="text-[10px] font-bold text-slate-500">Cerita + Kuis</div>
                </div>
                <div class="rounded-2xl bg-white/92 p-3 text-center shadow-md border-2 border-white backdrop-blur-sm">
                    <div class="badge-3d mx-auto flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-violet-400 to-purple-500 text-white">
                        <i class="ph-duotone ph-trophy text-2xl"></i>
                    </div>
                    <div class="mt-2 font-display text-xs font-bold text-slate-900">Stage 3</div>
                    <div class="text-[10px] font-bold text-slate-500">Evaluasi Akhir</div>
                </div>
            </div> -->

            {{-- Mini Gallery of 4 Worlds --}}
            <div class="rounded-2xl bg-white/90 p-3.5 shadow-md border-2 border-white backdrop-blur-sm">
                <div class="mb-2.5 flex items-center justify-between text-[11px] font-extrabold text-slate-700 px-1">
                    <span class="inline-flex items-center gap-1.5">
                        <i class="ph-duotone ph-globe-hemisphere-east text-base text-emerald-600"></i>
                        Koleksi Dunia Petualangan (4 Peta)
                    </span>
                    <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] text-emerald-700">Diatur Guru</span>
                </div>
                <div class="grid grid-cols-4 gap-2">
                    @foreach($mapThemes as $mKey => $mVal)
                        <div class="relative overflow-hidden rounded-xl border-2 transition {{ $activeMap['key'] === $mKey ? 'border-emerald-500 ring-2 ring-emerald-200 shadow' : 'border-white opacity-80 hover:opacity-100' }}">
                            <img src="{{ asset($mVal['file']) }}" alt="{{ $mVal['name'] }}" class="aspect-[16/10] w-full object-cover" title="{{ $mVal['name'] }}">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Right Play Form Card --}}
        <div class="lg:col-span-6">
            <div class="card-game-shadow rounded-[2rem] bg-white/95 p-6 sm:p-8 border-4 border-white backdrop-blur-md">
                {{-- Card Header --}}
                <div class="flex items-center gap-3.5 mb-6">
                    <span class="badge-3d flex h-13 w-13 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-400 via-orange-400 to-orange-500 text-white animate-float-slow">
                        <i class="ph-duotone ph-compass text-3xl"></i>
                    </span>
                    <div>
                        <h2 class="font-display text-2xl font-bold text-slate-900 leading-tight">Pilih Mode &amp; Mulai Main</h2>
                        <!-- <p class="text-xs font-bold text-slate-500 flex items-center gap-1 mt-0.5"> gausah
                            <i class="ph-fill ph-lightning text-amber-500"></i>
                            Tanpa password — langsung berpetualang!
                        </p> -->
                    </div>
                </div>

                @if($errors->any())
                    <div class="mb-4 rounded-2xl border-2 border-rose-200 bg-rose-50 px-4 py-3 text-xs font-bold text-rose-700 space-y-1">
                        @foreach($errors->all() as $error)
                            <div class="flex items-center gap-1.5">
                                <i class="ph-fill ph-warning-circle text-base shrink-0"></i>
                                <span>{{ $error }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('game.start') }}" method="POST" class="space-y-4">
                    @csrf

                    {{-- Optional Multi-Materi Selector (Only visible when admin enables it & >= 2 active materials) --}}
                    @if(!empty($settings['allow_student_pick_material']) && isset($materials) && $materials->count() > 1)
                        <div>
                            <label class="flex items-center gap-1.5 text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-2">
                                <i class="ph-duotone ph-books text-base text-violet-600"></i>
                                Pilih Tema Materi
                            </label>
                            <div class="grid gap-2 sm:grid-cols-2">
                                @foreach($materials as $mat)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="material_id" value="{{ $mat->id }}" class="peer sr-only"
                                            {{ (int) old('material_id', $defaultMaterial?->id ?? $materials->first()->id) === $mat->id ? 'checked' : '' }}>
                                        <div class="rounded-2xl border-2 border-slate-200 bg-slate-50 px-3.5 py-2.5 transition hover:border-violet-300 peer-checked:border-violet-500 peer-checked:bg-violet-50 peer-checked:ring-2 peer-checked:ring-violet-200"
                                            onclick="window.GameSFX && GameSFX.select()">
                                            <div class="font-display text-sm font-bold text-slate-900 leading-tight">{{ $mat->title }}</div>
                                            <div class="text-[10px] font-bold text-slate-500 mt-0.5">{{ $mat->active_stages_count }} Stage</div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- 3 Glossy Mode Cards (Respects Admin Settings!) --}}
                    @php
                        $allowedModes = array_values(array_filter([
                            $settings['allow_solo'] ? 'solo' : null,
                            $settings['allow_group'] ? 'group' : null,
                            $settings['allow_online'] ? 'online' : null,
                        ]));
                        $oldMode = old('play_mode', $allowedModes[0] ?? 'solo');
                        if (!in_array($oldMode, $allowedModes, true)) {
                            $oldMode = $allowedModes[0] ?? 'solo';
                        }
                        $oldOnlineType = old('online_type', 'solo');
                        $modeGridCols = count($allowedModes) === 1 ? 'grid-cols-1' : (count($allowedModes) === 2 ? 'grid-cols-2' : 'grid-cols-3');
                    @endphp
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-2">Pilih Mode Bermain</label>
                        <div class="grid {{ $modeGridCols }} gap-2.5">
                            @if($settings['allow_solo'])
                                <label class="cursor-pointer group">
                                    <input type="radio" name="play_mode" value="solo" class="peer sr-only mode-radio" {{ $oldMode === 'solo' ? 'checked' : '' }}>
                                    <div class="flex flex-col items-center rounded-2xl border-2 border-slate-200 bg-slate-50/90 p-3 text-center transition duration-150 hover:border-emerald-300 hover:-translate-y-0.5 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:ring-4 peer-checked:ring-emerald-100 peer-checked:shadow-md"
                                        onclick="window.GameSFX && GameSFX.select()">
                                        <span class="badge-3d flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-400 to-teal-500 text-white">
                                            <i class="ph-duotone ph-user-circle text-3xl"></i>
                                        </span>
                                        <span class="mt-2 font-display text-sm font-bold text-slate-900">Solo</span>
                                        <span class="text-[10px] font-bold text-slate-500">Main Sendiri</span>
                                    </div>
                                </label>
                            @endif

                            @if($settings['allow_group'])
                                <label class="cursor-pointer group">
                                    <input type="radio" name="play_mode" value="group" class="peer sr-only mode-radio" {{ $oldMode === 'group' ? 'checked' : '' }}>
                                    <div class="flex flex-col items-center rounded-2xl border-2 border-slate-200 bg-slate-50/90 p-3 text-center transition duration-150 hover:border-amber-300 hover:-translate-y-0.5 peer-checked:border-amber-500 peer-checked:bg-amber-50 peer-checked:ring-4 peer-checked:ring-amber-100 peer-checked:shadow-md"
                                        onclick="window.GameSFX && GameSFX.select()">
                                        <span class="badge-3d flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 text-white">
                                            <i class="ph-duotone ph-users-three text-3xl"></i>
                                        </span>
                                        <span class="mt-2 font-display text-sm font-bold text-slate-900">Kelompok</span>
                                        <span class="text-[10px] font-bold text-slate-500">2 Orang</span>
                                    </div>
                                </label>
                            @endif

                            @if($settings['allow_online'])
                                <label class="cursor-pointer group">
                                    <input type="radio" name="play_mode" value="online" class="peer sr-only mode-radio" {{ $oldMode === 'online' ? 'checked' : '' }}>
                                    <div class="flex flex-col items-center rounded-2xl border-2 border-slate-200 bg-slate-50/90 p-3 text-center transition duration-150 hover:border-sky-300 hover:-translate-y-0.5 peer-checked:border-sky-500 peer-checked:bg-sky-50 peer-checked:ring-4 peer-checked:ring-sky-100 peer-checked:shadow-md"
                                        onclick="window.GameSFX && GameSFX.select()">
                                        <span class="badge-3d flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-sky-400 to-blue-600 text-white">
                                            <i class="ph-duotone ph-broadcast text-3xl"></i>
                                        </span>
                                        <span class="mt-2 font-display text-sm font-bold text-slate-900">Online</span>
                                        <span class="text-[10px] font-bold text-slate-500">Pakai Kode</span>
                                    </div>
                                </label>
                            @endif
                        </div>
                    </div>

                    {{-- Online Mode Options (Code + Sub-choice) --}}
                    <div id="online-box" class="hidden rounded-2xl border-2 border-sky-200 bg-sky-50/85 p-4 space-y-3">
                        <div>
                            <label for="session_code" class="flex items-center justify-between text-xs font-extrabold uppercase tracking-wider text-sky-900 mb-1">
                                <span class="inline-flex items-center gap-1"><i class="ph-duotone ph-key text-base text-sky-600"></i> Kode Ruang dari Guru</span>
                                <span class="text-sky-600">Wajib</span>
                            </label>
                            <input type="text" id="session_code" name="session_code" value="{{ old('session_code') }}"
                                placeholder="Contoh: 5A-PAGI"
                                class="w-full rounded-xl border-2 border-sky-300 bg-white px-4 py-2.5 text-sm font-extrabold uppercase tracking-wider text-sky-950 outline-none focus:border-sky-500 transition">
                        </div>

                        <div>
                            <div class="text-xs font-extrabold uppercase tracking-wider text-sky-900 mb-1.5">Di Ruang Online, Kamu Mau:</div>
                            <div class="grid grid-cols-2 gap-2">
                                <label class="cursor-pointer">
                                    <input type="radio" name="online_type" value="solo" class="peer sr-only online-type-radio" {{ $oldOnlineType === 'solo' ? 'checked' : '' }}>
                                    <div class="flex items-center justify-center gap-1.5 rounded-xl border-2 border-sky-200 bg-white px-3 py-2 text-xs font-extrabold text-slate-700 transition peer-checked:border-sky-600 peer-checked:bg-sky-600 peer-checked:text-white"
                                        onclick="window.GameSFX && GameSFX.select()">
                                        <i class="ph-duotone ph-user text-base"></i> Main Sendiri
                                    </div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="online_type" value="group" class="peer sr-only online-type-radio" {{ $oldOnlineType === 'group' ? 'checked' : '' }}>
                                    <div class="flex items-center justify-center gap-1.5 rounded-xl border-2 border-sky-200 bg-white px-3 py-2 text-xs font-extrabold text-slate-700 transition peer-checked:border-amber-500 peer-checked:bg-amber-500 peer-checked:text-white"
                                        onclick="window.GameSFX && GameSFX.select()">
                                        <i class="ph-duotone ph-users text-base"></i> Bersama Teman
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    {{-- Player Names with Crisp Field Icons --}}
                    <div class="grid gap-3">
                        <div>
                            <label for="name" class="block text-sm font-extrabold text-slate-700 mb-1" id="label-name-1">Nama Lengkap</label>
                            <div class="relative">
                                <i class="ph-duotone ph-user absolute left-3.5 top-1/2 -translate-y-1/2 text-xl text-emerald-600"></i>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                    placeholder="Masukkan Nama Anda"
                                    class="w-full rounded-2xl border-2 border-slate-200 bg-slate-50 pl-11 pr-4 py-3 text-base font-bold text-slate-800 outline-none focus:border-emerald-500 focus:bg-white transition">
                            </div>
                        </div>

                        <div id="partner-box" class="hidden">
                            <label for="partner_name" class="block text-sm font-extrabold text-amber-800 mb-1">Nama Teman Kelompok (Pemain 2)</label>
                            <div class="relative">
                                <i class="ph-duotone ph-users absolute left-3.5 top-1/2 -translate-y-1/2 text-xl text-amber-600"></i>
                                <input type="text" id="partner_name" name="partner_name" value="{{ old('partner_name') }}"
                                    placeholder="Masukkan Nama anda dan Temman"
                                    class="w-full rounded-2xl border-2 border-amber-300 bg-amber-50/70 pl-11 pr-4 py-3 text-base font-bold text-slate-800 outline-none focus:border-amber-500 focus:bg-white transition">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="grade" class="block text-sm font-extrabold text-slate-700 mb-1">Kelas</label>
                            <div class="relative">
                                <i class="ph-duotone ph-graduation-cap absolute left-3.5 top-1/2 -translate-y-1/2 text-xl text-sky-600 pointer-events-none"></i>
                                <select id="grade" name="grade" required
                                    class="w-full rounded-2xl border-2 border-slate-200 bg-slate-50 pl-11 pr-4 py-3 text-base font-bold text-slate-800 outline-none focus:border-emerald-500 focus:bg-white transition">
                                    <option value="5" {{ old('grade', '5') == '5' ? 'selected' : '' }}>Kelas 5 SD</option>
                                    <option value="4" {{ old('grade') == '4' ? 'selected' : '' }}>Kelas 4 SD</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="attendance_number" class="block text-sm font-extrabold text-slate-700 mb-1">No. Absen</label>
                            <div class="relative">
                                <i class="ph-duotone ph-hash absolute left-3.5 top-1/2 -translate-y-1/2 text-xl text-violet-600"></i>
                                <input type="number" id="attendance_number" name="attendance_number" value="{{ old('attendance_number') }}" min="1" max="99" required
                                    placeholder="Masukkan No Absen"
                                    class="w-full rounded-2xl border-2 border-slate-200 bg-slate-50 pl-11 pr-4 py-3 text-base font-bold text-slate-800 outline-none focus:border-emerald-500 focus:bg-white transition">
                            </div>
                        </div>
                    </div>

                    {{-- Custom 3D Avatar Picker --}}
                    <div>
                        <label class="flex items-center gap-1.5 text-sm font-extrabold text-slate-700 mb-2">
                            <i class="ph-duotone ph-paw-print text-lg text-amber-500"></i>
                            Pilih Teman Petualangan
                        </label>
                        <div class="grid grid-cols-3 sm:grid-cols-5 gap-2">
                            @foreach($avatars as $key => $meta)
                                @if(!empty($meta['image']))
                                    <label class="cursor-pointer">
                                        <input type="radio" name="avatar" value="{{ $key }}" class="peer sr-only"
                                            {{ old('avatar', 'kancil') === $key ? 'checked' : '' }} required>
                                        <div class="flex flex-col items-center rounded-2xl border-2 border-slate-200 {{ $meta['bg'] }} p-1.5 text-center transition peer-checked:border-emerald-500 peer-checked:ring-4 peer-checked:ring-emerald-200 hover:scale-105 shadow-sm"
                                            onclick="window.GameSFX && GameSFX.select()">
                                            <div class="h-16 w-16 overflow-hidden rounded-xl border-2 border-white shadow-md">
                                                <img src="{{ asset($meta['image']) }}" alt="{{ $meta['label'] }}" class="h-full w-full object-cover">
                                            </div>
                                            <span class="mt-1 text-[10px] font-extrabold text-slate-800 leading-tight">{{ $meta['label'] }}</span>
                                        </div>
                                    </label>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <button type="submit" id="btn-start-game" data-sfx="click"
                        class="btn-game-3d w-full inline-flex items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-emerald-500 to-teal-500 px-6 py-4 font-display text-xl font-bold text-white cursor-pointer">
                        <i class="ph-fill ph-rocket-launch text-2xl"></i>
                        <span id="btn-start-label">Mulai Main Sendiri!</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Mini Top 5 Leaderboard Strip --}}
    <!-- @if($topLeaderboard->isNotEmpty()) gausah ya
        <div class="rounded-3xl bg-white/92 p-5 sm:p-6 shadow-xl border-2 border-white backdrop-blur-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <h2 class="font-display text-xl font-bold text-slate-900 flex items-center gap-2">
                    <span class="badge-3d flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 text-white">
                        <i class="ph-fill ph-crown text-xl"></i>
                    </span>
                    Papan Juara Sementara
                </h2>
                <a href="{{ route('game.leaderboard') }}" data-sfx="click"
                    class="inline-flex items-center gap-1 rounded-xl bg-sky-100 px-3 py-1.5 text-xs font-extrabold text-sky-800 hover:bg-sky-200 transition">
                    Lihat Semua <i class="ph-bold ph-arrow-right"></i>
                </a>
            </div>
            <div class="grid gap-2.5 sm:grid-cols-2 lg:grid-cols-5">
                @foreach($topLeaderboard as $row)
                    <div class="flex items-center gap-2.5 rounded-2xl border-2 {{ $row['rank'] === 1 ? 'border-amber-300 bg-amber-50' : 'border-slate-200 bg-slate-50' }} p-3">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl font-display text-sm font-bold {{ $row['rank'] === 1 ? 'bg-amber-400 text-white' : ($row['rank'] === 2 ? 'bg-slate-400 text-white' : ($row['rank'] === 3 ? 'bg-orange-400 text-white' : 'bg-white text-slate-700 border')) }}">
                            #{{ $row['rank'] }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <div class="truncate text-xs font-extrabold text-slate-900">{{ $row['student']->display_name }}</div>
                            <div class="flex items-center gap-1 text-[10px] font-bold text-slate-500">
                                <span>Skor {{ $row['score'] }}</span>
                                <span>•</span>
                                <i class="ph-duotone ph-timer text-sky-600"></i>
                                <span>{{ $row['formatted_duration'] }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif -->
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const modeRadios = document.querySelectorAll('.mode-radio');
    const onlineTypeRadios = document.querySelectorAll('.online-type-radio');
    const onlineBox = document.getElementById('online-box');
    const partnerBox = document.getElementById('partner-box');
    const partnerInput = document.getElementById('partner_name');
    const sessionInput = document.getElementById('session_code');
    const labelName1 = document.getElementById('label-name-1');
    const btnStartLabel = document.getElementById('btn-start-label');

    function syncMode() {
        const mode = document.querySelector('.mode-radio:checked')?.value || 'solo';
        const onlineType = document.querySelector('.online-type-radio:checked')?.value || 'solo';

        const isOnline = mode === 'online';
        const needsPartner = (mode === 'group') || (isOnline && onlineType === 'group');

        onlineBox.classList.toggle('hidden', !isOnline);
        sessionInput.required = isOnline;

        partnerBox.classList.toggle('hidden', !needsPartner);
        partnerInput.required = needsPartner;
        labelName1.textContent = needsPartner ? 'Nama Pemain 1' : 'Nama Lengkap';

        if (isOnline) {
            btnStartLabel.textContent = needsPartner ? 'Masuk Lobi Bersama Teman!' : 'Masuk Lobi Online!';
        } else if (mode === 'group') {
            btnStartLabel.textContent = 'Mulai Berkelompok!';
        } else {
            btnStartLabel.textContent = 'Mulai Main Sendiri!';
        }
    }

    modeRadios.forEach((r) => r.addEventListener('change', syncMode));
    onlineTypeRadios.forEach((r) => r.addEventListener('change', syncMode));
    syncMode();
});
</script>
@endpush
@endsection
