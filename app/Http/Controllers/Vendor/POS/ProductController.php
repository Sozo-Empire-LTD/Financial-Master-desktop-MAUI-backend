<?php

namespace App\Http\Controllers\Vendor\POS;

use App\Business;
use App\Http\Controllers\Controller;
use App\Imports\ProductImport;
use App\Notifications\ProductExpired;
use App\Notifications\ProductFinish;
use App\Product;
use App\Category;
use App\Purchase;
use App\PurchaseProduct;
use App\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use DateTime;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Maatwebsite\Excel\Facades\Excel;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:create_products', ['only' => ['create', 'store']]);
        $this->middleware('permission:see_products', ['only' => ['index', 'show']]);
        $this->middleware('permission:update_products', ['only' => ['update']]);
        $this->middleware('permission:delete_products', ['only' => ['delete']]);
    }
    protected $search = [
        'q' => null,
        'limit' => 20,
        'sort' => 'All'
    ];

    /**
     * Summary of index
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View|mixed
     */
    public function index(Request $request)
    {
        $search = $this->search;
    
        $baseProductsQuery = Business::find(get_b())->products()
            ->leftJoin('sales_product', 'products.id', '=', 'sales_product.product_id')
            ->selectRaw('products.*, COALESCE(sum(sales_product.quantity),0) total')
            ->with('category')
            ->groupBy('products.id')
            ->orderBy('products.name');

            
    
            $filteredProductsQuery = clone $baseProductsQuery;

            // Step 1: Search by name, description, or category
            if ($request->get('q')) {
                $search['q'] = $request->get('q');
               
                if ($request->has('sort')) {
                    $search['sort'] = $request->get('sort');

                    switch ($search['sort']) {
                        case 'quantity':
                            // Modify the query for quantity sorting
                            // $filteredProductsQuery = $filteredProductsQuery->where(function ($query) use ($search) {
                            //     $query->where('products.name', 'like', '%' . $search['q'] . '%');
                            // });
                            break;

                        case 'price':
                            // Modify the query for price sorting
                            $filteredProductsQuery = $filteredProductsQuery->where(function ($query) use ($search) {
                                $query->where('products.price', 'like', '%' . $search['q'] . '%');
                            });
                            break;

                        // Add more cases as needed for different sorting options

                        default:
                            // Default sorting if 'all' or an unsupported option is selected
                            $filteredProductsQuery = $filteredProductsQuery->where(function ($query) use ($search) {
                                $query->where('products.name', 'like', '%' . $search['q'] . '%');
                            });
                            break;
                    }
                }
                
            }
        
            // Step 3: Filter by location
            if ($request->get('location')) {
                $search['location'] = $request->get('location');
                $filteredProductsQuery = $filteredProductsQuery->where('location', $search['location']);
            }

             $categories_id = Product::where('shop_id', get_b())
            ->pluck('category_id')
            ->unique();
            $new_category = [];
            $i = 0;
            foreach ($categories_id as $id) {
                $category[$i] = Category::where('id', $id)->first();
                // dd( $category[$i]->name);
                if ($category[$i]) {
                    array_push($new_category, $category[$i]->name);
                    $i++;
                }
            }
            $categories = collect($new_category);


        if ($request->has('category')) {
            $search['category'] = $request->get('category');
            $category = Category::where('name', $search['category'])->first();

            if ($category) {
                $categories_id = $category->id;
                $filteredProductsQuery = $filteredProductsQuery->whereHas('category', function ($query) use ($search) {
                    $query->where('name', $search['category']);
                });
            }
        }
        

        
    
        

        if ($request->get('limit')) {
            $search['limit'] = $request->get('limit');
            Session::put('per_page', $request->limit);
        } else {
            if (!empty(Session::get('per_page'))) {
                $search['limit'] = Session::get('per_page');
            }
        }


        $locations = $baseProductsQuery->pluck('location')->unique();

        $locations = Product::where('shop_id', get_b())
            ->pluck('location')
            ->unique();

        if ($request->get('location')) {
            $search['location'] = $request->get('location');
            $all_products = Product::all();
            $shop_products = $all_products->where('shop_id', get_b());
            // dd($shop_products);
            $new_products = [];
            foreach ($shop_products as $shop_product) {
                if ($search['location'] == $shop_product->location) {
                    array_push($new_products, $shop_product);
                }
            }
            $products = collect($new_products);
            $products = $products->sortBy('name');
            //    Log::debug($products->get());
        }

        $categories_id = Product::where('shop_id', get_b())
            ->pluck('category_id')
            ->unique();
        $new_category = [];
        $i = 0;
        foreach ($categories_id as $id) {
            $category[$i] = Category::where('id', $id)->first();
            // dd( $category[$i]->name);
            if ($category[$i]) {
                array_push($new_category, $category[$i]->name);
                $i++;
            }
        }
        $categories = collect($new_category);

        if ($request->has('category')) {
            $search['category'] = $request->get('category');
            $all_products = Product::all();
            $shop_products = $all_products->where('shop_id', get_b());
            $category = Category::where('name', $search['category'])->first();

            if ($category) {
                $categories_id = $category->id;
                $new_category_products = [];

                foreach ($shop_products as $shop_product) {
                    if ($categories_id == $shop_product->category_id) {
                        array_push($new_category_products, $shop_product);
                    }
                }
                $products = collect($new_category_products);
                $products = $products->sortBy('name');
            }
        }

    
        $data['title'] = "Products";
        $data['products'] = $filteredProductsQuery->paginate($search['limit']);
        $data['locations'] = Product::where('shop_id', get_b())->pluck('location')->unique();
        $data['search'] = $search;
        $data['categories'] = $categories;
        
        return view('vendor.shop.product.index')->with($data);
    }
    

   
    /**
     * Summary of store
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse|mixed
     */
    public function store(Request $request)
    {
        set_time_limit(0);
        DB::beginTransaction();
        $current_product = Product::where('shop_id', get_b())->count();
        $business_max = Business::findOrFail(get_b())->max_product;
        if ($request->action == 1) {
            $file = $request->file('file');
            // File Details

            $extension = $file->getClientOriginalExtension();
            $filename = "Products." . $extension;
            // Valid File Extensions;
            $valid_extension = array("csv", "xls", "xlsx");

            if (in_array(strtolower($extension), $valid_extension)) {
                $collection = Excel::toArray(new ProductImport(), $file);
                if ((count($collection) + $current_product) >= $business_max) {
                    $request->session()->flash('error', __('code.Max Product Exceeded'));
                    return redirect()->back()->withInput();
                }
                foreach ($collection[0] as $product) {
                    Log::debug($product);
                    $price = 0;
                    if ($product['cost_price']) {
                        $price = $product['cost_price'];
                    } else {
                        $price = $product['price'];
                    }
                    $date = new DateTime();
                    $slug = Hash::make($product['name'] . $date->format('Y-m-d H:i:s'));
                    $products = Product::create([
                        'name' => $product['name'],
                        'price' => round($product['price'], 2),
                        'category_id' => getCategory($product['category_id']),
                        'shop_id' => get_b(),
                        'description' => $product['description'],
                        'slug' => str_replace("/", "", $slug),
                        'logged_by' => Auth::user()->id,
                        'image' => $product['image'],
                        'code' => $product['code'],
                        'min' => $product['min'],
                        'signal' => $product['signal'],
                        'max' => $product['max'],
                        'location' => $product['location'],
                        'created_at' => $request->date . " 00:00:00"
                    ]);

                    if ($product['quantity'] > 0) {
                        $purchase = new Purchase();
                        $purchase->slug = str_replace("/", "", Hash::make($request->name . $date->format('Y-m-d H:i:s')));
                        $purchase->shop_id = get_b();
                        $purchase->seller_id = Auth::user()->id;
                        $purchase->amount = $price * $product['quantity'];
                        if ($request->name) {
                            $purchase->supplier = "Import Products from Template";
                        }

                        if ($request->date) {
                            $purchase->created_at = $request->date . " 00:00:00";
                        }
                        $purchase->save();

                        PurchaseProduct::create([
                            'purchase_id' => $purchase->id,
                            'product_id' => $products->id,
                            'expires_on' => $product['expires_on'],
                            'quantity' => $product['quantity'],
                            'price' => $price,
                            'created_at' => $request->date . " 00:00:00"
                        ]);
                    }
                }
                DB::commit();

                return redirect()->to(route('user.shop.products.index'));
            } else {
                Session::flash('error', 'Invalid File Extension.');
            }
        } else {
            if (($current_product) >= $business_max) {
                $request->session()->flash('error', __('code.Max Product Exceeded'));
                return redirect()->back()->withInput();
            }
            if ($request->code) {
                $product = Product::where('code', $request->code)->where('shop_id', get_b())->first();
                if (!empty($product)) {
                    $request->session()->flash('error', "Bar Code Belongs to {$product->name}");
                    return redirect()->back()->withInput();
                }
            }
            $this->validate($request, [
                'name' => 'required',
                'price' => 'required',
                'category' => 'required',
                'description' => 'nullable',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,jpg|max:1024',
            ]);

            $date = new DateTime();
            $slug = Hash::make($request->name . $date->format('Y-m-d H:i:s'));
            $input = $request->all();
            $input['slug'] = str_replace("/", "", $slug);
            $input['logged_by'] = Auth::user()->id;
            $input['shop_id'] = get_b();
            $input['category_id'] = $request->category;
            $input['min'] = $request->min;
            $input['max'] = $request->max;
            $input['location'] = $request->location;
            $input['code'] = $request->code;
            $input['signal'] = $request->signal;
            $input['price'] = round($request->price, 2);
            if ($request->file('image') != null) {
                $image = explode('/', $request->image->store('files'))[1];
                $input['image'] = $image;
            }
            $product = Product::create($input);
            DB::commit();
            return redirect()->to(route('user.shop.products.index'))->with('success', "Product created successfully");
        }
    }

    public function edit(Request $request, $slug)
    {
        $data['item'] = Product::whereSlug($slug)->first();
        $data['title'] = "Edit " . $data['item']->name;
        return view('vendor.shop.product.edit')->with($data);
    }


    /**
     * Summary of Show function
     * @param \Illuminate\Http\Request $request
     * @param mixed $slug
     * @return \Illuminate\View\View|mixed
     */
    public function show(Request $request, $slug)
    {
        $search = [
            'limit' => 20,
            'type' => 'sales',
            'from' => Carbon::now(),
            'to' => Carbon::now()->addDay(),
        ];

        // dd( $slug);
        $product = Product::whereSlug($slug)->first();
        $data['item'] = $product;
        $data['title'] = $data['item']->name;


        if ($request->type === 'sales') {
            $transactions = $product->sale();
        } elseif ($request->type === 'purchases') {
            $transactions = $product->purchase();
        } elseif ($request->type === 'defect') {
            $transactions = $product->defect();
        } else {
            $transactions = $product->sale();
        }

        if ($request->type) {
            $search['type'] = $request->type;
        }


        if ($request->get('from')) {
            $search['from'] = $request->get('from');
        }
        if ($request->get('limit')) {
            $search['limit'] = $request->get('limit');
        }
        if ($request->get('to')) {
            $search['to'] = $request->get('to');
        }
        $transactions = $transactions
            ->where('created_at', '>=', Carbon::make($search['from']))
            ->where('created_at', '<=', Carbon::make($search['to'])->addDay());

        $data['search'] = $search;
        $data['sub_title'] = $search['type'] . " " . "history for " . $product->name . " from   " . Carbon::make($search['from'])->format('d M, Y') . "   to   "
            . Carbon::make($search['to'])->format('d M, Y');

        $data['transactions'] = $transactions->orderBy('created_at')->paginate($search['limit']);



        /** Movements Start */
        // Retrieve the movements data
        $movement1 = $product->sale()->with(['sale.user']);
        $movement2 = $product->purchase()->with(['purchase.user']);
        $movement3 = $product->defect()->with(['defect.user']);

        $movement_collection = collect($movement1->get())->merge($movement2->get())->merge($movement3->get());

        // Filter and sort the movements collection based on the updated_at attribute
        $filtered_movements = $movement_collection->where('updated_at', '>=', Carbon::make($search['from']))
            ->where('updated_at', '<=', Carbon::make($search['to'])->addDay())->sortBy('created_at');

        // Re-index the movements collection
        $data['movements'] = $filtered_movements->values();
        /** Movements End */

        Log::debug($movement_collection);

        return view('vendor.shop.product.show')->with($data);
    }

    /**
     * Summary of create
     * @return \Illuminate\View\View|mixed
     */
    public function create()
    {
        $data['title'] = "Create Product";
        return view('vendor.shop.product.create')->with($data);
    }

    public function update(Request $request, $slug)
    {
        //
        $this->validate($request, [
            'name' => 'required',
            'description' => 'nullable',
            'category' => 'required'
        ]);

        $item = Product::whereSlug($slug)->first();
        if ($request->code) {
            $product = Product::where('code', $request->code)->where('shop_id', get_b())->first();
            if (!empty($product) && $product->id != $item->id) {
                $request->session()->flash('error', "Bar Code Belongs to {$product->name}");
                return redirect()->back()->withInput();
            }
        }
        if ($item == null) {
            return redirect()->back();
        }
        $item->name = $request->name;
        $item->price = round($request->price, 2);
        $item->description = $request->description;
        $item->category_id = $request->category;
        $item->min = $request->min;
        $item->max = $request->max;
        $item->location = $request->location;
        $item->code = $request->code;
        $item->signal = $request->signal;
        if ($request->file('image') != null) {
            $image = explode('/', $request->image->store('files'))[1];
            $item->image = $image;
        }
        $item->save();
        return redirect()->to(route('user.shop.products.show', $slug))->with('success', "Product Updated Successfully !");
    }

    public function destroy(Request $request, $slug)
    {
        $item = Product::whereSlug($slug)->first();
        if ($item->purchase->count() > 0 || $item->sale->count() > 0 || $item->type->count() > 0) {
            $request->session()->flash('error', "Can not delete this product, it has some saved transactions");
        } else {
            $item->forceDelete();
            $request->session()->flash('success', "Product deleted successfully");
        }
        return redirect()->back();
    }

    public function softDelete($request)
    {
        $item = Product::find($request);
        if ($item->purchase->count() > 0 || $item->sale->count() > 0 || $item->type->count() > 0) {
            session()->flash('error', "Can not delete this product, it has some saved transactions");
        } else {
            $item->delete();
            session()->flash('success', "Product deleted successfully");
        }
        return redirect()->back();
    }
    public function restoreProduct()
    {
        $trashedProducts = Product::onlyTrashed()->get();
        $data['title'] = "Restore Products";
        $data['products'] = $trashedProducts;
        return view('vendor.shop.product.restore')->with($data);
    }

    public function restore($productId)
    {
        $allTrashedProducts = Product::onlyTrashed()->get();
        $product = $allTrashedProducts->where('id', $productId)->first();
        $product->restore();
        session()->flash('success', "Product restored successfully");
        return redirect()->back();
    }

    public function addSub(Request $request, $slug)
    {
        //
        $this->validate($request, [
            'product_id' => 'required',
            'description' => 'nullable',
            'price' => 'required',
            'property' => 'required',
            'value' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,jpg|max:1024',
        ]);


        $date = new DateTime();
        $input = $request->all();
        if ($request->file('image') != null) {
            $image = explode('/', $request->image->store('files'))[1];
            $input['image'] = $image;
        }
        $product = \App\ProductType::create($input);
        return redirect()->back()->with('success', "Sub Product added Successfully !");
    }

    public function expiredProducts()
    {

        $products = Product::all();

        foreach ($products as $product) {
            if ($product->expires_on != null) {
                $now = Carbon::now();
                $expire = Carbon::make($product->expires_on);
                $notify_date = $now->addDays($product->signal);
                if ($expire->lt($notify_date)) {
                    $business = Business::findOrFail($product->shop_id);
                    $user_ids = DB::table('business_users')->where('business_id', $product->shop_id)->pluck('user_id');
                    $users = User::whereIn('id', $user_ids)->get();
                    foreach ($users as $user) {
                        $user->notify(new ProductExpired($product, $business, $user));
                    }
                }
            }
        }
    }

    public function minProducts()
    {
        $products = Product::all();

        foreach ($products as $index => $product) {
            $quantity = $product->C_quantity();
            if ($product->min != null && $product->min >= $quantity) {
                $user_ids = DB::table('business_users')->where('business_id', $product->shop_id)->pluck('user_id');
                $users = User::whereIn('id', $user_ids)->get();
                $business = Business::findOrFail($product->shop_id);

                foreach ($users as $user) {
                    $user->notify(new ProductFinish($product, $business, $user, $quantity));
                }
            }
        }
    }
}
