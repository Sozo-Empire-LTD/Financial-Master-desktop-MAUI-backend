<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Auth;
use Illuminate\Http\Request;
use App\User;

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


       if($request->wantsJson())
       {
             $businesses = null;

            if (Auth::guard('user')->attempt(['email' => $request->email, 'password' => $request->password], $request->remember)) {

                    // Check if the logged-in user is suspended
                if (Auth::user()->isSuspended()) {
                    Auth::logout(); // Log out the user
                    // $request->session()->flash('error', 'Your account is suspended. Please contact support.');
                    // return redirect()->back()->withInput($request->only('email', 'remember'));

                    return response()->json([
                        'message' => 'Your account is suspended. Please contact support.',
                        'status' => 'error'
                    ], 401);
                }


                // Proceed with the rest of the login logic
                if (Auth::user()->business()->count() > 1) {

                    $businesses = \Auth::user()->business()->get();

                }
                if (Auth::user()->business()->count() == 1) {

                    $businesses = Auth::user()->business()->first()->slug;

                }

                    // Proceed with the rest of the login logic
                    $user = Auth::user();
                    $token = $user->createToken('auth_token')->plainTextToken;


                    $data =[
                        'user' => $user,
                        'token' => $token,
                        'businesses' => $businesses
                    ];

                    return response()->json([
                        'message' => 'Login was successful',
                        'status' => 'success',
                        'data'=> $data,
                    ], 200);
            } else {
                // $request->session()->flash('error', 'Invalid Email or Password');

                // return redirect()->back()->withInput($request->only('email', 'remember'));

                return response()->json([
                    'message' => 'Invalid Email or Password',
                    'status' => 'error'
                ], 401);
            }
       }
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

        if($request->wantsJson())
        {
            $request->user()->currentAccessToken()->delete();
            return response()->json([
                'message' => 'Logged out successfully',
                'status' => 'success'
            ], 200);
        }

        Auth::guard('user')->logout();
        \Session::put('current_business', null);


        return redirect(route('home'));
    }

    public function select(Request $request)
    {
        return view('auth.selectshop');
    }
}
