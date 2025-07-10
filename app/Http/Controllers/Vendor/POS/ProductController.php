<?php

namespace App\Http\Controllers\Vendor\POS;

use App\Business;
use App\Category;
use App\Helpers\CurrencyConverter;
use App\Http\Controllers\Controller;
use App\Imports\ProductImport;
use App\Notifications\ProductExpired;
use App\Notifications\ProductFinish;
use App\Product;
use App\ProductUnit;
use App\Purchase;
use App\PurchaseProduct;
use App\User;
use Carbon\Carbon;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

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
        'sort' => 'All',
    ];

    /**
     * Summary of index.
     * @param Request $request
     * @return \Illuminate\View\View|mixed
     */
    public function index(Request $request)
    {

        $search = $this->search;

        $catA = Category::where('business_id', get_b())
        ->where('type', 'location')
        ->get(['id', 'name']);

        $catB = Product::where('shop_id', get_b())
            ->whereNotNull('location') // Ensure location is not null
            ->get(['id', 'location']);

        $locationCategories = collect();

        // Add unique categories from $catA
        foreach ($catA as $cataa) {
            // Ensure no duplicate categories by name
            if (!$locationCategories->contains('name', $cataa->name)) {
                $locationCategories->push((object) [
                    'id' => $cataa->id,
                    'name' => $cataa->name,
                ]);
            }
        }

        // Add unique locations from $catB
        foreach ($catB as $catbb) {
            // Ensure no duplicate locations by name
            if (!$locationCategories->contains('name', $catbb->location)) {
                $locationCategories->push((object) [
                    'id' => $catbb->id,
                    'name' => $catbb->location,
                ]);
            }
        }

        // Optionally, deduplicate by name after both loops (if any duplicates still exist)
        $locationCategories = $locationCategories->unique('name');

        // Pass the combined data to the view
        $data['locationCategories'] = $locationCategories;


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
                            $query->where('products.price', '=', $search['q']);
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
        // if ($request->get('location')) {
        //     $search['location'] = $request->get('location');
        //     $com = Category::find($request->get('location'));

        //     if ($com){
        //         $filteredProductsQuery = $filteredProductsQuery->where('location', $com->name);
        //     }else{
        //         $filteredProductsQuery = $filteredProductsQuery->where('location', $search['location']);
        //     }

        // }
        // Step 3: Filter by location
        if ($request->get('location')) {
            $search['location'] = $request->get('location');

            // Find the location name from $locationCategories based on the selected id
            $selectedLocation = $locationCategories->firstWhere('id', $request->get('location'));

            if ($selectedLocation) {
                // Use the 'name' from the found location (either from Category or Product location)
                $filteredProductsQuery = $filteredProductsQuery->where('location', $selectedLocation->name);
            } else {
                // If no matching location is found, do nothing or handle as needed
                $com = Category::find($request->get('location'));
                $filteredProductsQuery = $filteredProductsQuery->where('location', $com->name);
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

        $data['title'] = 'Products';
        $data['products'] = $filteredProductsQuery->paginate($search['limit']);
        $data['locations'] = Product::where('shop_id', get_b())->pluck('location')->unique();
        $data['search'] = $search;
        $data['categories'] = $categories;

        return view('vendor.shop.product.index')->with($data);
    }

    public function getProducts(Request $request, $businessId)
    {
        // if($request->wantsJson())
        // {
           try {
               $locationCategories = collect();

               // Fetch location-based categories
               $catA = Category::where('business_id', $businessId)
                   ->where('type', 'location')
                   ->get(['id', 'name']);

               // Fetch product locations
               $catB = Product::where('shop_id', $businessId)
                   ->whereNotNull('location')
                   ->get(['id', 'location']);

               // Add unique categories from $catA
               foreach ($catA as $cataa) {
                   if (!$locationCategories->contains('name', $cataa->name)) {
                       $locationCategories->push([
                           'id' => $cataa->id,
                           'name' => $cataa->name,
                       ]);
                   }
               }

               // Add unique locations from $catB
               foreach ($catB as $catbb) {
                   if (!$locationCategories->contains('name', $catbb->location)) {
                       $locationCategories->push([
                           'id' => $catbb->id,
                           'name' => $catbb->location,
                       ]);
                   }
               }

               // Remove duplicates (if any)
               $locationCategories = $locationCategories->unique('name')->values();

               // Fetch business products with sales data
               $baseProductsQuery = Business::find($businessId)->products()
                   ->leftJoin('sales_product', 'products.id', '=', 'sales_product.product_id')
                   ->selectRaw('products.*, COALESCE(SUM(sales_product.quantity), 0) AS total')
                   ->with('category')
                   ->with('unit')
                   ->groupBy('products.id');

               // Apply search filters
               if ($request->has('q')) {
                   $searchQuery = $request->get('q');

                   $baseProductsQuery->where(function ($query) use ($searchQuery) {
                       $query->where('products.name', 'like', '%' . $searchQuery . '%')
                           ->orWhere('products.description', 'like', '%' . $searchQuery . '%')
                           ->orWhereHas('category', function ($categoryQuery) use ($searchQuery) {
                               $categoryQuery->where('name', 'like', '%' . $searchQuery . '%');
                           });
                   });
               }

                // Step 3: Filter by location
            if ($request->get('location')) 
            {
                $search['location'] = $request->get('location');

                // Find the location name from $locationCategories based on the selected id
                $selectedLocation = $locationCategories->firstWhere('id', $request->get('location'));
                // dd($selectedLocation );
                if ($selectedLocation) {
                    // Use the 'name' from the found location (either from Category or Product location)
                    $baseProductsQuery = $baseProductsQuery->where('location', $selectedLocation['name']);
                } 
            }


               // Apply category filter if provided
               if ($request->has('category_id')) {
                 if($request->get('category_id') == 0)
                 {
                    $baseProductsQuery = $baseProductsQuery;
                 }
                 else
                 {
                    $categoryId = $request->get('category_id');
                   $baseProductsQuery->where('products.category_id', $categoryId);
                 }
                   
               }

               // Apply sorting if specified
               if ($request->has('sort')) {
                   $sortType = $request->get('sort');

                   switch ($sortType) {
                       case 'price_asc':
                           $baseProductsQuery->orderBy('products.price', 'asc');
                           break;
                       case 'price_desc':
                           $baseProductsQuery->orderBy('products.price', 'desc');
                           break;
                       case 'quantity_desc':
                           $baseProductsQuery->orderBy('total', 'desc'); // Sort by sales quantity
                           break;
                       default: // Default sorting by product name
                           $baseProductsQuery->orderBy('products.name', 'asc');
                           break;
                   }
               }

               // Execute query and get paginated products
               $perPage = $request->get('per_page', 1000); // Default items per page is 10
               $products = $baseProductsQuery->paginate($perPage);

               // Get all categories for filtering options
               $categories = Category::where('business_id', $businessId)->get();

               // Return JSON response
               return response()->json([
                   'success' => true,
                   'message' => 'Data retrieved successfully',
                   'filters' => [
                       'search_query' => $request->get('q', null),
                       'selected_category' => $request->get('category_id', null),
                       'sort_by' => $request->get('sort', 'name'),
                   ],
                   'data' => [
                       'locationCategories' => $locationCategories,
                       'categories' => $categories,
                       'products' => $products->items(), // Return only the current page items
                       'pagination' => [
                           'total' => $products->total(),
                           'per_page' => $products->perPage(),
                           'current_page' => $products->currentPage(),
                           'last_page' => $products->lastPage(),
                           'from' => $products->firstItem(),
                           'to' => $products->lastItem(),
                       ],
                   ]
               ], 200);

           } catch (\Exception $e) {
               return response()->json([
                   'success' => false,
                   'message' => 'Something went wrong!',
                   'error' => $e->getMessage(),
               ], 500);
        //    }
        }
        //end of api response

    }





    /**
     * Summary of store.
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse|mixed
     */
    public function store(Request $request)
    {
        set_time_limit(0);

        try {
            DB::beginTransaction();

            // Fetching current product count
            $current_product = Product::where('shop_id', get_b())->count();
            $business_max = Business::findOrFail(get_b())->max_product;

            if ($request->action == 1) {
                $file = $request->file('file');

                // File Details
                $extension = $file->getClientOriginalExtension();
                $filename = 'Products.' . $extension;

                // Valid File Extensions
                $valid_extension = ['csv', 'xls', 'xlsx'];

                if (in_array(strtolower($extension), $valid_extension)) {
                    $collection = Excel::toArray(new ProductImport(), $file);

                    // Move file to storage
                    $file->move(storage_path('app/files'), $filename);

                    // Check if max products exceeded
                    if ((count($collection) + $current_product) >= $business_max) {
                        $request->session()->flash('error', __('code.Max Product Exceeded'));
                        return redirect()->back()->withInput();
                    }

                    $skippedProducts = []; // Array to store skipped products


                    foreach ($collection[0] as $product) {
                        $price = $product['cost_price'] ?? $product['price'];

                        // Check for duplicate product name
                        $existingProduct = Product::where('name', $product['name'])
                                ->where('shop_id', get_b())
                                ->first();

                            if ($existingProduct) {
                                $skippedProducts[] = $product['name']; // Add the skipped product name to the array
                                continue; // Skip to the next product
                            }

                        $date = new DateTime();
                        $slug = Hash::make($product['name'] . $date->format('Y-m-d H:i:s'));

                        // Create product
                        $products = Product::create([
                            'name' => $product['name'],
                            'price' => round($product['price'], 2),
                            'cost_price' => round($product['cost_price'], 2),
                            'category_id' => getCategory($product['category_id']),
                            'shop_id' => get_b(),
                            'description' => $product['description'],
                            'slug' => str_replace('/', '', $slug),
                            'logged_by' => Auth::user()->id,
                            'image' => $product['image'],
                            'code' => $product['code'],
                            'min' => $product['min'] ?? 0,
                            'signal' => $product['signal'],
                            'max' => $product['max'] ?? 1,
                            'location' => $product['location'],
                            'created_at' => $request->date . ' 00:00:00',
                        ]);

                        // Create product unit
                        ProductUnit::create([
                            'product_id' => $products->id,
                            'base_unit' => $request->filled('base_unit') ? $request->base_unit : 'pcs',
                            'pcs_unit' => $request->filled('pcs_unit') ? $request->pcs_unit : 1,
                            'kg_unit' => $request->filled('kg_unit') ? $request->kg_unit : 1,
                            'box_unit' => $request->filled('box_unit') ? $request->box_unit : 1,
                        ]);

                        // Handle purchase
                        if ($product['quantity'] > 0) {
                            $purchase = new Purchase();
                            $purchase->slug = str_replace('/', '', Hash::make($request->name . $date->format('Y-m-d H:i:s')));
                            $purchase->shop_id = get_b();
                            $purchase->seller_id = Auth::user()->id;
                            $purchase->amount = $price * $product['quantity'];
                            $purchase->supplier = 'Import Products from Template';
                            $purchase->created_at = $request->date . ' 00:00:00';
                            $purchase->save();

                            PurchaseProduct::create([
                                'purchase_id' => $purchase->id,
                                'product_id' => $products->id,
                                'expires_on' => $product['expires_on'],
                                'quantity' => $product['quantity'],
                                'price' => $price,
                                'created_at' => $request->date . ' 00:00:00',
                            ]);
                        }
                    }
                                        // After the loop or at the end of processing


                    DB::commit();
                    if (!empty($skippedProducts)) {
                        $skippedProductsList = implode(', ', $skippedProducts); // Convert array to a comma-separated string
                        session()->flash('error', "The following products already exist and were skipped: {$skippedProductsList}");

                    } else {
                        $request->session()->flash('success', 'Products imported successfully!');
                    }


                    return redirect()->to(route('user.shop.products.index'));
                } else {
                    $request->session()->flash('error', 'Invalid File Extension.');
                }
            } else {
                // Manual product creation logic (without file)

                // Check if max products exceeded
                if ($current_product >= $business_max) {
                    $request->session()->flash('error', __('code.Max Product Exceeded'));
                    return redirect()->back()->withInput();
                }

                // Check if barcode already exists
                if ($request->code) {
                    $product = Product::where('code', $request->code)->where('shop_id', get_b())->first();
                    if (!empty($product)) {
                        $request->session()->flash('error', "Bar Code Belongs to {$product->name}");
                        return redirect()->back()->withInput();
                    }
                }

                // Product name similarity check
                $products = Product::where('shop_id', get_b())->get();
                $similarProduct = null;

                foreach ($products as $existingProduct) {
                    $similarity = $this->calculateSimilarity($request->name, $existingProduct->name);
                    if ($similarity >= 70) {
                        $similarProduct = $existingProduct;
                        $similarityPercentage = $similarity;
                        break;
                    }
                }

                if ($similarProduct) {
                    // Store similar product info in session and redirect to confirmation page
                    $request->session()->put('new_product_data', $request->all());
                    $request->session()->put('similar_product', $similarProduct);
                    $request->session()->put('similarity_percentage', $similarityPercentage);

                    return redirect()->route('product.confirmprod');
                }

                // Product validation rules
                $this->validate($request, [
                    'name' => [
                        'required',
                        Rule::unique('products', 'name')
                            ->where(function ($query) {
                                return $query->where('shop_id', get_b())
                                    ->whereNull('deleted_at');
                            })
                            ->ignore($request->id),
                    ],
                    'price' => 'required',
                    'category' => 'required',
                    'description' => 'nullable',
                    'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,jpg|max:1024',
                    // ... (other validation rules)
                ]);

                // Prepare data for product creation
                $date = new DateTime();
                $slug = Hash::make($request->name . $date->format('Y-m-d H:i:s'));
                $input = $request->all();
                $input['slug'] = str_replace('/', '', $slug);
                $input['logged_by'] = Auth::user()->id;
                $input['shop_id'] = get_b();
                $input['category_id'] = $request->category;
                $input['min'] = $request->filled('min') ? $request->min : 0;
                $input['max'] = $request->filled('max') ? $request->max : 1;
                $input['location'] = $request->location;
                $input['code'] = $request->code;
                $input['signal'] = $request->signal;
                $input['price'] = CurrencyConverter::invert($request->price);
                $input['cost_price'] = CurrencyConverter::invert($request->cost_price);

                // Handle image upload
                if ($request->file('image') != null) {
                    $image = explode('/', $request->image->store('public/files'))[1];
                    $input['image'] = $image;
                }

                // Create product
                $product = Product::create($input);

                // Create product unit
                ProductUnit::create([
                    'product_id' => $product->id,
                    'base_unit' => $request->filled('base_unit') ? $request->base_unit : 'pcs',
                    'pcs_unit' => $request->filled('pcs_unit') ? $request->pcs_unit : 1,
                    'kg_unit' => $request->filled('kg_unit') ? $request->kg_unit : 1,
                    'box_unit' => $request->filled('box_unit') ? $request->box_unit : 1,
                ]);

                DB::commit();
                $request->session()->flash('success', 'Product created successfully!');
                return redirect()->to(route('user.shop.products.index'));
            }

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error creating product: " . $e->getMessage());
            $request->session()->flash('error', 'An error occurred: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    //function to store product through the endpoint api
    public function storeProduct(Request $request, $businessId)
    {

            try {
                DB::beginTransaction();

                // Check max product limit
                $current_product = Product::where('shop_id', $businessId)->count();
                $business_max = Business::findOrFail($businessId)->max_product;

                if ($current_product >= $business_max) {
                    return response()->json([
                        'message' => __('code.Max Product Exceeded')
                    ], 403);
                }

                // Check barcode uniqueness
                if ($request->code) {
                    $product = Product::where('code', $request->code)
                        ->where('shop_id', $businessId)
                        ->first();

                    if (!empty($product)) {
                        return response()->json([
                            'message' => "Bar Code Belongs to {$product->name}"
                        ], 422);
                    }
                }

                // Validate request
                $this->validate($request, [
                    'name' => [
                        'required',
                        Rule::unique('products', 'name')
                            ->where(function ($query) use ($businessId) {
                                return $query->where('shop_id', $businessId)
                                    ->whereNull('deleted_at');
                            })
                            ->ignore($request->id),
                    ],
                    'price' => 'required|numeric',
                    'cost_price' => 'required|numeric',
                    'category_id' => 'required|integer',
                    'description' => 'nullable|string',
                    'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:1024',
                    'code' => 'nullable|string',
                    'min' => 'nullable|numeric|min:0',
                    'max' => 'nullable|numeric|min:1',
                    'signal' => 'nullable|numeric',
                    'location' => 'nullable|string',
                    'base_unit' => 'nullable|string',
                    'pcs_unit' => 'nullable|numeric|min:0',
                    'kg_unit' => 'nullable|numeric|min:0',
                    'box_unit' => 'nullable|numeric|min:0',
                ]);




                    // Prepare product data
                    $date = new DateTime();
                    $slug = Hash::make($request->name . $date->format('Y-m-d H:i:s'));

                    $input = $request->all();
                    $input['slug'] = str_replace('/', '', $slug);
                    $input['logged_by'] = Auth::id();
                    $input['shop_id'] = $businessId;
                    $input['category_id'] = $request->category_id;
                    $input['min'] = $request->filled('min') ? $request->min : 0;
                    $input['max'] = $request->filled('max') ? $request->max : 1;
                    $input['price'] = CurrencyConverter::invert($request->price, $businessId);
                    $input['cost_price'] = CurrencyConverter::invert($request->cost_price, $businessId);
                    $input['image'] = $request->image;
 

                    if ($request->hasFile('image')) {
                        $image = explode('/', $request->image->store('public/files'))[1];
                        $input['image'] = $image;
                    }

                    // Create product
                    $product = Product::create($input);

                    // Create product unit
                    ProductUnit::create([
                        'product_id' => $product->id,
                        'base_unit' => $request->filled('base_unit') ? $request->base_unit : 'pcs',
                        'pcs_unit' => $request->filled('pcs_unit') ? $request->pcs_unit : 1,
                        'kg_unit' => $request->filled('kg_unit') ? $request->kg_unit : 1,
                        'box_unit' => $request->filled('box_unit') ? $request->box_unit : 1,
                    ]);

                    DB::commit();

                    return response()->json([
                        'message' => 'Product created successfully!',
                        'product' => $product
                    ], 201);


            } catch (\Exception $e) {
                DB::rollBack();
                Log::error("API Product Creation Error: " . $e->getMessage());

                return response()->json([
                    'message' => 'An error occurred while creating the product.',
                    'error' => $e->getMessage()
                ], 500);
            }


    }

    public function getProductsCategories(Request $request, $businessId)
    {
        $categories = Category::where('business_id', $businessId)->get();
        return response()->json([
            'categories' => $categories
        ]);


    }


    public function calculateSimilarity($str1, $str2)
    {
        // Normalize the strings: convert to lowercase, replace multiple spaces with a single space, and trim
        $str1 = strtolower(preg_replace('/\s+/', ' ', trim($str1)));
        $str2 = strtolower(preg_replace('/\s+/', ' ', trim($str2)));

        // Compute the Levenshtein distance
        $lev = levenshtein($str1, $str2);
        $max_len = max(strlen($str1), strlen($str2));

        // Calculate similarity percentage
        return ($max_len == 0) ? 0 : (1 - ($lev / $max_len)) * 100;
    }

    public function confirmprod(Request $request)
    {
        $newProductData = $request->session()->get('new_product_data');
        $similarProduct = $request->session()->get('similar_product');
        $similarityPercentage = $request->session()->get('similarity_percentage');

        return view('vendor.shop.product.confirm', compact('newProductData', 'similarProduct', 'similarityPercentage'));
    }

    public function handleConfirmprod(Request $request)
    {
        if ($request->input('action') == 'proceed') {
            $newProductData = $request->session()->get('new_product_data');
            $this->createProduct(new Request($newProductData)); // Call the product creation logic
            DB::commit();

            return redirect()->to(route('user.shop.products.index'))->with('success', 'Product created successfully');
        }

        // If user chooses not to proceed, redirect back with a message
        return redirect()->to(route('user.shop.products.index'))->with('warning', 'Product creation cancelled.');
    }

    public function createProduct(Request $request)
    {
        // Validate the request
        $this->validate($request, [
            'name' => [
                'required',
                Rule::unique('products', 'name')
                    ->where(function ($query) {
                        return $query->where('shop_id', get_b())
                            ->whereNull('deleted_at');
                    })
                    ->ignore($request->id),
            ],
            'price' => 'required',
            'category' => 'required',
            'pcs_unit' => 'nullable|numeric|min:0',
            'kg_unit' => 'nullable|numeric|min:0',
            'box_unit' => 'nullable|numeric|min:0',
            'description' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,jpg|max:1024',
            // ... (other validation rules)
        ]);

        // Prepare data
        $date = new DateTime();
        $slug = Hash::make($request->name . $date->format('Y-m-d H:i:s'));
        $input = $request->all();
        $input['slug'] = str_replace('/', '', $slug);
        $input['logged_by'] = Auth::user()->id;
        $input['shop_id'] = get_b();
        $input['category_id'] = $request->category;
        $input['min'] = $request->filled('min') ? $request->min : 0;
        $input['max'] = $request->filled('max') ? $request->max : 1;
        $input['location'] = $request->location;
        $input['code'] = $request->code;
        $input['signal'] = $request->signal;
        $input['price'] = CurrencyConverter::invert($request->price);
        $input['cost_price'] = CurrencyConverter::invert($request->cost_price);

        if ($request->file('image') != null) {
            $image = explode('/', $request->image->store('public/files'))[1];
            $input['image'] = $image;
        }

        // Start database transaction
        DB::beginTransaction();

        try {
            // Create product
            $product = Product::create($input);

            // Create product unit
            ProductUnit::create([
                'product_id' => $product->id,
                'base_unit' => $request->filled('base_unit') ? $request->base_unit : 'pcs',
                'pcs_unit' => $request->filled('pcs_unit') ? $request->pcs_unit : 1,
                'kg_unit' => $request->filled('kg_unit') ? $request->kg_unit : 1,
                'box_unit' => $request->filled('box_unit') ? $request->box_unit : 1,
            ]);

            // Commit transaction
            DB::commit();
        } catch (\Exception $e) {
            // Rollback transaction on error
            DB::rollback();
            throw $e; // Or handle the exception as needed
        }
    }

    public function edit(Request $request, $slug)
    {
        $data['locationCategories'] = Category::where('business_id', get_b())
        ->where('type', 'location')
        ->get();
        $data['item'] = Product::with('unit')->whereSlug($slug)->firstOrFail();
        $data['title'] = 'Edit ' . $data['item']->name;

        return view('vendor.shop.product.edit')->with($data);
    }

    public function getProductUnit($id)
    {
        $productUnit = ProductUnit::where('product_id', $id)->first();

        return response()->json([
            'unit' => $productUnit,
        ]);
    }

    /**
     * Summary of Show function.
     * @param Request $request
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
        $data['sub_title'] = $search['type'] . ' ' . 'history for ' . $product->name . ' from   ' . Carbon::make($search['from'])->format('d M, Y') . '   to   '
            . Carbon::make($search['to'])->format('d M, Y');

        $data['transactions'] = $transactions->orderBy('updated_at', 'desc')->paginate($search['limit']);

        /** Movements Start */
        // Retrieve the movements data
        $movement1 = $product->sale()->with(['sale.user'])->orderBy('updated_at', 'desc');
        $movement2 = $product->purchase()->with(['purchase.user'])->orderBy('updated_at', 'desc');
        $movement3 = $product->defect()->with(['defect.user'])->orderBy('updated_at', 'desc');

        $movement_collection = collect($movement1->get())->merge($movement2->get())->merge($movement3->get());

        // Filter and sort the movements collection based on the updated_at attribute
        $filtered_movements = $movement_collection->where('updated_at', '>=', Carbon::make($search['from']))
            ->where('updated_at', '<=', Carbon::make($search['to'])->addDay())->sortBy('created_at')
            ->sortByDesc('updated_at');

        // Re-index the movements collection
        $data['movements'] = $filtered_movements->values();
        /* Movements End */

        Log::debug($movement_collection);

        return view('vendor.shop.product.show')->with($data);
    }

     /**
     * Summary of Show function.
     * @param Request $request
     * @param mixed $slug
     * @return json product details
     */
    public function getProductDetail(Request $request, $slug)
    {
          $search = [
            'limit' => 20,
            'type' => 'sales',
            'from' => Carbon::now(),
            'to' => Carbon::now()->addDay(),
        ];

        $product = Product::whereSlug($slug)->firstOrFail(); // fail if not found findOrFail


        $product->price = (float) $product->price;
        $product->cost_price = (float) $product->cost_price;
        $product->category_id = (int) $product->category_id;
        $product->max = (int) $product->max;


        $quantityav = (int) $product->C_quantity();
        $purchases = (int)$product->purchases();
        $sale = (int)$product->sales();
        $pcs_unit = (float)$product->unit->pcs_unit;
        $kg_unit = (float)$product->unit->kg_unit;
        $box_unit = (float)$product->unit->box_unit;
        $categoryName = $product->category->name;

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

        $paginatedTransactions = $transactions->orderBy('updated_at', 'desc')->paginate($search['limit']);

        // Movements
        $movement1 = $product->sale()->with(['sale.user'])->orderBy('updated_at', 'desc');
        $movement2 = $product->purchase()->with(['purchase.user'])->orderBy('updated_at', 'desc');
        $movement3 = $product->defect()->with(['defect.user'])->orderBy('updated_at', 'desc');

        $movement_collection = collect($movement1->get())
            ->merge($movement2->get())
            ->merge($movement3->get());

        $filtered_movements = $movement_collection->where('updated_at', '>=', Carbon::make($search['from']))
            ->where('updated_at', '<=', Carbon::make($search['to'])->addDay())
            ->sortBy('created_at')
            ->sortByDesc('updated_at')
            ->values(); // reindex

        Log::debug($movement_collection);

        return response()->json([
            'product' => $product,
            'categoryName' => $categoryName,
            'quantityav' => $quantityav,
            'purchases' => $purchases,
            'sale' => $sale,
            'pcs_unit' => $pcs_unit,
            'kg_unit' => $kg_unit,
            'box_unit' => $box_unit,
            'title' => $product->name,
            'search' => $search,
            'sub_title' => $search['type'] . ' history for ' . $product->name . ' from ' .
                Carbon::make($search['from'])->format('d M, Y') . ' to ' . Carbon::make($search['to'])->format('d M, Y'),
            'transactions' => $paginatedTransactions,
            'movements' => $filtered_movements,
        ]);
    }



    /**
     * Summary of create.
     * @return \Illuminate\View\View|mixed
     */
    public function create()
    {
        $data['title'] = 'Create Product';
        $data['locationCategories'] = Category::where('business_id', get_b())
        ->where('type', 'location')
        ->get();

        return view('vendor.shop.product.create')->with($data);
    }

    public function update(Request $request, $slug)
    {

        $this->validate($request, [
            'name' => 'required',
            'description' => 'nullable',
            'category' => 'required',
            'price' => 'required|numeric',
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
        $item->price = CurrencyConverter::invert(round($request->price, 2));
        $item->cost_price = CurrencyConverter::invert(round($request->cost_price, 2));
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

        $productUnit = ProductUnit::updateOrCreate(
            ['product_id' => $item->id],
            [
                'base_unit' => $request->base_unit ?? 'pcs',
                'kg_unit' => $request->kg_unit ?? 1,
                'box_unit' => $request->box_unit ?? 1,
                'pcs_unit' => $request->pcs_unit ?? 1,
            ]
        );

        return redirect()->to(route('user.shop.products.show', $slug))->with('success', 'Product Updated Successfully !');
    }

    public function updateProduct(Request $request, $slug, $businessId)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'description' => 'nullable',
            'category_id' => 'required',
            'price' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $item = Product::whereSlug($slug)->first();
        if (!$item) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        if ($request->code) {
            $product = Product::where('code', $request->code)
                ->where('shop_id', get_b())
                ->first();

            if (!empty($product) && $product->id != $item->id) {
                return response()->json([
                    'message' => "Bar Code belongs to another product: {$product->name}",
                ], 409); // Conflict
            }
        }

        $item->name = $request->name;
        $item->price = CurrencyConverter::invert(round($request->price, 2), $businessId);
        $item->cost_price = CurrencyConverter::invert(round($request->cost_price, 2), $businessId);
        $item->description = $request->description;
        $item->category_id = $request->category_id;
        $item->min = $request->min;
        $item->max = $request->max;
        $item->location = $request->location;
        $item->code = $request->code;
        $item->signal = $request->signal;

        if ($request->file('image')) {
            $image = explode('/', $request->image->store('files'))[1];
            $item->image = $image;
        }

        $item->save();

        $productUnit = ProductUnit::updateOrCreate(
            ['product_id' => $item->id],
            [
                'base_unit' => $request->base_unit ?? 'pcs',
                'kg_unit' => $request->kg_unit ?? 1,
                'box_unit' => $request->box_unit ?? 1,
                'pcs_unit' => $request->pcs_unit ?? 1,
            ]
        );

        return response()->json([
            'message' => 'Product updated successfully',
            'product' => $item,
            'unit' => $productUnit,
        ], 200);
    }

    public function destroy(Request $request, $slug)
    {
        $item = Product::whereSlug($slug)->first();
        $user = Auth::user();

        if ($item->purchase->count() > 0 || $item->sale->count() > 0 || $item->type->count() > 0) {
            if ($user->hasPermissions(get_b(), ['delete_transactions', 'delete_products'])) {
                $item->forceDelete();
                $request->session()->flash('success', 'Product deleted successfully by admin');
            } else {
                $request->session()->flash('error', 'Can not delete this product, it has some saved transactions');
            }
        } else {
            if ($user->hasPermissions(get_b(), 'delete_products')) {
                $item->forceDelete();
                $request->session()->flash('success', 'Product deleted successfully');
            } else {
                $request->session()->flash('error', 'You do not have permission to delete this product');
            }
        }

        return redirect()->back();
    }

    public function softDelete(Request $request, $slug)
    {
        $item = Product::whereSlug($slug)->first();
        $user = Auth::user();

        if (!$item) {
            session()->flash('error', 'Product not found');

            return redirect()->back();
        }

        // Ensure that purchase, sale, and type relationships are checked properly
        $hasPurchases = $item->purchase ? $item->purchase->count() > 0 : false;
        $hasSales = $item->sale ? $item->sale->count() > 0 : false;
        $hasTypes = $item->type ? $item->type->count() > 0 : false;

        if ($hasPurchases || $hasSales || $hasTypes) {
            if ($user->hasPermissions(get_b(), ['delete_transactions', 'delete_products'])) {
                $item->delete();
                session()->flash('success', 'Product soft deleted successfully by admin');
            } else {
                session()->flash('error', 'Cannot delete this product, it has some saved transactions');
            }
        } else {
            if ($user->hasPermissions(get_b(), 'delete_products')) {
                $item->delete();
                session()->flash('success', 'Product soft deleted successfully');
            } else {
                session()->flash('error', 'You do not have permission to delete this product');
            }
        }

        return redirect()->back();
    }

    public function restoreProduct()
    {
        $trashedProducts = Product::onlyTrashed()->get();
        $data['title'] = 'Restore Products';
        $data['products'] = $trashedProducts;

        return view('vendor.shop.product.restore')->with($data);
    }

    public function restore($productId)
    {
        $allTrashedProducts = Product::onlyTrashed()->get();
        $product = $allTrashedProducts->where('id', $productId)->first();
        $product->restore();
        session()->flash('success', 'Product restored successfully');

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

        return redirect()->back()->with('success', 'Sub Product added Successfully !');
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
