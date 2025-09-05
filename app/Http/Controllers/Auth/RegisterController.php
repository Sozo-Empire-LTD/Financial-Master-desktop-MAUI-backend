<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\verificationEmail;
use App\Mail\Welcome;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Laravolt\Avatar\Avatar;

class RegisterController extends Controller
{
    public function registerForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // Validate the form data
        $this->validate($request, [
            'first_name' => 'required',
            'last_name'  => 'required',
            'phone'      => 'required',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|confirmed|min:8',
        ]);

        $date = new \DateTime();
        $user = new \App\User();

        // --- Avatar generation & safe file save (Windows-friendly) ---
        // Build a safe filename and path under storage/app/files
        $slugFirst = Str::slug($request->first_name ?: 'user');
        $filename  = 'avatar_' . $slugFirst . '_' . Str::random(8) . '.png';
        $relative  = 'files' . DIRECTORY_SEPARATOR . $filename; // storage/app/files/<filename>
        $fullPath  = storage_path('app' . DIRECTORY_SEPARATOR . $relative);

        // Ensure the directory exists (no mixed slashes)
        File::ensureDirectoryExists(dirname($fullPath), 0755, true);

        // Create avatar and save using Intervention (used by Laravolt)
        $avatar = new Avatar();
        $image  = $avatar->create($request->first_name)->getImageObject(); // Intervention\Image\Image
        $image->encode('png', 90)->save($fullPath);

        // --- Create the user record ---
        $user->first_name = $request->first_name;
        $user->last_name  = $request->last_name;
        $user->phone      = $request->phone;
        $user->email      = $request->email;
        $user->photo      = $filename; // store only filename; path is storage/app/files
        $user->root       = $request->input('root', '');
        $user->slug       = str_replace('/', '', Hash::make(($request->name ?? $request->first_name) . $date->format('Y-m-d H:i:s')));
        $user->password   = Hash::make($request->password);
        $user->save();

        // --- Create verification token & send email BEFORE redirect ---
        $email       = $request->email;
        $uniqueToken = $this->uniqueToken();

        DB::table('verify_user')->insert([
            'email' => $email,
            'token' => $uniqueToken,
        ]);

        $tokenData = DB::table('verify_user')->where('email', $email)->first();
        $this->sendVerificationEmail($email, $tokenData->token);

        // --- JSON response path (API clients) ---
        if ($request->wantsJson()) {
            $token = $user->createToken('auth_token')->plainTextToken;

            $data = [
                'user'  => $user,
                'token' => $token,
            ];

            return response()->json([
                'message' => 'User created successfully',
                'status'  => 'success',
                'data'    => $data,
            ], 201);
        }

        // --- Web login + redirect path ---
        Auth::guard('user')->attempt(
            ['email' => $request->email, 'password' => $request->password],
            $request->remember
        );

        $request->session()->flash(
            'success',
            'Welcome ' . Auth::user()->first_name . '. Activate your account from the activation link sent to you'
        );

        return redirect()->to(route('user.dashboard'));
    }

    // welcome email
    public function sendWelcomeMail($email, $data)
    {
        try {
            $data['email'] = $email;
            Mail::to($email)->send(new Welcome($data));
            return back()->with('success', 'Welcome email sent successfully!');
        } catch (\Exception $e) {
            // Log the error for debugging
            \Log::error('Welcome email sending failed: ' . $e->getMessage());
            return back()->with('error', 'Welcome email not sent. Check Internet connection.');
        }

        return true;
    }

    private function uniqueToken()
    {
        $randomString = Str::random(64);
        $tokenData = DB::table('verify_user')
            ->where('token', $randomString)->first();
        if (!$tokenData) {
            return $randomString;
        } else {
            return $this->uniqueToken();
        }
    }

    private function sendVerificationEmail($email, $token)
    {
        $link = route('user.verify.account', [$token, urlencode($email)]);
        try {
            $data['email'] = $email;
            $data['link']  = $link;
            Mail::to($email)->send(new verificationEmail($data));
            return back()->with('success', 'Verification email sent successfully!');
        } catch (\Exception $e) {
            // Log the error for debugging
            \Log::error('Verification email sending failed: ' . $e->getMessage());
            return back()->with('error', 'Verification email not sent. Check Internet connection.');
        }

        return true;
    }
}
