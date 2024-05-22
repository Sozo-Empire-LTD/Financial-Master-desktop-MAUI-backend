<?php

namespace App\Http\Controllers;

class WelcomeController extends Controller
{
    public function index()
    {
        $data['title'] = 'Dashboard';

        return view('welcome')->with($data);
    }
}
