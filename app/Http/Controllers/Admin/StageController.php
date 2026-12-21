<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GameSetting;
use App\Models\Material;
use App\Models\Stage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StageController extends Controller
{
    public function index(Request $request): View
    {
        $materials = Material::withCount('stages')->orderByDesc('is_default')->latest()->get();
        $materialId = $request->integer('material_id') ?: null;

        $stages = Stage::with('material')
            ->withCount('questions')
            ->withCount(['attempts' => fn ($q) => $q->whereNotNull('completed_at')])
            ->when($materialId, fn ($q) => $q->where('material_id', $materialId))
            ->orderBy('order_number')
            ->paginate(10)
            ->withQueryString();

        return view('admin.stages.index', compact('stages', 'materials', 'materialId'));
    }

    public function create(Request $request): View
    {
        $materials = Material::orderByDesc('is_default')->latest()->get();
        $selectedMaterialId = $request->integer('material_id') ?: (Material::defaultMaterial()?->id);
        $nextOrder = (Stage::when($selectedMaterialId, fn ($q) => $q->where('material_id', $selectedMaterialId))->max('order_number') ?? 0) + 1;
        $activeMap = GameSetting::activeMap();
        $otherStages = Stage::when($selectedMaterialId, fn ($q) => $q->where('material_id', $selectedMaterialId))->orderBy('order_number')->get();

        return view('admin.stages.create', compact('nextOrder', 'activeMap', 'otherStages', 'materials', 'selectedMaterialId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateStage($request);
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['is_active'] = $request->boolean('is_active');

        if ($data['video_type'] === 'upload' && $request->hasFile('video_file')) {
            $data['video_path'] = $request->file('video_file')->store('stages/videos', 'public');
            $data['video_url'] = null;
        } elseif ($data['video_type'] === 'youtube') {
            $data['video_path'] = null;
        } else {
            $data['video_url'] = null;
            $data['video_path'] = null;
        }

        unset($data['video_file']);

        Stage::create($data);

        return redirect()->route('admin.stages.index')
            ->with('success', 'Stage berhasil ditambahkan!');
    }

    public function edit(Stage $stage): View
    {
        $materials = Material::orderByDesc('is_default')->latest()->get();
        $selectedMaterialId = $stage->material_id ?: (Material::defaultMaterial()?->id);
        $activeMap = GameSetting::activeMap();
        $otherStages = Stage::where('id', '!=', $stage->id)
            ->when($stage->material_id, fn ($q) => $q->where('material_id', $stage->material_id))
            ->orderBy('order_number')
            ->get();

        return view('admin.stages.edit', compact('stage', 'activeMap', 'otherStages', 'materials', 'selectedMaterialId'));
    }

    public function update(Request $request, Stage $stage): RedirectResponse
    {
        $data = $this->validateStage($request);
        $data['is_active'] = $request->boolean('is_active');

        if ($data['video_type'] === 'upload') {
            if ($request->hasFile('video_file')) {
                if ($stage->video_path) {
                    Storage::disk('public')->delete($stage->video_path);
                }
                $data['video_path'] = $request->file('video_file')->store('stages/videos', 'public');
            }
            $data['video_url'] = null;
        } elseif ($data['video_type'] === 'youtube') {
            if ($stage->video_path) {
                Storage::disk('public')->delete($stage->video_path);
            }
            $data['video_path'] = null;
        } else {
            if ($stage->video_path) {
                Storage::disk('public')->delete($stage->video_path);
            }
            $data['video_url'] = null;
            $data['video_path'] = null;
        }

        unset($data['video_file']);

        $stage->update($data);

        return redirect()->route('admin.stages.index')
            ->with('success', 'Stage berhasil diperbarui!');
    }

    public function destroy(Stage $stage): RedirectResponse
    {
        if ($stage->video_path) {
            Storage::disk('public')->delete($stage->video_path);
        }

        $stage->delete();

        return redirect()->route('admin.stages.index')
            ->with('success', 'Stage berhasil dihapus.');
    }

    private function validateStage(Request $request): array
    {
        return $request->validate([
            'material_id' => ['nullable', 'exists:materials,id'],
            'order_number' => ['required', 'integer', 'min:1'],
            'title' => ['required', 'string', 'max:255'],
            'location_name' => ['required', 'string', 'max:255'],
            'icon_emoji' => ['required', 'string', 'max:16'],
            'theme_color' => ['required', 'in:emerald,amber,violet,sky,rose,orange'],
            'map_x' => ['required', 'integer', 'min:5', 'max:95'],
            'map_y' => ['required', 'integer', 'min:10', 'max:90'],
            'path_curve' => ['nullable', 'in:auto,left,straight,right'],
            'curve_intensity' => ['nullable', 'integer', 'min:0', 'max:150'],
            'description' => ['nullable', 'string'],
            'material_content' => ['nullable', 'string'],
            'video_type' => ['required', 'in:none,youtube,upload'],
            'video_url' => ['nullable', 'string', 'max:500'],
            'video_file' => ['nullable', 'file', 'mimes:mp4,webm,ogg', 'max:102400'],
            'question_count' => ['required', 'integer', 'min:1', 'max:50'],
            'star_1_min' => ['required', 'integer', 'min:0', 'max:100'],
            'star_2_min' => ['required', 'integer', 'min:0', 'max:100'],
            'star_3_min' => ['required', 'integer', 'min:0', 'max:100'],
        ]);
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'stage';
        $slug = $base;
        $i = 1;
        while (Stage::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }
}
