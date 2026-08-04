<?php

namespace App\Http\Middleware;

use App\Contracts\Authorization\AdminAuthorizationStrategy;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function __construct(private readonly AdminAuthorizationStrategy $admin) {}

    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! $this->admin->allowsRole($request->user(), $roles)) {
            abort(403);
        }

        return $next($request);
    }
}
