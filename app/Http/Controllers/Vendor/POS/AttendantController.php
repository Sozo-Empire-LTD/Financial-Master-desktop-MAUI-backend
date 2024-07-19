<?php

namespace App\Http\Controllers\Vendor\POS;

use App\Business;
use App\Customer;
use App\Debt;
use App\Helpers\CurrencyConverter;
use App\Http\Controllers\Controller;
use App\Product;
use App\Purchase;
use App\Sales;
use App\SalesProduct;
use App\Transactions;
use Carbon\Carbon;
use DateTime;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AttendantController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:create_attendant', ['only' => ['create', 'store']]);
        $this->middleware('permission:see_attendant', ['only' => ['index', 'show', 'create', 'store']]);
        $this->middleware('permission:update_attendant', ['only' => ['update']]);
        $this->middleware('permission:delete_attendant', ['only' => ['delete']]);
    }

    public function index(Request $request)
    {
        $search = [
            'q' => null,
            'limit' => 20,
            'to' => Carbon::now(),
            'from' => Carbon::now()->subWeek(),
        ];

        $sales = Business::find(get_b())->sales();
        $salesAgents = Business::find(get_b())->sales()
            ->where('type', 'NORMAL')
            ->join('users', 'sales.agent_id', '=', 'users.id')
            ->select('users.*')
            ->distinct()
            ->get();

        if ($request->get('q')) {
            $search['q'] = $request->get('q');
            $search[''] = $request->get('');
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

                    // Search by agent name using agent_id
                    $agentName = $search['q'];

                    // Split the input into separate first and last names
                    $nameParts = explode(' ', $agentName);
                    $firstName = $nameParts[0];
                    $lastName = isset($nameParts[1]) ? $nameParts[1] : '';

                    // Search by both first and last names
                    if ($firstName && $lastName) {
                        $query->orWhereHas('user', function ($q) use ($firstName, $lastName) {
                            $q->where('first_name', 'like', '%' . $firstName . '%')
                                ->where('last_name', 'like', '%' . $lastName . '%');
                        });
                    }
                    // Search by first name only
                    elseif ($firstName) {
                        $query->orWhereHas('user', function ($q) use ($firstName) {
                            $q->where('first_name', 'like', '%' . $firstName . '%');
                        });
                    }
                    // Search by last name only
                    elseif ($lastName) {
                        $query->orWhereHas('user', function ($q) use ($lastName) {
                            $q->where('last_name', 'like', '%' . $lastName . '%');
                        });
                    } else {
                        $query->orWhereHas('user', function ($q) use ($agentName) {
                            $q->where('first_name', 'like', '%' . $agentName . '%')
                                ->orWhere('last_name', 'like', '%' . $agentName . '%');
                        })
                            ->orWhereHas('user', function ($q) use ($search) {
                                $q->whereIn('id', function ($query) use ($search) {
                                    $agentName = $search['q'];
                                    $query->select('id')
                                        ->from('users')
                                        ->where('first_name', 'like', '%' . $agentName . '%')
                                        ->orWhere('last_name', 'like', '%' . $agentName . '%');
                                });
                            });
                    }

                    // Search by Client Name using first or last name
                    $query->orWhereHas('user', function ($q) use ($search) {
                        $q->where('first_name', 'like', '%' . $search['q'] . '%')
                            ->orWhere('last_name', 'like', '%' . $search['q'] . '%');
                    });
                });
        }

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

        $status = session('status', 'Paid'); // Retrieve the status from session or default to 'Paid'
        $sales = $sales->where('status', $status);

        $data['agents'] = $salesAgents;
        $data['search'] = $search;
        $data['title'] = ucwords(__('general.All Sales from ')) . Carbon::make($search['from'])->format('d M, Y')
            . ' to ' . Carbon::make($search['to'])->format('d M, Y');
        $data['sales'] = $sales->where('type', 'NORMAL')->orderBy('updated_at', 'DESC')->paginate($search['limit']);

        return view('vendor.shop.attendant.index')->with($data);
    }

    public function toggleStatus()
    {
        $currentStatus = session('status', 'Paid');
        $newStatus = $currentStatus === 'Paid' ? 'Denied' : 'Paid';
        session(['status' => $newStatus]);

        return response()->json(['status' => $newStatus]);
    }

    public function store(Request $request)
    {
        // Validate the request
        $this->validate($request, [
            'date' => 'nullable',
            'name' => 'nullable',
            'data' => 'required',
            'submission_token' => 'required|unique:submissions,token',
        ]);

        $isTokenUnique = DB::table('submissions')->where('token', $request->submission_token)->doesntExist();

        if (!$isTokenUnique) {
            return redirect()->route('user.shop.attendant.index')->with('error', 'Submission token is not unique. Please try again.');
        }

        // Check if the amount paid is valid
        if ($request->payed > $request->amount) {
            return redirect()->back()->with('error', 'Sorry Amount Payed cannot be more than Total amount');
        }

        // Initialize variables
        $percentage = null;
        $customer = null;
        $debt = null;

        // Handle customer data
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

        // Check if there are products in the cart
        if (count(json_decode($request->data)) == 0) {
            return redirect()->back()->with('error', 'Add at list one product to cart');
        }

        try {
            DB::beginTransaction();

            // Create a unique slug
            $date = new DateTime();
            $slug = Hash::make($request->name . $date->format('Y-m-d H:i:s'));
            $sale = new Sales();
            $sale->slug = str_replace('/', '', $slug);
            $sale->shop_id = get_b();
            $sale->status = 'Awaiting Approval';
            $sale->agent_id = Auth::user()->id;
            $sale->amount = 0;

            // Set client name and date
            if ($request->name) {
                $sale->client_name = $request->name;
            }
            if ($request->date) {
                $sale->created_at = $request->date . ' 00:00:00';
            }
            if ($request->date) {
                $sale->updated_at = $request->date . ' 00:00:00';
            }

            $sale->save();

            // Process each sales item
            $sales_item = json_decode($request->data);
            $total = 0;
            foreach ($sales_item as $d) {
                $pProduct = new SalesProduct();
                $pProduct->sales_id = $sale->id;
                $pProduct->product_id = $d->id;
                $pProduct->quantity = $d->quantity;
                $pProduct->percentage = $percentage;
                if ($request->date) {
                    $pProduct->created_at = $request->date;
                }

                if (a_borrow() && ($d->quantity > Product::find($d->id)->C_quantity())) {
                    return redirect()->back()->with('error', 'Something Went wrong, refresh page and try again');
                }

                $pProduct->price = CurrencyConverter::invert($d->price);
                $pProduct->save();
                $total += $d->quantity * (CurrencyConverter::invert($d->price));
            }

            $sale->amount = $total;
            $sale->save();

            // Create a transaction record
            $transaction = [];
            $transaction['amount'] = $total;
            $transaction['business_id'] = get_b();
            $transaction['logged_by'] = Auth::user()->id;
            $transaction['type_id'] = 1;
            $transaction['slug'] = $sale->slug;
            Transactions::create($transaction);

            // Handle debt if customer exists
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

            // Save the submission token to prevent re-use
            DB::table('submissions')->insert([
                'token' => $request->submission_token,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::commit();

            // Prepare data for the view
            $data['debt'] = $debt;
            $data['sale'] = Sales::with(['debt.customer', 'debt.company', 'salesProduct'])->findOrFail($sale->id);
            $data['sales_item'] = $sales_item;
            $data['title'] = 'Create new Sales';

            session()->flash('success', __('code.Sales saved successfully'));

            return view('vendor.shop.attendant.create')->with($data);

            // Redirect to the create route with data
            return redirect()->to(route('user.shop.attendant.create')->with($data));
        } catch (Exception $e) {
            DB::rollback();

            return redirect()->back()->with('error', 'An error occurred while saving the record.');
        }
    }

    public function edit(Request $request, $slug)
    {
        $sales = Sales::whereSlug($slug)->first();
        $data['sales'] = $sales;
        $data['title'] = 'Edit ' . $sales->name;
        if ((\Auth::user()->hasPermissions(get_b(), 'update_attendant') && $sales->created_at->isToday()) || Business::find(get_b())->isMine()) {
            return view('vendor.shop.attendant.edit')->with($data);
        }
        session()->flash('error', 'Not allowed to perform this action');
        $data['title'] = 'Sales Details';

        return view('vendor.shop.attendant.show')->with($data);
    }

    public function show(Request $request, $slug)
    {
        $sales = Sales::whereSlug($slug)->first();
        $data['sales'] = $sales;
        $data['title'] = 'Sales Details';

        return view('vendor.shop.attendant.show')->with($data);
    }

    public function create()
    {
        $data['title'] = 'Create new Sales';
        $data['debt'] = null;
        $data['sale'] = null;
        $data['sales_item'] = null;

        return view('vendor.shop.attendant.create')->with($data);
        // return view('vendor.shop.attendant.create')->with($data);
    }

    public function toggleStats(Request $request)
    {
        $currentStatus = session('status', 'Paid');
        $newStatus = ($currentStatus === 'Paid') ? 'Denied' : 'Paid';
        session(['status' => $newStatus]);

        return response()->json(['newStatus' => $newStatus]);
    }

    public function update(Request $request, $slug)
    {
        $sale = Sales::whereSlug($slug)->first();

        if ((\Auth::user()->hasPermissions(get_b(), 'update_attendant') && $sale->created_at->isToday()) || Business::find(get_b())->isMine()) {
            $this->validate($request, [
                'date' => 'nullable',
                'name' => 'nullable',
                'data' => 'required',
                'amount' => 'required',
            ]);

            if (count(json_decode($request->data)) == 0) {
                return redirect()->back()->with('error', 'Add at list one product to cart');
            }

            try {
                DB::beginTransaction();
                if ($request->name) {
                    $sale->client_name = $request->name;
                }
                $sale->save();
                $data = json_decode($request->data);

                if ($request->date) {
                    $sale->created_at = $request->date . ' 00:00:00';
                }

                foreach ($sale->salesProduct as $product) {
                    $product->delete();
                }
                $total = 0;
                foreach ($data as $d) {
                    $pProduct = new SalesProduct();
                    $pProduct->sales_id = $sale->id;
                    $pProduct->product_id = $d->id;
                    $pProduct->quantity = $d->quantity;
                    if ($request->date) {
                        $pProduct->created_at = $request->date . ' 00:00:00';
                    }
                    if ($d->quantity > Product::find($d->id)->C_quantity()) {
                        return redirect()->back()->with('error', 'Something Went wrong, refresh page and try again');
                    }
                    $pProduct->price = CurrencyConverter::invert($d->price);
                    $pProduct->save();
                    $total += $d->quantity * (CurrencyConverter::invert($d->price));
                }
                $transaction = Transactions::where('slug', $slug)->first();
                $transaction->amount = $total;
                $transaction->save();

                $sale->amount = $total;
                $sale->save();

                \DB::commit();
            } catch (Exception $e) {
                \DB::rollback();
                echo $e;
            }
            $request->session()->flash('success', 'Sales updated successfully');
        } else {
            $request->session()->flash('error', 'Not permitted to perform this action');
        }

        return redirect()->to(route('user.shop.attendant.show', $sale->slug));
    }

    public function destroy(Request $request, $slug)
    {
        $sale = Sales::whereSlug($slug)->first();
        try {
            DB::beginTransaction();
            if ($sale) {
                $valid = true;
                $message = '';

                foreach ($sale->salesProduct as $product) {
                    $product->delete();
                }
                if ($valid) {
                    $sale->delete();

                    session()->flash('success', 'Sales deleted');
                    \DB::commit();
                } else {
                    session()->flash('error', $message);
                }
            }
        } catch (Exception $e) {
            DB::rollback();
            session()->flash('error', 'Something went wrong');
        }

        return redirect()->to(route('user.shop.attendant.index'));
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
            ->orderBy('quantity', 'ASC')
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

        return view('vendor.shop.attendant.sales_table', compact(['finalSales', 'start', 'end'], 'title'));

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
}
