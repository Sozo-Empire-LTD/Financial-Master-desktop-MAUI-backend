<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
class WelcomeController extends Controller{
    public function index(){
        $data['title'] = "Dashboard";
        return view('welcome')->with($data);
    }
}
