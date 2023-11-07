<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;

class PermissionMiddleware
{
    public function handle($request, Closure $next, $permission)
    {
        if ($permission !== null && !$request->user()->can($permission, get_b())) {

            // Redirect to the custom 403 error page
            return new RedirectResponse(route('custom_403_error'));
        }

        if (!$request->user()->can($permission, get_b())) {
            // Redirect to the custom 403 error page
            return new RedirectResponse(route('custom_403_error'));
        }

        return $next($request);
    }
}
