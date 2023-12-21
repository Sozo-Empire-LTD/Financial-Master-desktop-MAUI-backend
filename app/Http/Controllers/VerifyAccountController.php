<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VerifyAccountController extends Controller
{
    public function verify($token){
        $tokenData = \DB::table('verify_user')
            ->where('token', $token)->first();
        if (!$tokenData) {
            session()->flash('error', 'Invalid Reset Link');
            return redirect(route('login'));
        }
        $user=\App\User::where('email',$tokenData->email)->first();
        $user->status="active";
        $user->save();
        \DB::table('verify_user')->where('token', $token)->delete();
        return redirect()->to(route('user.dashboard'))->with('success', 'Account verified successfully');
    }
}
