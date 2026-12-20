<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AttemptAnswer;
use App\Models\GameSession;
use App\Models\Question;
use App\Models\Stage;
use App\Models\StageAttempt;
use App\Models\Student;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalStudents = Student::count();
        $totalStages = Stage::count();
        $totalQuestions = Question::count();
        $totalSessions = GameSession::count();
        $completedAttempts = StageAttempt::whereNotNull('completed_at')->get();

        $avgScore = $completedAttempts->count() > 0
            ? round($completedAttempts->avg('score'), 1)
            : 0;
        $highestScore = $completedAttempts->count() > 0
            ? $completedAttempts->max('score')
            : 0;
        $lowestScore = $completedAttempts->count() > 0
            ? $completedAttempts->min('score')
            : 0;

        $starDistribution = [
            3 => $completedAttempts->where('stars', 3)->count(),
            2 => $completedAttempts->where('stars', 2)->count(),
            1 => $completedAttempts->where('stars', 1)->count(),
        ];

        $stages = Stage::withCount('questions')
            ->with(['attempts' => fn ($q) => $q->whereNotNull('completed_at')])
            ->orderBy('order_number')
            ->get()
            ->map(function (Stage $stage) {
                $attempts = $stage->attempts;
                return [
                    'stage' => $stage,
                    'attempts_count' => $attempts->count(),
                    'avg_score' => $attempts->count() > 0 ? round($attempts->avg('score'), 1) : 0,
                    'star3_count' => $attempts->where('stars', 3)->count(),
                ];
            });

        $recentAttempts = StageAttempt::with(['student.gameSession', 'stage'])
            ->whereNotNull('completed_at')
            ->latest('completed_at')
            ->limit(8)
            ->get();

        $hardestQuestions = AttemptAnswer::selectRaw('question_id, COUNT(*) as total, SUM(CASE WHEN is_correct = 1 THEN 1 ELSE 0 END) as correct_sum')
            ->groupBy('question_id')
            ->having('total', '>', 0)
            ->with('question.stage')
            ->get()
            ->map(function ($row) {
                $row->accuracy = round(($row->correct_sum / $row->total) * 100, 1);
                return $row;
            })
            ->sortBy('accuracy')
            ->take(5);

        return view('admin.dashboard', compact(
            'totalStudents',
            'totalStages',
            'totalQuestions',
            'totalSessions',
            'avgScore',
            'highestScore',
            'lowestScore',
            'starDistribution',
            'stages',
            'recentAttempts',
            'hardestQuestions'
        ));
    }
}
