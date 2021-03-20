<?php

namespace App\Http\Controllers\Admin;

use App\Business;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
class DashboardController extends Controller{
    protected $search = [
        'q' => null,
        'limit' => 20
    ];

    public function index(Request $request){
        $search = $this->search;
        $businesses = new Business();

        $businesses = $businesses->where('status','pending');
        if($businesses->count() == 0){
            $businesses = new Business();
        }
        if ($request->get('q')) {
            $search['q'] = $request->get('q');
            $businesses = $businesses->where('name', 'like', '%' . $search['q'] . '%');
        }

        if ($request->get('limit')) {
            $search['limit'] = $request->get('limit');
        }
        $businesses = $businesses->paginate($search['limit']);
        $data['title'] = "Organisation";

        $data['businesses'] = $businesses;
        $data['search'] = $search;
        $data['title'] = "Admin Dashboard";
        return view('admin.index')->with($data);
    }
}
