<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $data['title'] = 'My Account';
        $data['user'] = \Auth::user();

        return view('profile.index')->with($data);
    }

    public function update(Request $request)
    {
        $this->validate($request, [
            'first_name' => 'required',
            'last_name' => 'required',
            'phone' => 'required',
            'email' => 'required',
            'address' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,jpg|max:1024',
        ]);

        $user = \Auth::user();
        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->phone = $request->phone;
        $user->email = $request->email;
        $user->address = $request->address;
        if ($request->hasFile('image')) {
            $image = explode('/', $request->image->store('files'))[1];
            $user->photo = $image;
        }

        $user->save();

        if($request->wantsJson()){

           if($user){
                return response()->json([
                    'message' => 'User profile updated successfully',
                    'status' => 'success',
                    'data' => $user
                ], 200);
           }else{
                return response()->json([
                    'message' => 'User profile update failed',
                    'status' => 'error',
                ], 400);

           }

        }

        $request->session()->flash('success', 'Profile updated successfully');

        return redirect(route('profile'));
    }

    public function updatever(Request $request)
    {
        $this->validate($request, [
            'id_front' => 'nullable|image|mimes:jpeg,png,jpg,gif,jpg|max:1024',
            'id_back' => 'nullable|image|mimes:jpeg,png,jpg,gif,jpg|max:1024',
            'verify_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,jpg|max:1024',
        ]);

        $user = \Auth::user();

        if ($request->hasFile('id_front')) {
            $image = explode('/', $request->id_front->store('files'))[1];
            $user->id_front = $image;
        }
        if ($request->hasFile('id_back')) {
            $image = explode('/', $request->id_back->store('files'))[1];
            $user->id_back = $image;
        }
        if ($request->hasFile('verify_photo')) {
            $image = explode('/', $request->verify_photo->store('files'))[1];
            $user->verify_photo = $image;
        }

        $user->save();

        $request->session()->flash('success', 'Verification Request sent successfully');

        return redirect(route('profile'));
    }

    public function resetPwd(Request $request)
    {

        $userPwd = auth()->user()->password;

        $this->validate($request, [
            'old_pwd' => 'required',
            'new_pwd' => 'required|confirmed|min:8',

        ]);

        if($request->wantsJson()){

            $passwordsMatch = Hash::check($request->old_pwd, $userPwd);
            if (!$passwordsMatch) {
                return response()->json([
                    'message' => 'Something went wrong, try again!',
                    'status' => 'error'
                ], 400);
            } else {
                auth()->user()->password = Hash::make($request->new_pwd);
                auth()->user()->save();

                return response()->json([
                    'message' => 'Password reset successful',
                    'status' => 'success'
                ], 200);
            }
        }

        $passwordsMatch = Hash::check($request->old_pwd, $userPwd);
        if (!$passwordsMatch) {
            return redirect()->back()->with('error', 'Something went wrong, try again!');
        } else {
            auth()->user()->password = Hash::make($request->new_pwd);
            auth()->user()->save();

            return redirect()->back()->with('success', 'Password reset successful');
        }
    }
}
