<?php

namespace App\Http\Middleware;

use Closure;
use Spatie\Permission\Middleware\RoleMiddleware;

class RoleOrAdminMiddleware extends RoleMiddleware
{
    public function handle($request, Closure $next, $role, $guard = null)
    {
        if ($request->user($guard)?->hasRole('admin')) {
            return $next($request);
        }

        return parent::handle($request, $next, $role, $guard);
    }
}
