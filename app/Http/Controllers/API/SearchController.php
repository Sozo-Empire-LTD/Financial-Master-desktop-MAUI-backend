<?php

namespace App\Http\Controllers\API;

use App\Http\Resources\Products;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SearchController extends Controller
{
   public function users(){

   }
    public function products(Request $request){
        $param = $request->param;

        $data = \App\Product::where('name', 'like', '%'.$param.'%')
            ->where('shop_id',get_b())
            ->get();

        return response()->json([
            'success' => '200',
            'data' => Products::collection($data)
        ]);
    }

    public function businesses(){

    }

    public function sales(){

    }

    public function purchase(){

    }
}
