<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $module = $request->query('module');
        $search = trim((string) $request->query('search'));

        $logs = ActivityLog::query()
            ->with('user')
            ->when(filled($module), fn ($q) => $q->where('module', $module))
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub->where('user_name', 'like', "%{$search}%")->orWhere('action', 'like', "%{$search}%")->orWhere('subject_label', 'like', "%{$search}%")))
            ->latest('performed_at')
            ->paginate(30)
            ->withQueryString();

        $modules = ActivityLog::query()->distinct()->pluck('module')->sort()->values();

        return view('admin.activity-logs.index', compact('logs', 'modules', 'module', 'search'));
    }
}
