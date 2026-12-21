<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LogController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->input('category');
        $search = trim((string) $request->input('search', ''));
        $tab = $request->input('tab', 'activity');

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

        $systemLogLines = [];
        $logPath = storage_path('logs/laravel.log');
        if (is_file($logPath) && is_readable($logPath)) {
            $lines = @file($logPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
            $systemLogLines = array_reverse(array_slice($lines, -120));
        }

        $counts = [
            'all' => ActivityLog::count(),
            'auth' => ActivityLog::where('category', 'auth')->count(),
            'admin' => ActivityLog::where('category', 'admin')->count(),
            'setting' => ActivityLog::where('category', 'setting')->count(),
            'student' => ActivityLog::where('category', 'student')->count(),
        ];

        return view('admin.logs.index', compact('logs', 'category', 'search', 'tab', 'systemLogLines', 'counts'));
    }

    public function clear(): RedirectResponse
    {
        ActivityLog::query()->delete();
        ActivityLog::record('system', 'Bersihkan Log', 'Seluruh log aktivitas sebelumnya telah dibersihkan.');

        return redirect()->route('admin.logs.index')
            ->with('success', 'Log aktivitas berhasil dibersihkan.');
    }
}
