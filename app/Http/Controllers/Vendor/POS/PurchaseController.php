<?php

namespace App\Http\Controllers\Vendor\POS;

use App\Business;
use App\Helpers\CurrencyConverter;
use App\Http\Controllers\Controller;
use App\Notifications\ProductExpired;
use App\Product;
use App\ProductUnit;
use App\Purchase;
use App\PurchaseOrder;
use App\PurchaseProduct;
use App\Transactions;
use App\User;
use Carbon\Carbon;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class PurchaseController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:create_purchases', ['only' => ['create', 'store']]);
        $this->middleware('permission:see_purchases', ['only' => ['index', 'show']]);
        $this->middleware('permission:update_purchases', ['only' => ['update']]);
        $this->middleware('permission:delete_purchases', ['only' => ['delete']]);
    }

    public function index(Request $request)
    {
        $search = [
            'q' => null,
            'limit' => 20,
            'to' => Carbon::now(),
            'from' => Carbon::now()->subWeek(),
        ];

        $purchases = Business::find(get_b())->purchases();

        // Retrieve all unique sales agents
        $salesAgents = Business::find(get_b())->purchases()
        ->where('type', 'NORMAL')
        ->join('users', 'purchases.seller_id', '=', 'users.id')
        ->select('users.*')
        ->distinct()
        ->get();

        if ($request->filled('q')) {
            $search['q'] = $request->input('q');
            $purchases = $purchases->where(function ($query) use ($search) {
                $query->where('supplier', 'like', '%' . $search['q'] . '%')
                    ->orWhere('amount', 'like', '%' . $search['q'] . '%')
                    ->orWhereHas('products', function ($q) use ($search) {
                        $q->where('name', 'like', '%' . $search['q'] . '%');
                    })
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('first_name', 'like', '%' . $search['q'] . '%')
                            ->orWhere('last_name', 'like', '%' . $search['q'] . '%');
                    });
            });
        }

        if ($request->filled('from')) {
            $search['from'] = $request->input('from');
            $purchases = $purchases->where('updated_at', '>=', Carbon::parse($search['from']));
        }

        if ($request->filled('to')) {
            $search['to'] = $request->input('to');
            $purchases = $purchases->where('updated_at', '<=', Carbon::parse($search['to'])->addDay());
        }

        if ($request->filled('agent_name')) {
            $search['agent_name'] = $request->input('agent_name');
            $purchases = $purchases->where('seller_id', $search['agent_name']);
        }

        if ($request->filled('limit')) {
            $search['limit'] = $request->input('limit');
            Session::put('per_page', $request->limit);
        } else {
            if (!empty(Session::get('per_page'))) {
                $search['limit'] = Session::get('per_page');
            }
        }

        // Pagination
        $purchases = $purchases->where('type', 'NORMAL')
            ->where('shop_id', get_b())
            ->orderBy('updated_at', 'DESC')
            ->paginate($search['limit']);

        $data['agents'] = $salesAgents;
        $data['search'] = $search;
        $data['title'] = ucwords(__('general.All Purchases from ')) . Carbon::parse($search['from'])->format('d M, Y') . ' to '
            . Carbon::parse($search['to'])->format('d M, Y');

        $data['purchases'] = $purchases;

        // check onboarding status for purchase
        $onboard = \DB::table('onboarding')->where('business_id', get_b())->where('type', 'purchase')->first();
        $data['onboardStatus'] = $onboard ? $onboard->dontShow : 0;

        return view('vendor.shop.purchase.index', $data);
    }

    public function getPurchaseRecords(Request $request, $business_id)
    {

            $businessId = $business_id;
           
            // --- Data Validation (Recommended for APIs) ---
        // Although not in the original function, adding validation is a best practice for APIs.
        $request->validate([
            'q' => 'nullable|string|max:255',
            'limit' => 'nullable|integer|min:1|max:100',
            'from' => 'nullable|date',
            'to' => 'nullable|date',
            'agent_name' => 'nullable|integer', // Assuming agent_name is the user ID
        ]);

        // --- Search & Filtering ---
        $search = [
            'q' => $request->input('q', ''),
            'limit' => $request->input('limit', 20), // Use default value if not provided
            'from' => $request->input('from'),
            'to' => $request->input('to'),
            'agent_name' => $request->input('agent_name'),
        ];

        $purchasesQuery = Business::find($businessId)->purchases();

        // Apply search query filter
        if ($search['q']) {
            $purchasesQuery->where(function ($query) use ($search) {
                $query->where('supplier', 'like', '%' . $search['q'] . '%')
                    ->orWhere('amount', 'like', '%' . $search['q'] . '%')
                    ->orWhereHas('products', function ($q) use ($search) {
                        $q->where('name', 'like', '%' . $search['q'] . '%');
                    })
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('first_name', 'like', '%' . $search['q'] . '%')
                            ->orWhere('last_name', 'like', '%' . $search['q'] . '%');
                    });
            });
        }

        // Apply date filters
        if ($search['from']) {
            $purchasesQuery->where('updated_at', '>=', Carbon::parse($search['from']));
        }

        if ($search['to']) {
            $purchasesQuery->where('updated_at', '<=', Carbon::parse($search['to'])->endOfDay());
        }

        // Apply agent filter
        if ($search['agent_name']) {
            $purchasesQuery->where('seller_id', $search['agent_name']);
        }

        // --- Final Query Execution ---
        // Fetch and paginate the results. The 'paginate' method structures the data perfectly for an API.
        $purchases = $purchasesQuery->where('type', 'NORMAL')
            ->where('shop_id', $businessId)
            ->with('user', 'products') // Eager load relationships for efficient querying
            ->orderBy('updated_at', 'DESC')
            ->get();
            // ->paginate($search['limit']);

        // --- Additional Data ---
        // Retrieve all unique sales agents (could be a separate endpoint for better performance)
        $salesAgents = Business::find($businessId)->purchases()
            ->where('type', 'NORMAL')
            ->join('users', 'purchases.seller_id', '=', 'users.id')
            ->select('users.id', 'users.first_name', 'users.last_name') // Select only necessary fields
            ->distinct()
            ->get();
            
        // Check onboarding status for purchase
        $onboard = DB::table('onboarding')->where('business_id', $businessId)->where('type', 'purchase')->first();
        $onboardStatus = $onboard ? (bool) $onboard->dontShow : false;

        $title = ucwords(__('general.All Purchases from ')) . Carbon::parse($search['from'])->format('d M, Y') . ' to '
            . Carbon::parse($search['to'])->format('d M, Y');
        // --- API Response ---
        // Instead of returning a view, we return a structured JSON response.
        return response()->json([
            'success' => true,
            'message' => 'Purchases retrieved successfully.',
            'title' => $title,
            'data' => [
                'purchases' => $purchases,
                'meta' => [
                    'agents' => $salesAgents,
                    'onboarding_status' => $onboardStatus,
                    'search_filters' => $search // Return the applied filters to the client
                ]
            ]
        ]);
    }

    public function getPurchaseDetails(Request $request, $slug)
    {
         $purchase = Purchase::whereSlug($slug)->first();

    
        if ($purchase) {

            $PurchaseProducts = $purchase->purchaseProduct->map(function ($product) {
                return array_merge(
                    $product->toArray(),
                    [
                        'product_name' => optional($product->product)->name,
                    ]
                );
            });

            $data = [
                'purchases' => $purchase,
                'business_name' => $purchase->business->name,
                'business_address' => $purchase->business->address,
                'business_phone' => $purchase->business->phone,
                'client_name' => $purchase->client_name,
                'business_logo' => $purchase->business->logo,
                'agent_first_name' => ucwords($purchase->user->first_name),
                'agent_last_name' => ucwords($purchase->user->last_name),
                'PurchaseProducts'=>$PurchaseProducts,
            ];

            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'Purchase details retrieved successfully',
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Purchase not found',
            ], 404);
        }
    }

    public function store(Request $request)
    {
        
        /* If You Edit please edit PurchaseOrder Purchase Thank */
        $this->validate($request, [
            'date' => 'nullable',
            'name' => 'nullable',
            'data' => 'required',
            'submission_token' => 'required|unique:submissions,token',
            'image_receipt' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // 2MB max file size
        ]);

        if (count(json_decode($request->data)) == 0) {
            return redirect()->back()->with('error', 'Add at list one product to cart');
        }
        try {
            DB::beginTransaction();
            $date = new DateTime();
            $slug = Hash::make($request->name . $date->format('Y-m-d H:i:s'));
            $purchase = new Purchase();
            $purchase->slug = str_replace('/', '', $slug);
            $purchase->shop_id = get_b();
            $purchase->seller_id = Auth::user()->id;
            $purchase->amount = 0;
           
            if ($request->hasFile('image_receipt')) {
                $image = $request->file('image_receipt')->store('files', 'public'); // Stores in the public storage
                $purchase->image = basename($image); // Store only the filename or use the full path as needed
            }
            
            if ($request->date) {
                $purchase->created_at = $request->date . ' 00:00:00';
            }

            if ($request->date) {
                $purchase->updated_at = $request->date . ' 00:00:00';
            }
            $purchase->save();

            $data = json_decode($request->data);
            $total = 0;
            foreach ($data as $d) {
                $unit = ProductUnit::where('product_id', $d->id)->first(); // Fetch unit within loop

                $adjusted_quantity = $d->quantity;
                if ($unit) {
                    switch ($unit->base_unit) {
                        case 'box':
                            $adjusted_quantity /= $unit->box_unit;
                            break;
                        case 'kg':
                            $adjusted_quantity /= $unit->kg_unit;
                            break;
                        case 'pcs':
                            $adjusted_quantity /= $unit->pcs_unit;
                            break;
                    }
                }
                $pProduct = new PurchaseProduct();
                $pProduct->purchase_id = $purchase->id;
                $pProduct->product_id = $d->id;
                $pProduct->quantity = $adjusted_quantity;
                $pProduct->base_unit = ProductUnit::where('product_id', $d->id)->value('base_unit');
                $pProduct->kg_unit = ProductUnit::where('product_id', $d->id)->value('kg_unit');
                $pProduct->box_unit = ProductUnit::where('product_id', $d->id)->value('box_unit');
                $pProduct->pcs_unit = ProductUnit::where('product_id', $d->id)->value('pcs_unit');
                $pProduct->expires_on = $d->expires_on;

                $pProduct->price = CurrencyConverter::invert($d->cost_price);
                if ($request->date) {
                    $pProduct->created_at = $request->date;
                }
                $pProduct->save();
                $total += $d->quantity * CurrencyConverter::invert($d->cost_price);

            }
            $purchase->amount = $total;
            $purchase->save();

            foreach ($data as $dc) {

                $product = Product::where('id', $dc->id)->first();
                if ($product) {
                    $product->update(['price' => $dc->sale_price]);
                    $product->update(['cost_price' => $dc->cost_price]);
                }
            }

            $transaction = [];
            $transaction['amount'] = $total;
            $transaction['business_id'] = get_b();
            $transaction['logged_by'] = \Auth::user()->id;
            $transaction['type_id'] = 2;
            $transaction['slug'] = $purchase->slug;
            Transactions::create($transaction);

            DB::table('submissions')->insert([
                'token' => $request->submission_token,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            DB::commit();

            return redirect()->to(route('user.shop.purchase.index'))->with('success', 'Purchase saved successfully');
        } catch (\Exception $e) {
            DB::rollback();
            echo $e;
        }
    }

    /**
     * Store a newly created purchase via API.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function storePurchases(Request $request, $business_id)
    {
        
        $validator = Validator::make($request->all(), [
            'date' => 'nullable|date_format:Y-m-d',
            'name' => 'nullable|string|max:255',
            'data' => 'required|json',
            'submission_token' => 'required|string|unique:submissions,token',
            'image_receipt' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', 
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422); 
        }
        
        $productData = json_decode($request->data);

        if (empty($productData)) {
            return response()->json(['message' => 'The cart cannot be empty. Please add at least one product.'], 422);
        }

        DB::beginTransaction();
        try {
            $slug = Hash::make($request->name . now()->toDateTimeString());

            $purchase = new Purchase();
            $purchase->slug = str_replace('/', '', $slug);
            
            
            $purchase->seller_id = \Auth::user()->id; 

            $purchase->shop_id = $business_id;
            
            $purchase->amount = 0; 

            if ($request->hasFile('image_receipt')) {
                $path = $request->file('image_receipt')->store('purchase_receipts', 'public');
                $purchase->image = basename($path);
            }

            if ($request->date) {
                // Ensure the time component is set for consistency
                $purchase->created_at = $request->date . ' ' . now()->format('H:i:s');
                $purchase->updated_at = $request->date . ' ' . now()->format('H:i:s');
            }
            $purchase->save();

            $total = 0;
            
            $productIds = array_column($productData, 'id');
            $productUnits = ProductUnit::whereIn('product_id', $productIds)->get()->keyBy('product_id');

            foreach ($productData as $d) {
                $unit = $productUnits->get($d->id);
                $adjusted_quantity = $d->quantity;

                if ($unit) {

                    $unit_value = $unit->{$unit->base_unit . '_unit'} ?? 1;
                    if ($unit_value > 0) {
                        $adjusted_quantity /= $unit_value;
                    }
                }
                


                $costPrice = CurrencyConverter::invert($d->cost_price, $business_id);

                PurchaseProduct::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $d->id,
                    'quantity' => $adjusted_quantity,
                    'price' => $costPrice,
                    'expires_on' => $d->expires_on,
                    'base_unit' => $unit->base_unit ?? null,
                    'kg_unit' => $unit->kg_unit ?? null,
                    'box_unit' => $unit->box_unit ?? null,
                    'pcs_unit' => $unit->pcs_unit ?? null,
                    'created_at' => $request->date ? $request->date . ' ' . now()->format('H:i:s') : now(),
                ]);

                $total += $d->quantity * $costPrice;
                
                $product = Product::find($d->id);
                if ($product) {
                    $product->price = $d->sale_price;
                    $product->cost_price = $d->cost_price;
                    $product->save();
                }
            }
            
            $purchase->amount = $total;
            $purchase->save();
            
            Transactions::create([
                'amount' => $total,
                'business_id' => $business_id,
                'logged_by' => \Auth::user()->id,
                'type_id' => 2, // Expense/Purchase
                'slug' => $purchase->slug,
            ]);

            DB::table('submissions')->insert([
                'token' => $request->submission_token,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::commit();

           
            return response()->json([
                'message' => 'Purchase created successfully',
                'data' => $purchase->load('products') 
            ], 201); 

        } catch (\Exception $e) {
            DB::rollback();
            
            return response()->json([
                'message' => 'An unexpected error occurred.',
                'error' => $e->getMessage() 
            ], 500); 
        }
    }

    public function edit(Request $request, $slug)
    {
        $purchase = Purchase::whereSlug($slug)->first();
        $data['purchase'] = $purchase;
        $data['title'] = 'Edit ' . $purchase->name;
        if ((Auth::user()->hasPermissions(get_b(), 'update_purchases') && $purchase->created_at->isToday()) || Business::find(get_b())->isMine()) {
            return view('vendor.shop.purchase.edit')->with($data);
        }
        session()->flash('error', 'Not allowed to perform this action');

        return view('vendor.shop.purchase.show')->with($data);
    }

    public function show(Request $request, $slug)
    {
        $purchase = Purchase::whereSlug($slug)->first();
        $data['purchase'] = $purchase;
        $data['title'] = 'Purchases Details';

        return view('vendor.shop.purchase.show')->with($data);
    }

    public function create()
    {
        $data['title'] = 'Create new purchases';

        return view('vendor.shop.purchase.create')->with($data);
    }

    public function update(Request $request, $slug)
    {
        dd($request->all());
        $purchase = Purchase::whereSlug($slug)->first();

        // Check permissions
        if ((Auth::user()->hasPermissions(get_b(), 'update_purchases') && $purchase->created_at->isToday()) || Business::find(get_b())->isMine()) {
            $this->validate($request, [
                'date' => 'nullable',
                'name' => 'nullable',
                'data' => 'required',
            ]);

            // Check if data contains at least one product
            if (count(json_decode($request->data)) == 0) {
                return redirect()->back()->with('error', 'Add at least one product to cart');
            }

            try {
                \DB::beginTransaction();

                // Update purchase information
                if ($request->name) {
                    $purchase->supplier = $request->name;
                }

                if ($request->date) {
                    $purchase->created_at = $request->date . ' 00:00:00';
                }

                $purchase->edited_date = now();
                $purchase->save();

                // Delete existing purchase products
                foreach ($purchase->purchaseProduct as $product) {
                    $product->delete();
                }

                $data = json_decode($request->data);
                $total = 0;

                foreach ($data as $d) {
                    $product = Product::findOrFail($d->id);
                    $unit = $product->unit; // Fetch unit within loop

                    $adjusted_quantity = $d->quantity;
                    if ($unit) {
                        switch ($unit->base_unit) {
                            case 'box':
                                $adjusted_quantity /= $unit->box_unit;
                                break;
                            case 'kg':
                                $adjusted_quantity /= $unit->kg_unit;
                                break;
                            case 'pcs':
                                $adjusted_quantity /= $unit->pcs_unit;
                                break;
                        }
                    }

                    // Check if adjusted quantity is valid
                    if (a_borrow() && ($adjusted_quantity > $product->C_quantity())) {
                        return redirect()->back()->with('error', 'Quantity is greater than remaining stock');
                    }

                    // Create and save PurchaseProduct
                    $pProduct = new PurchaseProduct();
                    $pProduct->purchase_id = $purchase->id;
                    $pProduct->product_id = $d->id;
                    $pProduct->base_unit = ProductUnit::where('product_id', $d->id)->value('base_unit');
                    $pProduct->kg_unit = ProductUnit::where('product_id', $d->id)->value('kg_unit');
                    $pProduct->box_unit = ProductUnit::where('product_id', $d->id)->value('box_unit');
                    $pProduct->pcs_unit = ProductUnit::where('product_id', $d->id)->value('pcs_unit');
                    $pProduct->quantity = $adjusted_quantity; // Corrected
                    $pProduct->expires_on = $d->expires_on;
                    $pProduct->price = CurrencyConverter::invert($d->price);

                    if ($request->date) {
                        $pProduct->created_at = $request->date . ' 00:00:00';
                    }
                    $pProduct->save();

                    $total += $adjusted_quantity * CurrencyConverter::invert($d->price);
                }

                // Update transaction and purchase total
                $transaction = Transactions::where('slug', $slug)->first();
                $transaction->amount = $total;
                $transaction->save();

                $purchase->amount = $total;
                $purchase->save();

                // Update product cost prices
                foreach ($data as $dc) {
                    $product = Product::find($dc->id);
                    if ($product) {
                        $product->update(['cost_price' => $dc->price]);
                    }
                }

                \DB::commit();
                $request->session()->flash('success', 'Purchase updated successfully');
            } catch (\Exception $e) {
                \DB::rollback();
                // Log the exception or handle it appropriately
                \Log::error('Error updating purchase: ' . $e->getMessage());
                $request->session()->flash('error', 'An error occurred while updating the purchase.');
            }
        } else {
            $request->session()->flash('error', 'Not permitted to perform this action');
        }

        return redirect()->to(route('user.shop.purchase.show', $purchase->slug));
    }


    public function updatePurchase(Request $request, $business_id, $slug)
    {
        // Find the purchase or fail with a 404 Not Found error
        $purchase = Purchase::whereSlug($slug)->firstOrFail();

        // Check permissions - Fail with a 403 Forbidden error
        if (!((Auth::user()->hasPermissions(get_b(), 'update_purchases') && $purchase->created_at->isToday()) || Business::find($business_id)->isMine())) {
            return response()->json(['message' => 'You are not permitted to perform this action.'], 403);
        }

        try {
            // Validate the request data. Laravel automatically returns a 422 error on failure for API requests.
            $this->validate($request, [
                'date' => 'nullable|date_format:Y-m-d',
                'name' => 'nullable|string|max:255',
                'data' => 'required|json',
            ]);

            $data = json_decode($request->data);

            // Check if data contains at least one product - Fail with a 422 Unprocessable Entity error
            if (count($data) === 0) {
                return response()->json(['message' => 'You must add at least one product.'], 422);
            }

            DB::beginTransaction();

            // Update purchase information
            if ($request->filled('name')) {
                $purchase->supplier = $request->name;
            }

            if ($request->filled('date')) {
                $purchase->created_at = $request->date . ' 00:00:00';
            }

            $purchase->edited_date = now();
            $purchase->save();

            // Delete existing purchase products
            $purchase->purchaseProduct()->delete();

            $total = 0;

            foreach ($data as $d) {
                $product = Product::findOrFail($d->id); // Fails with 404 if a product ID is invalid
                $unit = $product->unit;

                $adjusted_quantity = $d->quantity;
                if ($unit) {
                    switch ($unit->base_unit) {
                        case 'box': $adjusted_quantity /= $unit->box_unit; break;
                        case 'kg':  $adjusted_quantity /= $unit->kg_unit; break;
                        case 'pcs': $adjusted_quantity /= $unit->pcs_unit; break;
                    }
                }

                // Check if adjusted quantity is valid
                if (a_borrow() && ($adjusted_quantity > $product->C_quantity())) {
                    DB::rollBack(); // Important to rollback before returning
                    return response()->json(['message' => 'Quantity is greater than remaining stock for product: ' . $product->name], 422);
                }

                // Create and save PurchaseProduct
                $pProduct = new PurchaseProduct();
                $pProduct->purchase_id = $purchase->id;
                $pProduct->product_id = $d->id;
                $pProduct->base_unit = ProductUnit::where('product_id', $d->id)->value('base_unit');
                $pProduct->kg_unit = ProductUnit::where('product_id', $d->id)->value('kg_unit');
                $pProduct->box_unit = ProductUnit::where('product_id', $d->id)->value('box_unit');
                $pProduct->pcs_unit = ProductUnit::where('product_id', $d->id)->value('pcs_unit');
                $pProduct->quantity = $adjusted_quantity;
                // $pProduct->expires_on = $d->expires_on;
                $pProduct->price = CurrencyConverter::invert($d->price, $business_id);

                if ($request->filled('date')) {
                    $pProduct->created_at = $request->date . ' 00:00:00';
                }
                $pProduct->save();

                $total += $adjusted_quantity * CurrencyConverter::invert($d->price, $business_id);
            }

            // Update transaction and purchase total
            $transaction = Transactions::where('slug', $slug)->first();
            if($transaction) {
                $transaction->amount = $total;
                $transaction->save();
            }

            $purchase->amount = $total;
            $purchase->save();

            // Update product cost prices
            foreach ($data as $dc) {
                Product::where('id', $dc->id)->update(['cost_price' => $dc->price]);
            }

            DB::commit();

            // Return a 200 OK success response with the updated data
            return response()->json([
                'message' => 'Purchase updated successfully.',
                'purchase' => $purchase->fresh()->load('purchaseProduct.product') // Reload the data from DB
            ], 200);

        } catch (ValidationException $e) {
            // This is handled automatically by Laravel, but can be caught for custom logic
            return response()->json(['message' => 'Invalid data provided.', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating purchase: ' . $e->getMessage());
            // Return a 500 Internal Server Error
            return response()->json(['message' => 'An unexpected error occurred.'], 500);
        }
    }

    public function destroy(Request $request, $slug)
    {
        $purchase = Purchase::whereSlug($slug)->first();
        try {
            DB::beginTransaction();
             if ($purchase) {
                $valid = true;
                $message = '';

                foreach ($purchase->purchaseProduct as $purchase_product) {
                    Log::debug('$purchase');
                    Log::debug($purchase_product->product->C_quantity());
                    Log::debug('iin between');

                    Log::debug($purchase_product->quantity);
                    if ($purchase_product->product->C_quantity() < $purchase_product->quantity) {
                        $valid = false;
                        $message = 'Cant delete purchase, because some ' . $purchase_product->product->name . ' has being sold already .';
                    } else {
                        $purchase_product->delete();
                    }
                }

                if ($valid) {
                    Log::debug('disadkadkaldk');
                    Log::debug($purchase);

                    // Find and delete the related transaction
                    $transaction = Transactions::where('slug', $purchase->slug)->first();
                    if ($transaction) {
                        $transaction->delete();
                    }

                    $purchase->delete();

                    session()->flash('success', 'Purchase deleted');
                    DB::commit();
                } else {
                    session()->flash('error', $message);
                }
            }
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('error', 'Something went wrong');
        }

        return redirect()->to(route('user.shop.purchase.index'));
    }

    public function purchaseOrder()
    {
        return redirect()->action('Vendor\POS\PurchaseOrderController@index');

        return redirect()->to(route('user.shop.purchase_order.store', ['name' => 'name']));
        Log::debug(get_b());
        $products = Product::where('shop_id', get_b())->get();
        if (count($products) == 0) {
            session()->flash('error', 'Please Add Products to this business');

            return redirect()->to(route('user.shop.products.index'));
        }
        $purchase_order = PurchaseOrder::create([
            'user_id' => Auth::id(),
            'business_id' => get_b(),
        ]);
        $final = [];
        foreach ($products as $product) {
            $quantity = $product->C_quantity();
            if ($product->min != null && $product->min >= $quantity) {
                $last_price = 0;
                $last_purchase = PurchaseProduct::where('product_id', $product->id)->latest()->first();
                if (!empty($last_purchase)) {
                    $last_price = $last_purchase->price;
                } else {
                    $last_price = $product->price;
                }
                if ($product->min - $quantity == 0) {
                    $product->quantity = 1; // put max quantity
                } else {
                    $product->quantity = $product->C_quantity();
                }
                $product->price = $last_price;
                $product->sum_price = $product->min * $last_price;

                DB::table('product_purchase_order')->insert([
                    'product_id' => $product->id,
                    'quantity' => $product->quantity,
                    'purchase_order_id' => $purchase_order->id,
                    'price' => $last_price,
                ]);
                array_push($final, $product);
            }
        }
        Session::put('purchase_order', $final);

        return redirect('/pos/stock/vendor/purchase_order');
    }

    public function expiredPurchase()
    {
        $products = Product::all();
        $now = Carbon::now();
        $yesterday = $now->subDay();
        $new_purchase_array = collect([]);

        foreach ($products as $product) {
            $purchases = $product->purchase()->latest()->get();
            $purchase_quantity = $product->total_purchases($now)->quantity;
            $purchase_quantity = $product->total_purchases($now)->quantity;
            $purchase_quantity_sum = 0;
            $product_left = $product->C_quantityDated($yesterday) + $purchase_quantity;
            $sales = $product->sale()->whereDate('updated_at', '=', $now)->get();
            $total_sales_quantity = $sales->pluck('quantity')->sum();

            foreach ($purchases as $index => $purchase) {
                $purchase_quantity_sum += $purchase->quantity;
                if ($purchase_quantity_sum >= $product_left) {
                    $purchase_last_index = $index;
                    if ($index != 0) {
                        $purchase->quantity = ($purchase->quantity + $product_left) - $purchase_quantity_sum;
                        if ($purchase->expires_on != null || !empty($purchase->expires_on)) {
                            $new_purchase_array->prepend($purchase);
                        }
                        break;
                    } else {
                        $purchase->quantity = $total_sales_quantity;
                        if ($purchase->expires_on != null || !empty($purchase->expires_on)) {
                            $new_purchase_array->prepend($purchase);
                        }
                        break;
                    }
                } elseif ($purchase->expires_on != null || !empty($purchase->expires_on)) {
                    $new_purchase_array->prepend($purchase);
                }
            }
        }

        foreach ($new_purchase_array as $purchaseProduct) {
            $product = Product::findOrFail($purchaseProduct->product_id);
            if ($purchaseProduct->expires_on != null) {
                $now = Carbon::now();
                $expire = Carbon::make($purchaseProduct->expires_on);
                $notify_date = $now->addDays($product->signal);
                if ($expire->lt($notify_date)) {
                    $business = Business::findOrFail($product->shop_id);
                    $user_ids = DB::table('business_users')->where('business_id', $product->shop_id)->pluck('user_id');
                    $users = User::whereIn('id', $user_ids)->get();
                    $purchase = Purchase::findOrFail($purchaseProduct->purchase_id);
                    foreach ($users as $user) {
                        $user->notify(new ProductExpired($product, $business, $user, $purchase, $purchaseProduct));
                    }
                }
            }
        }

        return $new_purchase_array;
    }

    // purchase onboarding
    public function onboarding(Request $request)
    {
        $business_id = get_b();
        $data = $request->json()->all();
        $onboardExits = \DB::table('onboarding')->where('business_id', get_b())->where('type', $data['type'])->first();
        if ($onboardExits != []) {
            \DB::table('onboarding')->where('business_id', get_b())->where('type', $data['type'])
                                    ->update(['dontShow' => $data['dontShow']]);
        } else {
            DB::table('onboarding')->insert([
                'business_id' => $business_id,
                'type' => $data['type'],
                'dontShow' => $data['dontShow'],
            ]);
        }
    }
}
