<?php

namespace App\Http\Controllers\Vendor\POS;

use App\Business;
use App\Http\Controllers\Controller;
use App\Notifications\ProductExpired;
use App\Product;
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
use App\Helpers\CurrencyConverter;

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
            'from' => Carbon::now()->subWeek()
        ];
        $purchases = Business::find(get_b())->purchases();

        if ($request->get('q')) {
            $search['q'] = $request->get('q');
            $search[''] = $request->get('');
            $purchases = $purchases->with(['user', 'products'])
                ->where('type', 'NORMAL')
                ->where(function ($query) use ($search) {
                    $columns = ['supplier', 'amount'];
                    foreach ($columns as $column) {
                        $query->orWhere($column, 'LIKE', '%' . $search['q'] . '%');
                    }
                    $query->orWhereHas('products', function ($q) use ($search) {
                        $q->where('name', 'like', '%' . $search['q'] . '%');
                    });

                    // Search by agent name using agent_id
                    $Name = $search['q'];

                    // Split the input into separate first and last names
                    $nameParts = explode(' ', $Name);
                    $firstName = $nameParts[0];
                    $lastName = isset($nameParts[1]) ? $nameParts[1] : '';

                    $query->orWhereHas('user', function ($q) use ($firstName, $lastName) {
                        $q->where(function ($query) use ($firstName, $lastName) {
                            $query->where(function ($query) use ($firstName, $lastName) {
                                $query->where('first_name', 'like', '%' . $firstName . '%')
                                    ->where('last_name', 'like', '%' . $lastName . '%');
                            })
                                ->orWhere(function ($query) use ($firstName, $lastName) {
                                    $query->where('last_name', 'like', '%' . $firstName . '%')
                                        ->where('first_name', 'like', '%' . $lastName . '%');
                                });
                        });
                    });

                    $query->orWhereHas('user', function ($q) use ($firstName, $lastName) {
                        $q->whereIn('id', function ($query) use ($firstName, $lastName) {
                            $query->select('id')
                                ->from('users')
                                ->where('first_name', 'like', '%' . $firstName . '%')
                                ->orWhere('last_name', 'like', '%' . $lastName . '%');
                        });
                    });
                })

                // Search by Client Name using
                ->orWhereHas('user', function ($q) use ($search) {
                    $q->where('first_name', 'like', '%' . $search['q'] . '%')
                        ->orWhere('last_name', 'like', '%' . $search['q'] . '%');
                })->orWhere('supplier', 'LIKE', '%' . $search['q'] . '%');
        }

        if ($request->get('from')) {
            $search['from'] = $request->get('from');
            $purchases = $purchases->where('updated_at', '>=', Carbon::make($search['from']));
        }


        if ($request->get('to')) {
            $search['to'] = $request->get('to');
            $purchases = $purchases->where('updated_at', '<=', Carbon::make($search['to'])->addDay());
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
        $data['title'] = ucwords(__("general.All Purchases from ")) . Carbon::make($search['from'])->format('d M, Y') . " to "
            . Carbon::make($search['to'])->format('d M, Y');

        $data['purchases'] = $purchases->where('type', 'NORMAL')->orderBy('updated_at', 'DESC')->where('shop_id', get_b())->paginate($search['limit']);
          // check onboarding status for purchase
          $onboard = \DB::table('onboarding')->where('business_id', get_b())->where('type', 'purchase')->first();
        if ($onboard != []) {
             $data['onboardStatus'] = $onboard->dontShow;
        } else {
            $data['onboardStatus'] = 0;
        }
        return view('vendor.shop.purchase.index')->with($data);
    }

    public function store(Request $request)
    {
        /** If You Edit please edit PurchaseOrder Purchase Thank */
        $this->validate($request, [
            'date' => 'nullable',
            'name' => 'nullable',
            'data' => 'required',
        ]);

        if (count(json_decode($request->data)) == 0) {
            return redirect()->back()->with('error', "Add at list one product to cart");
        }
        try {
            DB::beginTransaction();
            $date = new DateTime();
            $slug = Hash::make($request->name . $date->format('Y-m-d H:i:s'));
            $purchase = new Purchase();
            $purchase->slug = str_replace("/", "", $slug);
            $purchase->shop_id = get_b();
            $purchase->seller_id = Auth::user()->id;
            $purchase->amount = 0;
            if ($request->name) {
                $purchase->supplier = $request->name;
            }

            if ($request->date) {
                $purchase->created_at = $request->date . " 00:00:00";
            }

            if ($request->date) {
                $purchase->updated_at = $request->date . " 00:00:00";
            }
            $purchase->save();

            $data = json_decode($request->data);
            $total = 0;
            foreach ($data as $d) {
                $pProduct = new PurchaseProduct();
                $pProduct->purchase_id = $purchase->id;
                $pProduct->product_id = $d->id;
                $pProduct->quantity = $d->quantity;
                $pProduct->expires_on = $d->expires_on;
                $pProduct->price = CurrencyConverter::invert($d->price);
                if ($request->date) {
                    $pProduct->created_at = $request->date;
                }
                $pProduct->save();
                $total += $d->quantity * CurrencyConverter::invert($d->price);
            }
            $purchase->amount = $total;
            $purchase->save();


            $transaction = [];
            $transaction['amount'] = $total;
            $transaction['business_id'] = get_b();
            $transaction['logged_by'] = \Auth::user()->id;
            $transaction['type_id'] = 2;
            $transaction['slug'] = $purchase->slug;
            Transactions::create($transaction);
            DB::commit();
            return redirect()->to(route('user.shop.purchase.index'))->with('success', "Purchase saved successfully");
        } catch (\Exception $e) {
            DB::rollback();
            echo ($e);
        }
    }

    public function edit(Request $request, $slug)
    {
        $purchase = Purchase::whereSlug($slug)->first();
        $data['purchase'] = $purchase;
        $data['title'] = "Edit " . $purchase->name;
        if ((Auth::user()->hasPermissions(get_b(), 'update_purchases') && $purchase->created_at->isToday()) || Business::find(get_b())->isMine()) {
            return view('vendor.shop.purchase.edit')->with($data);
        }
        session()->flash("error", "Not allowed to perform this action");
        return view('vendor.shop.purchase.show')->with($data);
    }
    public function show(Request $request, $slug)
    {
        $purchase = Purchase::whereSlug($slug)->first();
        $data['purchase'] = $purchase;
        $data['title'] = "Purchases Details";
        return view('vendor.shop.purchase.show')->with($data);
    }

    public function create()
    {
        $data['title'] = "Create new purchases";
        return view('vendor.shop.purchase.create')->with($data);
    }

    public function update(Request $request, $slug)
    {
        $purchase = Purchase::whereSlug($slug)->first();
        if ((Auth::user()->hasPermissions(get_b(), 'update_purchases') && $purchase->created_at->isToday()) || Business::find(get_b())->isMine()) {
            $this->validate($request, [
                'date' => 'nullable',
                'name' => 'nullable',
                'data' => 'required',
            ]);

            if (count(json_decode($request->data)) == 0) {
                return redirect()->back()->with('error', "Add at list one product to cart");
            }

            try {
                \DB::beginTransaction();
                $purchase = Purchase::whereSlug($slug)->first();
                if ($request->name) {
                    $purchase->supplier = $request->name;
                }
                $purchase->save();
                $data = json_decode($request->data);
                foreach ($purchase->purchaseProduct as $product) {
                    $product->delete();
                }

                if ($request->date) {
                    $purchase->created_at = $request->date . " 00:00:00";
                }

                $total = 0;
                foreach ($data as $d) {
                    $pProduct = new PurchaseProduct();
                    $pProduct->purchase_id = $purchase->id;
                    $pProduct->product_id = $d->id;
                    $pProduct->quantity = $d->quantity;
                    $pProduct->expires_on = $d->expires_on;
                    $pProduct->price = CurrencyConverter::invert($d->price);
                    if ($request->date) {
                        $pProduct->created_at = $request->date . " 00:00:00";
                    }
                    $pProduct->save();
                    $total += $d->quantity * (CurrencyConverter::invert($d->price));
                }

                $transaction = Transactions::where('slug', $slug)->first();
                $transaction->amount = $total;
                $transaction->save();


                $purchase->amount = $total;
                $purchase->save();
                \DB::commit();
            } catch (\Exception $e) {
                \DB::rollback();
            }
            $request->session()->flash('success', "Purchase updated successfully");
        } else {
            $request->session()->flash('error', "Not permitted to perform this action");
        }
        return redirect()->to(route('user.shop.purchase.show', $purchase->slug));
    }

    public function destroy(Request $request, $slug)
    {
        $purchase = Purchase::whereSlug($slug)->first();
        try {
            DB::beginTransaction();
            if ($purchase) {
                $valid = true;
                $message = "";

                foreach ($purchase->purchaseProduct as $purchase_product) {
                    Log::debug('$purchase');
                    Log::debug($purchase_product->product->C_quantity());
                    Log::debug('iin between');

                    Log::debug($purchase_product->quantity);
                    if ($purchase_product->product->C_quantity() < $purchase_product->quantity) {
                        $valid = false;
                        $message = "Cant delete purchase, because some " . $purchase_product->product->name . " has being sold already .";
                    } else {
                        $purchase_product->delete();
                    }
                }
                if ($valid) {
                    Log::debug('disadkadkaldk');
                    Log::debug($purchase);
                    $purchase->delete();

                    session()->flash('success', "Purchase deleted");
                    DB::commit();
                } else {
                    session()->flash('error', $message);
                }
            }
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash("error", "Something went wrong");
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
            session()->flash('error', "Please Add Products to this business");

            return redirect()->to(route('user.shop.products.index'));
        }
        $purchase_order = PurchaseOrder::create([
            'user_id' => Auth::id(),
            'business_id' => get_b()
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
