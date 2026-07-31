<?php

namespace App\Http\Middleware;

use App\Contracts\Authorization\AccessStrategy;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function __construct(private readonly AccessStrategy $access)
    {
    }

    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! $this->access->allowsRole($request->user(), $roles)) {
            abort(403);
        }

        return $next($request);
    }
}
