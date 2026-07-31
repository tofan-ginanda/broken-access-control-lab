<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class AuditLogService
{
    public function record(Request $request, Response $response): void
    {
        if ($request->is('up') || ! Schema::hasTable('audit_logs')) {
            return;
        }

        $route = $request->route();
        $params = $route?->parameters() ?? [];
        $target = collect($params)->first(fn ($value) => is_object($value) && method_exists($value, 'getKey'));

        AuditLog::create([
            'user_id' => optional($request->user())->id,
            'method' => $request->method(),
            'path' => '/'.ltrim($request->path(), '/'),
            'route_name' => $route?->getName(),
            'action' => $route?->getActionName(),
            'target_type' => $target ? class_basename($target) : null,
            'target_id' => $target ? $target->getKey() : null,
            'response_status' => $response->getStatusCode(),
            'lab_mode' => config('lab.mode', 'secure'),
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 1000),
        ]);
    }
}
