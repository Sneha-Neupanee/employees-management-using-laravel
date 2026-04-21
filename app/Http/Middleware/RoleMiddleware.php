<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * @param  array<int, string>  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(401);
        }

        $role = (string) ($user->role ?? '');

        if (! in_array($role, $roles, true)) {
            abort(403, 'You are not authorized to access this module.');
        }

        return $next($request);
    }
}

