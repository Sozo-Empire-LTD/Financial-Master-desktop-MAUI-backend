<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Route;

class ActiveShop
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        // Get the current route name
        $currentRouteName = Route::currentRouteName();

        // Bypass the middleware for the 'user.inv.show' route
        if ($currentRouteName == 'user.inv.show') {
            return $next($request);
        }

        if ($currentRouteName == 'user.invitation.confirm') {
            return $next($request);
        }
        

        $business = \App\Business::find(get_b());

        if ($business && $business->status == 'active' && $business->activeUser()->find(\Auth::user()->id)) {
            return $next($request);
        }

        return redirect(route('user.business.activate'));
    }
}
