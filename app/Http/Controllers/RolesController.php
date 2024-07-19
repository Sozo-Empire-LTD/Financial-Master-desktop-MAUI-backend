<?php

namespace App\Http\Controllers;

use App\Business;
use App\BusinessAllow;
use App\BusinessRate;
use App\Permission;
use App\RolePermission;
use App\Roles;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RolesController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!auth()->user() || !auth()->user()->hasRole(get_b(), 'admin')) {
                $this->middleware('permission:create_roles', ['only' => ['create', 'save']]);
                $this->middleware('permission:see_roles', ['only' => ['roles']]);
                $this->middleware('permission:update_roles', ['only' => ['update', 'edit']]);
                $this->middleware('permission:delete_roles', ['only' => ['delete']]);
            }

            return $next($request);
        });
    }

    public function permissions(Request $request, $slug = null)
    {
        try {
            $data['title'] = 'Permissions';

            // Fetch the role based on the provided slug, or use null if not provided
            $role = $slug ? Business::find(get_b())->roles()->whereSlug($slug)->first() : null;

            // Retrieve all permissions for the specific role, or all permissions
            $data['permissions'] = $role ? $role->permissions(get_b())->get() : Permission::orderBy('name')->get();

            return view('permissions.index')->with($data);
        } catch (\Exception $e) {
            return $e->getMessage(); // For debugging purposes, replace this with appropriate error handling
        }
    }

    public function ratesUpdate(Request $request)
    {
        $business = Business::find(get_b());
        $businessAllow = BusinessAllow::where('business_id', get_b())->first();

        // Check if rate_change is set to 'YES'
        if ($businessAllow && $businessAllow->rate_change === 'YES') {
            // Your logic here
            $data['title'] = 'Edit Role';
            $businessId = get_b();
            $data['business'] = $business;
            $existingRates = BusinessRate::where('business_id', $businessId)
                ->whereIn('currency_id', [1, 2, 3, 4])
                ->first();

            // Check if a record is found
            if ($existingRates) {
                // Access the rates for a specific currency_id
                $xafRate = $existingRates->where('currency_id', 1)->first()->rate;
                $ngnRate = $existingRates->where('currency_id', 2)->first()->rate;
                $usdRate = $existingRates->where('currency_id', 3)->first()->rate;
                $eurRate = $existingRates->where('currency_id', 4)->first()->rate;
            } else {
                // No record found
                $xafRate = $ngnRate = $usdRate = $eurRate = null;
            }

            $data['existingRates'] = $existingRates;
            $data['xafRate'] = $xafRate;
            $data['ngnRate'] = $ngnRate;
            $data['usdRate'] = $usdRate;
            $data['eurRate'] = $eurRate;

            return view('permissions.rates')->with($data);
        } else {
            // If rate_change is not set to 'YES', handle accordingly
            // For example, redirect to another page or show an error message
            return redirect()->route('some.other.route')->with('error', 'Rate change not allowed');
        }
    }

    public function updateRates(Request $request)
    {
        // Validate the request data as needed
        $validatedData = $request->validate([
            'xaf' => 'required|numeric',
            'ngn' => 'required|numeric',
            'usd' => 'required|numeric',
            'eur' => 'required|numeric',
        ]);

        // Get the currently logged-in business
        $businessId = get_b();

        // Check if records exist for the business in the business_rate table
        $existingRates = BusinessRate::where('business_id', $businessId)->whereIn('currency_id', [1, 2, 3, 4])->get();

        if ($existingRates->isEmpty()) {
            // Create new records if none exist
            $newRates = [
                ['business_id' => $businessId, 'currency_id' => 1, 'rate' => $validatedData['xaf']],
                ['business_id' => $businessId, 'currency_id' => 2, 'rate' => $validatedData['ngn']],
                ['business_id' => $businessId, 'currency_id' => 3, 'rate' => $validatedData['usd']],
                ['business_id' => $businessId, 'currency_id' => 4, 'rate' => $validatedData['eur']],
            ];

            BusinessRate::insert($newRates);
        } else {
            // Update existing records
            $existingRates->each(function ($rate) use ($validatedData) {
                switch ($rate->currency_id) {
                    case 1:
                        $rate->update(['rate' => $validatedData['xaf']]);
                        break;
                    case 2:
                        $rate->update(['rate' => $validatedData['ngn']]);
                        break;
                    case 3:
                        $rate->update(['rate' => $validatedData['usd']]);
                        break;
                    case 4:
                        $rate->update(['rate' => $validatedData['eur']]);
                        break;
                }
            });
        }

        // Redirect back or to a success page
        return redirect()->back()->with('success', 'Rates updated successfully');
    }

    public function roles()
    {
        $data['title'] = 'Roles';
        $data['roles'] = Business::find(get_b())->roles()->paginate(10);

        return view('roles.index')->with($data);
    }

    public function edit(Request $request, $slug)
    {
        $role = Business::find(get_b())->roles()->whereSlug($slug)->first();
        $data['title'] = 'Edit Role';
        $data['permissions'] = $role->permissions(get_b())->get();
        $data['role'] = $role;

        return view('roles.edit')->with($data);
    }

    public function create()
    {
        $data['title'] = 'New Role';

        return view('roles.create')->with($data);
    }

    public function save(Request $request)
    {
        if (Auth::user()->hasRole(get_b(), 'admin')) {
            $this->validate($request, [
                'name' => 'required',
                'content' => 'required',
                'permissions' => 'required',
            ]);
            DB::beginTransaction();
            try {
                $role = new Roles();
                $role->name = $request->name;
                $role->description = $request->content;
                $role->logged_by = Auth::user()->id;
                $role->business_id = get_b();
                $role->slug = str_replace(' ', '_', strtolower($request->name));
                $role->save();
                foreach ($request->permissions as $perm) {
                    DB::table('role_permission')->insert([
                        'role_id' => $role->id,
                        'permission_id' => $perm,
                        'business_id' => get_b(),
                    ]);
                }
                DB::commit();
                $request->session()->flash('success', $request->role . ' saved successfully');

                return redirect(route('user.roles.index'));
            } catch (\Exception $e) {
                DB::rollback();
                echo $e;
            }
        } else {
            $request->session()->flash('error', 'Not Permitted to perform this action');

            return redirect(route('user.roles'));
        }
    }

    public function update(Request $request, $slug)
    {
        if (Auth::user()->hasRole(get_b(), 'admin')) {
            //           if($slug== 'admin'){
            //               $request->session()->flash('error', "Cannot alter this role");
            //               return redirect()->back();
            //           }else{
            //               $this->validate($request, [
            //                   'name' => 'required',
            //                   'description' => 'nullable',
            //                   'permissions' => 'required',
            //               ]);
            //
            //               \DB::beginTransaction();
            //               try{
            //                   $role = Business::find(get_b())->roles()->whereSlug($slug)->first();
            //                   $role->name = $request->name;
            //                   $role->description = $request->description;
            //                   $role->logged_by = \Auth::user()->id;
            //                   $role->save();
            //
            //                   foreach($role->permissionsR(get_b())->get() as $perm){
            //                       $perm->delete();
            //                   }
            //
            //                   foreach($request->permissions as $perm){
            //                       RolePermission::create([
            //                           'role_id' => $role->id,
            //                           'permission_id'=>$perm,
            //                           'business_id'=>get_b()
            //                       ]);
            //                   }
            //
            //                   \DB::commit();
            //                   $request->session()->flash('success', $role->name.' saved successfully');
            //                   return redirect(route('user.roles'));
            //               }catch(\Exception $e){
            //                   \DB::rollback();
            //                   echo ($e);
            //               }
            //           }
            $this->validate($request, [
                'name' => 'required',
                'description' => 'nullable',
                'permissions' => 'required',
            ]);

            DB::beginTransaction();
            try {
                $role = Business::find(get_b())->roles()->whereSlug($slug)->first();
                $role->name = $request->name;
                $role->description = $request->description;
                $role->logged_by = \Auth::user()->id;
                $role->save();

                foreach ($role->permissionsR(get_b())->get() as $perm) {
                    $perm->delete();
                }

                foreach ($request->permissions as $perm) {
                    RolePermission::create([
                        'role_id' => $role->id,
                        'permission_id' => $perm,
                        'business_id' => get_b(),
                    ]);
                }

                DB::commit();
                $request->session()->flash('success', $role->name . ' saved successfully');

                return redirect(route('user.roles.index'));
            } catch (\Exception $e) {
                DB::rollback();
                echo $e;
            }
        } else {
            $request->session()->flash('error', 'Not Permitted to perform this action');

            return redirect(route('user.roles.index'));
        }
    }

    public function splitSales(Request $request)
    {
        if (Auth::user()->hasPermissionTo(get_b(), 'create_roles')) {
            $rolesToCheck = ['cashier', 'attendant'];

            DB::beginTransaction();
            try {
                foreach ($rolesToCheck as $roleName) {
                    $existingRole = Roles::where('business_id', get_b())
                        ->where('slug', $roleName)
                        ->first();

                    if (!$existingRole) {
                        // The role doesn't exist, create it
                        $data = [
                            'name' => $roleName,
                            'content' => "This is $roleName Role",
                            'permissions' => $roleName === 'Cashier' ? [73, 74, 75, 76] : [77, 78, 79, 80],
                        ];

                        $role = new Roles();
                        $role->name = $data['name'];
                        $role->description = $data['content'];
                        $role->logged_by = Auth::user()->id;
                        $role->business_id = get_b();
                        $role->slug = str_replace(' ', '_', strtolower($data['name']));
                        $role->save();

                        foreach ($data['permissions'] as $perm) {
                            DB::table('role_permission')->insert([
                                'role_id' => $role->id,
                                'permission_id' => $perm,
                                'business_id' => get_b(),
                            ]);
                        }
                    }
                }

                // Get the admin role in the business
                $adminRole = Roles::where('business_id', get_b())
                    ->where('name', 'admin')
                    ->first();

                if ($adminRole) {
                    // Add permissions [73, 77] to the admin role
                    $permissionsToAdd = [73, 77];
                    foreach ($permissionsToAdd as $permId) {
                        DB::table('role_permission')->updateOrInsert([
                            'role_id' => $adminRole->id,
                            'permission_id' => $permId,
                            'business_id' => get_b(),
                        ]);
                    }

                    // Remove permission [25] from the admin role
                    DB::table('role_permission')->where([
                        ['role_id', '=', $adminRole->id],
                        ['permission_id', '=', 25],
                        ['business_id', '=', get_b()],
                    ])->delete();
                }

                DB::commit();
                $request->session()->flash('success', 'Roles and permissions updated successfully');
            } catch (\Exception $e) {
                DB::rollback();
                $request->session()->flash('error', 'An error occurred: ' . $e->getMessage());
            }

            return redirect(route('user.roles.index'));
        } else {
            $request->session()->flash('error', 'Not Permitted to perform this action');

            return redirect(route('user.roles.index'));
        }
    }

    public function mergeSales(Request $request)
    {
        if (Auth::user()->hasPermissionTo(get_b(), 'update_roles')) {
            DB::beginTransaction();
            try {
                $adminRole = Roles::where('business_id', get_b())
                    ->where('name', 'admin')
                    ->first();

                if ($adminRole) {
                    // Add permissions [73, 77] to the admin role
                    $permissionsToAdd = [73, 77];
                    foreach ($permissionsToAdd as $permId) {
                        DB::table('role_permission')->where([
                        ['role_id', '=', $adminRole->id],
                        ['permission_id', '=', $permId],
                        ['business_id', '=', get_b()],
                        ])->delete();
                    }

                    // Remove permission [25] from the admin role
                    DB::table('role_permission')->updateOrInsert([
                        'role_id' => $adminRole->id,
                        'permission_id' => 25,
                        'business_id' => get_b(),
                    ]);

                }

                DB::commit();
                $request->session()->flash('success', 'Permissions updated successfully');
            } catch (\Exception $e) {
                DB::rollback();
                $request->session()->flash('error', 'An error occurred: ' . $e->getMessage());
            }

            return redirect(route('user.roles.index'));
        } else {
            $request->session()->flash('error', 'Not Permitted to perform this action');

            return redirect(route('user.roles.index'));
        }
    }
}
