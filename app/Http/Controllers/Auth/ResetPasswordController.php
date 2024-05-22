<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ResetPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset requests
    | and uses a simple trait to include this behavior. You're free to
    | explore this trait and override any methods you wish to tweak.
    |
    */

    /**
     * Where to redirect users after resetting their password.
     *
     * @var string
     */
    protected $redirectTo = '/user/dashboard';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    public function reset(Request $request)
    {
        $this->validate($request, [
            'email' => 'required|email',
            'token' => 'required',
            'password' => 'required|confirmed',
        ]);

        $password = $request->password; // Validate the token
        $tokenData = \DB::table('password_resets')
            ->where('token', $request->token)->where('email', $request->email)->first(); // Redirect the user back to the password reset request form if the token is invalid
        if (!$tokenData) {
            $request->session()->flash('error', 'Invalid Reset Link');

            return redirect(route('login'));
        }
        $user = \App\User::where('email', $tokenData->email)->first();
        if (!$user) {
            return redirect()->back()->withErrors(['email' => 'Email Not found']); //Hash and update the new password
        }
        $user->password = \Hash::make($password);
        $user->save();
        \Auth::login($user);

        \DB::table('password_resets')->where('email', $user->email)->delete();

        return redirect()->to(route('user.dashboard'));
    }

    public function showResetForm($token)
    {
        $data['token'] = $token;

        return view('auth.reset')->with($data);
    }
}
