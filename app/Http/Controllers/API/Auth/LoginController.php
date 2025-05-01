<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Helper\ResponseHelper;
use Hash;
use Auth;

class LoginController extends Controller
{

    public function __construct()
    {
        // Ensure the user is not authenticated before attempting to login
        //  $this->middleware('guest:user', ['except' => ['logout', 'select']]);
    }


    public function login(LoginRequest $request)
    {
        try {

            if (!Auth::attempt($request->only('email', 'password'))) {

                return ResponseHelper::error(message:'Invalid login details.', statusCode:400);

            }

            $user = Auth::user();
            $token = $user->createToken('auth_token')->plainTextToken;

            $data =[
                'user' => $user,
                'token' => $token
            ];

            return ResponseHelper::success(message:'User has been login successfully', data:$data, statusCode:200);


        } catch (\Throwable $th) {

            \Log::error('Unable to Login user please try again.'.$th->getMessage().'-Line no'. $th->getLine());
            return ResponseHelper::error(message:'Unable to Login  user please try again.', statusCode:400);
        }



    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully',
        ]);
    }

}
