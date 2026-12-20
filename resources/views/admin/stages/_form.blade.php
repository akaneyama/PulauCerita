@php
    $isEdit = isset($stage);
@endphp

@if(isset($materials) && $materials->isNotEmpty())
    <div>
        <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Tema Materi</label>
        <select name="material_id" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-bold outline-none focus:border-emerald-500">
            @foreach($materials as $m)
                <option value="{{ $m->id }}" {{ (int) old('material_id', $stage->material_id ?? $selectedMaterialId ?? 0) === $m->id ? 'selected' : '' }}>
                    {{ $m->title }}{{ $m->is_default ? ' (Utama)' : '' }}
                </option>
            @endforeach
        </select>
    </div>
@endif

<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Urutan Stage</label>
        <input type="number" name="order_number" min="1" value="{{ old('order_number', $stage->order_number ?? $nextOrder ?? 1) }}" required
            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-bold outline-none focus:border-emerald-500">
    </div>
    <div>
        <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Emoji Ikon Pos</label>
        <input type="text" name="icon_emoji" value="{{ old('icon_emoji', $stage->icon_emoji ?? '🏝️') }}" required
            placeholder="Contoh: 🏡, 🌲, 🏰"
            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-bold outline-none focus:border-emerald-500">
    </div>
    <div>
        <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Nama Lokasi di Peta</label>
        <input type="text" name="location_name" value="{{ old('location_name', $stage->location_name ?? '') }}" required
            placeholder="Contoh: Desa Pembuka"
            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-bold outline-none focus:border-emerald-500">
    </div>
    <div>
        <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Judul Materi Stage</label>
        <input type="text" name="title" value="{{ old('title', $stage->title ?? '') }}" required
            placeholder="Contoh: Orientasi: Tokoh & Latar"
            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-bold outline-none focus:border-emerald-500">
    </div>
    <div>
        <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Warna Tema Pin</label>
        <select name="theme_color" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-bold outline-none focus:border-emerald-500">
            @foreach(['emerald' => 'Hijau Zamrud', 'amber' => 'Kuning Emas', 'violet' => 'Ungu Ajaib', 'sky' => 'Biru Langit', 'rose' => 'Merah Muda', 'orange' => 'Oranye Ceria'] as $val => $label)
                <option value="{{ $val }}" {{ old('theme_color', $stage->theme_color ?? 'emerald') === $val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Jumlah Soal Ditarik (Acak per Kuis)</label>
        <input type="number" name="question_count" min="1" max="50" value="{{ old('question_count', $stage->question_count ?? 5) }}" required
            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-bold outline-none focus:border-emerald-500">
    </div>
</div>

{{-- Interactive Tap-to-Place Map Picker & Winding Path Editor --}}
@php
    $curX = (int) old('map_x', $stage->map_x ?? 50);
    $curY = (int) old('map_y', $stage->map_y ?? 50);
    $curCurve = old('path_curve', $stage->path_curve ?? 'auto');
    $curIntensity = (int) old('curve_intensity', $stage->curve_intensity ?? 60);
    $curOrder = (int) old('order_number', $stage->order_number ?? $nextOrder ?? 1);
    $curEmoji = old('icon_emoji', $stage->icon_emoji ?? '🏝️');
    $existingPins = ($otherStages ?? collect())->map(fn ($s) => [
        'id' => $s->id,
        'order_number' => $s->order_number,
        'location_name' => $s->location_name,
        'icon_emoji' => $s->icon_emoji,
        'map_x' => $s->map_x,
        'map_y' => $s->map_y,
        'path_curve' => $s->path_curve ?? 'auto',
        'curve_intensity' => (int) ($s->curve_intensity ?? 60),
    ])->values();
@endphp

<div class="rounded-2xl border-2 border-emerald-200 bg-emerald-50/50 p-4 sm:p-5 space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <div>
            <h3 class="font-display text-base font-bold text-emerald-950 flex items-center gap-2">
                <i class="ph-duotone ph-map-pin text-xl text-emerald-600"></i>
                Tap Langsung di Peta untuk Memilih Posisi Pin
            </h3>
            <p class="text-xs font-semibold text-slate-600">Klik/tap di mana saja pada gambar peta di bawah — koordinat X/Y dan jalur belok-belok langsung ter-update otomatis!</p>
        </div>
        <div class="flex items-center gap-2 text-xs font-extrabold">
            <span class="rounded-lg bg-white border border-emerald-300 px-2.5 py-1 text-emerald-800">
                X: <span id="pin-x-label">{{ $curX }}</span>%
            </span>
            <span class="rounded-lg bg-white border border-emerald-300 px-2.5 py-1 text-emerald-800">
                Y: <span id="pin-y-label">{{ $curY }}</span>%
            </span>
        </div>
    </div>

    <input type="hidden" name="map_x" id="input_map_x" value="{{ $curX }}">
    <input type="hidden" name="map_y" id="input_map_y" value="{{ $curY }}">

    {{-- Live Interactive 16:9 Map Canvas --}}
    <div id="map-picker-canvas"
         class="relative aspect-[16/9] w-full overflow-hidden rounded-2xl border-4 border-white shadow-lg bg-sky-200 cursor-crosshair select-none touch-none">
        <img src="{{ asset($activeMap['file'] ?? 'images/pulau-cerita-map.jpg') }}"
             alt="Preview Peta"
             class="pointer-events-none h-full w-full object-cover">

        {{-- Live Winding SVG Path Preview --}}
        <svg viewBox="0 0 1000 562" class="pointer-events-none absolute inset-0 h-full w-full" preserveAspectRatio="none">
            <path id="preview-path-glow" d="" fill="none" stroke="rgba(255,255,255,0.65)" stroke-width="11" stroke-linecap="round" stroke-linejoin="round"/>
            <path id="preview-path-dash" d="" fill="none" stroke="#f59e0b" stroke-width="5" stroke-dasharray="12 12" stroke-linecap="round" stroke-linejoin="round" class="animate-dash-flow"/>
        </svg>

        {{-- Other Existing Stage Pins --}}
        @foreach($existingPins as $pin)
            <div class="pointer-events-none absolute -translate-x-1/2 -translate-y-1/2 opacity-80"
                 style="left: {{ $pin['map_x'] }}%; top: {{ $pin['map_y'] }}%;">
                <div class="flex h-10 w-10 items-center justify-center rounded-full border-2 border-white bg-slate-700/85 text-lg shadow-lg relative">
                    {{ $pin['icon_emoji'] }}
                    <span class="absolute -top-1.5 -right-1.5 flex h-5 w-5 items-center justify-center rounded-full bg-white text-[10px] font-black text-slate-900 shadow">
                        {{ $pin['order_number'] }}
                    </span>
                </div>
            </div>
        @endforeach

        {{-- Active Pin Being Edited --}}
        <div id="active-pin-marker"
             class="pointer-events-none absolute -translate-x-1/2 -translate-y-1/2 z-20 transition-all duration-100"
             style="left: {{ $curX }}%; top: {{ $curY }}%;">
            <span class="absolute inset-0 rounded-full bg-amber-300/75 animate-pulse-ring"></span>
            <div class="relative flex h-12 w-12 items-center justify-center rounded-full border-4 border-white bg-gradient-to-br from-emerald-400 to-teal-600 text-2xl shadow-2xl">
                <span id="active-pin-emoji">{{ $curEmoji }}</span>
                <span id="active-pin-order" class="absolute -top-2 -right-2 flex h-6 w-6 items-center justify-center rounded-full bg-amber-400 text-[11px] font-black text-amber-950 shadow">
                    {{ $curOrder }}
                </span>
            </div>
        </div>
    </div>

    {{-- Curve Direction & Bend Intensity Controls --}}
    <div class="grid gap-4 md:grid-cols-2 pt-1">
        <div>
            <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1.5">Arah Lengkungan Jalur (dari Stage Sebelumnya)</label>
            <div class="grid grid-cols-4 gap-1.5">
                @foreach(['auto' => 'Otomatis', 'left' => 'Belok Kiri', 'straight' => 'Lurus', 'right' => 'Belok Kanan'] as $val => $label)
                    <label class="cursor-pointer">
                        <input type="radio" name="path_curve" value="{{ $val }}" class="peer sr-only curve-radio"
                            {{ $curCurve === $val ? 'checked' : '' }}>
                        <div class="rounded-xl border-2 border-slate-200 bg-white px-2 py-2 text-center text-[11px] font-extrabold text-slate-700 transition peer-checked:border-emerald-500 peer-checked:bg-emerald-600 peer-checked:text-white">
                            {{ $label }}
                        </div>
                    </label>
                @endforeach
            </div>
        </div>

        <div>
            <label class="flex items-center justify-between text-xs font-extrabold uppercase text-slate-600 mb-1.5">
                <span>Besar Lengkungan Belokan</span>
                <span id="intensity-label" class="text-emerald-700">{{ $curIntensity }}</span>
            </label>
            <input type="range" name="curve_intensity" id="input_curve_intensity" min="0" max="140" step="5" value="{{ $curIntensity }}"
                class="w-full accent-emerald-600 cursor-pointer">
            <div class="flex justify-between text-[10px] font-bold text-slate-400 mt-0.5">
                <span>Landai</span>
                <span>Sedang</span>
                <span>Ekstra Belok</span>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const canvas = document.getElementById('map-picker-canvas');
    const inputX = document.getElementById('input_map_x');
    const inputY = document.getElementById('input_map_y');
    const labelX = document.getElementById('pin-x-label');
    const labelY = document.getElementById('pin-y-label');
    const marker = document.getElementById('active-pin-marker');
    const markerOrder = document.getElementById('active-pin-order');
    const markerEmoji = document.getElementById('active-pin-emoji');
    const intensityInput = document.getElementById('input_curve_intensity');
    const intensityLabel = document.getElementById('intensity-label');
    const pathGlow = document.getElementById('preview-path-glow');
    const pathDash = document.getElementById('preview-path-dash');
    const orderInput = document.querySelector('input[name="order_number"]');
    const emojiInput = document.querySelector('input[name="icon_emoji"]');

    const otherPins = @json($existingPins);

    function renderPath() {
        const curOrder = parseInt(orderInput?.value || markerOrder.textContent, 10) || 1;
        const curCurve = document.querySelector('.curve-radio:checked')?.value || 'auto';
        const curIntensity = parseInt(intensityInput.value, 10) || 0;
        intensityLabel.textContent = String(curIntensity);

        const all = [
            ...otherPins,
            {
                order_number: curOrder,
                map_x: parseInt(inputX.value, 10) || 50,
                map_y: parseInt(inputY.value, 10) || 50,
                path_curve: curCurve,
                curve_intensity: curIntensity,
            },
        ].sort((a, b) => a.order_number - b.order_number);

        let d = '';
        all.forEach((st, i) => {
            const x = (st.map_x / 100) * 1000;
            const y = (st.map_y / 100) * 562;
            if (i === 0) {
                d += `M ${x.toFixed(1)} ${y.toFixed(1)}`;
                return;
            }
            const prev = all[i - 1];
            const px = (prev.map_x / 100) * 1000;
            const py = (prev.map_y / 100) * 562;
            const mx = (px + x) / 2;
            const my = (py + y) / 2;
            const dx = x - px;
            const dy = y - py;
            const len = Math.max(1, Math.sqrt(dx * dx + dy * dy));
            const nx = -dy / len;
            const ny = dx / len;

            const curve = st.path_curve || 'auto';
            const intensity = parseInt(st.curve_intensity ?? 60, 10);
            if (curve === 'straight' || intensity === 0) {
                d += ` L ${x.toFixed(1)} ${y.toFixed(1)}`;
                return;
            }
            const dir = curve === 'left' ? 1 : (curve === 'right' ? -1 : (i % 2 === 1 ? 1 : -1));
            const cx = mx + nx * intensity * dir;
            const cy = my + ny * intensity * dir;
            d += ` Q ${cx.toFixed(1)} ${cy.toFixed(1)} ${x.toFixed(1)} ${y.toFixed(1)}`;
        });

        pathGlow.setAttribute('d', d);
        pathDash.setAttribute('d', d);
    }

    function setPinFromEvent(e) {
        const rect = canvas.getBoundingClientRect();
        const clientX = e.touches ? e.touches[0].clientX : e.clientX;
        const clientY = e.touches ? e.touches[0].clientY : e.clientY;
        const pctX = Math.max(5, Math.min(95, Math.round(((clientX - rect.left) / rect.width) * 100)));
        const pctY = Math.max(10, Math.min(90, Math.round(((clientY - rect.top) / rect.height) * 100)));

        inputX.value = String(pctX);
        inputY.value = String(pctY);
        labelX.textContent = String(pctX);
        labelY.textContent = String(pctY);
        marker.style.left = `${pctX}%`;
        marker.style.top = `${pctY}%`;
        renderPath();
    }

    let dragging = false;
    canvas.addEventListener('pointerdown', (e) => {
        dragging = true;
        setPinFromEvent(e);
    });
    window.addEventListener('pointermove', (e) => {
        if (dragging) setPinFromEvent(e);
    });
    window.addEventListener('pointerup', () => { dragging = false; });

    document.querySelectorAll('.curve-radio').forEach((r) => r.addEventListener('change', renderPath));
    intensityInput.addEventListener('input', renderPath);
    if (orderInput) orderInput.addEventListener('input', () => {
        markerOrder.textContent = orderInput.value || '1';
        renderPath();
    });
    if (emojiInput) emojiInput.addEventListener('input', () => {
        markerEmoji.textContent = emojiInput.value || '🏝️';
    });

    renderPath();
});
</script>
@endpush

