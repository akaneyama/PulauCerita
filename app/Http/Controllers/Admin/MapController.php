<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\GameSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MapController extends Controller
{
    public function index(): View
    {
        $maps = GameSetting::MAP_THEMES;
        $activeKey = GameSetting::activeMapKey();
        $customMapPath = GameSetting::getValue('custom_map_path');
        $customMapName = GameSetting::getValue('custom_map_name', 'Peta Custom');
        $prolog = GameSetting::prologSettings();

        return view('admin.maps.index', compact('maps', 'activeKey', 'customMapPath', 'customMapName', 'prolog'));
    }

    public function update(Request $request): RedirectResponse
    {
        $keys = array_merge(array_keys(GameSetting::MAP_THEMES), ['custom']);

        $data = $request->validate([
            'map_theme' => ['required', 'in:' . implode(',', $keys)],
        ]);

        if ($data['map_theme'] === 'custom' && !GameSetting::getValue('custom_map_path')) {
            return back()->withErrors(['map_theme' => 'Belum ada gambar peta custom yang diunggah.']);
        }

        GameSetting::setValue('active_map_theme', $data['map_theme']);

        $label = $data['map_theme'] === 'custom'
            ? GameSetting::getValue('custom_map_name', 'Peta Custom')
            : GameSetting::MAP_THEMES[$data['map_theme']]['name'];

        ActivityLog::record('admin', 'Ganti Tema Peta', "Mengaktifkan tema peta: {$label}.");

        return redirect()->route('admin.maps.index')
            ->with('success', "Tema peta aktif berhasil diubah ke \"{$label}\"!");
    }

    public function uploadCustomMap(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'custom_map_name' => ['required', 'string', 'max:100'],
            'custom_map_file' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ], [
            'custom_map_name.required' => 'Nama tema peta wajib diisi.',
            'custom_map_file.required' => 'Pilih file gambar peta terlebih dahulu.',
        ]);

        $oldPath = GameSetting::getValue('custom_map_path');
        if ($oldPath) {
            Storage::disk('public')->delete($oldPath);
        }

        $path = $request->file('custom_map_file')->store('maps', 'public');
        GameSetting::setValue('custom_map_path', $path);
        GameSetting::setValue('custom_map_name', trim($data['custom_map_name']));
        GameSetting::setValue('active_map_theme', 'custom');

        ActivityLog::record('admin', 'Ganti Tema Peta', "Mengaktifkan tema peta: {$label}.");

        return redirect()->route('admin.maps.index')
            ->with('success', 'Peta custom berhasil diunggah dan langsung diaktifkan!');
    }

    public function updateProlog(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'prolog_title' => ['required', 'string', 'max:150'],
            'prolog_subtitle' => ['nullable', 'string', 'max:255'],
            'prolog_synopsis' => ['nullable', 'string'],
            'prolog_video_type' => ['required', 'in:none,youtube,upload'],
            'prolog_video_url' => ['nullable', 'string', 'max:500'],
            'prolog_video_file' => ['nullable', 'file', 'mimes:mp4,webm,ogg', 'max:153600'],
        ]);

        GameSetting::setValue('prolog_enabled', $request->boolean('prolog_enabled') ? '1' : '0');
        GameSetting::setValue('prolog_title', trim($data['prolog_title']));
        GameSetting::setValue('prolog_subtitle', trim((string) ($data['prolog_subtitle'] ?? '')));
        GameSetting::setValue('prolog_synopsis', trim((string) ($data['prolog_synopsis'] ?? '')));
        GameSetting::setValue('prolog_video_type', $data['prolog_video_type']);

        if ($data['prolog_video_type'] === 'upload') {
            if ($request->hasFile('prolog_video_file')) {
                $old = GameSetting::getValue('prolog_video_path');
                if ($old) {
                    Storage::disk('public')->delete($old);
                }
                $newPath = $request->file('prolog_video_file')->store('prolog', 'public');
                GameSetting::setValue('prolog_video_path', $newPath);
            }
            GameSetting::setValue('prolog_video_url', null);
        } elseif ($data['prolog_video_type'] === 'youtube') {
            GameSetting::setValue('prolog_video_url', trim((string) ($data['prolog_video_url'] ?? '')));
        } else {
            GameSetting::setValue('prolog_video_url', null);
        }

        ActivityLog::record('admin', 'Ganti Tema Peta', "Mengaktifkan tema peta: {$label}.");

        return redirect()->route('admin.maps.index')
            ->with('success', 'Video Prolog Cerita Rakyat berhasil disimpan!');
    }
}
