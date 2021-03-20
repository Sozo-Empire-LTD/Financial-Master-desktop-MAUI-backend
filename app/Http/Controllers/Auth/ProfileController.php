<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
class ProfileController extends Controller{

    public function index(){
        $data['title'] = "My Account";
        $data['user'] = \Auth::user();
        return view('profile.index')->with($data);
    }

    public function update(Request $request){
        $this->validate($request, [
            'first_name' => 'required',
            'last_name' => 'required',
            'phone' => 'required',
            'address' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,jpg|max:1024',
        ]);

        $user = \Auth::user();
        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->phone = $request->phone;
        $user->address = $request->address;
        if($request->hasFile('image')){
            $image = explode('/', $request->image->store('files'))[1];
            $user->photo = $image;
        }

        $user->save();

        $request->session()->flash('success', 'Profile updated successfully');
        return redirect(route('profile'));
    }


}
