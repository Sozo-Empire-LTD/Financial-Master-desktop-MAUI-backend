<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Helper\ResponseHelper;

use App\Mail\verificationEmail;
use App\Mail\Welcome;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Laravolt\Avatar\Avatar;


class RegisterController extends Controller
{
    public function register(RegisterRequest $request)
    {

       try {

                $date = new \DateTime();
                $user = new User();

                $avatar = new Avatar();
                $avatar->create($request->first_name)->getImageObject();

                // Define the file path
                $filename = 'avatar_' . $request->first_name . '.png';
                $filePath = storage_path('/app/files/' . $filename);
                $avatar->save($filePath);

                $user->first_name = $request->first_name;
                $user->last_name = $request->last_name;
                $user->phone = $request->phone;
                $user->email = $request->email;
                $user->photo = $filename;
                $user->root = request('root', '');
                $user->slug = str_replace('/', '', Hash::make($request->name . $date->format('Y-m-d H:i:s')));
                $user->password = Hash::make($request->password);
                $user->save();

                $token = $user->createToken('auth_token')->plainTextToken;

                $responseData = [
                    'token'=>$token,
                    'user'=> $user
                ];

                if($user)
                {
                   return ResponseHelper::success(message:'User has been registered successfully', data:$responseData, statusCode:201);

                }

                return ResponseHelper::error(message:'Unable to register user please try again ', statusCode:400);

       } catch (\Throwable $th) {

            \Log::error('Unable to register user please try again.'.$th->getMessage().'-Line no'. $th->getLine());
            return ResponseHelper::error(message:'Unable to register user please try again.', statusCode:400);
       }



    }


}
