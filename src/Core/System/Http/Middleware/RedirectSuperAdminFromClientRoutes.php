<?php

namespace QuickerFaster\UILibrary\Core\System\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Redirect super_admin users away from client-side routes.
 *
 * Platform employees operate above all client modules — they have
 * no business in /admin, /hr, or any non-/system routes.
 *
 * This is the inverse of RequireSuperAdmin (which gates /system/*).
 * Together they create a clean separation:
 *   /system/*   → super_admin only
 *   everything else → super_admin is redirected away
 */
class RedirectSuperAdminFromClientRoutes
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if ($user && $user->hasRole('super_admin')) {
            $path = $request->path();

            // Allow platform routes, login, logout, and static assets
            if (!str_starts_with($path, 'system/') &&
                $path !== 'login' &&
                $path !== 'logout' &&
                !str_starts_with($path, 'livewire/') &&
                !str_starts_with($path, 'vendor/')
            ) {
                return redirect('/system/dashboard');
            }
        }

        return $next($request);
    }
}