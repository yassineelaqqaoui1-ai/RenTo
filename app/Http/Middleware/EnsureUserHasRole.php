<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! in_array($role, ['admin', 'client'], true)
            || $request->user()?->getAttribute('role') !== $role) {
            abort(403);
        }

        return $next($request);
    }
}
