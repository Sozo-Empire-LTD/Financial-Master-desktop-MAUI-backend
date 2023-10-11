<?php

namespace App\Http\Controllers\Vendor\POS;

use App\Business;
use App\Customer;
use App\Debt;
use App\Http\Controllers\Controller;
use App\Product;
use App\Purchase;
use App\Sales;
use App\SalesProduct;
use App\Transactions;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Intervention\Image\ImageManagerStatic as Image;
use DateTime;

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
            'from' => Carbon::now()->subWeek()
        ];
        $sales = Business::find(get_b())->sales();

        if ($request->get('q')) {
            $search['q'] = $request->get('q');
<<<<<<< HEAD
            $search[''] = $request->get('');
            $sales = $sales->with(['user', 'products'])
                ->where('type', 'NORMAL')
                ->where(function ($query) use ($search) {
=======
            //            $sales  = $sales->with('products')
//                ->whereHas('products', function($q) use ($search) {
//                $q->where('name', 'like', '%' . $search['q'] . '%')
//                    ->orWhere('client_name', $search['q']);
//            });
            $sales = $sales->with('products')
                ->where('type', 'NORMAL')
                ->where(function ($query) use ($search) {

>>>>>>> 7bf892a (Fixed search by category, quantity, and price to display in alphabetical order of product name.)
                    $columns = ['client_name', 'amount'];
                    foreach ($columns as $column) {
                        $query->orWhere($column, 'LIKE', '%' . $search['q'] . '%');
                    }
                    $query->orWhereHas('products', function ($q) use ($search) {
                        $q->where('name', 'like', '%' . $search['q'] . '%');
                    });
                })
                ->orWhereHas('user', function ($q) use ($search) {
                    $q->where('first_name', 'like', '%' . $search['q'] . '%')
                        ->orWhere('last_name', 'like', '%' . $search['q'] . '%');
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

        if ($request->get('limit')) {
            $search['limit'] = $request->get('limit');
            Session::put('per_page', $request->limit);
        } else {
            if (!empty(Session::get('per_page'))) {
                $search['limit'] = Session::get('per_page');
            }
        }
        $data['search'] = $search;
<<<<<<< HEAD
        $data['title'] = ucwords(__("general.All Sales from ")) . Carbon::make($search['from'])->format('d M, Y')
            . " to " . Carbon::make($search['to'])->format('d M, Y');
=======
        $data['title'] = "All Sales from " . Carbon::make($search['from'])->toDayDateTimeString()
            . " to " . Carbon::make($search['to'])->toDayDateTimeString();
>>>>>>> 7bf892a (Fixed search by category, quantity, and price to display in alphabetical order of product name.)
        $data['sales'] = $sales->where('type', 'NORMAL')->orderBy('updated_at', 'DESC')->paginate($search['limit']);
        return view('vendor.shop.sales.index')->with($data);
    }

    public function store(Request $request)
    {
        if ($request->payed > $request->amount) {
            return redirect()->back()->with('error', "Sorry Amount Payed cannot be more than Total amount");
        }
        $this->validate($request, [
            'date' => 'nullable',
            'name' => 'nullable',
            'data' => 'required',
        ]);
        $percentage = null;
        $customer = null;
        $debt = null;
        if ($request->customer) {
            $customer = json_decode($request->customer);
            $customer = Customer::findOrFail($customer->id);
            if ($customer->percentage == null) {
                $percentage = (int) $request->payed * 100 / $request->amount;
            } else
                $percentage = (int) $customer->percentage;

        } elseif ($request->payed != null || $request->payed != '') {
            $percentage = (int) $request->payed * 100 / $request->amount;
            $customer = Customer::create([
                'name' => $request->name,
                'business_id' => get_b()
            ]);
        }
        if (count(json_decode($request->data)) == 0) {
            return redirect()->back()->with('error', "Add at list one product to cart");
        }
        try {
            \DB::beginTransaction();
<<<<<<< HEAD
            $date = new DateTime();
            $slug = \Hash::make($request->name . $date->format('Y-m-d H:i:s'));
            $sale = new Sales();
            $sale->slug = str_replace("/", "", $slug);
            $sale->shop_id = get_b();
            $sale->status = "Paid";
=======
            $date = new \DateTime();
            $slug = \Hash::make($request->name . $date->format('Y-m-d H:i:s'));
            $sale = new \App\Sales();
            $sale->slug = str_replace("/", "", $slug);
            $sale->shop_id = get_b();
>>>>>>> 7bf892a (Fixed search by category, quantity, and price to display in alphabetical order of product name.)
            $sale->agent_id = \Auth::user()->id;
            $sale->amount = 0;
            if ($request->name) {
                $sale->client_name = $request->name;
            }

            if ($request->date) {
                $sale->created_at = $request->date . " 00:00:00";
<<<<<<< HEAD
            }
            if ($request->date) {
                $sale->updated_at = $request->date . " 00:00:00";
=======
>>>>>>> 7bf892a (Fixed search by category, quantity, and price to display in alphabetical order of product name.)
            }

            $sale->save();

            $sales_item = json_decode($request->data);
            $total = 0;
            foreach ($sales_item as $d) {
<<<<<<< HEAD
                $pProduct = new SalesProduct();
=======
                $pProduct = new \App\SalesProduct();
>>>>>>> 7bf892a (Fixed search by category, quantity, and price to display in alphabetical order of product name.)
                $pProduct->sales_id = $sale->id;
                $pProduct->product_id = $d->id;
                $pProduct->quantity = $d->quantity;
                $pProduct->percentage = $percentage;
                if ($request->date) {
<<<<<<< HEAD
                    $pProduct->created_at = $request->date;
                }
                if ($d->quantity > Product::find($d->id)->C_quantity()) {
=======
                    $pProduct->created_at = $request->date . " 00:00:00";
                }
                if ($d->quantity > \App\Product::find($d->id)->C_quantity()) {
>>>>>>> 7bf892a (Fixed search by category, quantity, and price to display in alphabetical order of product name.)
                    return redirect()->back()->with('error', 'Something Went wrong, refresh page and try again');
                }
                $pProduct->price = $d->price;
                $pProduct->save();
                $total += $d->quantity * $d->price;
            }

            $sale->amount = $total;
            $sale->save();

            $transaction = [];
            $transaction['amount'] = $total;
            $transaction['business_id'] = get_b();
            $transaction['logged_by'] = \Auth::user()->id;
            $transaction['type_id'] = 1;
            $transaction['slug'] = $sale->slug;
<<<<<<< HEAD
            Transactions::create($transaction);
=======
            \App\Transactions::create($transaction);
>>>>>>> 7bf892a (Fixed search by category, quantity, and price to display in alphabetical order of product name.)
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
                    'company_id' => $customer->company_id
                ]);
            }
            \DB::commit();
            $data['debt'] = $debt;
            $data['sale'] = Sales::with(['debt.customer', 'debt.company', 'salesProduct'])->findOrFail($sale->id);
            $data['sales_item'] = $sales_item;
            $data['title'] = "Create new Sales";

<<<<<<< HEAD
            //return $data;
=======
            //            return $data;
>>>>>>> 7bf892a (Fixed search by category, quantity, and price to display in alphabetical order of product name.)
            session()->flash('success', __('code.Sales saved successfully'));
            return view('vendor.shop.sales.create')->with($data);
            return redirect()->to(route('user.shop.sales.create')->with($data));
        } catch (\Exception $e) {
            \DB::rollback();
            echo ($e);
        }
    }

    public function edit(Request $request, $slug)
    {
<<<<<<< HEAD
        $sales = Sales::whereSlug($slug)->first();
        $data['sales'] = $sales;
        $data['title'] = "Edit " . $sales->name;
        if ((\Auth::user()->hasPermissions(get_b(), 'update_sales') && $sales->created_at->isToday()) || Business::find(get_b())->isMine()) {
=======
        $sales = \App\Sales::whereSlug($slug)->first();
        $data['sales'] = $sales;
        $data['title'] = "Edit " . $sales->name;
        if ((\Auth::user()->hasPermissions(get_b(), 'update_sales') && $sales->created_at->isToday()) || \App\Business::find(get_b())->isMine()) {
>>>>>>> 7bf892a (Fixed search by category, quantity, and price to display in alphabetical order of product name.)
            return view('vendor.shop.sales.edit')->with($data);
        }
        session()->flash("error", "Not allowed to perform this action");
        $data['title'] = "Sales Details";
        return view('vendor.shop.sales.show')->with($data);

    }
    public function show(Request $request, $slug)
    {
<<<<<<< HEAD
        $sales = Sales::whereSlug($slug)->first();
=======
        $sales = \App\Sales::whereSlug($slug)->first();
>>>>>>> 7bf892a (Fixed search by category, quantity, and price to display in alphabetical order of product name.)
        $data['sales'] = $sales;
        $data['title'] = "Sales Details";
        return view('vendor.shop.sales.show')->with($data);

    }

    public function create()
    {
        $data['title'] = "Create new Sales";
        $data['debt'] = null;
        $data['sale'] = null;
        $data['sales_item'] = null;
        return view('vendor.shop.sales.create')->with($data);
        return view('vendor.shop.sales.create')->with($data);
    }

    public function update(Request $request, $slug)
    {
<<<<<<< HEAD
        $sale = Sales::whereSlug($slug)->first();
        if ((\Auth::user()->hasPermissions(get_b(), 'update_sales') && $sale->created_at->isToday()) || Business::find(get_b())->isMine()) {
=======
        $sale = \App\Sales::whereSlug($slug)->first();
        if ((\Auth::user()->hasPermissions(get_b(), 'update_sales') && $sale->created_at->isToday()) || \App\Business::find(get_b())->isMine()) {
>>>>>>> 7bf892a (Fixed search by category, quantity, and price to display in alphabetical order of product name.)
            $this->validate($request, [
                'date' => 'nullable',
                'name' => 'nullable',
                'data' => 'required',
                'amount' => 'required'
            ]);

            if (count(json_decode($request->data)) == 0) {
                return redirect()->back()->with('error', "Add at list one product to cart");
            }

            try {
                \DB::beginTransaction();
                if ($request->name) {
                    $sale->client_name = $request->name;
                }
                $sale->save();
                $data = json_decode($request->data);

                if ($request->date) {
                    $sale->created_at = $request->date . " 00:00:00";
                }

                foreach ($sale->salesProduct as $product) {
                    $product->delete();
                }
                $total = 0;
                foreach ($data as $d) {
<<<<<<< HEAD
                    $pProduct = new SalesProduct();
=======
                    $pProduct = new \App\SalesProduct();
>>>>>>> 7bf892a (Fixed search by category, quantity, and price to display in alphabetical order of product name.)
                    $pProduct->sales_id = $sale->id;
                    $pProduct->product_id = $d->id;
                    $pProduct->quantity = $d->quantity;
                    if ($request->date) {
                        $pProduct->created_at = $request->date . " 00:00:00";
                    }
<<<<<<< HEAD
                    if ($d->quantity > Product::find($d->id)->C_quantity()) {

=======
                    if ($d->quantity > \App\Product::find($d->id)->C_quantity()) {
>>>>>>> 7bf892a (Fixed search by category, quantity, and price to display in alphabetical order of product name.)
                        return redirect()->back()->with('error', 'Something Went wrong, refresh page and try again');
                    }
                    $pProduct->price = $d->price;
                    $pProduct->save();
                    $total += $d->quantity * $d->price;
                }
                $transaction = Transactions::where('slug', $slug)->first();
                $transaction->amount = $total;
                $transaction->save();

                $sale->amount = $total;
                $sale->save();

                \DB::commit();
            } catch (\Exception $e) {
                \DB::rollback();
                echo ($e);
            }
            $request->session()->flash('success', "Sales updated successfully");
        } else {
            $request->session()->flash('error', "Not permitted to perform this action");
        }
        return redirect()->to(route('user.shop.sales.show', $sale->slug));
    }

    public function destroy(Request $request, $slug)
    {
<<<<<<< HEAD
        $sale = Sales::whereSlug($slug)->first();
=======

        $sale = \App\Sales::whereSlug($slug)->first();
>>>>>>> 7bf892a (Fixed search by category, quantity, and price to display in alphabetical order of product name.)
        try {
            \DB::beginTransaction();
            if ($sale) {
                $valid = true;
                $message = "";

                foreach ($sale->salesProduct as $product) {
<<<<<<< HEAD
                    $product->delete();
=======
                    //
//                    if($product->product->C_quantity() < $product->quantity){
//                        $valid = false;
//                        $message = "Cant delete purchase, because some ".$product->product->name." has being sold already .";
//                    }else{
                    $product->delete();
                    //}
>>>>>>> 7bf892a (Fixed search by category, quantity, and price to display in alphabetical order of product name.)
                }
                if ($valid) {
                    $sale->delete();

                    session()->flash('success', "Sales deleted");
                    \DB::commit();
                } else {
                    session()->flash('error', $message);
                }

            }

<<<<<<< HEAD
        } catch (Exception $e) {
=======
        } catch (\Exception $e) {
>>>>>>> 7bf892a (Fixed search by category, quantity, and price to display in alphabetical order of product name.)
            \DB::rollback();
            session()->flash("error", "Something went wrong");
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
            ->orderBy('quantity', 'ASC')
            ->get(
                array(
                    DB::raw('product_id as id'),
                    DB::raw('SUM(quantity) as quantity'),
                    DB::raw('COUNT(*) as "number"'),
                    DB::raw('SUM(price * quantity) as "amount"')
                )
            );
        foreach ($finalSales as $sale) {
            $product = Product::findOrFail($sale->id);
            $sale->left = $product->C_quantity();
            $sale->product = $product;
        }

        $title = "Sales Table";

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
                array(
                    DB::raw('product_id as id'),
                    DB::raw('SUM(quantity) as quantity'),
                    DB::raw('COUNT(*) as "number"'),
                    DB::raw('SUM(price * quantity) as "amount"')
                )
            );

        foreach ($finalSales as $sale) {
            $product = Product::findOrFail($sale->id);
            $sale->left = $product->C_quantity();
            $sale->product = $product;
        }
        $title = "Purchase Table";

        return view('vendor.shop.purchase.purchase_table', compact(['finalSales', 'start', 'end'], 'title'));

        return $sales_id;
    }



}
