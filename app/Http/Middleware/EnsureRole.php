<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureRole
{
    public function handle(Request $request, Closure $next, $role)
    {
        $user = $request->user();
        $allowedRoles = array_map('trim', explode(',', $role));

        if (! $user || ! $user->role || ! in_array($user->role->slug, $allowedRoles, true)) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return $next($request);
    }
}
