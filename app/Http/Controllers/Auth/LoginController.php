<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Auth;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest:user', ['except' => ['logout', 'select']]);
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        //validate the form data
        $this->validate($request, [
            'email' => 'required|email',
            'password' => 'required|min:8',
        ]);

        

        //Attempt to log the user in

        if (Auth::guard('user')->attempt(['email' => $request->email, 'password' => $request->password], $request->remember)) {

             // Check if the logged-in user is suspended
            if (Auth::user()->isSuspended()) {
                Auth::logout(); // Log out the user
                $request->session()->flash('error', 'Your account is suspended. Please contact support.');
                return redirect()->back()->withInput($request->only('email', 'remember'));
            }

             // Proceed with the rest of the login logic
            if (Auth::user()->business()->count() > 1) {
                return redirect()->to(route('user.select'));
            } elseif (Auth::user()->business()->count() == 1) {
                return redirect()->to(route('set_current', Auth::user()->business()->first()->slug));
            } else {
                \Session::put('current_business', null);
                if (Auth::user()->isAdmin()) {
                    return redirect(route('admin.dashboard'));
                } else {
                    return redirect(route('user.dashboard'));
                }
            }
        } else {
            $request->session()->flash('error', 'Invalid Email or Password');

            return redirect()->back()->withInput($request->only('email', 'remember'));
        }
    }

    public function logout(Request $request)
    {
        Auth::guard('user')->logout();
        \Session::put('current_business', null);

        return redirect(route('home'));
    }

    public function select(Request $request)
    {
        return view('auth.selectshop');
    }
}
