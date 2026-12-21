<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\GameSession;
use App\Models\Stage;
use App\Models\StageAttempt;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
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

    public function monitor(Request $request, GameSession $gameSession): View
    {
        $stageId = $request->integer('stage_id') ?: null;
        $stages = Stage::where('is_active', true)->orderBy('order_number')->get();
        $snapshot = $this->buildMonitorSnapshot($gameSession, $stageId);

        return view('admin.sessions.monitor', compact('gameSession', 'stages', 'stageId', 'snapshot'));
    }

    public function monitorData(Request $request, GameSession $gameSession): JsonResponse
    {
        $stageId = $request->integer('stage_id') ?: null;
        $snapshot = $this->buildMonitorSnapshot($gameSession, $stageId);

        return response()->json($snapshot);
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

    private function buildMonitorSnapshot(GameSession $gameSession, ?int $stageId): array
    {
        $students = Student::with([
            'attempts' => fn ($q) => $q->whereNotNull('completed_at')
                ->when($stageId, fn ($qq) => $qq->where('stage_id', $stageId)),
        ])
            ->where('game_session_id', $gameSession->id)
            ->get();

        $ranked = [];
        $waiting = [];

        foreach ($students as $student) {
            $attempts = $student->attempts;
            if ($attempts->isEmpty()) {
                $waiting[] = [
                    'id' => $student->id,
                    'display_name' => $student->display_name,
                    'grade' => $student->grade,
                    'mode_label' => $student->mode_label,
                    'avatar_url' => $student->avatar_url,
                    'avatar_bg' => $student->avatar_meta['bg'],
                ];
                continue;
            }

            if ($stageId) {
                $best = $student->bestAttemptForStage($stageId);
                if (!$best) {
                    continue;
                }
                $ranked[] = [
                    'id' => $student->id,
                    'display_name' => $student->display_name,
                    'grade' => $student->grade,
                    'attendance_number' => $student->attendance_number,
                    'mode_label' => $student->mode_label,
                    'avatar_url' => $student->avatar_url,
                    'avatar_bg' => $student->avatar_meta['bg'],
                    'score' => (float) $best->score,
                    'stars' => (int) $best->stars,
                    'stages_done' => 1,
                    'duration_seconds' => (int) $best->duration_seconds,
                    'formatted_duration' => StageAttempt::formatSeconds((int) $best->duration_seconds),
                    'detail_url' => route('admin.reports.student', $student),
                ];
            } else {
                $bestPerStage = $attempts->groupBy('stage_id')->map(function (Collection $group) {
                    return $group->sort(function (StageAttempt $a, StageAttempt $b) {
                        if ($a->score !== $b->score) {
                            return $b->score <=> $a->score;
                        }
                        return $a->duration_seconds <=> $b->duration_seconds;
                    })->first();
                });

                $totalDuration = (int) $bestPerStage->sum('duration_seconds');

                $ranked[] = [
                    'id' => $student->id,
                    'display_name' => $student->display_name,
                    'grade' => $student->grade,
                    'attendance_number' => $student->attendance_number,
                    'mode_label' => $student->mode_label,
                    'avatar_url' => $student->avatar_url,
                    'avatar_bg' => $student->avatar_meta['bg'],
                    'score' => round((float) $bestPerStage->avg('score'), 1),
                    'stars' => (int) $bestPerStage->sum('stars'),
                    'stages_done' => $bestPerStage->count(),
                    'duration_seconds' => $totalDuration,
                    'formatted_duration' => StageAttempt::formatSeconds($totalDuration),
                    'detail_url' => route('admin.reports.student', $student),
                ];
            }
        }

        usort($ranked, function (array $a, array $b) {
            if ($a['score'] !== $b['score']) {
                return $b['score'] <=> $a['score'];
            }
            if ($a['stages_done'] !== $b['stages_done']) {
                return $b['stages_done'] <=> $a['stages_done'];
            }
            return $a['duration_seconds'] <=> $b['duration_seconds'];
        });

        foreach ($ranked as $i => &$row) {
            $row['rank'] = $i + 1;
        }
        unset($row);

        return [
            'updated_at' => now()->format('H:i:s'),
            'total_joined' => $students->count(),
            'total_finished' => count($ranked),
            'total_waiting' => count($waiting),
            'avg_score' => count($ranked) > 0 ? round(array_sum(array_column($ranked, 'score')) / count($ranked), 1) : 0,
            'rankings' => $ranked,
            'waiting' => $waiting,
        ];
    }
}
