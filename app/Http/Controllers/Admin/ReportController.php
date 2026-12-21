<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AttemptAnswer;
use App\Models\GameSession;
use App\Models\Material;
use App\Models\Stage;
use App\Models\StageAttempt;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $sessions = GameSession::orderBy('name')->get();
        $materials = Material::orderByDesc('is_default')->latest()->get();
        $materialId = $request->integer('material_id') ?: null;
        $stages = Stage::when($materialId, fn ($q) => $q->where('material_id', $materialId))
            ->orderBy('order_number')
            ->get();

        $sessionId = $request->input('session_id');
        $grade = $request->input('grade');
        $mode = $request->input('mode');
        $search = trim((string) $request->input('search', ''));

        $students = Student::with(['gameSession', 'material', 'attempts' => fn ($q) => $q->whereNotNull('completed_at')])
            ->when($materialId, fn ($q) => $q->where('material_id', $materialId))
            ->when($sessionId === 'none', fn ($q) => $q->whereNull('game_session_id'))
            ->when($sessionId && $sessionId !== 'none', fn ($q) => $q->where('game_session_id', $sessionId))
            ->when($grade, fn ($q) => $q->where('grade', $grade))
            ->when($mode, fn ($q) => $q->where('play_mode', $mode))
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('partner_name', 'like', "%{$search}%");
            }))
        ->latest()
        ->paginate(15)
        ->withQueryString();

        return view('admin.reports.index', compact('students', 'sessions', 'stages', 'sessionId', 'grade', 'mode', 'search', 'materials', 'materialId'));
    }

    public function showStudent(Student $student): View
    {
        $student->load([
            'gameSession',
            'attempts' => fn ($q) => $q->whereNotNull('completed_at')->with(['stage', 'answers.question'])->latest('completed_at'),
        ]);

        $stages = Stage::orderBy('order_number')->get();

        return view('admin.reports.student', compact('student', 'stages'));
    }

    public function itemAnalysis(Request $request): View
    {
        $stages = Stage::orderBy('order_number')->get();
        $stageId = $request->integer('stage_id') ?: null;

        $allRows = AttemptAnswer::selectRaw('question_id, COUNT(*) as total_answered, SUM(CASE WHEN is_correct = 1 THEN 1 ELSE 0 END) as correct_count')
            ->when($stageId, fn ($q) => $q->whereHas('question', fn ($qq) => $qq->where('stage_id', $stageId)))
            ->groupBy('question_id')
            ->with('question.stage')
            ->get()
            ->map(function ($row) {
                $row->accuracy = $row->total_answered > 0
                    ? round(($row->correct_count / $row->total_answered) * 100, 1)
                    : 0;
                $row->category = match (true) {
                    $row->accuracy >= 70 => 'Mudah',
                    $row->accuracy >= 40 => 'Sedang',
                    default => 'Sukar',
                };
                return $row;
            })
            ->sortBy('accuracy')
            ->values();

        $perPage = 10;
        $page = max(1, (int) $request->input('page', 1));
        $rows = new \Illuminate\Pagination\LengthAwarePaginator(
            $allRows->forPage($page, $perPage)->values(),
            $allRows->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('admin.reports.item-analysis', compact('rows', 'stages', 'stageId'));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $sessionId = $request->input('session_id');
        $materialId = $request->integer('material_id') ?: null;
        $grade = $request->input('grade');
        $mode = $request->input('mode');
        $stages = Stage::when($materialId, fn ($q) => $q->where('material_id', $materialId))
            ->orderBy('order_number')
            ->get();

        $students = Student::with(['gameSession', 'material', 'attempts' => fn ($q) => $q->whereNotNull('completed_at')])
            ->when($materialId, fn ($q) => $q->where('material_id', $materialId))
            ->when($sessionId === 'none', fn ($q) => $q->whereNull('game_session_id'))
            ->when($sessionId && $sessionId !== 'none', fn ($q) => $q->where('game_session_id', $sessionId))
            ->when($grade, fn ($q) => $q->where('grade', $grade))
            ->when($mode, fn ($q) => $q->where('play_mode', $mode))
            ->orderBy('grade')
            ->orderBy('attendance_number')
            ->get();

        $filename = 'rekap-nilai-pulau-cerita-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($students, $stages) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            $headers = ['No', 'Tema Materi', 'Mode Main', 'Kode Sesi', 'Nama Siswa / Kelompok', 'Kelas', 'No. Absen', 'Avatar'];
            foreach ($stages as $stage) {
                $headers[] = "Skor S{$stage->order_number}";
                $headers[] = "Bintang S{$stage->order_number}";
                $headers[] = "Waktu S{$stage->order_number} (detik)";
            }
            $headers[] = 'Rata-rata Skor';
            $headers[] = 'Total Bintang';
            $headers[] = 'Total Waktu (detik)';
            $headers[] = 'Tanggal Main';

            fputcsv($handle, $headers, ';');

            foreach ($students as $idx => $student) {
                $row = [
                    $idx + 1,
                    $student->material?->title ?? 'Default',
                    $student->mode_label,
                    $student->gameSession?->code ?? ($student->session_code_input ?: 'UMUM'),
                    $student->display_name,
                    'Kelas ' . $student->grade,
                    $student->attendance_number,
                    $student->avatar,
                ];

                $bestScores = [];
                $totalStars = 0;
                $totalDuration = 0;

                foreach ($stages as $stage) {
                    $best = $student->bestAttemptForStage($stage->id);
                    $row[] = $best ? $best->score : '-';
                    $row[] = $best ? $best->stars : 0;
                    $row[] = $best ? $best->duration_seconds : '-';
                    if ($best) {
                        $bestScores[] = $best->score;
                        $totalStars += $best->stars;
                        $totalDuration += $best->duration_seconds;
                    }
                }

                $row[] = count($bestScores) > 0 ? round(array_sum($bestScores) / count($bestScores), 1) : 0;
                $row[] = $totalStars;
                $row[] = $totalDuration;
                $row[] = $student->created_at?->format('Y-m-d H:i') ?? '';

                fputcsv($handle, $row, ';');
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
