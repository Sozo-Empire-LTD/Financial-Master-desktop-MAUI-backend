<?php

namespace App\Http\Controllers;

use App\Roles;
use App\Permission;
use App\Business;
use App\User;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class RolesController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:create_roles', ['only' => ['create', 'save']]);
        $this->middleware('permission:see_roles', ['only' => ['roles']]);
        $this->middleware('permission:update_roles', ['only' => ['update', 'edit']]);
        $this->middleware('permission:delete_roles', ['only' => ['delete']]);
    }
    public function permissions()
    {
        $data['title'] = "Permissions";
        if (\request('role')) {
            $role = \App\Roles::whereSlug(\request('role'))->first();
            $data['permissions'] = $role->permissions(get_b())->paginate(10);
        } else {
            $data['permissions'] = \App\Permission::orderBy('name')->paginate(10);
        }
        return view('permissions.index')->with($data);
    }

    public function roles()
    {
        $data['title'] = "Roles";
        $data['roles'] = \App\Business::find(get_b())->roles()->paginate(10);
        return view('roles.index')->with($data);
    }

    public function edit(Request $request, $slug)
    {
        $role = \App\Business::find(get_b())->roles()->whereSlug($slug)->first();
        $data['title'] = "Edit Role";
        $data['permissions'] = $role->permissions(get_b())->get();
        $data['role'] = $role;
        return view('roles.edit')->with($data);
    }

    public function create()
    {
        $data['title'] = "New Role";
        return view('roles.create')->with($data);
    }

    public function save(Request $request)
    {
        if (\Auth::user()->hasPermissionTo(get_b(), 'create_roles')) {
            $this->validate($request, [
                'name' => 'required',
                'content' => 'required',
                'permissions' => 'required',
            ]);
            \DB::beginTransaction();
            try {
                $role = new \App\Roles();
                $role->name = $request->name;
                $role->description = $request->content;
                $role->logged_by = \Auth::user()->id;
                $role->business_id = get_b();
                $role->slug = str_replace(" ", "_", strtolower($request->name));
                $role->save();
                foreach ($request->permissions as $perm) {
                    \DB::table('role_permission')->insert([
                        'role_id' => $role->id,
                        'permission_id' => $perm,
                        'business_id' => get_b()
                    ]);
                }
                \DB::commit();
                $request->session()->flash('success', $request->role . ' saved successfully');
                return redirect(route('user.roles'));
            } catch (\Exception $e) {
                \DB::rollback();
                echo ($e);
            }
        } else {
            $request->session()->flash('error', "Not Permitted to perform this action");
            return redirect(route('user.roles'));
        }

    }

    public function update(Request $request, $slug)
    {
        if (\Auth::user()->hasPermissionTo(get_b(), 'update_roles')) {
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
//                   $role = \App\Business::find(get_b())->roles()->whereSlug($slug)->first();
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
//                       \App\RolePermission::create([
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

            \DB::beginTransaction();
            try {
                $role = \App\Business::find(get_b())->roles()->whereSlug($slug)->first();
                $role->name = $request->name;
                $role->description = $request->description;
                $role->logged_by = \Auth::user()->id;
                $role->save();

                foreach ($role->permissionsR(get_b())->get() as $perm) {
                    $perm->delete();
                }

                foreach ($request->permissions as $perm) {
                    \App\RolePermission::create([
                        'role_id' => $role->id,
                        'permission_id' => $perm,
                        'business_id' => get_b()
                    ]);
                }

                \DB::commit();
                $request->session()->flash('success', $role->name . ' saved successfully');
                return redirect(route('user.roles'));
            } catch (\Exception $e) {
                \DB::rollback();
                echo ($e);
            }
        } else {
            $request->session()->flash('error', "Not Permitted to perform this action");
            return redirect(route('user.roles'));
        }

    }


    public function splitSales(Request $request)
    {
        $this->validate($request, [
            'cashierEmail' => 'required|email',
            'attendantEmail' => 'required|email',
        ]);

        if (\Auth::user()->hasPermissionTo(get_b(), 'create_roles')) {
            $cashierData = [
                'name' => 'Cashier',
                'content' => 'This is Cashier Role',
                'permissions' => [1, 2, 3],
                'email' => $request->input('cashierEmail'),
                // Get the cashier's email from the request
            ];

            $attendantData = [
                'name' => 'Attendant',
                'content' => 'This is Attendant Role',
                'permissions' => [1, 2, 3],
                'email' => $request->input('attendantEmail'),
                // Get the attendant's email from the request
            ];

            foreach ([$cashierData, $attendantData] as $data) {
                \DB::beginTransaction();
                try {
                    $role = new Roles();
                    $role->name = $data['name'];
                    $role->description = $data['content'];
                    $role->logged_by = \Auth::user()->id;
                    $role->business_id = get_b();
                    $role->slug = str_replace(" ", "_", strtolower($data['name']));
                    $role->save();
                    foreach ($data['permissions'] as $perm) {
                        \DB::table('role_permission')->insert([
                            'role_id' => $role->id,
                            'permission_id' => $perm,
                            'business_id' => get_b(),
                        ]);
                    }
                    \DB::commit();
                } catch (\Exception $e) {
                    \DB::rollback();
                    return response()->json(['error' => 'Role creation failed']);
                }
            }

            $request->session()->flash('success', 'Roles saved successfully');
            return redirect(route('user.roles'));
        } else {
            $request->session()->flash('error', "Not Permitted to perform this action");
            return redirect(route('user.roles'));
        }
    }




}
