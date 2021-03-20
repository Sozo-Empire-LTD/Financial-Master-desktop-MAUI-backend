<?php

namespace App\Http\Controllers\Admin;

use App\Business;
use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Stores;
class AdminController extends Controller{
    protected $search = [
        'q' => null,
        'limit' => 20
    ];

     public function index(Request $request){
         $search = $this->search;
         $users = new User();

         if ($request->get('q')) {
             $search['q'] = $request->get('q');
             $users = $users->where('firstname', 'like', '%' . $search['q'] . '%')
                 ->where('lastname', 'like', '%' . $search['q'] . '%');
         }

         if ($request->get('limit')) {
             $search['limit'] = $request->get('limit');
         }
            $data['title'] = "Admin account";
            $data['users'] = $users->where('root','s_admin')->paginate($search['limit']);
            $data['search'] = $search;
            return view('admin.admins.index')->with($data);
        }

        public function show($slug){
                $user = \App\User::whereSlug($slug)->first();
                $data['title'] = "Users - ".$user->first_name;
                $data['user'] = $user;
                $data['businesses'] = $user->business()->paginate(10);
                return view('admin.admins.show')->with($data);
        }

        public function update(Request $request, $slug){
            $user = \App\User::whereSlug($slug)->first();
            if(!$user){
                abort(404);
            }
            if(\Auth::user()->id != $user->id && $user->id != 1){
                $user->root = $request->action;
                $user->save();
                if($request->action == 'user'){
                    $request->session()->flash('success', 'User has being removed admin privileges successfully');
                }else{
                    $request->session()->flash('success', 'User has being made system admin successfully');
                }
            }else{
                $request->session()->flash('error', 'Cant Perform this action to this user');
            }
            return redirect()->back();
        }

        public function store(Request $request){
            //validate the form data
            $this->validate($request, [
                'first_name' => 'required',
                'last_name' => 'required',
                'phone' => 'required',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:8|confirmed',
            ]);

            $date = new \DateTime();
            $user = new \App\User();
            $user->first_name = $request->first_name;
            $user->last_name = $request->last_name;
            $user->phone = $request->phone;
            $user->email = $request->email;
            $user->photo = "default.png";
            $user->root = request('root','s_admin');
            $user->logged_by = \Auth::user()->id;
            $user->slug =str_replace("/","", \Hash::make($request->name.$date->format('Y-m-d H:i:s')));
            $user->password = \Hash::make($request->password);
            $user->save();
            $request->session()->flash('success', 'Admin Created Successfully');
            return redirect()->route('admin.account.index');
        }

        public function create(Request $request){
            $data['title'] = "Create admin account";
            return view('admin.admins.create')->with($data);
        }
}
