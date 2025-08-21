<?php

namespace App\Http\Controllers\API;

use App\Customer;
use App\Http\Controllers\Controller;
use App\Http\Resources\Customers;
use App\Http\Resources\Products;
use App\Http\Resources\Services;
use App\Service;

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
            'data' => Services::collection($data),
            // 'query' => $param
        ]);
    }

    public function topServices(Request $request)
    {
        // Aggregate services data
        $data = Service::leftJoin('sales_service', 'services.id', '=', 'sales_service.service_id')
            ->selectRaw('services.name as names') // Use fully qualified name to avoid confusion
            ->selectRaw('GROUP_CONCAT(services.id) as ids') // Concatenate service IDs
            ->selectRaw('COUNT(sales_service.service_id) as total') // Count sales for ordering
            ->where('services.business_id', get_b()) // Ensure to specify table name
            ->groupBy('services.name') // Group by service name to aggregate correctly
            ->orderBy('total', 'desc') // Order by the total count of sales
            ->take(5) // Limit to top 5 services
            ->get();
    
        return response()->json([
            'success' => '200',
            'data' => $data, // Assuming Services::collection is no longer needed
            // 'query' => $param // Uncomment if debugging is needed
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
        $query = Product::where('shop_id', get_b())
            ->with([
                'promotions',
                'purchase' => function ($query) {
                    $query->orderBy('created_at', 'desc')->limit(1); // Fetch only the latest purchase
                },
                'unit',
            ]);
    
        if ($request->type && $request->type == 'qr') {
            // Perform strict search for 'qr' type
            $query->where(function ($query) use ($param) {
                $query->where('code', $param)
                    ->orWhere('name', $param)
                    ->orWhere('description', $param);
            });
        } else {
            // Perform partial search for non-qr types
            $query->where(function ($query) use ($param) {
                $query->where('code', $param)
                    ->orWhere('name', 'like', '%' . $param . '%')
                    ->orWhere('description', 'like', '%' . $param . '%');
            });
        }
    
        $data = $query->get();
    
        // Return the result
        return response()->json([
            'success' => '200',
            'data' => Sales::collection($data),
            'query' => $param,
        ]);
    }
    

    public function salesProductsApi(Request $request, $businessId)
    {
        $param = $request->param;
        $query = Product::where('shop_id', $businessId)
            ->with([
                'promotions',
                'purchase' => function ($query) {
                    $query->orderBy('created_at', 'desc')->limit(1); // Fetch only the latest purchase
                },
                'unit',
            ]);
    
        if ($request->type && $request->type == 'qr') {
            // Perform strict search for 'qr' type
            $query->where(function ($query) use ($param) {
                $query->where('code', $param)
                    ->orWhere('name', $param)
                    ->orWhere('description', $param);
            });
        } else {
            // Perform partial search for non-qr types
            $query->where(function ($query) use ($param) {
                $query->where('code', $param)
                    ->orWhere('name', 'like', '%' . $param . '%')
                    ->orWhere('description', 'like', '%' . $param . '%');
            });
        }
    
        $data = $query->get();
    
        // Return the result
        return response()->json([
            'success' => '200',
            'data' => Products::collection($data),
            'query' => $param,
        ]);
    }

    public function services(Request $request)
    {
        $param = $request->param;

        // Check if the request type is 'qr'
        if ($request->type && $request->type == 'qr') {
            // First query with 'code', 'name', or 'description'
            $data = Service::with('servicePlans')  // Eager load service plans
                ->where(function ($query) use ($param) {
                    $query->where('code', $param)
                        ->orWhere('name', $param)
                        ->orWhere('description', $param);
                })
                ->where('business_id', get_b())
                ->get();
            ;

            // Fallback query if no results
            if ($data->isEmpty()) {
                $data = Service::with('servicePlans')  // Eager load service plans
                    ->where('name', 'like', '%' . $param . '%')
                    ->where('business_id', get_b())
                    ->get();

            }
        } else {
            // Query with wildcards for general search
            $data = Service::with('servicePlans')->where(function ($query) use ($param) {
                $query->where('code', 'like', '%' . $param . '%')
                    ->orWhere('name', 'like', '%' . $param . '%')
                    ->orWhere('description', 'like', '%' . $param . '%');
            })->where('business_id', get_b())->get();

        }

        // Return the result as a JSON response
        return response()->json([
            'success' => '200',
            'data' => Services::collection($data),  // Passing the service collection, which will include plans
            'query' => $param,
        ]);
    }

    public function servicesa(Request $request)
    {
        $param = $request->param;

        // Query to find the service by ID with its service plans
        $data = Service::with('servicePlans')
            ->where('id', $param)  // Searching by 'id'
            ->where('business_id', get_b())  // Ensuring the service belongs to the correct business
            ->get();

        // Return the result as a JSON response
        return response()->json([
            'success' => 200,  // It's better to return status code as an integer
            'data' => Services::collection($data),  // Assuming you have a ServiceResource or Services collection resource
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

        $data = Customer::with(['company']) ->where('name', 'LIKE', '%' . $param . '%') 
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
