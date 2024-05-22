<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param Closure $next
     * @param string|null $guard
     * @return mixed
     */
    public function handle($request, Closure $next, $guard = null)
    {
        if (Auth::guard($guard)->check()) {
            if (\Auth::guard($guard)->user()->business()->count() > 1) {
                return redirect()->to(route('user.select'));
            } elseif (\Auth::guard($guard)->user()->business()->count() == 1) {
                return redirect()->to(route('set_current', \Auth::user()->business()->first()->slug));
            } else {
                \Session::put('current_business', null);

                return redirect(route('user.dashboard'));
            }
        }

        return $next($request);
    }
}
