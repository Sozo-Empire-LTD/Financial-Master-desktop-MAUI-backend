<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Mail\ResetEmail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;

class ForgotPasswordController  extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    private function sendResetEmail($email, $token)
    {
        $link = route('user.password.reset',[$token, urlencode($email)]);
        try {
            $data['email'] = $email;
            $data['link'] = $link;
            Mail::to($email)->send(new ResetEmail($data));
        } catch (\Exception $e) {
            echo  ($e);
        }
        return true;
    }

    public function sendResetLinkEmail(Request $request)
    {
        $data = [];
        $email = $request->email;
        $user = \App\User::where('email',  $email)->get();
        if ($user->count() == 0) {
            return redirect()->back()->with('error','User does not exist with '.$request->email);
        }

        \DB::table('password_resets')->insert([
            'email' =>  $email,
            'token' => Str::random(64),
            'created_at' => Carbon::now()
        ]);
        $tokenData = \DB::table('password_resets')
            ->where('email',  $email)->first();

        if ($this->sendResetEmail( $email, $tokenData->token)) {
           return redirect()->back()->with('success', 'A password reset link has being sent to your email');
        } else {
            return redirect()->back()->with('error','Network error, Contact System administrator');
        }
    }



    public function showLinkRequestForm(){
        return view('auth.password');
    }
}
