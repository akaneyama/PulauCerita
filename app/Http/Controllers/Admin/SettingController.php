<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\GameSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = GameSetting::appSettings();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'app_name' => ['required', 'string', 'max:80'],
            'app_subtitle' => ['required', 'string', 'max:80'],
            'school_name' => ['nullable', 'string', 'max:120'],
        ]);

        $allowSolo = $request->boolean('allow_solo');
        $allowGroup = $request->boolean('allow_group');
        $allowOnline = $request->boolean('allow_online');

        if (!$allowSolo && !$allowGroup && !$allowOnline) {
            return back()
                ->withErrors(['modes' => 'Minimal harus ada 1 mode bermain yang diaktifkan (Solo, Berkelompok, atau Online).'])
                ->withInput();
        }

        GameSetting::setValue('app_name', trim($data['app_name']));
        GameSetting::setValue('app_subtitle', trim($data['app_subtitle']));
        GameSetting::setValue('school_name', trim((string) ($data['school_name'] ?? '')));

        $toggles = [
            'allow_solo',
            'allow_group',
            'allow_online',
            'allow_sound',
            'show_leaderboard',
            'show_explanations',
            'allow_retry',
            'show_timer',
            'shuffle_questions',
            'shuffle_options',
            'enable_certificate',
            'sequential_stages',
            'allow_student_pick_material',
            'show_system_logs',
        ];

        foreach ($toggles as $key) {
            GameSetting::setValue($key, $request->boolean($key) ? '1' : '0');
        }

        ActivityLog::record('setting', 'Perbarui Pengaturan', 'Mengubah pengaturan game (nama, mode main, suara, fitur siswa, atau aturan kuis).');

        return redirect()->route('admin.settings.index')
            ->with('success', 'Pengaturan game berhasil disimpan dan langsung berlaku untuk siswa!');
    }
}
