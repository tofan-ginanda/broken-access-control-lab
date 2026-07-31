<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class LabAuthenticate
{
    public function handle(Request $request, Closure $next, string $guard = 'web'): Response
    {
        $routeName = (string) optional($request->route())->getName();
        $guestAllowed = [
            'tickets.show',
            'attachments.download',
            'api.tickets.show',
            'api.attachments.download',
        ];

        if (config('lab.mode') === 'vulnerable' && in_array($routeName, $guestAllowed, true)) {
            return $next($request);
        }

        $isApi = str_starts_with($request->path(), 'api/');
        $checkGuard = $isApi ? 'sanctum' : $guard;

        if (! Auth::guard($checkGuard)->check()) {
            if ($isApi || $request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            return redirect()->guest(route('login'));
        }

        Auth::shouldUse($checkGuard);

        return $next($request);
    }
}
