<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRolePermission
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        abort_unless($request->user()?->is_active && $request->user()?->hasPermission($permission), Response::HTTP_FORBIDDEN);

        return $next($request);
    }
}
