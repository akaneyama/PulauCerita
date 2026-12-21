<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AttemptAnswer;
use App\Models\GameSession;
use App\Models\GameSetting;
use App\Models\Material;
use App\Models\Question;
use App\Models\Stage;
use App\Models\StageAttempt;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class GameController extends Controller
{
    public function landing(): View|RedirectResponse
    {
        if ($student = $this->currentStudent()) {
            return redirect()->route('game.map');
        }

        $avatars = Student::AVATARS;
        $activeMap = GameSetting::activeMap();
        $mapThemes = GameSetting::MAP_THEMES;
        $prolog = GameSetting::prologSettings();
        $settings = GameSetting::appSettings();
        $materials = Material::where('is_active', true)->withCount('activeStages')->orderByDesc('is_default')->latest()->get();
        $defaultMaterial = Material::defaultMaterial();
        $topLeaderboard = $settings['show_leaderboard']
            ? $this->buildLeaderboard(null, null, 5, $defaultMaterial?->id, 'today')
            : collect();

        return view('game.landing', compact('avatars', 'activeMap', 'mapThemes', 'prolog', 'settings', 'materials', 'defaultMaterial', 'topLeaderboard'));
    }

    public function start(Request $request): RedirectResponse
    {
        $settings = GameSetting::appSettings();
        $mode = $request->input('play_mode', 'solo');
        if (!in_array($mode, ['solo', 'group', 'online'], true)) {
            $mode = 'solo';
        }

        if (($mode === 'solo' && !$settings['allow_solo'])
            || ($mode === 'group' && !$settings['allow_group'])
            || ($mode === 'online' && !$settings['allow_online'])) {
            return back()
                ->withErrors(['play_mode' => 'Mode bermain tersebut sedang dinonaktifkan oleh guru. Pilih mode lain yang tersedia ya!'])
                ->withInput();
        }

        $onlineType = $request->input('online_type', 'solo');
        $needsPartner = ($mode === 'group') || ($mode === 'online' && $onlineType === 'group');
        $needsCode = ($mode === 'online');

        $rules = [
            'play_mode' => ['required', 'in:solo,group,online'],
            'online_type' => ['nullable', 'in:solo,group'],
            'name' => ['required', 'string', 'max:100'],
            'partner_name' => [$needsPartner ? 'required' : 'nullable', 'string', 'max:100'],
            'grade' => ['required', 'in:4,5'],
            'attendance_number' => ['required', 'integer', 'min:1', 'max:99'],
            'avatar' => ['required', 'in:' . implode(',', array_keys(Student::AVATARS))],
            'session_code' => [$needsCode ? 'required' : 'nullable', 'string', 'max:32'],
        ];

        $messages = [
            'name.required' => 'Tuliskan namamu dulu ya!',
            'partner_name.required' => 'Tuliskan nama teman kelompokmu juga ya!',
            'grade.required' => 'Pilih kelas 4 atau 5 ya!',
            'attendance_number.required' => 'Masukkan nomor absenmu ya!',
            'avatar.required' => 'Pilih teman petualanganmu dulu!',
            'session_code.required' => 'Masukkan Kode Ruang dari guru untuk Mode Online!',
        ];

        $data = $request->validate($rules, $messages);

        $sessionCode = $needsCode ? strtoupper(trim((string) ($data['session_code'] ?? ''))) : '';
        $gameSession = null;

        if ($needsCode) {
            $gameSession = GameSession::where('code', $sessionCode)
                ->where('is_active', true)
                ->first();

            if (!$gameSession) {
                return back()
                    ->withErrors(['session_code' => 'Kode ruang tidak ditemukan atau sedang tidak aktif. Periksa kembali kode dari guru ya!'])
                    ->withInput();
            }
        }

        $defaultMaterial = Material::defaultMaterial();
        $selectedMaterialId = $settings['allow_student_pick_material'] && $request->filled('material_id')
            ? (int) $request->input('material_id')
            : $defaultMaterial?->id;

        if ($selectedMaterialId && !Material::where('id', $selectedMaterialId)->where('is_active', true)->exists()) {
            $selectedMaterialId = $defaultMaterial?->id;
        }

        $student = Student::create([
            'game_session_id' => $gameSession?->id,
            'material_id' => $selectedMaterialId,
            'play_mode' => $mode,
            'session_code_input' => $sessionCode !== '' ? $sessionCode : null,
            'name' => trim($data['name']),
            'partner_name' => $needsPartner ? trim((string) ($data['partner_name'] ?? '')) : null,
            'grade' => $data['grade'],
            'attendance_number' => $data['attendance_number'],
            'avatar' => $data['avatar'],
        ]);

        session(['student_id' => $student->id, 'prolog_seen' => false]);

        if ($mode === 'online' && $gameSession) {
            return redirect()->route('game.lobby');
        }

        if (GameSetting::prologSettings()['enabled']) {
            return redirect()->route('game.prolog');
        }

        return redirect()->route('game.map');
    }

    public function prolog(): View|RedirectResponse
    {
        $student = $this->currentStudent();
        if (!$student) {
            return redirect()->route('game.landing');
        }

        $prolog = GameSetting::prologSettings();
        $activeMap = GameSetting::activeMap();

        return view('game.prolog', compact('student', 'prolog', 'activeMap'));
    }

    public function completeProlog(): RedirectResponse
    {
        session(['prolog_seen' => true]);
        return redirect()->route('game.map');
    }

    public function switchStudent(): RedirectResponse
    {
        session()->forget(['student_id', 'active_quiz']);
        return redirect()->route('game.landing');
    }

    public function lobby(): View|RedirectResponse
    {
        $student = $this->currentStudent();
        if (!$student) {
            return redirect()->route('game.landing');
        }

        if (!$student->gameSession) {
            return redirect()->route('game.map');
        }

        $session = $student->gameSession;
        $peers = Student::where('game_session_id', $session->id)
            ->latest()
            ->get();

        return view('game.lobby', compact('student', 'session', 'peers'));
    }

    public function lobbyData(): JsonResponse
    {
        $student = $this->currentStudent();
        if (!$student || !$student->gameSession) {
            return response()->json(['peers' => []]);
        }

        $peers = Student::where('game_session_id', $student->game_session_id)
            ->latest()
            ->get()
            ->map(fn (Student $p) => [
                'id' => $p->id,
                'display_name' => $p->display_name,
                'grade' => $p->grade,
                'attendance_number' => $p->attendance_number,
                'avatar_emoji' => $p->avatar_meta['emoji'],
                'avatar_url' => $p->avatar_url,
                'avatar_bg' => $p->avatar_meta['bg'],
                'mode_label' => $p->mode_label,
                'is_me' => $p->id === $student->id,
                'joined_human' => $p->created_at?->diffForHumans() ?? 'baru saja',
            ]);

        return response()->json([
            'count' => $peers->count(),
            'peers' => $peers,
        ]);
    }

    public function map(): View|RedirectResponse
    {
        $student = $this->currentStudent();
        if (!$student) {
            return redirect()->route('game.landing');
        }

        $stages = $this->activeStages();
        $completedStageIds = $this->completedStageIds($student);
        $activeMap = GameSetting::activeMap();
        $prolog = GameSetting::prologSettings();
        $settings = GameSetting::appSettings();

        $stageCards = [];
        $previousCompleted = true;

        foreach ($stages as $stage) {
            $bestAttempt = $student->bestAttemptForStage($stage->id);
            $isCompleted = in_array($stage->id, $completedStageIds, true);
            $isUnlocked = $settings['sequential_stages'] ? $previousCompleted : true;

            $stageCards[] = [
                'stage' => $stage,
                'is_unlocked' => $isUnlocked,
                'is_completed' => $isCompleted,
                'best_attempt' => $bestAttempt,
                'stars' => $bestAttempt?->stars ?? 0,
                'question_bank_count' => $stage->activeQuestions()->count(),
            ];

            $previousCompleted = $isCompleted;
        }

        $totalStars = collect($stageCards)->sum('stars');
        $maxStars = $stages->count() * 3;
        $allCompleted = $stages->count() > 0 && collect($stageCards)->every(fn ($c) => $c['is_completed']);

        return view('game.map', compact('student', 'stageCards', 'totalStars', 'maxStars', 'allCompleted', 'activeMap', 'prolog'));
    }

    public function stage(Stage $stage): View|RedirectResponse
    {
        $student = $this->currentStudent();
        if (!$student) {
            return redirect()->route('game.landing');
        }

        if (!$stage->is_active || !$this->isStageUnlocked($student, $stage)) {
            return redirect()->route('game.map')
                ->with('info', 'Selesaikan stage sebelumnya dulu untuk membuka pos ini ya!');
        }

        $bestAttempt = $student->bestAttemptForStage($stage->id);
        $questionCount = min($stage->question_count, $stage->activeQuestions()->count());

        return view('game.stage', compact('student', 'stage', 'bestAttempt', 'questionCount'));
    }

    public function quiz(Stage $stage): View|RedirectResponse
    {
        $student = $this->currentStudent();
        if (!$student) {
            return redirect()->route('game.landing');
        }

        if (!$stage->is_active || !$this->isStageUnlocked($student, $stage)) {
            return redirect()->route('game.map')
                ->with('info', 'Selesaikan stage sebelumnya dulu untuk membuka pos ini ya!');
        }

        $bank = $stage->activeQuestions()->get();
        if ($bank->isEmpty()) {
            return redirect()->route('game.stage', $stage)
                ->with('info', 'Belum ada soal tersedia pada stage ini. Minta guru menambahkan soal ya!');
        }

        $limit = min($stage->question_count, $bank->count());
        $settings = GameSetting::appSettings();
        $selectedQuestions = ($settings['shuffle_questions'] ? $bank->shuffle() : $bank)->take($limit)->values();

        $quizItems = [];
        $sessionMap = [];

        foreach ($selectedQuestions as $question) {
            $letters = ['A', 'B', 'C', 'D'];
            if ($settings['shuffle_options']) {
                shuffle($letters);
            }

            $options = [];
            foreach ($letters as $displayIdx => $origLetter) {
                $displayLabel = ['A', 'B', 'C', 'D'][$displayIdx];
                $options[] = [
                    'display_label' => $displayLabel,
                    'original_letter' => $origLetter,
                    'text' => $question->getOptionText($origLetter),
                ];
            }

            $quizItems[] = [
                'question' => $question,
                'options' => $options,
                'correct_option' => strtoupper($question->correct_option),
                'explanation' => $question->explanation ?: 'Ayo baca kembali kutipan cerita dan materi untuk memahami jawabannya ya!',
            ];

            $sessionMap[$question->id] = $letters;
        }

        session([
            'active_quiz' => [
                'stage_id' => $stage->id,
                'question_ids' => $selectedQuestions->pluck('id')->all(),
                'option_orders' => $sessionMap,
                'started_at_ts' => now()->timestamp,
                'started_at' => now()->toDateTimeString(),
            ],
        ]);

        return view('game.quiz', compact('student', 'stage', 'quizItems'));
    }

    public function submitQuiz(Request $request, Stage $stage): RedirectResponse
    {
        $student = $this->currentStudent();
        if (!$student) {
            return redirect()->route('game.landing');
        }

        $activeQuiz = session('active_quiz');
        if (!$activeQuiz || (int) ($activeQuiz['stage_id'] ?? 0) !== $stage->id) {
            return redirect()->route('game.stage', $stage)
                ->with('info', 'Sesi kuis sudah berakhir. Yuk mulai kuis lagi!');
        }

        $questionIds = $activeQuiz['question_ids'] ?? [];
        $optionOrders = $activeQuiz['option_orders'] ?? [];
        $submittedAnswers = $request->input('answers', []);

        $serverElapsed = max(1, now()->timestamp - (int) ($activeQuiz['started_at_ts'] ?? now()->timestamp));
        $clientElapsed = (int) $request->input('duration_seconds', $serverElapsed);
        $durationSeconds = ($clientElapsed > 0 && $clientElapsed <= $serverElapsed + 5)
            ? $clientElapsed
            : $serverElapsed;

        $questions = Question::whereIn('id', $questionIds)->get()->keyBy('id');

        $correctCount = 0;
        $totalQuestions = count($questionIds);

        $attempt = StageAttempt::create([
            'student_id' => $student->id,
            'stage_id' => $stage->id,
            'score' => 0,
            'correct_count' => 0,
            'total_questions' => $totalQuestions,
            'stars' => 0,
            'duration_seconds' => $durationSeconds,
            'started_at' => $activeQuiz['started_at'] ?? now(),
            'completed_at' => now(),
        ]);

        foreach ($questionIds as $qId) {
            $question = $questions->get($qId);
            if (!$question) {
                continue;
            }

            $selected = strtoupper(trim((string) ($submittedAnswers[$qId] ?? '')));
            if (!in_array($selected, ['A', 'B', 'C', 'D'], true)) {
                $selected = null;
            }

            $isCorrect = $selected !== null && $selected === strtoupper($question->correct_option);
            if ($isCorrect) {
                $correctCount++;
            }

            AttemptAnswer::create([
                'stage_attempt_id' => $attempt->id,
                'question_id' => $question->id,
                'selected_option' => $selected,
                'is_correct' => $isCorrect,
                'option_order' => $optionOrders[$qId] ?? ['A', 'B', 'C', 'D'],
            ]);
        }

        $score = $totalQuestions > 0 ? (int) round(($correctCount / $totalQuestions) * 100) : 0;
        $stars = $stage->calculateStars($score);

        $attempt->update([
            'correct_count' => $correctCount,
            'score' => $score,
            'stars' => $stars,
        ]);

        ActivityLog::record(
            'student',
            'Selesai Kuis Stage',
            "{$student->display_name} (Kls {$student->grade}, {$student->mode_label}) menyelesaikan {$stage->location_name} — Skor {$score} ({$stars} bintang, {$durationSeconds} detik).",
            $student->display_name
        );

        session()->forget('active_quiz');

        return redirect()->route('game.result', $attempt);
    }

    public function result(StageAttempt $attempt): View|RedirectResponse
    {
        $student = $this->currentStudent();
        if (!$student || $attempt->student_id !== $student->id) {
            return redirect()->route('game.map');
        }

        $attempt->load(['stage', 'answers.question']);
        $stages = $this->activeStages();
        $nextStage = $stages->first(fn ($s) => $s->order_number > $attempt->stage->order_number);

        $completedIds = $this->completedStageIds($student);
        $allCompleted = $stages->count() > 0 && $stages->every(fn ($s) => in_array($s->id, $completedIds, true));

        $stageBoard = $this->buildLeaderboard($student->game_session_id, $attempt->stage_id, 50);
        $myRankRow = $stageBoard->first(fn ($r) => $r['student']->id === $student->id);

        return view('game.result', compact('student', 'attempt', 'nextStage', 'allCompleted', 'stageBoard', 'myRankRow'));
    }

    public function leaderboard(Request $request): View|RedirectResponse
    {
        if (!GameSetting::appSettings()['show_leaderboard']) {
            return redirect()->route('game.map')
                ->with('info', 'Papan peringkat sedang disembunyikan oleh guru.');
        }

        $student = $this->currentStudent();
        $materials = Material::where('is_active', true)->orderByDesc('is_default')->latest()->get();
        $materialId = $request->integer('material_id') ?: ($student?->material_id ?: Material::defaultMaterial()?->id);
        $stages = $this->activeStages($materialId);
        $stageId = $request->integer('stage_id') ?: null;
        $scope = $request->input('scope', $student?->game_session_id ? 'session' : 'all');
        $period = in_array($request->input('period'), ['today', 'week', 'all'], true) ? $request->input('period') : 'today';
        $mode = in_array($request->input('mode'), ['solo', 'group', 'online'], true) ? $request->input('mode') : null;
        $grade = in_array($request->input('grade'), ['4', '5'], true) ? $request->input('grade') : null;

        $sessionId = ($scope === 'session' && $student?->game_session_id)
            ? $student->game_session_id
            : null;

        $rankings = $this->buildLeaderboard($sessionId, $stageId, 100, $materialId, $period, $mode, $grade);
        $myRank = $student ? ($rankings->first(fn ($r) => $r['student']->id === $student->id)['rank'] ?? null) : null;

        return view('game.leaderboard', compact('student', 'stages', 'stageId', 'scope', 'period', 'mode', 'grade', 'rankings', 'myRank', 'materials', 'materialId'));
    }

    public function leaderboardData(Request $request): JsonResponse
    {
        $student = $this->currentStudent();
        $materialId = $request->integer('material_id') ?: ($student?->material_id ?: Material::defaultMaterial()?->id);
        $stageId = $request->integer('stage_id') ?: null;
        $scope = $request->input('scope', $student?->game_session_id ? 'session' : 'all');
        $period = in_array($request->input('period'), ['today', 'week', 'all'], true) ? $request->input('period') : 'today';
        $mode = in_array($request->input('mode'), ['solo', 'group', 'online'], true) ? $request->input('mode') : null;
        $grade = in_array($request->input('grade'), ['4', '5'], true) ? $request->input('grade') : null;

        $sessionId = ($scope === 'session' && $student?->game_session_id)
            ? $student->game_session_id
            : null;

        $rankings = $this->buildLeaderboard($sessionId, $stageId, 100, $materialId, $period, $mode, $grade)
            ->map(fn ($r) => [
                'rank' => $r['rank'],
                'student_id' => $r['student']->id,
                'display_name' => $r['student']->display_name,
                'grade' => $r['student']->grade,
                'mode_label' => $r['student']->mode_label,
                'mode_emoji' => $r['student']->mode_emoji,
                'avatar_emoji' => $r['student']->avatar_meta['emoji'],
                'avatar_url' => $r['student']->avatar_url,
                'avatar_bg' => $r['student']->avatar_meta['bg'],
                'score' => $r['score'],
                'stars' => $r['stars'],
                'duration_seconds' => $r['duration_seconds'],
                'formatted_duration' => $r['formatted_duration'],
                'stages_done' => $r['stages_done'],
                'is_me' => $student && $r['student']->id === $student->id,
            ]);

        return response()->json([
            'updated_at' => now()->format('H:i:s'),
            'rankings' => $rankings,
        ]);
    }

    public function certificate(): View|RedirectResponse
    {
        if (!GameSetting::appSettings()['enable_certificate']) {
            return redirect()->route('game.map')
                ->with('info', 'Fitur sertifikat sedang dinonaktifkan oleh guru.');
        }

        $student = $this->currentStudent();
        if (!$student) {
            return redirect()->route('game.landing');
        }

        $stages = $this->activeStages();
        $completedIds = $this->completedStageIds($student);
        $allCompleted = $stages->count() > 0 && $stages->every(fn ($s) => in_array($s->id, $completedIds, true));

        if (!$allCompleted) {
            return redirect()->route('game.map')
                ->with('info', 'Selesaikan semua stage dulu untuk membuka Sertifikat Penjelajah Cerita!');
        }

        $stageSummaries = $stages->map(function (Stage $stage) use ($student) {
            $best = $student->bestAttemptForStage($stage->id);
            return [
                'stage' => $stage,
                'best_score' => $best?->score ?? 0,
                'stars' => $best?->stars ?? 0,
                'duration_formatted' => $best?->formatted_duration ?? '-',
            ];
        });

        $avgScore = $stageSummaries->count() > 0 ? round($stageSummaries->avg('best_score'), 1) : 0;
        $totalStars = $stageSummaries->sum('stars');
        $maxStars = $stages->count() * 3;
        $board = $this->buildLeaderboard($student->game_session_id, null, 200);
        $myRank = $board->first(fn ($r) => $r['student']->id === $student->id)['rank'] ?? null;

        return view('game.certificate', compact('student', 'stageSummaries', 'avgScore', 'totalStars', 'maxStars', 'myRank'));
    }

    /**
     * Builds ranking sorted by:
     * 1) Highest Score (AVG best score across stages, or best score for selected stage)
     * 2) Fastest Total Duration (tie-breaker!)
     */
    private function buildLeaderboard(
        ?int $sessionId,
        ?int $stageId,
        int $limit = 50,
        ?int $materialId = null,
        string $period = 'all',
        ?string $mode = null,
        ?string $grade = null
    ): Collection {
        $students = Student::with([
            'gameSession',
            'attempts' => fn ($q) => $q->whereNotNull('completed_at')
                ->when($stageId, fn ($qq) => $qq->where('stage_id', $stageId))
                ->when($period === 'today', fn ($qq) => $qq->whereDate('completed_at', today()))
                ->when($period === 'week', fn ($qq) => $qq->where('completed_at', '>=', now()->startOfWeek())),
        ])
            ->when($materialId, fn ($q) => $q->where('material_id', $materialId))
            ->when($sessionId, fn ($q) => $q->where('game_session_id', $sessionId))
            ->when($mode, fn ($q) => $q->where('play_mode', $mode))
            ->when($grade, fn ($q) => $q->where('grade', $grade))
            ->get();

        $rows = $students->map(function (Student $s) use ($stageId) {
            $attempts = $s->attempts;
            if ($attempts->isEmpty()) {
                return null;
            }

            if ($stageId) {
                $best = $s->bestAttemptForStage($stageId);
                if (!$best) {
                    return null;
                }
                return [
                    'student' => $s,
                    'score' => (float) $best->score,
                    'stars' => (int) $best->stars,
                    'duration_seconds' => (int) $best->duration_seconds,
                    'formatted_duration' => StageAttempt::formatSeconds((int) $best->duration_seconds),
                    'stages_done' => 1,
                ];
            }

            // Overall: take best attempt per stage
            $bestPerStage = $attempts->groupBy('stage_id')->map(function (Collection $group) {
                return $group->sort(function (StageAttempt $a, StageAttempt $b) {
                    if ($a->score !== $b->score) {
                        return $b->score <=> $a->score;
                    }
                    return $a->duration_seconds <=> $b->duration_seconds;
                })->first();
            });

            $totalDuration = (int) $bestPerStage->sum('duration_seconds');

            return [
                'student' => $s,
                'score' => round((float) $bestPerStage->avg('score'), 1),
                'stars' => (int) $bestPerStage->sum('stars'),
                'duration_seconds' => $totalDuration,
                'formatted_duration' => StageAttempt::formatSeconds($totalDuration),
                'stages_done' => $bestPerStage->count(),
            ];
        })->filter()->values();

        // Sort: higher score first, then faster duration!
        $sorted = $rows->sort(function (array $a, array $b) {
            if ($a['score'] !== $b['score']) {
                return $b['score'] <=> $a['score'];
            }
            if ($a['stages_done'] !== $b['stages_done']) {
                return $b['stages_done'] <=> $a['stages_done'];
            }
            return $a['duration_seconds'] <=> $b['duration_seconds'];
        })->values()->take($limit);

        return $sorted->map(function (array $row, int $idx) {
            $row['rank'] = $idx + 1;
            return $row;
        });
    }

    private function currentStudent(): ?Student
    {
        $id = session('student_id');
        if (!$id) {
            return null;
        }

        return Student::with(['gameSession', 'attempts'])->find($id);
    }

    private function activeStages(?int $materialId = null): Collection
    {
        $resolvedMaterialId = $materialId
            ?? $this->currentStudent()?->material_id
            ?? Material::defaultMaterial()?->id;

        return Stage::where('is_active', true)
            ->when($resolvedMaterialId, fn ($q) => $q->where(function ($sub) use ($resolvedMaterialId) {
                $sub->where('material_id', $resolvedMaterialId)
                    ->orWhereNull('material_id');
            }))
            ->orderBy('order_number')
            ->get();
    }

    private function completedStageIds(Student $student): array
    {
        return $student->attempts
            ->whereNotNull('completed_at')
            ->pluck('stage_id')
            ->unique()
            ->values()
            ->all();
    }

    private function isStageUnlocked(Student $student, Stage $targetStage): bool
    {
        if (!GameSetting::appSettings()['sequential_stages']) {
            return true;
        }

        $stages = $this->activeStages();
        $completedIds = $this->completedStageIds($student);

        foreach ($stages as $stage) {
            if ($stage->id === $targetStage->id) {
                return true;
            }
            if (!in_array($stage->id, $completedIds, true)) {
                return false;
            }
        }

        return false;
    }
}
