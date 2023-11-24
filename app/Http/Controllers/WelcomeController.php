<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

class WelcomeController extends Controller
{
    public function index()
    {
        $data['title'] = "Dashboard";
        return view('welcome')->with($data);
    }
}
