<?php

namespace App\Http\Controllers\API;

use App\Customer;
use App\Http\Controllers\Controller;
use App\Http\Resources\Customers;
use App\Http\Resources\Products;
use App\Http\Resources\Sales;
use App\Product;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function users()
    {
    }

    public function topProducts(Request $request)
    {
        $data = Product::with(['promotions'])
            ->groupBy('products.name')
            ->leftJoin('sales_product', 'products.id', '=', 'sales_product.product_id')
            ->selectRaw('products.*, COALESCE(sum(sales_product.quantity),0) total')
            ->selectRaw('name as names')
            ->selectRaw('group_concat(products.id) as ids')
            ->orderBy('total', 'desc')
            ->where('shop_id', get_b())
            ->take(5)->get();

        return response()->json([
            'success' => '200',
            'data' => Sales::collection($data),
            // 'query' => $param
        ]);
    }

    /**
     * Summary of salesProducts.
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse|mixed
     */
    public function salesProducts(Request $request)
    {
        $param = $request->param;
        if ($request->type && $request->type == 'qr') {
            $data = Product::with([
                'promotions',
                'purchase' => function ($query) {
                    $query->orderBy('created_at', 'desc');
                },
                'unit', // Include the unit relationship
            ])->where(function ($query) use ($param) {
                $query->where('code', $param)
                    ->orWhere('name', $param)
                    ->orWhere('description', $param);
            })->where('shop_id', get_b())->get();

            if ($data->isEmpty()) {
                $data = Product::with([
                    'promotions',
                    'purchase' => function ($query) {
                        $query->orderBy('created_at', 'desc');
                    },
                    'unit', // Include the unit relationship
                ])->where('name', $param)
                    ->where('shop_id', get_b())
                    ->get();
            }
        } else {
            $data = Product::with([
                'promotions',
                'purchase' => function ($query) {
                    $query->orderBy('created_at', 'desc');
                },
                'unit', // Include the unit relationship
            ])->where(function ($query) use ($param) {
                $query->where('code', $param)
                    ->orWhere('name', 'like', '%' . $param . '%')
                    ->orWhere('description', 'like', '%' . $param . '%');
            })->where('shop_id', get_b())
                ->get();
        }

        return response()->json([
            'success' => '200',
            'data' => Sales::collection($data),
            'query' => $param,
        ]);
    }

    /**
     * Summary of products.
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse|mixed
     */
    public function products(Request $request)
    {
        $param = $request->param;
        if ($request->type && $request->type == 'qr') {
            $data = Product::with([
                'promotions',
                'purchase' => function ($query) {
                    $query->orderBy('created_at', 'desc');
                },
                'unit', // Include the unit relationship
            ])->where(function ($query) use ($param) {
                $query->where('code', $param)
                    ->orWhere('name', $param)
                    ->orWhere('description', $param);
            })->where('shop_id', get_b())->get();

            if ($data->isEmpty()) {
                $data = Product::with([
                    'promotions',
                    'purchase' => function ($query) {
                        $query->orderBy('created_at', 'desc');
                    },
                    'unit', // Include the unit relationship
                ])->where('name', $param)
                    ->where('shop_id', get_b())
                    ->get();
            }
        } else {
            $data = Product::with([
                'promotions',
                'purchase' => function ($query) {
                    $query->orderBy('created_at', 'desc');
                },
                'unit', // Include the unit relationship
            ])->where(function ($query) use ($param) {
                $query->where('code', $param)
                    ->orWhere('name', 'like', '%' . $param . '%')
                    ->orWhere('description', 'like', '%' . $param . '%');
            })->where('shop_id', get_b())
                ->get();
        }

        return response()->json([
            'success' => '200',
            'data' => Products::collection($data),
            'query' => $param,
        ]);
    }

    public function customers(Request $request)
    {
        $param = $request->param;

        $data = Customer::with(['company'])->where('name', $param)
            ->where('business_id', get_b())
            ->get();

        return response()->json([
            'success' => '200',
            'data' => Customers::collection($data),
        ]);
    }

    public function productsPromo(Request $request)
    {
        $param = $request->param;
        $final = [];
        $data = Product::with(['promotions'])->where('name', 'like', '%' . $param . '%')
            ->where('shop_id', get_b())
            ->get();

        foreach ($data as $item) {
            if (count($item->promotions) == 0) {
                array_push($final, $item);
            }
        }

        return response()->json([
            'success' => '200',
            'data' => Products::collection($final),
        ]);
    }
}
