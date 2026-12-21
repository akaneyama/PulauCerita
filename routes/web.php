<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Admin\MapController;
use App\Http\Controllers\Admin\MaterialController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SessionController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StageController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;

// Student Game Routes
Route::get('/', [GameController::class, 'landing'])->name('game.landing');
Route::post('/mulai', [GameController::class, 'start'])->name('game.start');
Route::post('/ganti-pemain', [GameController::class, 'switchStudent'])->name('game.switch');
Route::get('/lobi', [GameController::class, 'lobby'])->name('game.lobby');
Route::get('/lobi/data', [GameController::class, 'lobbyData'])->name('game.lobby.data');
Route::get('/prolog', [GameController::class, 'prolog'])->name('game.prolog');
Route::post('/prolog/selesai', [GameController::class, 'completeProlog'])->name('game.prolog.complete');
Route::get('/peta', [GameController::class, 'map'])->name('game.map');
Route::get('/stage/{stage:slug}', [GameController::class, 'stage'])->name('game.stage');
Route::get('/stage/{stage:slug}/kuis', [GameController::class, 'quiz'])->name('game.quiz');
Route::post('/stage/{stage:slug}/kuis', [GameController::class, 'submitQuiz'])->name('game.quiz.submit');
Route::get('/hasil/{attempt}', [GameController::class, 'result'])->name('game.result');
Route::get('/peringkat', [GameController::class, 'leaderboard'])->name('game.leaderboard');
Route::get('/peringkat/data', [GameController::class, 'leaderboardData'])->name('game.leaderboard.data');
Route::get('/sertifikat', [GameController::class, 'certificate'])->name('game.certificate');

// Admin Auth Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('auth')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/maps', [MapController::class, 'index'])->name('maps.index');
        Route::put('/maps', [MapController::class, 'update'])->name('maps.update');
        Route::post('/maps/custom', [MapController::class, 'uploadCustomMap'])->name('maps.custom');
        Route::put('/maps/prolog', [MapController::class, 'updateProlog'])->name('maps.prolog');

        Route::get('/materials', [MaterialController::class, 'index'])->name('materials.index');
        Route::post('/materials', [MaterialController::class, 'store'])->name('materials.store');
        Route::patch('/materials/{material}/default', [MaterialController::class, 'setDefault'])->name('materials.default');
        Route::patch('/materials/{material}/toggle', [MaterialController::class, 'toggle'])->name('materials.toggle');
        Route::post('/materials/{material}/duplicate', [MaterialController::class, 'duplicate'])->name('materials.duplicate');
        Route::delete('/materials/{material}', [MaterialController::class, 'destroy'])->name('materials.destroy');

        Route::resource('stages', StageController::class)->except(['show']);
        Route::patch('/questions/{question}/toggle', [QuestionController::class, 'toggle'])->name('questions.toggle');
        Route::post('/questions/bulk-toggle', [QuestionController::class, 'bulkToggle'])->name('questions.bulk-toggle');
        Route::resource('questions', QuestionController::class)->except(['show']);

        Route::get('/sessions', [SessionController::class, 'index'])->name('sessions.index');
        Route::post('/sessions', [SessionController::class, 'store'])->name('sessions.store');
        Route::get('/sessions/{gameSession}/monitor', [SessionController::class, 'monitor'])->name('sessions.monitor');
        Route::get('/sessions/{gameSession}/monitor/data', [SessionController::class, 'monitorData'])->name('sessions.monitor.data');
        Route::patch('/sessions/{gameSession}/toggle', [SessionController::class, 'toggle'])->name('sessions.toggle');
        Route::delete('/sessions/{gameSession}', [SessionController::class, 'destroy'])->name('sessions.destroy');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/students/{student}', [ReportController::class, 'showStudent'])->name('reports.student');
        Route::get('/reports/item-analysis', [ReportController::class, 'itemAnalysis'])->name('reports.item-analysis');
        Route::get('/reports/export', [ReportController::class, 'exportCsv'])->name('reports.export');

        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::patch('/users/{user}/password', [UserController::class, 'updatePassword'])->name('users.password');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        Route::get('/logs', [LogController::class, 'index'])->name('logs.index');
        Route::delete('/logs/clear', [LogController::class, 'clear'])->name('logs.clear');
    });
});