<div class="grid gap-5 md:grid-cols-3">
    <div>
        <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Min Skor Bintang 1</label>
        <input type="number" name="star_1_min" min="0" max="100" value="{{ old('star_1_min', $stage->star_1_min ?? 0) }}" required
            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-bold outline-none focus:border-emerald-500">
    </div>
    <div>
        <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Min Skor Bintang 2</label>
        <input type="number" name="star_2_min" min="0" max="100" value="{{ old('star_2_min', $stage->star_2_min ?? 60) }}" required
            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-bold outline-none focus:border-emerald-500">
    </div>
    <div>
        <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Min Skor Bintang 3</label>
        <input type="number" name="star_3_min" min="0" max="100" value="{{ old('star_3_min', $stage->star_3_min ?? 85) }}" required
            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-bold outline-none focus:border-emerald-500">
    </div>
</div>

<div>
    <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Deskripsi Singkat</label>
    <textarea name="description" rows="2"
        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold outline-none focus:border-emerald-500">{{ old('description', $stage->description ?? '') }}</textarea>
</div>

<div>
    <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Materi Ringkas (Mendukung Markdown sederhana: **tebal**, *miring*, - daftar)</label>
    <textarea name="material_content" rows="6"
        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold outline-none focus:border-emerald-500">{{ old('material_content', $stage->material_content ?? '') }}</textarea>
