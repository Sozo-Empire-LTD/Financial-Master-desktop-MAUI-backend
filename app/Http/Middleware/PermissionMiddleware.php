<?php

namespace App\Http\Middleware;

use Closure;

class PermissionMiddleware
{

    public function handle($request, Closure $next, $permission)
    {

        if(!$request->user()->can($permission,get_b())) {
             abort(403);
        }

        if($permission !== null && !$request->user()->can($permission,get_b())) {
           abort(403);
        }

        return $next($request);

    }
}
