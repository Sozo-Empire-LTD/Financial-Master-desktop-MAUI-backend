<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class NotificationController extends Controller
{
    public function index(){
        $notifications = Auth::user()->notifications;
        return $notifications;
    }

    public function markAsRead(Request $request){
        Log::debug('over here');
        $id = $request->id;
        $notifications = Auth::user()->unreadNotifications;
        foreach ($notifications as $notification){
            if($notification->id == $id){
                $notification->markAsRead();
                break;
            }
        }
        return 'OK';
    }

    public function markAllAsRead(){
        $notifications = Auth::user()->unreadNotifications;
        foreach ($notifications as $notification){
            $notification->markAsRead();
        }

        return back();
    }
}
