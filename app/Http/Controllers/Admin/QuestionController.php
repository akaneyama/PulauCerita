<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\Question;
use App\Models\Stage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class QuestionController extends Controller
{
    public function index(Request $request): View
    {
        $materials = Material::orderByDesc('is_default')->latest()->get();
        $materialId = $request->integer('material_id') ?: null;

        $stages = Stage::withCount('questions')
            ->withCount(['questions as active_questions_count' => fn ($q) => $q->where('is_active', true)])
            ->when($materialId, fn ($q) => $q->where('material_id', $materialId))
            ->orderBy('order_number')
            ->get();
        $stageId = $request->integer('stage_id') ?: null;
        $status = $request->input('status');
        $search = trim((string) $request->input('search', ''));

        $questions = Question::with('stage.material')
            ->when($materialId, fn ($q) => $q->whereHas('stage', fn ($qq) => $qq->where('material_id', $materialId)))
            ->when($stageId, fn ($q) => $q->where('stage_id', $stageId))
            ->when($status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($status === 'inactive', fn ($q) => $q->where('is_active', false))
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('question_text', 'like', "%{$search}%")
                    ->orWhere('narrative_text', 'like', "%{$search}%");
            }))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.questions.index', compact('questions', 'stages', 'stageId', 'status', 'search', 'materials', 'materialId'));
    }

    public function create(Request $request): View
    {
        $stages = Stage::orderBy('order_number')->get();
        $selectedStageId = $request->integer('stage_id') ?: ($stages->first()?->id);

        return view('admin.questions.create', compact('stages', 'selectedStageId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateQuestion($request);
        $data['is_active'] = $request->boolean('is_active');
        $data['correct_option'] = strtoupper($data['correct_option']);

        if ($request->hasFile('image_file')) {
            $data['image_path'] = $request->file('image_file')->store('questions/images', 'public');
        }

        if ($data['video_type'] === 'upload' && $request->hasFile('video_file')) {
            $data['video_path'] = $request->file('video_file')->store('questions/videos', 'public');
            $data['video_url'] = null;
        } elseif ($data['video_type'] === 'youtube') {
            $data['video_path'] = null;
        } else {
            $data['video_url'] = null;
            $data['video_path'] = null;
        }

        unset($data['image_file'], $data['video_file']);

        Question::create($data);

        return redirect()->route('admin.questions.index', ['stage_id' => $data['stage_id']])
            ->with('success', 'Soal berhasil ditambahkan ke bank soal!');
    }

    public function edit(Question $question): View
    {
        $stages = Stage::orderBy('order_number')->get();
        return view('admin.questions.edit', compact('question', 'stages'));
    }

    public function update(Request $request, Question $question): RedirectResponse
    {
        $data = $this->validateQuestion($request);
        $data['is_active'] = $request->boolean('is_active');
        $data['correct_option'] = strtoupper($data['correct_option']);

        if ($request->boolean('remove_image') && $question->image_path) {
            Storage::disk('public')->delete($question->image_path);
            $data['image_path'] = null;
        }

        if ($request->hasFile('image_file')) {
            if ($question->image_path) {
                Storage::disk('public')->delete($question->image_path);
            }
            $data['image_path'] = $request->file('image_file')->store('questions/images', 'public');
        }

        if ($data['video_type'] === 'upload') {
            if ($request->hasFile('video_file')) {
                if ($question->video_path) {
                    Storage::disk('public')->delete($question->video_path);
                }
                $data['video_path'] = $request->file('video_file')->store('questions/videos', 'public');
            }
            $data['video_url'] = null;
        } elseif ($data['video_type'] === 'youtube') {
            if ($question->video_path) {
                Storage::disk('public')->delete($question->video_path);
            }
            $data['video_path'] = null;
        } else {
            if ($question->video_path) {
                Storage::disk('public')->delete($question->video_path);
            }
            $data['video_url'] = null;
            $data['video_path'] = null;
        }

        unset($data['image_file'], $data['video_file'], $data['remove_image']);

        $question->update($data);

        return redirect()->route('admin.questions.index', ['stage_id' => $data['stage_id']])
            ->with('success', 'Soal berhasil diperbarui!');
    }

    public function toggle(Question $question): RedirectResponse
    {
        $question->update(['is_active' => !$question->is_active]);
        $label = $question->is_active ? 'diaktifkan (ikut dikerjakan siswa)' : 'dinonaktifkan (disembunyikan sementara)';

        return back()->with('success', "Soal #{$question->id} berhasil {$label}.");
    }

    public function bulkToggle(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'stage_id' => ['required', 'exists:stages,id'],
            'action' => ['required', 'in:activate,deactivate'],
        ]);

        $isActive = $data['action'] === 'activate';
        $count = Question::where('stage_id', $data['stage_id'])->update(['is_active' => $isActive]);
        $label = $isActive ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "{$count} soal pada stage ini berhasil {$label}.");
    }

    public function destroy(Question $question): RedirectResponse
    {
        if ($question->image_path) {
            Storage::disk('public')->delete($question->image_path);
        }
        if ($question->video_path) {
            Storage::disk('public')->delete($question->video_path);
        }

        $question->delete();

        return redirect()->route('admin.questions.index')
            ->with('success', 'Soal berhasil dihapus.');
    }

    private function validateQuestion(Request $request): array
    {
        return $request->validate([
            'stage_id' => ['required', 'exists:stages,id'],
            'narrative_text' => ['nullable', 'string'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'remove_image' => ['nullable', 'boolean'],
            'video_type' => ['required', 'in:none,youtube,upload'],
            'video_url' => ['nullable', 'string', 'max:500'],
            'video_file' => ['nullable', 'file', 'mimes:mp4,webm,ogg', 'max:102400'],
            'question_text' => ['required', 'string'],
            'option_a' => ['required', 'string'],
            'option_b' => ['required', 'string'],
            'option_c' => ['required', 'string'],
            'option_d' => ['required', 'string'],
            'correct_option' => ['required', 'in:A,B,C,D,a,b,c,d'],
            'explanation' => ['nullable', 'string'],
        ]);
    }
}
