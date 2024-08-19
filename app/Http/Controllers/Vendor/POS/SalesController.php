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
use App\Transactions;
use Carbon\Carbon;
use DateTime;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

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
        $search = [
            'q' => null,
            'limit' => 20,
            'to' => Carbon::now(),
            'from' => Carbon::now()->subWeek(),
        ];

        $businessId = get_b();
        $sales = Business::find($businessId)->sales();
        $salesAgents = Business::find($businessId)->sales()
            ->where('type', 'NORMAL')
            ->join('users', 'sales.agent_id', '=', 'users.id')
            ->select('users.*')
            ->distinct()
            ->get();

        // Condition for Searching
        if ($request->get('q')) {
            $search['q'] = $request->get('q');
            $sales = $sales->with(['user', 'products'])
                ->where('type', 'NORMAL')
                ->where(function ($query) use ($search) {
                    $columns = ['client_name', 'amount'];
                    foreach ($columns as $column) {
                        $query->orWhere($column, 'LIKE', '%' . $search['q'] . '%');
                    }
                    $query->orWhereHas('products', function ($q) use ($search) {
                        $q->where('name', 'like', '%' . $search['q'] . '%');
                    });

                    $agentName = $search['q'];
                    $nameParts = explode(' ', $agentName);
                    $firstName = $nameParts[0];
                    $lastName = isset($nameParts[1]) ? $nameParts[1] : '';

                    if ($firstName && $lastName) {
                        $query->orWhereHas('user', function ($q) use ($firstName, $lastName) {
                            $q->where('first_name', 'like', '%' . $firstName . '%')
                                ->where('last_name', 'like', '%' . $lastName . '%');
                        });
                    } elseif ($firstName) {
                        $query->orWhereHas('user', function ($q) use ($firstName) {
                            $q->where('first_name', 'like', '%' . $firstName . '%');
                        });
                    } elseif ($lastName) {
                        $query->orWhereHas('user', function ($q) use ($lastName) {
                            $q->where('last_name', 'like', '%' . $lastName . '%');
                        });
                    } else {
                        $query->orWhereHas('user', function ($q) use ($agentName) {
                            $q->where('first_name', 'like', '%' . $agentName . '%')
                                ->orWhere('last_name', 'like', '%' . $agentName . '%');
                        });
                    }

                    $query->orWhereHas('user', function ($q) use ($search) {
                        $q->where('first_name', 'like', '%' . $search['q'] . '%')
                            ->orWhere('last_name', 'like', '%' . $search['q'] . '%');
                    });
                });
        }

        // Date picker
        if ($request->get('from')) {
            $search['from'] = $request->get('from');
            $sales = $sales->where('updated_at', '>=', Carbon::make($search['from']));
        }

        if ($request->get('to')) {
            $search['to'] = $request->get('to');
            $sales = $sales->where('updated_at', '<=', Carbon::make($search['to'])->addDay());
        }

        if ($request->filled('agent_name')) {
            $search['agent_name'] = $request->input('agent_name');
            $sales = $sales->where('agent_id', $search['agent_name']);
        }

        if ($request->get('limit')) {
            $search['limit'] = $request->get('limit');
            Session::put('per_page', $request->limit);
        } else {
            if (!empty(Session::get('per_page'))) {
                $search['limit'] = Session::get('per_page');
            }
        }

        // check onboarding status for purchase
        $onboard = \DB::table('onboarding')->where('business_id', $businessId)->where('type', 'sale')->first();
        $data['onboardStatus'] = $onboard ? $onboard->dontShow : 0;

        $data['agents'] = $salesAgents;
        $data['search'] = $search;
        $data['title'] = ucwords(__('general.All Sales from ')) . Carbon::make($search['from'])->format('d M, Y')
            . ' to ' . Carbon::make($search['to'])->format('d M, Y');
        $data['sales'] = $sales->where('type', 'NORMAL')->orderBy('updated_at', 'DESC')->paginate($search['limit']);

        return view('vendor.shop.sales.index')->with($data);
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
                    'logged_by' => \Auth::user()->id,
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

    public function create()
    {
        $data['title'] = 'Create new Sales';
        $data['debt'] = null;
        $data['sale'] = null;
        $data['sales_item'] = null;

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
