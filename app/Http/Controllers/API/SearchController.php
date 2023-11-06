<?php

namespace App\Http\Controllers\API;

use App\Customer;
use App\Http\Resources\Customers;
use App\Http\Resources\Products;
use App\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\Sales;
use Illuminate\Support\Facades\Log;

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
            'data' => Products::collection($data),
            'query' => $param
        ]);
    }

    public function salesProducts(Request $request)
    {
        $param = $request->param;
        if ($request->type && $request->type == 'qr') {
            $data = Product::with([
                'promotions',
                'purchase' => function ($query) {
                    $query->orderBy('created_at', 'desc')->take(1);
                }
            ])->where(function ($query) use ($param) {
                $query->where('code', $param)
                    ->orWhere('name', $param)
                    ->orWhere('description', $param);
            })->where('shop_id', get_b())->get();

        } else {

            $data = Product::with([
                'promotions',
                'purchase' => function ($query) {
                    $query->orderBy('created_at', 'desc')->take(1);
                }
            ])->where(function ($query) use ($param) {
                $query->where('code', $param)
                    ->orWhere('name', 'like', '%' . $param . '%')
                    ->orWhere('description', 'like', '%' . $param . '%');
            })->where('shop_id', get_b())
                ->get();
        }

        $data = $data->map(function ($product) {
            $salesPrice = $this->$product->first();
            $sales_price = $salesPrice->price;

            return [
                'id' => $product->id,
                'name' => htmlspecialchars($product->name),
                'image' => $product->image ? route('image.render', $product->image) : url('/image/product.png'),
                'quantity' => $product->C_quantity(),
                'price' => $sales_price,
                'promotions' => $product->promotions,
            ];
        });

        return response()->json([
            'success' => '200',
            'data' => Product::collection($data),
            'query' => $param
        ]);
    }

    public function products(Request $request)
    {
        $param = $request->param;
        if ($request->type && $request->type == 'qr') {
            $data = Product::with([
                'promotions',
                'purchase'
                => function ($query) {
                    $query->orderBy('created_at', 'desc');
                }
            ])
                ->where(function ($query) use ($param) {
                    $query->where('code', $param)
                        ->orWhere('name', $param)
                        ->orWhere('description', $param);
                })
                ->where('shop_id', get_b())
                ->take(1)
                ->get();

            if ($data->isEmpty()) {
                $data = Product::with([
                    'promotions',
                    'purchase' => function ($query) {
                        $query->orderBy('created_at', 'desc');
                    }
                ])->where('name', $param)
                    ->where('shop_id', get_b())
                    ->take(1)
                    ->get();
            }

        } else {
            $data = Product::with([
                'promotions',
                'purchase'
                => function ($query) {
                    $query->orderBy('created_at', 'desc');
                }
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
            'query' => $param
        ]);
    }

    /**
     * Summary of salesProducts
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse|mixed
     */
    public function salesProducts(Request $request)
    {
        $param = $request->param;
        if ($request->type && $request->type == 'qr') {
            $data = Product::with([
                'promotions',
                'purchase' => function ($query) {
                    $query->orderBy('created_at', 'desc')->take(1);
                }
            ])->where(function ($query) use ($param) {
                $query->where('code', $param)
                    ->orWhere('name', $param)
                    ->orWhere('description', $param);
            })->where('shop_id', get_b())->get();

        } else {

            $data = Product::with([
                'promotions',
                'purchase' => function ($query) {
                    $query->orderBy('created_at', 'desc')->take(1);
                }
            ])->where(function ($query) use ($param) {
                $query->where('code', $param)
                    ->orWhere('name', 'like', '%' . $param . '%')
                    ->orWhere('description', 'like', '%' . $param . '%');
            })->where('shop_id', get_b())
                ->get();
        }

        return response()->json([
            'success' => '200',
            'data' => Product::collection($data),
            'query' => $param
        ]);
    }

    public function products(Request $request)
    {
        $param = $request->param;
        if ($request->type && $request->type == 'qr') {
            $data = Product::with([
                'promotions',
                'purchase'
                => function ($query) {
                    $query->orderBy('created_at', 'desc');
                }
            ])
                ->where(function ($query) use ($param) {
                    $query->where('code', $param)
                        ->orWhere('name', $param)
                        ->orWhere('description', $param);
                })
                ->where('shop_id', get_b())
                ->take(1)
                ->get();

            if ($data->isEmpty()) {
                $data = Product::with([
                    'promotions',
                    'purchase' => function ($query) {
                        $query->orderBy('created_at', 'desc');
                    }
                ])->where('name', $param)
                    ->where('shop_id', get_b())
                    ->take(1)
                    ->get();
            }

        } else {
            $data = Product::with([
                'promotions',
                'purchase'
                => function ($query) {
                    $query->orderBy('created_at', 'desc');
                }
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
            'query' => $param
        ]);
    }

    /**
     * Summary of salesProducts
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse|mixed
     */
    public function salesProducts(Request $request)
    {
        $param = $request->param;
        if ($request->type && $request->type == 'qr') {
            $data = Product::with([
                'promotions',
                'purchase' => function ($query) {
                    $query->orderBy('created_at', 'desc')->take(1);
                }
            ])->where(function ($query) use ($param) {
                $query->where('code', $param)
                    ->orWhere('name', $param)
                    ->orWhere('description', $param);
            })->where('shop_id', get_b())->get();

        } else {

            $data = Product::with([
                'promotions',
                'purchase' => function ($query) {
                    $query->orderBy('created_at', 'desc')->take(1);
                }
            ])->where(function ($query) use ($param) {
                $query->where('code', $param)
                    ->orWhere('name', 'like', '%' . $param . '%')
                    ->orWhere('description', 'like', '%' . $param . '%');
            })->where('shop_id', get_b())
                ->get();
        }

        return response()->json([
            'success' => '200',
            'data' => Product::collection($data),
            'query' => $param
        ]);
    }

    public function products(Request $request)
    {
        $param = $request->param;
        if ($request->type && $request->type == 'qr') {
            $data = Product::with([
                'promotions',
                'purchase'
                => function ($query) {
                    $query->orderBy('created_at', 'desc');
                }
            ])
                ->where(function ($query) use ($param) {
                    $query->where('code', $param)
                        ->orWhere('name', $param)
                        ->orWhere('description', $param);
                })
                ->where('shop_id', get_b())
                ->take(1)
                ->get();

            if ($data->isEmpty()) {
                $data = Product::with([
                    'promotions',
                    'purchase' => function ($query) {
                        $query->orderBy('created_at', 'desc');
                    }
                ])->where('name', $param)
                    ->where('shop_id', get_b())
                    ->take(1)
                    ->get();
            }

        } else {
            $data = Product::with([
                'promotions',
                'purchase'
                => function ($query) {
                    $query->orderBy('created_at', 'desc');
                }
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
            'query' => $param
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
            'data' => Customers::collection($data)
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
            'data' => Products::collection($final)
        ]);
    }

    public function businesses()
    {

    }

    public function sales()
    {

    }

    public function purchase()
    {

    }
}


namespace App;

use Carbon\Carbon;
use Carbon\Traits\Date;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Product extends Model
{
    protected $fillable = [
        'name',
        'price',
        'category_id',
        'shop_id',
        'description',
        'slug',
        'logged_by',
        'image',
    ];


    public function promotions()
    {
        return $this->belongsToMany(Promotion::class);
    }

    public function C_quantity()
    {
        return ($this->purchases() - $this->sales() - $this->defects());
    }

    public function I_quantity()
    {
        return ($this->purchaseQuantities() - $this->salesQuantities() - $this->defectQuantities());
    }

    public function C_quantityDated($date)
    {
        $current_date = Carbon::make($date);
        if ($current_date->gt(Carbon::yesterday())) {
            Log::debug('today');
            return ($this->purchasesDated() - $this->salesDated() - $this->defectsDated());
        } else {
            Log::debug('other day ');
            return ($this->lesPurchaseDate($date) - $this->lesSaleDate($date) - $this->lesDefectDate($date));
        }
    }


    public function lesSaleDate($date)
    {
        $sales = DB::table('sales_product')->where('product_id', $this->id)->whereDate('created_at', '<=', $date)->pluck('quantity')->sum();
        return $sales == null ? 0 : $sales;
    }

    public function lesPurchaseDate($date)
    {
        $sales = DB::table('purchase_product')->where('product_id', $this->id)->whereDate('created_at', '<=', $date)->pluck('quantity')->sum();
        return $sales == null ? 0 : $sales;
    }

    public function lesDefectDate($date)
    {
        $sales = DB::table('defects_products')->where('product_id', $this->id)->whereDate('created_at', '<=', $date)->pluck('quantity')->sum();
        return $sales == null ? 0 : $sales;
    }


    public function t_sales($date)
    {
        $current_date = Carbon::make($date);
        if ($current_date->gt(Carbon::yesterday())) {
            Log::debug('today');
            return $this->total_sales_range(Carbon::today(), Carbon::today());
        } else {
            Log::debug('other day ');
            return $this->total_sales_range($date, $date);
        }
    }

    public function t_purchase($date)
    {
        $current_date = Carbon::make($date);
        if ($current_date->gt(Carbon::yesterday())) {
            Log::debug('today');
            return $this->total_purchases_range(Carbon::today(), Carbon::today());
        } else {
            Log::debug('other day ');
            return $this->total_purchases_range($date, $date);
        }
    }

    public function t_defect($date)
    {
        $current_date = Carbon::make($date);
        if ($current_date->gt(Carbon::yesterday())) {
            Log::debug('today');
            return $this->total_defects_range(Carbon::today(), Carbon::today());
        } else {
            Log::debug('other day ');
            return $this->total_defects_range($date, $date);
        }
    }


    public function salesDated()
    {
        $sales = DB::table('sales_product')->where('product_id', $this->id)->pluck('quantity')->sum();
        return $sales == null ? 0 : $sales;
    }

    public function purchasesDated()
    {
        $sales = DB::table('purchase_product')->where('product_id', $this->id)->pluck('quantity')->sum();
        return $sales == null ? 0 : $sales;
    }

    public function defectsDated()
    {

        $sales = DB::table('defects_products')->where('product_id', $this->id)->pluck('quantity')->sum();
        return $sales == null ? 0 : $sales;
    }


    public function sales()
    {
        $sale = DB::select("SELECT sum(quantity) as total FROM sales_product where product_id = " . $this->id)[0];
        return $sale->total == null ? 0 : $sale->total;
    }

    public function purchaseQuantities($date)
    {
        $items = DB::table('purchase_product')->whereDate('created_at', $date)->where('product_id', $this->id)->pluck('quantity')->sum();
        return $items;
    }

    public function salesQuantities($date)
    {
        $items = DB::table('sales_product')->whereDate('created_at', $date)->where('product_id', $this->id)->pluck('quantity')->sum();
        return $items;
    }

    public function defectQuantities($date)
    {
        $items = DB::table('defects_products')->whereDate('created_at', $date)->where('product_id', $this->id)->pluck('quantity')->sum();
        return $items;
    }

    public function purchases()
    {
        $sale = DB::select("SELECT sum(quantity) as total FROM purchase_product where product_id = " . $this->id)[0];
        return $sale->total == null ? 0 : $sale->total;
    }

    public function defects()
    {
        $sale = DB::select("SELECT sum(quantity) as total FROM defects_products where product_id = " . $this->id)[0];
        return $sale->total == null ? 0 : $sale->total;
    }

    public function sale()
    {
        return $this->hasMany(SalesProduct::class, 'product_id');
    }

    public function defect()
    {
        return $this->hasMany(DefectsProduct::class, 'product_id');
    }

    public function purchase()
    {
        return $this->hasMany(PurchaseProduct::class, 'product_id');
    }

    public function type()
    {
        return $this->hasMany(ProductType::class, 'product_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function image()
    {
        $this->image ? $this->image : url('public/') . '/image/product.png';
    }

    public function total_defects($date)
    {
        $sale = DB::select("SELECT sum(quantity*amount) as price, sum(quantity) as quantity FROM defects_products where product_id = " . $this->id . " && Date(created_at) = '" . $date . "'")[0];
        $sale->price = $sale->price == null ? 0 : $sale->price;
        $sale->quantity = $sale->quantity == null ? 0 : $sale->quantity;

        return $sale;
    }

    public function total_defects_range($start, $end)
    {
        $sale = DB::select("SELECT sum(quantity*amount) as price, sum(quantity) as quantity FROM defects_products where product_id = " . $this->id . " && Date(created_at) >= '" . $start . "' " . " && Date(created_at) <= '" . $end . "'")[0];
        $sale->price = $sale->price == null ? 0 : $sale->price;
        $sale->quantity = $sale->quantity == null ? 0 : $sale->quantity;

        return $sale;
    }

    public function total_sales_range($start, $end)
    {
        $sale = DB::select("SELECT sum(quantity*price) as price, sum(quantity) as quantity FROM sales_product where product_id = " . $this->id . " && Date(created_at) >= '" . $start . "' " . " && Date(created_at) <= '" . $end . "'")[0];
        $sale->price = $sale->price == null ? 0 : $sale->price;
        $sale->quantity = $sale->quantity == null ? 0 : $sale->quantity;

        return $sale;
    }

    public function total_purchases_range($start, $end)
    {
        $sale = DB::select("SELECT sum(quantity*price) as price, sum(quantity) as quantity FROM purchase_product where product_id = " . $this->id . " && Date(created_at) >= '" . $start . "' " . " && Date(created_at) <= '" . $end . "'")[0];
        $sale->price = $sale->price == null ? 0 : $sale->price;
        $sale->quantity = $sale->quantity == null ? 0 : $sale->quantity;

        return $sale == null ? 0 : $sale;
    }

    public function total_purchases($date)
    {
        $sale = DB::select("SELECT sum(quantity*price) as price, sum(quantity) as quantity FROM purchase_product where product_id = " . $this->id . " && Date(created_at) = '" . $date . "'")[0];
        $sale->price = $sale->price == null ? 0 : $sale->price;
        $sale->quantity = $sale->quantity == null ? 0 : $sale->quantity;
        return $sale;
    }

    public function total_sales($date)
    {
        $sale = DB::select("SELECT sum(quantity*price) as price, sum(quantity) as quantity FROM sales_product where product_id = " . $this->id . " && Date(created_at) = '" . $date . "'")[0];
        $sale->price = $sale->price == null ? 0 : $sale->price;
        $sale->quantity = $sale->quantity == null ? 0 : $sale->quantity;

        return $sale;
    }

    public function cp()
    {
        $p = $this->purchase()->orderBy('created_at', 'DESC')->first();
        return $p ? $p->price : 0;
    }

    public function sp()
    {
        $p = $this->sale()->orderBy('created_at', 'DESC')->first();
        return $p ? $p->price : $this->price;
    }


}
