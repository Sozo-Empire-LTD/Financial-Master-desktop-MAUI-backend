<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Auth;
use Illuminate\Http\Request;
use App\Mail\Welcome;
use Illuminate\Support\Facades\Mail;

class RegisterController extends Controller
{
    public function registerForm()
    {
        return view('auth.register');
    }


    public function register(Request $request)
    {
        //validate the form data
        $this->validate($request, [
            'first_name' => 'required',
            'last_name' => 'required',
            'phone' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:8',
        ]);

        $date = new \DateTime();
        $user = new \App\User();
        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->phone = $request->phone;
        $user->email = $request->email;
        $user->photo = "default.png";
        $user->root = request('root', '');
        $user->slug = str_replace("/", "", \Hash::make($request->name . $date->format('Y-m-d H:i:s')));
        $user->password = \Hash::make($request->password);
        $user->save();
        Auth::guard('user')->attempt(['email' => $request->email,'password' => $request->password], $request->remember);
        $request->session()->flash('success', 'Welcome ' . \Auth::user()->first_name . '. Activate Your account from the activation link sent to you');

        // welcome email
        $data['email'] = $request->email;
        $data['user'] = Auth::user();
        Mail::to($data['email'])->send(new Welcome($data));
        return redirect()->to(route('user.dashboard'));
    }
}
