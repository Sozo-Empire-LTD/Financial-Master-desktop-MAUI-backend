<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use App\User;

class ActiveShop
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $business = \App\Business::find(get_b());
        if($business && $business->status == 'active' && $business->activeUser()->find(\Auth::user()->id)){
            return $next($request);
        }

        return redirect(route('user.business.activate'));
    }
}
