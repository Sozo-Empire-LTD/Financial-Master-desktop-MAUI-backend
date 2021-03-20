<?php

namespace App\Http\Controllers\Vendor\POS;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Stores;
class ShopController extends Controller{

    public function index(){
        $data['stores'] = Stores::get();
        return view('vendor.shops.index')->with($data);
}
}
