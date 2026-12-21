<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\GameSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SessionController extends Controller
{
    public function index(): View
    {
        $sessions = GameSession::withCount('students')->latest()->paginate(10)->withQueryString();
        return view('admin.sessions.index', compact('sessions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:32', 'alpha_dash', 'unique:game_sessions,code'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ], [
            'code.unique' => 'Kode sesi sudah digunakan.',
            'code.alpha_dash' => 'Kode sesi hanya boleh huruf, angka, tanda hubung, atau garis bawah.',
        ]);

        $data['code'] = strtoupper($data['code']);
        $data['is_active'] = $request->boolean('is_active', true);

        GameSession::create($data);
        ActivityLog::record('admin', 'Buat Sesi Online', "Membuat kode sesi {$data['code']} ({$data['name']}).");

        return redirect()->route('admin.sessions.index')
            ->with('success', "Sesi {$data['code']} berhasil dibuat!");
    }

    public function toggle(GameSession $gameSession): RedirectResponse
    {
        $gameSession->update(['is_active' => !$gameSession->is_active]);
        $st = $gameSession->is_active ? 'diaktifkan' : 'dinonaktifkan';
        ActivityLog::record('admin', 'Ubah Status Sesi', "Sesi {$gameSession->code} {$st}.");
        return back()->with('success', 'Status sesi diperbarui.');
    }

    public function destroy(GameSession $gameSession): RedirectResponse
    {
        $code = $gameSession->code;
        $gameSession->delete();
        ActivityLog::record('admin', 'Hapus Sesi Online', "Menghapus kode sesi {$code}.");
        return back()->with('success', 'Sesi berhasil dihapus.');
    }
}
