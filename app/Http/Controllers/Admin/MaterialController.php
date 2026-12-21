<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\Question;
use App\Models\Stage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MaterialController extends Controller
{
    public function index(): View
    {
        $materials = Material::withCount(['stages', 'students'])
            ->orderByDesc('is_default')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.materials.index', compact('materials'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
        ], [
            'title.required' => 'Judul tema materi wajib diisi.',
        ]);

        $isFirst = Material::count() === 0;
        $isDefault = $isFirst || $request->boolean('is_default');

        if ($isDefault) {
            Material::query()->update(['is_default' => false]);
        }

        $material = Material::create([
            'title' => trim($data['title']),
            'slug' => $this->uniqueSlug($data['title']),
            'description' => trim((string) ($data['description'] ?? '')),
            'is_active' => true,
            'is_default' => $isDefault,
        ]);

        return redirect()->route('admin.materials.index')
            ->with('success', "Tema materi \"{$material->title}\" berhasil dibuat!");
    }

    public function setDefault(Material $material): RedirectResponse
    {
        DB::transaction(function () use ($material) {
            Material::query()->update(['is_default' => false]);
            $material->update(['is_default' => true, 'is_active' => true]);
        });

        return back()->with('success', "\"{$material->title}\" sekarang menjadi Tema Materi Utama.");
    }

    public function toggle(Material $material): RedirectResponse
    {
        if ($material->is_default && $material->is_active) {
            return back()->withErrors(['material' => 'Tema Utama tidak bisa dinonaktifkan. Jadikan tema lain sebagai Tema Utama terlebih dahulu.']);
        }

        $material->update(['is_active' => !$material->is_active]);
        $label = $material->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Tema materi \"{$material->title}\" berhasil {$label}.");
    }

    public function duplicate(Material $material): RedirectResponse
    {
        $material->load('stages.questions');

        $copyTitle = $material->title . ' (Salinan)';

        DB::transaction(function () use ($material, $copyTitle) {
            $newMaterial = Material::create([
                'title' => $copyTitle,
                'slug' => $this->uniqueSlug($copyTitle),
                'description' => $material->description,
                'is_active' => true,
                'is_default' => false,
            ]);

            foreach ($material->stages as $stage) {
                $newStage = $stage->replicate(['slug']);
                $newStage->material_id = $newMaterial->id;
                $newStage->slug = $this->uniqueStageSlug($stage->title);
                $newStage->save();

                foreach ($stage->questions as $question) {
                    $newQuestion = $question->replicate();
                    $newQuestion->stage_id = $newStage->id;
                    $newQuestion->save();
                }
            }
        });

        return back()->with('success', "Tema materi berhasil diduplikasi sebagai \"{$copyTitle}\" beserta semua stage dan soalnya!");
    }

    public function destroy(Material $material): RedirectResponse
    {
        if (Material::count() <= 1) {
            return back()->withErrors(['material' => 'Minimal harus ada 1 Tema Materi di dalam sistem.']);
        }

        if ($material->is_default) {
            return back()->withErrors(['material' => 'Tema Utama tidak bisa dihapus. Pindahkan status Tema Utama ke materi lain dulu.']);
        }

        // Delete associated stages (cascades questions & attempts cleanly)
        $material->stages()->delete();
        $material->delete();

        return back()->with('success', "Tema materi \"{$material->title}\" berhasil dihapus.");
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'materi';
        $slug = $base;
        $i = 1;
        while (Material::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

    private function uniqueStageSlug(string $title): string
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
