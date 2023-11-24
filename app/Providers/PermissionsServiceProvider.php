<?php

namespace App\Providers;

use App\Permission;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class PermissionsServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        try {
            Permission::get()->map(function ($permission) {
                  Gate::define($permission->slug, function ($user, $business) use ($permission) {
                      return $user->hasPermissionTo($business, $permission->slug);
                  });
            });
        } catch (\Exception $e) {
            report($e);
           // return false;
        }

            //Blade directives
            Blade::directive('role', function ($role, $buisness) {
                 return "if(auth()->check() && auth()->user()->hasRole({$buisness},{$role})) :"; //return this if statement inside php tag
            });

            Blade::directive('endrole', function ($buisness, $role) {
                 return "endif;"; //return this endif statement inside php tag
            });
    }
}
