<?php

namespace QuickerFaster\UILibrary\Core\System\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RequireSuperAdmin
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless($request->user()?->hasRole('super_admin'), 403, 'Platform access requires super_admin role.');

        return $next($request);
    }
}