@php
    $isEdit = isset($question);
@endphp

<div>
    <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Pilih Stage</label>
    <select name="stage_id" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-bold outline-none focus:border-emerald-500">
        @foreach($stages as $st)
            <option value="{{ $st->id }}"
                {{ (int) old('stage_id', $question->stage_id ?? $selectedStageId ?? 0) === $st->id ? 'selected' : '' }}>
                Stage {{ $st->order_number }} — {{ $st->location_name }} ({{ $st->title }})
            </option>
        @endforeach
    </select>
</div>

<div>
    <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Teks Bacaan Naratif (Opsional)</label>
    <textarea name="narrative_text" rows="4"
        placeholder="Masukkan kutipan cerita pendek untuk soal ini (kosongkan jika tidak perlu)."
        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold outline-none focus:border-emerald-500">{{ old('narrative_text', $question->narrative_text ?? '') }}</textarea>
</div>

<div class="grid gap-5 md:grid-cols-2">
    {{-- Optional Image --}}
    <div class="rounded-2xl border border-pink-200 bg-pink-50/50 p-4 space-y-2">
        <label class="flex items-center gap-1.5 text-xs font-extrabold uppercase text-pink-900">
            <i class="ph-duotone ph-image text-base text-pink-600"></i> Gambar Ilustrasi Soal (Opsional)
        </label>
        <input type="file" name="image_file" accept="image/*"
            class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-bold">
        @if($isEdit && $question->image_path)
            <div class="mt-2 flex items-center gap-3">
                <img src="{{ asset('storage/' . $question->image_path) }}" alt="Preview" class="h-16 w-16 rounded-lg object-cover border">
                <label class="flex items-center gap-1.5 text-xs font-bold text-rose-700">
                    <input type="checkbox" name="remove_image" value="1" class="rounded border-slate-300">
                    Hapus gambar ini
                </label>
            </div>
        @endif
    </div>

    {{-- Optional Video --}}
    <div class="rounded-2xl border border-violet-200 bg-violet-50/50 p-4 space-y-2">
        <label class="flex items-center gap-1.5 text-xs font-extrabold uppercase text-violet-900">
            <i class="ph-duotone ph-film-reel text-base text-violet-600"></i> Video Soal (Opsional)
        </label>
        <select name="video_type" id="q_video_type"
            class="w-full rounded-xl border border-violet-300 bg-white px-3 py-2 text-xs font-bold outline-none">
            <option value="none" {{ old('video_type', $question->video_type ?? 'none') === 'none' ? 'selected' : '' }}>Tanpa Video</option>
            <option value="youtube" {{ old('video_type', $question->video_type ?? 'none') === 'youtube' ? 'selected' : '' }}>Link YouTube</option>
            <option value="upload" {{ old('video_type', $question->video_type ?? 'none') === 'upload' ? 'selected' : '' }}>Upload MP4/WebM</option>
        </select>

        <div id="q_yt_box">
            <input type="url" name="video_url" value="{{ old('video_url', $question->video_url ?? '') }}"
                placeholder="https://www.youtube.com/watch?v=..."
                class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-semibold">
        </div>
        <div id="q_up_box">
            <input type="file" name="video_file" accept="video/mp4,video/webm,video/ogg"
                class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-bold">
            @if($isEdit && $question->video_path)
                <p class="mt-1 text-[11px] font-bold text-emerald-700">File video: {{ basename($question->video_path) }}</p>
            @endif
        </div>
    </div>
</div>

<div>
    <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Pertanyaan</label>
    <textarea name="question_text" rows="2" required
        placeholder="Tuliskan pertanyaan untuk siswa..."
        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-bold outline-none focus:border-emerald-500">{{ old('question_text', $question->question_text ?? '') }}</textarea>
</div>

<div class="grid gap-4 md:grid-cols-2">
    @foreach(['A' => 'option_a', 'B' => 'option_b', 'C' => 'option_c', 'D' => 'option_d'] as $letter => $field)
        <div>
            <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Pilihan {{ $letter }}</label>
            <input type="text" name="{{ $field }}" value="{{ old($field, $isEdit ? $question->$field : '') }}" required
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold outline-none focus:border-emerald-500">
        </div>
    @endforeach
</div>

<div class="grid gap-5 md:grid-cols-3">
    <div>
        <label class="block text-xs font-extrabold uppercase text-emerald-700 mb-1">Kunci Jawaban Benar</label>
        <select name="correct_option" required
            class="w-full rounded-xl border-2 border-emerald-300 bg-emerald-50 px-3.5 py-2.5 text-sm font-extrabold text-emerald-900 outline-none">
            @foreach(['A', 'B', 'C', 'D'] as $letter)
                <option value="{{ $letter }}" {{ strtoupper(old('correct_option', $question->correct_option ?? 'A')) === $letter ? 'selected' : '' }}>
                    Pilihan {{ $letter }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-2">
        <label class="block text-xs font-extrabold uppercase text-slate-600 mb-1">Pembahasan Jawaban (Muncul Setelah Kuis, Opsional)</label>
        <input type="text" name="explanation" value="{{ old('explanation', $question->explanation ?? '') }}"
            placeholder="Jelaskan singkat mengapa jawaban tersebut benar..."
            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold outline-none focus:border-emerald-500">
    </div>
</div>

<label class="flex items-center gap-2 text-sm font-bold text-slate-700">
    <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"
        {{ old('is_active', $question->is_active ?? true) ? 'checked' : '' }}>
    Soal aktif (ikut diacak dalam kuis)
</label>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const sel = document.getElementById('q_video_type');
    const ytBox = document.getElementById('q_yt_box');
    const upBox = document.getElementById('q_up_box');
    function sync() {
        ytBox.classList.toggle('hidden', sel.value !== 'youtube');
        upBox.classList.toggle('hidden', sel.value !== 'upload');
    }
    sel.addEventListener('change', sync);
    sync();
});
</script>
@endpush
