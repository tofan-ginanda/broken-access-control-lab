<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Request;

trait RespondsWithAuthorization
{
    protected function deny(Request $request): mixed
    {
        if ($request->is('api/*') || $request->expectsJson()) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        abort(403);
    }
}
