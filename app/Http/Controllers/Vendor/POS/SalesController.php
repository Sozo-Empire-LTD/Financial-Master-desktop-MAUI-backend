<?php

namespace App\Http\Controllers\Vendor\POS;

use App\Business;
use App\Customer;
use App\Debt;
use App\Helpers\CurrencyConverter;
use App\Http\Controllers\Controller;
use App\Product;
use App\Purchase;
use App\ProductUnit;
use App\Sales;
use App\SalesProduct;
use App\SalesService;
use App\Transactions;
use Carbon\Carbon;
use DateTime;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Auth;
use Illuminate\Support\Facades\Validator;
use Hash;

class SalesController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:create_sales', ['only' => ['create', 'store']]);
        $this->middleware('permission:see_sales', ['only' => ['index', 'show']]);
        $this->middleware('permission:update_sales', ['only' => ['update']]);
        $this->middleware('permission:delete_sales', ['only' => ['delete']]);
    }

    public function index(Request $request)
    {
        $businessId = get_b();
        $business = Business::find($businessId);

        // Initialize search parameters
        $search = [
            'q' => $request->get('q', null),
            'limit' => $request->get('limit', Session::get('per_page', 20)),
            'to' => $request->get('to') ? Carbon::make($request->get('to'))->endOfDay() : Carbon::now()->endOfDay(),
            'from' => $request->get('from') ? Carbon::make($request->get('from'))->startOfDay() : Carbon::now()->subWeek()->startOfDay(),
        ];

        // Fetch sales query builder
        $sales = $business->sales()->where('type', 'NORMAL');

        // Fetch distinct sales agents
        $salesAgents = $business->sales()
            ->where('type', 'NORMAL')
            ->join('users', 'sales.agent_id', '=', 'users.id')
            ->select('users.*')
            ->distinct()
            ->get();

        // Condition for Searching
        if ($search['q']) {
            $sales = $sales->with('products')->where(function ($query) use ($search) {
                $columns = ['client_name', 'amount'];

                foreach ($columns as $column) {
                    $query->orWhere($column, 'LIKE', '%' . $search['q'] . '%');
                }

                $query->orWhereHas('products', function ($q) use ($search) {
                    $q->where('name', 'LIKE', '%' . $search['q'] . '%');
                });

                $query->orWhereHas('user', function ($q) use ($search) {
                    $nameParts = explode(' ', $search['q']);
                    $firstName = $nameParts[0];
                    $lastName = $nameParts[1] ?? '';

                    $q->where('first_name', 'LIKE', '%' . $firstName . '%');

                    if ($lastName) {
                        $q->where('last_name', 'LIKE', '%' . $lastName . '%');
                    }
                });
            });
        }

        // Date range filtering with table-specific column names to avoid ambiguity
        $sales = $sales->whereBetween('sales.updated_at', [$search['from'], $search['to']]);

        // Filter by agent if provided
        if ($request->filled('agent_name')) {
            $sales = $sales->where('agent_id', $request->input('agent_name'));
        }

        // Save limit to session
        Session::put('per_page', $search['limit']);

        // Check onboarding status for purchase
        $onboard = \DB::table('onboarding')
            ->where('business_id', $businessId)
            ->where('type', 'sale')
            ->value('dontShow');
        $data['onboardStatus'] = $onboard ?: 0;

        // Prepare data for view
        $data['agents'] = $salesAgents;
        $data['search'] = $search;
        $data['title'] = ucwords(__('general.All Sales from ')) . Carbon::make($search['from'])->format('d M, Y')
            . ' to ' . Carbon::make($search['to'])->format('d M, Y');
        $data['sales'] = $sales->orderBy('sales.created_at', 'DESC')->paginate($search['limit']);

        return view('vendor.shop.sales.index')->with($data);
    }

    public function getSaleRecords(Request $request, $business_id)
    {
        try {
            $businessId = $business_id;
            $business = Business::findOrFail($businessId);

            // Initialize search parameters
            $search = [
                'q' => $request->get('q', null),
                'limit' => $request->get('limit', Session::get('per_page', 20)),
                'to' => $request->get('to') ? Carbon::make($request->get('to'))->endOfDay() : Carbon::now()->endOfDay(),
                'from' => $request->get('from') ? Carbon::make($request->get('from'))->startOfDay() : Carbon::now()->subWeek()->startOfDay(),
            ];

            // Fetch sales query builder
            $sales = Sales::getSales($business_id,$search['from'] ,$search['to'],$search['q']);
                    
            //   dd($sales);
            // Fetch distinct sales agents
            // $salesAgents = $business->sales()
            //     ->where('type', 'NORMAL')
            //     ->join('users', 'sales.agent_id', '=', 'users.id')
            //     // ->select('users.*')
            //     ->distinct()
            //     ->get();

            // Search filtering
            // if ($search['q']) {
            //     $sales = $sales->with('products')->where(function ($query) use ($search) {
            //         $columns = ['client_name', 'amount'];

            //         foreach ($columns as $column) {
            //             $query->orWhere($column, 'LIKE', '%' . $search['q'] . '%');
            //         }

            //         $query->orWhereHas('products', function ($q) use ($search) {
            //             $q->where('name', 'LIKE', '%' . $search['q'] . '%');
            //         });

            //         $query->orWhereHas('user', function ($q) use ($search) {
            //             $nameParts = explode(' ', $search['q']);
            //             $firstName = $nameParts[0];
            //             $lastName = $nameParts[1] ?? '';

            //             $q->where('first_name', 'LIKE', '%' . $firstName . '%');

            //             if ($lastName) {
            //                 $q->where('last_name', 'LIKE', '%' . $lastName . '%');
            //             }
            //         });
            //     });
            // }

            // // Date range filtering
            // $sales = $sales->whereBetween('sales.updated_at', [$search['from'], $search['to']]);

            // // Filter by agent if provided
            // if ($request->filled('agent_name')) {
            //     $sales = $sales->where('agent_id', $request->input('agent_name'));
            // }

            // // Save limit to session
            // Session::put('per_page', $search['limit']);

            // Onboarding status check
            $onboard = \DB::table('onboarding')
                ->where('business_id', $businessId)
                ->where('type', 'sale')
                ->value('dontShow');

            // Paginate the results
            $paginatedSales = $sales;

            // Return JSON response
            return response()->json([
                'status' => 'success',
                'message' => 'Sales fetched successfully.',
                'data' => [
                    'sales' => $paginatedSales,
                    // 'agents' => $salesAgents,
                    'onboardStatus' => $onboard ?: 0,
                    'search' => $search,
                    'dateRangeTitle' => ucwords(__('general.All Sales from ')) . Carbon::make($search['from'])->format('d M, Y')
                        . ' to ' . Carbon::make($search['to'])->format('d M, Y'),
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getSaleProductsDetail(int $saleId)
    {
        // Retrieve sale products using the static method from the SalesProduct model.
        // It's assumed that SalesProduct::getSaleProducts($saleId) handles the database query
        // and returns a collection of sale products.
        $saleProducts = SalesProduct::getSaleProducts($saleId);

        // Check if any products were found for the given sale ID.
        if ($saleProducts->isEmpty()) {
            return response()->json([
                'status' => 'not found',
                'message' => 'No products found for the specified sale ID.',
                'data' => []
            ], 404); // Use a 404 Not Found status code
        }

        // Return a successful JSON response with the sale products data.
        return response()->json([
            'status' => 'success',
            'message' => 'Sale products fetched successfully.',
            'saleProducts' => $saleProducts,
            
        ], 200); // Use a 200 OK status code for success
    }



    public function store(Request $request)
    {
        
            if ($request->payed > $request->amount) {
                return redirect()->back()->with('error', 'Sorry Amount Payed cannot be more than Total amount');
            }

            $this->validate($request, [
                'date' => 'nullable',
                'name' => 'nullable',
                'data' => 'required',
                'submission_token' => 'required|unique:submissions,token',
            ]);

            $percentage = null;
            $customer = null;
            $debt = null;

            if ($request->customer) {
                $customer = json_decode($request->customer);
                $customer = Customer::findOrFail($customer->id);
                if ($customer->percentage == null) {
                    $percentage = (int) $request->payed * 100 / $request->amount;
                } else {
                    $percentage = (int) $customer->percentage;
                }
            } elseif ($request->payed != null || $request->payed != '') {
                $percentage = (int) $request->payed * 100 / $request->amount;
                $customer = Customer::create([
                    'name' => $request->name,
                    'business_id' => get_b(),
                ]);

            }
            $percentage = null;
            $customer = null;
            $debt = null;
            if ($request->customer) {
                $customer = json_decode($request->customer);
                $customer = Customer::findOrFail($customer->id);
                if ($customer->percentage == null) {
                    $percentage = (int) $request->payed * 100 / $request->amount;
                } else {
                    $percentage = (int) $customer->percentage;
                }
            } elseif ($request->payed != null || $request->payed != '') {
                $percentage = (int) $request->payed * 100 / $request->amount;
                $customer = Customer::create([
                    'name' => $request->name,
                    'business_id' => get_b(),
                ]);
            }

            if (count(json_decode($request->data)) == 0) {
                return redirect()->back()->with('error', 'Add at list one product to cart');
            }
            try {
                \DB::beginTransaction();
                $date = new DateTime();
                $slug = \Hash::make($request->name . $date->format('Y-m-d H:i:s'));
                $sale = new Sales();
                $sale->slug = str_replace('/', '', $slug);
                $sale->shop_id = get_b();
                $sale->status = 'Paid';
                $sale->agent_id = \Auth::user()->id;

                $sale->amount = 0;
                if ($request->name) {
                    $sale->client_name = $request->name;
                }

                if ($request->date) {
                    $sale->created_at = $request->date . ' 00:00:00';
                    $sale->updated_at = $request->date . ' 00:00:00';
                }

                Log::info($sale);

                $sale->save();

                $sales_item = json_decode($request->data);
                $total = 0;
                foreach ($sales_item as $d) {
                    $product = Product::findOrFail($d->id);
                    $unit = $product->unit; // Assuming you have a relationship set up for unit in the Product model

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

                    if (a_borrow() && ($adjusted_quantity > $product->C_quantity())) {
                        return redirect()->back()->with('error', 'Quantity is greater than remaining stock');
                    }

                    $pProduct = new SalesProduct();
                    $pProduct->sales_id = $sale->id;
                    $pProduct->product_id = $d->id;
                    $pProduct->base_unit = ProductUnit::where('product_id', $d->id)->value('base_unit');
                    $pProduct->kg_unit = ProductUnit::where('product_id', $d->id)->value('kg_unit');
                    $pProduct->box_unit = ProductUnit::where('product_id', $d->id)->value('box_unit');
                    $pProduct->pcs_unit = ProductUnit::where('product_id', $d->id)->value('pcs_unit');
                    $pProduct->quantity = $adjusted_quantity;
                    $pProduct->percentage = $percentage;
                    if ($request->date) {
                        $pProduct->created_at = $request->date;
                    }


                    $pProduct->price = CurrencyConverter::invert($d->price);
                    $pProduct->save();
                    $total += $adjusted_quantity * (CurrencyConverter::invert($d->price));
                }

                $sale->amount = $total;
                $sale->save();

                $transaction = [
                    'amount' => $total,
                    'business_id' => get_b(),
                    'logged_by' => Auth::user()->id,
                    'type_id' => 1,
                    'slug' => $sale->slug
                ];
                Transactions::create($transaction);

                if ($customer) {
                    if ($customer->percentage == null) {
                        $paid = (int) $request->payed;
                    } else {
                        $paid = $percentage / 100 * $sale->amount;
                        $paid = $total - $paid;
                    }

                    $debt = Debt::create([
                        'sale_id' => $sale->id,
                        'total' => $sale->amount,
                        'paid' => $paid,
                        'customer_id' => $customer->id,
                        'business_id' => get_b(),
                        'company_id' => $customer->company_id,
                    ]);
                }
                DB::table('submissions')->insert([
                    'token' => $request->submission_token,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                \DB::commit();
                $data['debt'] = $debt;
                $data['sale'] = Sales::with(['debt.customer', 'debt.company', 'salesProduct'])->findOrFail($sale->id);
                $data['sales_item'] = $sales_item;
                $data['title'] = 'Create new Sales';

                //return $data;
                session()->flash('success', __('code.Sales saved successfully'));

                return view('vendor.shop.sales.create')->with($data);

                return redirect()->to(route('user.shop.sales.create')->with($data));
            } catch (Exception $e) {
                \DB::rollback();
                return redirect()->back()->with('error', 'An error occurred while processing the sale.');
            }


    }

    public function createSale(Request $request, $business_id)
    {
        // dd($request->all());
        if ($request->payed > $request->amount) {
            return response()->json([
                'status' => 'error',
                'message' => 'Amount paid cannot be more than total amount'
            ], 422);
        }

        $validated = $request->validate([
            'date' => 'nullable|date',
            'name' => 'nullable|string',
            'data' => 'required|json',
            'submission_token' => 'required|unique:submissions,token',
        ]);

        $percentage = null;
        $customer = null;
        $debt = null;

        try {
            if ($request->customer) {
                $customerData = json_decode($request->customer);
                $customer = Customer::findOrFail($customerData->id);
                $percentage = $customer->percentage ?? ((int)$request->payed * 100 / $request->amount);
            } elseif (!empty($request->payed)) {
                $percentage = (int)$request->payed * 100 / $request->amount;
                $customer = Customer::create([
                    'name' => $request->name,
                    'business_id' => $business_id,
                ]);
            }

            if (count(json_decode($request->data)) == 0) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Add at least one product to cart'
                ], 422);
            }

            DB::beginTransaction();

            $slug = str_replace('/', '', Hash::make($request->name . now()));
            $sale = new Sales();
            $sale->slug = $slug;
            $sale->shop_id = $business_id;
            $sale->status = 'Paid';
            $sale->agent_id = \Auth::user()->id;
            $sale->amount = 0;

            if ($request->name) {
                $sale->client_name = $request->name;
            }

            if ($request->date) {
                $sale->created_at = $request->date . ' 00:00:00';
                $sale->updated_at = $request->date . ' 00:00:00';
            }

            $sale->save();

            $sales_item = json_decode($request->data);
            $total = 0;

            foreach ($sales_item as $d) {
                $product = Product::findOrFail($d->id);
                $unit = $product->unit;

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

                if (a_borrow() && ($adjusted_quantity > $product->C_quantity())) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Quantity is greater than remaining stock'
                    ], 422);
                }

                $pProduct = new SalesProduct();
                $pProduct->sales_id = $sale->id;
                $pProduct->product_id = $d->id;
                $pProduct->base_unit = ProductUnit::where('product_id', $d->id)->value('base_unit');
                $pProduct->kg_unit = ProductUnit::where('product_id', $d->id)->value('kg_unit');
                $pProduct->box_unit = ProductUnit::where('product_id', $d->id)->value('box_unit');
                $pProduct->pcs_unit = ProductUnit::where('product_id', $d->id)->value('pcs_unit');
                $pProduct->quantity = $adjusted_quantity;
                $pProduct->percentage = $percentage;
                if ($request->date) {
                    $pProduct->created_at = $request->date;
                }

                $pProduct->price = CurrencyConverter::invert($d->price, $business_id);
                $pProduct->save();

                $total += $adjusted_quantity * $pProduct->price;
            }

            $sale->amount = $total;
            $sale->save();

            Transactions::create([
                'amount' => $total,
                'business_id' => $business_id,
                'logged_by' => \Auth::user()->id,
                'type_id' => 1,
                'slug' => $sale->slug
            ]);

            if ($customer) {
                $paid = $customer->percentage == null
                    ? (int)$request->payed
                    : $total - ($percentage / 100 * $total);

                $debt = Debt::create([
                    'sale_id' => $sale->id,
                    'total' => $sale->amount,
                    'paid' => $paid,
                    'customer_id' => $customer->id,
                    'business_id' => $business_id,
                    'company_id' => $customer->company_id,
                ]);
            }

            DB::table('submissions')->insert([
                'token' => $request->submission_token,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Sale created successfully',
                'sale' => Sales::with(['debt.customer', 'debt.company', 'salesProduct'])->find($sale->id),
                'sales_item' => $sales_item,
                'debt' => $debt,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while processing the sale.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Accepts a synchronized Sale, its products, and transaction from an offline client.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
     public function syncOfflineSale(Request $request)
    {
        // 1. Validate the incoming data structure.
        $validator = Validator::make($request->all(), [
            'sale' => 'required|array',
            'products' => 'required|array|min:1',
            'transaction' => 'required|array',
            'sale.slug' => 'required|string|unique:sales,slug',
            'sale.shop_id' => 'required|integer|exists:business,id',
            'sale.agent_id' => 'required|integer|exists:users,id',
            'products.*.product_id' => 'required|integer|exists:products,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => 'Validation failed', 'errors' => $validator->errors()], 422);
        }

        $saleData = $request->input('sale');
        $productsData = $request->input('products');
        $transactionData = $request->input('transaction');

        // 2. Use a Database Transaction for data integrity.
        DB::beginTransaction();

        try {
            // 3. Create the main Sale record.
            $sale = Sales::create([
                'slug' => $saleData['slug'],
                'shop_id' => $saleData['shop_id'],
                'agent_id' => $saleData['agent_id'],
                'cashier_id' => $saleData['cashier_id'] ?? $saleData['agent_id'],
                'client_name' => $saleData['client_name'],
                'payment_method' => $saleData['payment_method'] ?? 'Cash',
                'amount' => $saleData['amount'],
                'status' => $saleData['status'] ?? 'Paid',
                'type' => $saleData['type'] ?? 'NORMAL',
                'created_at' => $saleData['created_at'] ?? now(),
                'updated_at' => $saleData['updated_at'] ?? now(),
            ]);

            // 4. Create the related SaleProduct records.
            foreach ($productsData as $item) {
                // dd($item['price']);
                SalesProduct::create([
                    'sales_id' => $sale->id, // Use the new server-side sale ID.
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => CurrencyConverter::invert($item['price'], $saleData['shop_id']),
                  
                    // Add other fields as needed from the $item array
                ]);

                // // Update stock for the main product.
                // $product = Product::find($item['product_id']);
                // if ($product) {
                //     $product->decrement('quantity', $item['quantity']);
                // }
            }

            // 5. Create the corresponding Transaction record.
            $transaction = Transactions::create([
                'type_id' => $transactionData['type_id'] ?? 1,
                'business_id' => $sale->shop_id,
                'logged_by' => $sale->agent_id,
                'amount' => $sale->amount,
                'slug' => $sale->slug,
                'created_at' => $sale->created_at,
            ]);

            // 6. Log the submission to prevent duplicates.
            // Submission::create(['token' => $sale->slug]);

             DB::table('submissions')->insert([
                'token' => $sale->slug,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // If everything is successful, commit the changes.
            DB::commit();

            // 7. IMPORTANT: Return the complete, newly created data.
            // Eager load the 'salesProduct' relationship to include it in the response.
            $finalSaleData = Sales::with('salesProduct')->find($sale->id);
            $saleProducts = SalesProduct::where('sales_id', $sale->id)->get();

            return response()->json([
                'status' => 'success',
                'message' => 'Offline sale synchronized successfully.',
                'data' => [
                    'sale' => $finalSaleData,
                    'saleProduct' => $saleProducts,
                    'transaction' => $transaction
                ]
            ], 201); // 201 Created

        } catch (Throwable $e) {
            // If any error occurs, undo all database changes.
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => 'An unexpected error occurred during synchronization.',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Accepts and processes an UPDATED synchronized Sale from an offline client.
     *
     * This function finds an existing sale by its slug, reverts the original
     * stock changes, deletes the old sale products, and then applies the
     * new changes as if it were a new sale.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function syncOfflineSaleUpdate(Request $request)
    {
        // 1. Validate the incoming data structure.
        $validator = Validator::make($request->all(), [
            'sale' => 'required|array',
            'products' => 'required|array|min:1',
            'transaction' => 'required|array',
            // IMPORTANT: We now check that the slug EXISTS, not that it's unique.
            'sale.slug' => 'required|string|exists:sales,slug',
            'sale.id' => 'required|integer|exists:sales,id', // Also check the server ID
            'products.*.product_id' => 'required|integer|exists:products,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => 'Validation failed', 'errors' => $validator->errors()], 422);
        }

        $saleData = $request->input('sale');
        $productsData = $request->input('products');
        $transactionData = $request->input('transaction');

        // 2. Use a Database Transaction for data integrity.
        DB::beginTransaction();

        try {
            // 3. Find the existing Sale and Transaction records.
            $sale = Sales::findOrFail($saleData['id']);
            $transaction = Transactions::where('slug', $sale->slug)->firstOrFail();

            // 4. Revert original stock quantities before applying new changes.
            // This is the most critical step for an update.
            foreach ($sale->salesProduct as $oldProduct) {
                $product = Product::find($oldProduct->product_id);
                if ($product) {
                    // Add the previously sold quantity back to the main stock.
                    $product->increment('quantity', $oldProduct->quantity);
                }
            }

            // 5. Delete the old SaleProduct records.
            // It's safer to delete and re-create than to update them one by one.
            $sale->salesProduct()->delete();

            // 6. Update the main Sale record with the new data from the client.
            $sale->update([
                'client_name' => $saleData['client_name'],
                'payment_method' => $saleData['payment_method'] ?? $sale->payment_method,
                'amount' => $saleData['amount'],
                'status' => $saleData['status'] ?? $sale->status,
                'updated_at' => $saleData['updated_at'] ?? now(),
            ]);

            // 7. Create the new SaleProduct records and deduct new stock.
            foreach ($productsData as $item) {
                SalesProduct::create([
                    'sales_id' => $sale->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    // Add other fields as needed
                ]);

                // Deduct the new quantity from the main stock.
                $product = Product::find($item['product_id']);
                if ($product) {
                    $product->decrement('quantity', $item['quantity']);
                }
            }

            // 8. Update the corresponding Transaction record.
            $transaction->update([
                'amount' => $sale->amount,
                'updated_at' => $sale->updated_at,
            ]);

            // If everything is successful, commit the changes.
            DB::commit();

            // 9. Return the complete, updated data.
            $finalSaleData = Sales::with('salesProduct')->find($sale->id);

            return response()->json([
                'status' => 'success',
                'message' => 'Offline sale updated and synchronized successfully.',
                'data' => [
                    'sale' => $finalSaleData,
                    'transaction' => $transaction
                ]
            ], 200); // 200 OK for updates

        } catch (Throwable $e) {
            // If any error occurs, undo all database changes.
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => 'An unexpected error occurred during the update synchronization.',
                'error' => $e->getMessage()
            ], 500);
        }
    }



    public function edit(Request $request, $slug)
    {
        $sales = Sales::whereSlug($slug)->first();
        $data['sales'] = $sales;
        $data['title'] = 'Edit ' . $sales->name;
        if ((\Auth::user()->hasPermissions(get_b(), 'update_sales') && $sales->created_at->isToday()) || Business::find(get_b())->isMine()) {
            return view('vendor.shop.sales.edit')->with($data);
        }
        session()->flash('error', 'Not allowed to perform this action');
        $data['title'] = 'Sales Details';

        return view('vendor.shop.sales.show')->with($data);
    }


    public function show(Request $request, $slug)
    {
        $sales = Sales::whereSlug($slug)->first();
        $data['sales'] = $sales;
        $data['title'] = 'Sales Details';

        return view('vendor.shop.sales.show')->with($data);
    }

    public function getSaleDetails(Request $request, $slug)
    {
        $sales = Sales::whereSlug($slug)->first();

    
        if ($sales) {

            $salesProducts = $sales->salesProduct->map(function ($product) {
                return array_merge(
                    $product->toArray(),
                    [
                        'product_name' => optional($product->product)->name,
                    ]
                );
            });

            $data = [
                'sales' => $sales,
                'business_name' => $sales->business->name,
                'business_address' => $sales->business->address,
                'business_phone' => $sales->business->phone,
                'client_name' => $sales->client_name,
                'business_logo' => $sales->business->logo,
                'agent_first_name' => ucwords($sales->user->first_name),
                'agent_last_name' => ucwords($sales->user->last_name),
                'sales_products' => $salesProducts,
            ];

            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'Sales details retrieved successfully',
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Sale not found',
            ], 404);
        }
    }

    public function create()
    {
        $data['title'] = 'Create new Sales';
        $data['debt'] = null;
        $data['sale'] = null;
        $data['sales_item'] = null;

        $data['customers'] = \App\Business::find(get_b())->customers();

        return view('vendor.shop.sales.create')->with($data);
    }

    public function update(Request $request, $slug)
    {
        
        $sale = Sales::whereSlug($slug)->first();

        if ((\Auth::user()->hasPermissions(get_b(), 'update_sales') && $sale->created_at->isToday()) || Business::find(get_b())->isMine()) {
            $this->validate($request, [
                'date' => 'nullable|date',
                'name' => 'nullable|string',
                'data' => 'required|json',
                'amount' => 'required|numeric',
            ]);

            $data = json_decode($request->data);

            if (count($data) == 0) {
                return redirect()->back()->with('error', 'Add at least one product to cart');
            }

            try {
                \DB::beginTransaction();

                if ($request->name) {
                    $sale->client_name = $request->name;
                }

                if ($request->date) {
                    $sale->created_at = $request->date . ' 00:00:00';
                }

                $sale->edited_date = now();
                $sale->save();

                // Delete existing products
                foreach ($sale->salesProduct as $product) {
                    $product->delete();
                }

                $total = 0;

                foreach ($data as $d) {
                    $product = Product::findOrFail($d->id);
                    $unit = $product->unit; // Fetch unit within loop or define properly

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

                    if (a_borrow() && ($adjusted_quantity > $product->C_quantity())) {
                        return redirect()->back()->with('error', 'Quantity is greater than remaining stock');
                    }

                    if ($d->quantity > $product->C_quantity()) {
                        return redirect()->back()->with('error', 'Something went wrong, refresh page and try again');
                    }

                    $pProduct = new SalesProduct();
                    $pProduct->sales_id = $sale->id;
                    $pProduct->product_id = $d->id;
                    $pProduct->base_unit = ProductUnit::where('product_id', $d->id)->value('base_unit');
                    $pProduct->kg_unit = ProductUnit::where('product_id', $d->id)->value('kg_unit');
                    $pProduct->box_unit = ProductUnit::where('product_id', $d->id)->value('box_unit');
                    $pProduct->pcs_unit = ProductUnit::where('product_id', $d->id)->value('pcs_unit');
                    $pProduct->quantity = $adjusted_quantity;
                    if ($request->date) {
                        $pProduct->created_at = $request->date . ' 00:00:00';
                    }
                    $pProduct->price = CurrencyConverter::invert($d->price);
                    $pProduct->save();

                    $total += $adjusted_quantity * $pProduct->price;
                }

                $transaction = Transactions::where('slug', $slug)->first();
                if ($transaction) {
                    $transaction->amount = $total;
                    $transaction->save();
                }

                $sale->amount = $total;
                $sale->save();

                \DB::commit();
                $request->session()->flash('success', 'Sales updated successfully');
            } catch (Exception $e) {
                \DB::rollback();
                Log::error('Error updating sale: ' . $e->getMessage());
                $request->session()->flash('error', 'An error occurred while updating the sales record.');
            }
        } else {
            $request->session()->flash('error', 'Not permitted to perform this action');
        }

        return redirect()->route('user.shop.sales.show', $sale->slug);
    }

    public function updateSale(Request $request, $businessId, $slug)
    {
       
      $sale = Sales::whereSlug($slug)->first();
      
           
        if (!$sale) {
            return response()->json([
                'message' => 'Sale not found!!!.'
            ], 404);
        }

        // Assuming get_b() and a_borrow() are globally accessible helper functions or defined elsewhere.
        // Also assuming CurrencyConverter is accessible.

        if ((\Auth::user()->hasPermissions($businessId, 'update_sales') && $sale->created_at->isToday()) || Business::find($businessId)->isMine()) {
            try {
                $this->validate($request, [
                    'date' => 'nullable|date',
                    'name' => 'nullable|string',
                    'data' => 'required|json',
                    'amount' => 'required|numeric',
                ]);
            } catch (\Illuminate\Validation\ValidationException $e) {
                return response()->json([
                    'message' => 'Validation failed',
                    'errors' => $e->errors()
                ], 422);
            }

            $data = json_decode($request->data);

            if (count($data) == 0) {
                return response()->json([
                    'message' => 'Add at least one product to cart'
                ], 400);
            }

            try {
                DB::beginTransaction();

                if ($request->name) {
                    $sale->client_name = $request->name;
                }

                if ($request->date) {
                    $sale->created_at = $request->date . ' 00:00:00';
                }

                $sale->edited_date = now();
                $sale->save();

                // Delete existing products
                foreach ($sale->salesProduct as $product) {
                    $product->delete();
                }

                $total = 0;

                foreach ($data as $d) {
                    $product = Product::find($d->id);

                    if (!$product) {
                        DB::rollback();
                        return response()->json([
                            'message' => 'Product with ID ' . $d->id . ' not found.'
                        ], 404);
                    }

                    $unit = $product->unit;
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

                    if (a_borrow() && ($adjusted_quantity > $product->C_quantity())) {
                        DB::rollback();
                        return response()->json([
                            'message' => 'Quantity for product ' . $product->name . ' is greater than remaining stock.'
                        ], 400);
                    }
                    
                    if ($d->quantity > $product->C_quantity()) {
                        DB::rollback();
                        return response()->json([
                            'message' => 'Something went wrong with product ' . $product->name . ', refresh page and try again.'
                        ], 400);
                    }


                    $pProduct = new SalesProduct();
                    $pProduct->sales_id = $sale->id;
                    $pProduct->product_id = $d->id;
                    // It's generally better to eager load or pass the unit relationship
                    // rather than querying in a loop if possible.
                    $pProduct->base_unit = ProductUnit::where('product_id', $d->id)->value('base_unit');
                    $pProduct->kg_unit = ProductUnit::where('product_id', $d->id)->value('kg_unit');
                    $pProduct->box_unit = ProductUnit::where('product_id', $d->id)->value('box_unit');
                    $pProduct->pcs_unit = ProductUnit::where('product_id', $d->id)->value('pcs_unit');
                    $pProduct->quantity = $adjusted_quantity;
                    if ($request->date) {
                        $pProduct->created_at = $request->date . ' 00:00:00';
                    }
                    $pProduct->price = CurrencyConverter::invert($d->price, $businessId);
                    $pProduct->save();

                    $total += $adjusted_quantity * $pProduct->price;
                }

                $transaction = Transactions::where('slug', $slug)->first();
                if ($transaction) {
                    $transaction->amount = $total;
                    $transaction->save();
                }

                $sale->amount = $total;
                $sale->save();

                DB::commit();

                return response()->json([
                    'message' => 'Sale updated successfully',
                    'sale' => $sale->fresh()->load('salesProduct') // Optionally return the updated sale data
                ], 200);

            } catch (Exception $e) {
                DB::rollback();
                Log::error('Error updating sale: ' . $e->getMessage());
                return response()->json([
                    'message' => 'An error occurred while updating the sales record.',
                    'error' => $e->getMessage() // Only for debugging, remove in production
                ], 500);
            }
        } else {
            return response()->json([
                'message' => 'Not permitted to perform this action'
            ], 403); // Forbidden
        }
    }

    public function updateserv(Request $request, $slug)
    {
        // Validate the incoming request
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|string|email|max:255',
            'date' => 'required|date',
            'amount' => 'required|numeric',
            'data' => 'required|json',  // This is the cart data stored as JSON
        ]);

        // Find the sale by slug
        $sale = Sales::where('slug', $slug)->firstOrFail();

        // Update the sale's main details
        $sale->client_name = $validatedData['name'];
        if (isset($validatedData['email'])) {
            $sale->client_email = $validatedData['email'];
        }
        $sale->created_at = $validatedData['date'];


        $sale->save();

        // Process the sales services (cart data)
        $cartData = json_decode($validatedData['data'], true);

        // Get existing service IDs
        $existingServiceIds = SalesService::where('sales_id', $sale->id)->pluck('service_id')->toArray();

        // Array to store new service IDs
        $updatedServiceIds = [];

        // Loop through each service in the cart
        foreach ($cartData as $item) {
            // Add service ID to updated list
            $updatedServiceIds[] = $item['id'];

            // Update or create the service
            $salesService = SalesService::updateOrCreate(
                [
                    'sales_id' => $sale->id,
                    'service_id' => $item['id'],
                ],
                [
                    'service_plan_id' => $item['salePId'], // Use the selected service plan
                    'location' => $item['salePLocation'],
                    'duration' => $item['salePDuration'],
                    'price' => $item['price'],
                    'start_date' => $item['startDate'],
                    'end_date' => $item['endDate'],
                    'duration_value' => $item['salePDuring']
                ]
            );
        }

        // Remove services not present in the updated cart
        SalesService::where('sales_id', $sale->id)
            ->whereNotIn('service_id', $updatedServiceIds)
            ->delete();

        // Recalculate total amount
        $totalAmount = SalesService::where('sales_id', $sale->id)->sum('price');
        $sale->sale_discount = $request->discount;
        $sale->amount = $totalAmount - $request->discount;

        $sale->save();

        return redirect()->route('user.shop.sales.show', $sale->slug)
            ->with('success', __('Sale updated successfully.'));
    }



    public function destroy(Request $request, $slug)
    {
        $sale = Sales::whereSlug($slug)->first();
        try {
            \DB::beginTransaction();
            if ($sale) {
                $valid = true;
                $message = '';

                // Delete related SalesProduct records
                foreach ($sale->salesProduct as $product) {
                    $product->delete();
                }

                if ($valid) {
                    // Find and delete the related transaction
                    $transaction = Transactions::where('slug', $sale->slug)->first();
                    if ($transaction) {
                        $transaction->delete();
                    }

                    // Delete the sale record
                    $sale->delete();

                    session()->flash('success', 'Sales deleted');
                    \DB::commit();
                } else {
                    session()->flash('error', $message);
                }
            }
        } catch (Exception $e) {
            \DB::rollback();
            session()->flash('error', 'Something went wrong');
        }

        return redirect()->to(route('user.shop.sales.index'));
    }

    public function topSales(Request $request)
    {
        $now = Carbon::now();
        $today = Carbon::now()->format('Y-m-d');
        $end = $now->format('Y-m-d');
        $start = $now->subMonth();
        $start = $start->format('Y-m-d');
        $sales = Sales::where('shop_id', get_b())->get();
        $sales_id = $sales->pluck('id');
        if ($request->start) {
            $start = $request->start;
        }
        if ($request->end) {
            $end = $request->end;
        }
        $search['from'] = $request->get('from');
        $finalSales = DB::table('sales_product')
            ->whereIn('sales_id', $sales_id)
            ->whereDate('updated_at', '>=', Carbon::make($start))
            ->whereDate('updated_at', '<=', Carbon::make($end))
            ->groupBy('product_id')
            ->orderBy('quantity', 'DESC')
            ->get(
                [
                    DB::raw('product_id as id'),
                    DB::raw('SUM(quantity) as quantity'),
                    DB::raw('COUNT(*) as "number"'),
                    DB::raw('SUM(price * quantity) as "amount"'),
                ]
            );
        foreach ($finalSales as $sale) {
            $product = Product::findOrFail($sale->id);
            $sale->left = $product->C_quantity();
            $sale->product = $product;
        }

        $title = 'Sales Table';

        return view('vendor.shop.sales.sales_table', compact(['finalSales', 'start', 'end'], 'title'));

        return $sales_id;
    }

    public function topPurchase(Request $request)
    {
        $now = Carbon::now();
        $today = Carbon::now()->format('Y-m-d');
        $end = $now->format('Y-m-d');
        $start = $now->subMonth();
        $start = $start->format('Y-m-d');
        $purchases = Purchase::where('shop_id', get_b())->get();
        $sales_id = $purchases->pluck('id');
        if ($request->start) {
            $start = $request->start;
        }
        if ($request->end) {
            $end = $request->end;
        }
        $search['from'] = $request->get('from');

        $purchase_ids = $purchases->pluck('id');
        $finalSales = DB::table('purchase_product')
            ->whereIn('purchase_id', $purchase_ids)
            ->whereDate('updated_at', '>=', Carbon::make($start))
            ->whereDate('updated_at', '<=', Carbon::make($end))
            ->groupBy('product_id')
            ->orderBy('number', 'DESC')
            ->get(
                [
                    DB::raw('product_id as id'),
                    DB::raw('SUM(quantity) as quantity'),
                    DB::raw('COUNT(*) as "number"'),
                    DB::raw('SUM(price * quantity) as "amount"'),
                ]
            );

        foreach ($finalSales as $sale) {
            $product = Product::findOrFail($sale->id);
            $sale->left = $product->C_quantity();
            $sale->product = $product;
        }
        $title = 'Purchase Table';

        return view('vendor.shop.purchase.purchase_table', compact(['finalSales', 'start', 'end'], 'title'));

        return $sales_id;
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
