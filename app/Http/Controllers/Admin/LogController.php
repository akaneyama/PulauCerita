<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\GameSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LogController extends Controller
{
    public function index(Request $request): View
    {
        $showSystemLogs = GameSetting::appSettings()['show_system_logs'];
        $category = $request->input('category');
        $search = trim((string) $request->input('search', ''));
        $tab = $request->input('tab', 'activity');

        if ($tab === 'system' && !$showSystemLogs) {
            $tab = 'activity';
        }

        $logs = ActivityLog::query()
            ->when($category, fn ($q) => $q->where('category', $category))
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('action', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('actor_name', 'like', "%{$search}%");
            }))
            ->latest('created_at')
            ->paginate(20)
            ->withQueryString();

        $availableLogFiles = [];
        $selectedLogFile = null;
        $systemLogLines = [];

        if ($showSystemLogs) {
            $dir = storage_path('logs');
            $files = array_merge(
                glob($dir . DIRECTORY_SEPARATOR . 'laravel-*.log') ?: [],
                is_file($dir . DIRECTORY_SEPARATOR . 'laravel.log') ? [$dir . DIRECTORY_SEPARATOR . 'laravel.log'] : []
            );

            // Sort newest first by filename/date
            usort($files, fn ($a, $b) => strcmp(basename($b), basename($a)));

            foreach ($files as $f) {
                $availableLogFiles[] = basename($f);
            }

            $requestedFile = basename((string) $request->input('file', ''));
            if ($requestedFile !== '' && in_array($requestedFile, $availableLogFiles, true)) {
                $selectedLogFile = $requestedFile;
            } elseif (!empty($availableLogFiles)) {
                $selectedLogFile = $availableLogFiles[0];
            }

            if ($selectedLogFile) {
                $fullPath = $dir . DIRECTORY_SEPARATOR . $selectedLogFile;
                if (is_file($fullPath) && is_readable($fullPath)) {
                    $lines = @file($fullPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
                    $systemLogLines = array_reverse(array_slice($lines, -150));
                }
            }
        }

        $counts = [
            'all' => ActivityLog::count(),
            'auth' => ActivityLog::where('category', 'auth')->count(),
            'admin' => ActivityLog::where('category', 'admin')->count(),
            'setting' => ActivityLog::where('category', 'setting')->count(),
            'student' => ActivityLog::where('category', 'student')->count(),
        ];

        return view('admin.logs.index', compact(
            'logs',
            'category',
            'search',
            'tab',
            'showSystemLogs',
            'availableLogFiles',
            'selectedLogFile',
            'systemLogLines',
            'counts'
        ));
    }

    public function clear(): RedirectResponse
    {
        ActivityLog::query()->delete();
        ActivityLog::record('system', 'Bersihkan Log', 'Seluruh log aktivitas sebelumnya telah dibersihkan.');

        return redirect()->route('admin.logs.index')
            ->with('success', 'Log aktivitas berhasil dibersihkan.');
    }
}
