<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function __invoke(Request $request): View
    {
        $logs = AuditLog::query()
            ->with('user')
            ->when($request->method, fn ($q, $method) => $q->where('method', $method))
            ->when($request->response_status, fn ($q, $status) => $q->where('response_status', $status))
            ->when($request->user_id, fn ($q, $userId) => $q->where('user_id', $userId))
            ->when($request->route_name, fn ($q, $route) => $q->where('route_name', 'like', '%'.$route.'%'))
            ->when($request->lab_mode, fn ($q, $mode) => $q->where('lab_mode', $mode))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.audit-logs', ['logs' => $logs, 'users' => User::query()->orderBy('name')->get()]);
    }
}
