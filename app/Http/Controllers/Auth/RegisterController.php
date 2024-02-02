<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Auth;
use Illuminate\Http\Request;
use App\Mail\verificationEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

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

        return redirect()->to(route('user.dashboard'));

        // // welcome email
        // $data['email'] = $request->email;
        // $email = $request->email;
        // $data['user'] = Auth::user();
        // // Mail::to($data['email'])->send(new Welcome($data));

        // $uniqueToken = $this->uniqueToken();
        // \DB::table('verify_user')->insert([
        //     'email' => $email,
        //     'token' => $uniqueToken
        // ]);
        // $tokenData = \DB::table('verify_user')
        //     ->where('email', $email)->first();
        // // send confirmation url
        // if ($this->sendVerificationEmail($email, $tokenData->token)) {
        //     return redirect()->to(route('user.dashboard'))->with('success', 'Account verification sent ');
        // } else {
        //     return redirect()->to(route('user.dashboard'))->with('error', 'Network error, Contact System administrator');
        // }
    }

    private function uniqueToken()
    {
        $randomString = Str::random(64);
        $tokenData = \DB::table('verify_user')
            ->where('token', $randomString)->first();
        if (!$tokenData) {
            return $randomString;
        } else {
            return $this->uniqueToken();
        }
    }

    private function sendVerificationEmail($email, $token)
    {
        $link = route('user.verify.account', [$token,urlencode($email)]);
        try {
            $data['email'] = $email;
            $data['link'] = $link;
            Mail::to($email)->send(new verificationEmail($data));
        } catch (\Exception $e) {
            echo ($e);
        }
        return true;
    }
}
