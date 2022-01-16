<?php

namespace App\Http\Controllers\Vendor\POS;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Stores;
class ShopController extends Controller{

    public function __construct()
    {
        $this->middleware('permission:create_shops', ['only' => ['create', 'store']]);
        $this->middleware('permission:see_shops', ['only' => ['index', 'show']]);
        $this->middleware('permission:update_shops', ['only' => ['update']]);
        $this->middleware('permission:delete_shops', ['only' => ['delete']]);
    }

    public function index(){
        $data['stores'] = Stores::get();
        return view('vendor.shops.index')->with($data);
}
}
