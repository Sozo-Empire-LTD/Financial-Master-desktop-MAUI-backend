<?php

namespace App\Http\Controllers\Vendor;

use App\Business;
use App\ScheduledReport;
use App\BusinessRole;
use App\BusinessUser;
use App\Http\Controllers\Controller;
use App\Mail\Organisation;
use App\Mail\POS;
use App\Permission;
use App\Roles;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class OrganisationController extends Controller
{
    public function index()
    {
        $data['title'] = 'org';
        $data['businesses'] = Business::get();

        return view('vendor.org.index')->with($data);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'business_type' => 'required',
            'name' => 'required',
            'business_currency' => 'required',
            'short_name' => 'nullable',
            'address' => 'required',
            'phone' => 'required',
            'phone2' => 'nullable',
            'website' => 'nullable',
            'email' => 'nullable|email',
            'tax_payers_no' => 'nullable',
            'registration_number' => 'nullable',
            'about' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,jpg|max:1024',
           
        ]);

        try {
            DB::beginTransaction();

            $image = '';
            if ($request->file('image') != null) {
                $image = explode('/', $request->image->store('files'))[1];
            }
            
            $image_logo = '';
            if ($request->file('image_logo') != null) {
                $image_logo = explode('/', $request->image_logo->store('files'))[1]; // Fixed the variable used here
            }
            
            $date = new \DateTime();
            $slug = Hash::make($request->name . $date->format('Y-m-d H:i:s'));
            
            $input = $request->all();
            $input['slug'] = str_replace('/', '', $slug);
            $input['logo'] = $image;
            $input['image_logo'] = $image_logo;
            $input['previous_currency'] = $request->business_currency;
            $input['email'] = $request->email ?? \Auth::user()->email; // Use null coalescing operator for clarity
            $input['logged_by'] = \Auth::user()->id;
            
            $business = Business::create($input);
            
            $role = Roles::create([
                'name' => 'Admin',
                'logged_by' => \Auth::user()->id,
                'slug' => 'admin',
                'business_id' => $business->id,
            ]);

            $b_user = BusinessUser::create([
                'user_id' => $business->logged_by,
                'business_id' => $business->id,
                'status' => 'active',
            ]);

            $b_role = BusinessRole::create([
                'user_id' => $business->logged_by,
                'business_id' => $business->id,
                'role_id' => $role->id,
            ]);

            foreach (Permission::all() as $permission) {
                DB::table('role_permission')->insert([
                    'role_id' => $role->id,
                    'permission_id' => $permission->id,
                    'business_id' => $business->id,
                ]);
            }

            DB::commit();
            Session::put('current_business', $business->slug);
            $data['business'] = $business;
            if ($request->business_type == 1) {
                // new organisation mail

                $data['email'] = $input['email'];
                try {
                    Mail::to($data['email'])->send(new Organisation($data));
                    return redirect()->to(route('user.org.index'))->with('success', 'Organisation Created Successfully');
                } catch (\Exception $e) {
                    // Log the error for debugging
                    \Log::error('Organisation email sending failed: ' . $e->getMessage());
                    return redirect()->to(route('user.org.index'))->with('error', 'Organisation created, but email not sent. Check Internet connection.');
                }
                
            } else {
                // new pos mail
                $data['email'] = $input['email'];
                try {
                    Mail::to($data['email'])->send(new POS($data));
                    return redirect()->to(route('user.org.index'))->with('success', 'POS Created Successfully');
                } catch (\Exception $e) {
                    // Log the error for debugging
                    \Log::error('POS email sending failed: ' . $e->getMessage());
                    return redirect()->to(route('user.org.index'))->with('error', 'POS created, but email not sent. Check Internet connection.');
                }
                
            }
        } catch (\Exception $e) {
            DB::rollback();
            echo $e;
        }
    }

    public function edit(Request $request, $slug)
    {
        $data['org'] = Business::whereSlug($slug)->first();
      
        $data['title'] = 'Edit ' . $data['org']->name;

        return view('vendor.org.edit')->with($data);
    }

    public function show(Request $request, $slug)
    {
        $data['org'] = Business::whereSlug($slug)->first();
        $data['title'] = $data['org']->name;
        if (\Auth::user()->isAdmin()) {
            return view('admin.business.show')->with($data);
        } else {
            return view('vendor.show')->with($data);
        }
    }

    public function create()
    {
        $data['title'] = 'Create new Organisation';

        return view('vendor.org.create')->with($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int $slug
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $slug)
    {

        $this->validate($request, [
            'name' => 'required',
            'short_name' => 'required',
            'address' => 'required',
            'phone' => 'required',
            'phone2' => 'nullable',
            'website' => 'nullable',
            'email' => 'required|email',
            'tax_payers_no' => 'required',
            'registration_number' => 'required',
            'about' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,jpg|max:1024',
            'image_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,jpg|max:1024',
        ]);

        $business = Business::whereSlug($slug)->first();
        if ($request->file('image') != null) {
            $image = explode('/', $request->image->store('files'))[1];
            $business->logo = $image;
        }
        if ($request->file('image_logo') != null) {
            $image_logo = explode('/', $request->image_logo->store('files'))[1];
            $business->image_logo = $image_logo;
        }

        $business->name = $request->name;
        $business->short_name = $request->short_name;
        $business->address = $request->address;
        $business->phone = $request->phone;
        $business->phone2 = $request->phone2;
        $business->website = $request->website;
        $business->email = $request->email;
        $business->tax_payers_no = $request->tax_payers_no;
        $business->registration_number = $request->registration_number;
        $business->about = $request->about;

        $business->save();
        Session::put('current_business', $business->slug);

        return redirect()->to(route('user.org.show', $slug))->with('success', 'Update was done successfully!');
    }

    /**
     * Delete the specified resource in storage.
     *
     * @param Request $request
     * @param int $slug
     * @return \Illuminate\Http\Response
     */
    public function destroy($slug)
    {
        $withdraw = \App\org::whereSlug($slug)->first();
        $withdraw->delete();
        //return redirect()->to(route('vendor.org.index'))->with('s', "withdraw deleted");
    }
}