</div>

{{-- Video Settings --}}
<div class="rounded-2xl border border-sky-200 bg-sky-50/70 p-4 space-y-4">
    <div>
        <label class="block text-xs font-extrabold uppercase text-sky-900 mb-1">Sumber Video Penjelasan</label>
        <select name="video_type" id="video_type_select"
            class="w-full rounded-xl border border-sky-300 bg-white px-3.5 py-2.5 text-sm font-bold outline-none focus:border-sky-500">
            <option value="none" {{ old('video_type', $stage->video_type ?? 'none') === 'none' ? 'selected' : '' }}>Tanpa Video</option>
            <option value="youtube" {{ old('video_type', $stage->video_type ?? 'none') === 'youtube' ? 'selected' : '' }}>Link YouTube (Embed)</option>
            <option value="upload" {{ old('video_type', $stage->video_type ?? 'none') === 'upload' ? 'selected' : '' }}>Upload File MP4/WebM Lokal</option>
        </select>
    </div>

    <div id="video_youtube_box">
        <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">URL Video YouTube</label>
        <input type="url" name="video_url" value="{{ old('video_url', $stage->video_url ?? '') }}"
            placeholder="https://www.youtube.com/watch?v=..."
            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-semibold outline-none focus:border-sky-500">
    </div>

    <div id="video_upload_box">
        <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Upload Video MP4 / WebM (Maks 100 MB)</label>
        <input type="file" name="video_file" accept="video/mp4,video/webm,video/ogg"
            class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-bold">
        @if($isEdit && $stage->video_path)
            <p class="mt-1 text-xs font-bold text-emerald-700">Video saat ini tersimpan: {{ basename($stage->video_path) }}</p>
        @endif
    </div>
</div>

<label class="flex items-center gap-2 text-sm font-bold text-slate-700">
    <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"
        {{ old('is_active', $stage->is_active ?? true) ? 'checked' : '' }}>
    Stage aktif dan tampil di peta siswa
</label>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const sel = document.getElementById('video_type_select');
    const ytBox = document.getElementById('video_youtube_box');
    const upBox = document.getElementById('video_upload_box');
    function sync() {
        ytBox.classList.toggle('hidden', sel.value !== 'youtube');
        upBox.classList.toggle('hidden', sel.value !== 'upload');
    }
    sel.addEventListener('change', sync);
    sync();
});
</script>
@endpush
