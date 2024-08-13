<?php

namespace App\Http\Controllers\Vendor\POS;

use App\Business;
use App\Category;
use App\Http\Controllers\Controller;
use App\Product;
use App\Purchase;
use App\Sales;
use App\ProductUnit;
use App\SalesProduct;
use App\Transactions;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class TransferController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:create_transfers', ['only' => ['create', 'store']]);
        $this->middleware('permission:see_transfers', ['only' => ['index', 'show']]);
        $this->middleware('permission:update_transfers', ['only' => ['update']]);
        $this->middleware('permission:delete_transfers', ['only' => ['delete']]);
    }

    public function index(Request $request)
    {
        $search = [
            'q' => null,
            'limit' => 20,
            'to' => date('Y-m-d'),
            'from' => Carbon::now()->subWeek()->format('Y-m-d'),
        ];
        $sales = Business::find(get_b())->sales()->where('type', 'TRANSFER');
        $purchases = Business::find(get_b())->purchases()->where('type', 'TRANSFER');
        //        $sales = new Collection($sales);

        $SsalesAgents = Business::find(get_b())->sales()
        ->where('type', 'TRANSFER')
        ->join('users', 'sales.agent_id', '=', 'users.id')
        ->select('users.*')
        ->distinct()
        ->get();

        $psalesAgents = Business::find(get_b())->purchases()
            ->where('type', 'TRANSFER')
            ->join('users', 'purchases.seller_id', '=', 'users.id')
            ->select('users.*')
            ->distinct()
            ->get();

        // Merge both sets of results into one variable
        $salesAgents = $SsalesAgents->merge($psalesAgents);

        if ($request->get('q')) {
            $search['q'] = $request->get('q');
            $sales = $sales->with('user')
                ->where(function ($query) use ($search) {
                    $query->where('client_name', 'like', '%' . $search['q'] . '%')
                        ->orWhereHas('user', function ($subquery) use ($search) {
                            // Split the input into separate first and last names
                            $nameParts = explode(' ', $search['q']);
                            $firstName = $nameParts[0];
                            $lastName = isset($nameParts[1]) ? $nameParts[1] : '';

                            // Search by both first and last names
                            if ($firstName && $lastName) {
                                $subquery->where('first_name', 'like', '%' . $firstName . '%')
                                    ->where('last_name', 'like', '%' . $lastName . '%');
                            }
                            // Search by first name only
                            elseif ($firstName) {
                                $subquery->where('first_name', 'like', '%' . $firstName . '%');
                            }
                            // Search by last name only
                            elseif ($lastName) {
                                $subquery->where('last_name', 'like', '%' . $lastName . '%');
                            } else {
                                $subquery->where('first_name', 'like', '%' . $search['q'] . '%')
                                    ->orWhere('last_name', 'like', '%' . $search['q'] . '%');
                            }
                        });
                });

            // Search for purchases with search by agent name and
            $purchases = $purchases->with('user')
                ->where(function ($query) use ($search) {
                    $query->where('supplier', 'like', '%' . $search['q'] . '%')
                        ->orWhereHas('user', function ($subquery) use ($search) {
                            // Split the input into separate first and last names
                            $nameParts = explode(' ', $search['q']);
                            $firstName = $nameParts[0];
                            $lastName = isset($nameParts[1]) ? $nameParts[1] : '';

                            // Search by both first and last names
                            if ($firstName && $lastName) {
                                $subquery->where('first_name', 'like', '%' . $firstName . '%')
                                    ->where('last_name', 'like', '%' . $lastName . '%');
                            }
                            // Search by first name only
                            elseif ($firstName) {
                                $subquery->where('first_name', 'like', '%' . $firstName . '%');
                            }
                            // Search by last name only
                            elseif ($lastName) {
                                $subquery->where('last_name', 'like', '%' . $lastName . '%');
                            } else {
                                $subquery->where('first_name', 'like', '%' . $search['q'] . '%')
                                    ->orWhere('last_name', 'like', '%' . $search['q'] . '%');
                            }
                        });
                });
        }

        /*
         * Pick start date function
         */
        if ($request->get('from')) {
            $search['from'] = $request->get('from');
            $sales = $sales->where('updated_at', '>=', Carbon::createFromFormat('Y-m-d', $search['from'])->format('Y-m-d'));
            $purchases = $purchases->where('updated_at', '>=', Carbon::createFromFormat('Y-m-d', $search['from'])->format('Y-m-d'));
        }

        /*
         * End date function
         */
        if ($request->get('to')) {
            $search['to'] = $request->get('to');
            $sales = $sales->where('updated_at', '<=', Carbon::createFromFormat('Y-m-d', $search['to'])->addDay()->format('Y-m-d'));
            $purchases = $purchases->where('updated_at', '<=', Carbon::createFromFormat('Y-m-d', $search['to'])->addDay()->format('Y-m-d'));
        }

        if ($request->filled('agent_name')) {
            $search['agent_name'] = $request->input('agent_name');
            $sales = $sales->where('agent_id', $search['agent_name']);
            $purchases = $purchases->where('agent_id', $search['agent_name']);
        }

        if ($request->filled('limit')) {
            $search['limit'] = $request->input('limit');
            Session::put('per_page', $request->limit);
        } else {
            if (!empty(Session::get('per_page'))) {
                $search['limit'] = Session::get('per_page');
            }
        }

        $data['agents'] = $salesAgents;
        $data['search'] = $search;
        $data['title'] = ucwords(__('general.All Transfers from ')) . Carbon::createFromFormat('Y-m-d', $search['from'])->format('d M, Y') . ' to ' . Carbon::createFromFormat('Y-m-d', $search['to'])->format('d M, Y');

        $sales = $sales->where('type', 'TRANSFER')->orderBy('updated_at', 'DESC')->get();
        $purchases = $purchases->where('type', 'TRANSFER')->orderBy('updated_at', 'DESC')->get();

        $good = [];
        foreach ($sales as $sale) {
            array_push($good, $sale);
        }
        foreach ($purchases as $sale) {
            array_push($good, $sale);
        }
        $final = collect($good);
        $good = $final->sortBy('created_by');
        $chunks = $good->toArray();

        // Pagination
        $page = LengthAwarePaginator::resolveCurrentPage();
        $perPage = $search['limit'];
        $offset = ($page * $perPage) - $perPage;

        $data['sales'] = new LengthAwarePaginator(
            array_slice($chunks, $offset, $perPage, false),
            count($chunks),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        // Log::debug(json_decode($data['sales']));
        return view('vendor.shop.transfers.index')->with($data);
    }

    public function paginate($items, $perPage = 5, $page = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);

        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
    }

    public function create()
    {
        $data['title'] = 'Create new Transfer';

        return view('vendor.shop.transfers.create')->with($data);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'date' => 'nullable',
            'name' => 'required',
            'data' => 'required',
            'submission_token' => 'required|unique:submissions,token',
        ]);

        if (count(json_decode($request->data)) == 0) {
            return redirect()->back()->with('error', 'Add at list one product to cart');
        }

        $new_data = [];
        $receiver = Business::find($request->name);

        if (empty($receiver)) {
            return redirect()->back()->with('error', 'Please Select A Shop');
        }
        try {
            if ($receiver->id !== get_b()) {
                DB::beginTransaction();
                $date = new \DateTime();
                $slug = Hash::make($request->name . $date->format('Y-m-d H:i:s'));
                $sale = new Sales();
                $sale->slug = str_replace('/', '', $slug);
                $sale->shop_id = get_b();
                $sale->agent_id = \Auth::user()->id;
                $sale->amount = 0;
                $sale->type = 'TRANSFER';
                if ($request->name) {
                    $sale->client_id = $receiver->id;
                    $sale->client_name = $receiver->name;
                }

                if ($request->date) {
                    $sale->created_at = $request->date . ' 00:00:00';
                }

                $sale->save();
            } else {
                return redirect()->back()->with('error', 'Something Went wrong, refresh page and try again');
            }
            $data = json_decode($request->data);
            $total = 0;
            $new_purchase = [];
            foreach ($data as $d) {
                $pProduct = new SalesProduct();
                $pProduct->sales_id = $sale->id;
                $pProduct->product_id = $d->id;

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
                $tTheProduct = Product::findOrFail($pProduct->product_id);
                $salePrice = $this->getCostPrice($date, $tTheProduct, $adjusted_quantity);

                if ($salePrice['quantity'] == 0) {
                    $pProduct->quantity = $adjusted_quantity;
                } else {
                    $pProduct->$adjustedQuantity = $salePrice['quantity'];
                    $tTheProduct->quantity = $adjusted_quantity - $salePrice['quantity'];
                    array_push($new_data, $tTheProduct);
                }
                if ($d->quantity > Product::find($d->id)->C_quantity()) {
                    return redirect()->back()->with('error', 'Something Went wrong, refresh page and try again');
                }
                $pProduct->price = $salePrice['price'];
                $pProduct->save();
                $pProduct->expires_on = $salePrice['expires_on'];
                array_push($new_purchase, $pProduct);
                $total += $pProduct->quantity * $salePrice['price'];
            }

            $purchaseRequest = $request;
            $business = Business::findOrFail(get_b());
            $purchaseRequest->merge([
                'data' => json_encode($new_purchase),
                'seller_id' => \Auth::user()->id,
                'supplier' => $business->id,
                'shop_id' => $receiver->id,
                'name' => $business->name,

            ]);

            Log::debug($purchaseRequest);
            Log::debug('$purchaseRequest');
            $this->storePurchase($purchaseRequest);

            $sale->amount = $total;
            $sale->save();

            $transaction = [];
            $transaction['amount'] = $total;
            $transaction['business_id'] = get_b();
            $transaction['logged_by'] = \Auth::user()->id;
            $transaction['type_id'] = 1;
            $transaction['slug'] = $sale->slug;
            Transactions::create($transaction);

            DB::table('submissions')->insert([
                'token' => $request->submission_token,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            DB::commit();
        } catch (Exception $e) {
            DB::rollback();
            echo $e;
        }

        if (count($new_data) != 0) {
            $request->merge([
                'data' => json_encode($new_data),
                'name' => $receiver->id,
            ]);

            Log::debug('loging new men');
            Log::debug($request);

            return $this->store($request);
        }

        return redirect()->to(route('user.shop.transfers.index'))->with('success', 'Sales saved successfully');
    }

    public function getCostPrice($date, $product, $quantity)
    {
        $now = Carbon::make($date);
        $date = Carbon::make($date);
        $yesterday = $now->subDay();
        $purchases = $product->purchase()->latest()->get();
        $sales = $product->sale()->whereDate('updated_at', '=', $date)->get();
        $defects = $product->total_defects($date)->price;
        $purchase_quantity = $product->total_purchases($date)->quantity;
        $profit = 0;
        $purchase_last_index = null;
        $purchase_quantity_sum = 0;
        $product_left = $product->C_quantityDated($yesterday) + $purchase_quantity;
        $new_purchase_array = collect([]);
        $total_sales_quantity = $sales->pluck('quantity')->sum();
        $total_sales_array = $sales->map(function ($item, $key) {
            return $item->quantity * $item->price;
        });
        $total_sales_price = collect($total_sales_array)->sum();
        foreach ($purchases as $index => $purchase) {
            $purchase_quantity_sum += $purchase->quantity;
            if ($purchase_quantity_sum >= $product_left) {
                $purchase_last_index = $index;
                if ($index != 0) {
                    $purchase->quantity = ($purchase->quantity + $product_left) - $purchase_quantity_sum;
                    $new_purchase_array->prepend($purchase);
                    break;
                } else {
                    $purchase->quantity = $total_sales_quantity;
                    $new_purchase_array->prepend($purchase);
                    break;
                }
            } else {
                $new_purchase_array->prepend($purchase);
            }
        }

        $purchase_sum_price = 0;
        $purchase_new_sum_quantity = 0;
        foreach ($new_purchase_array as $index => $purchase) {
            $new_purchase_sum = $purchase_new_sum_quantity + $purchase->quantity;
            if ($new_purchase_sum >= $quantity) {
                return ['price' => $purchase->price, 'quantity' => 0, 'expires_on' => $purchase->expires_on];
                break;
            } else {
                return ['price' => $purchase->price, 'quantity' => $purchase->quantity, 'expires_on' => $purchase->expires_on];
                $price = $purchase->quantity * $purchase->price;
                $purchase_sum_price += $price;
                $purchase_new_sum_quantity = $new_purchase_sum;
            }
        }

        return $total_sales_price - $purchase_sum_price - $defects;
    }

    public function storePurchase(Request $request)
    {
        $this->validate($request, [
            'date' => 'nullable',
            'name' => 'nullable',
            'data' => 'required',
        ]);

        if (count(json_decode($request->data)) == 0) {
            return redirect()->back()->with('error', 'Add at least one product to the cart');
        }

        try {
            DB::beginTransaction();
            $date = new \DateTime();
            $slug = Hash::make($request->name . $date->format('Y-m-d H:i:s'));

            $purchase = new Purchase();
            $purchase->slug = str_replace('/', '', $slug);
            $purchase->shop_id = $request->shop_id;
            $purchase->seller_id = \Auth::user()->id;
            $purchase->amount = 0;
            $purchase->type = 'TRANSFER';
            if ($request->name) {
                $purchase->supplier = $request->name;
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
                $old_product = Product::findOrFail($d->product_id);
                $product = Product::where('name', $old_product->name)->where('shop_id', $request->shop_id)->first();
                if (empty($product)) {
                    $old_category = Category::findOrFail($old_product->category_id);
                    $category = Category::where('name', $old_category->name)->where('business_id', $request->shop_id)->first();
                    if (empty($category)) {
                        $categoryRequest = new Request([
                            'name' => $old_category->name,
                            'business_id' => $request->shop_id,
                            'description' => $old_category->description,
                            'type' => $old_category->type,
                        ]);
                        $category = $this->createCategory($categoryRequest);
                    }

                    $productRequest = new Request([
                        'id' => $old_product->id,
                        'name' => $old_product->name,
                        'description' => $old_product->description,
                        'category' => $category->id,
                        'price' => $old_product->price,
                        'location' => $old_product->location,
                        'min' => $old_product->min,
                        'code' => $old_product->code,
                        'signal' => $old_product->signal,
                        'shop_id' => $request->shop_id,
                    ]);
                    $product = $this->createProduct($productRequest);
                }
                $pProduct = new \App\PurchaseProduct();
                $pProduct->purchase_id = $purchase->id;
                $pProduct->product_id = $product->id;
                $pProduct->quantity = $d->quantity;
                $pProduct->expires_on = $d->expires_on;
                $pProduct->price = $d->price;
                $pProduct->save();
                $total += $d->quantity * $d->price;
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

            return $purchase;
        } catch (Exception $e) {
            DB::rollback();
            echo $e;
        }
    }

    public function createProduct(Request $request)
    {
        Log::debug('createing product');
        if ($request->action == 1) {
            $file = $request->file('file');
            // File Details

            $extension = $file->getClientOriginalExtension();
            $filename = 'Products.' . $extension;
            // Valid File Extensions;
            $valid_extension = ['csv', 'xls'];
            if (in_array(strtolower($extension), $valid_extension)) {
                // File upload location
                $location = public_path() . '/files/';
                // Upload file
                $file->move($location, $filename);
                $filepath = public_path('/files/' . $filename);

                $file = fopen($filepath, 'r');

                $importData_arr = [];
                $i = 0;

                while (($filedata = fgetcsv($file, 1000, ',')) !== false) {
                    $num = count($filedata);

                    for ($c = 0; $c < $num; $c++) {
                        $importData_arr[$i][] = $filedata[$c];
                    }
                    $i++;
                }
                fclose($file);
                \DB::beginTransaction();
                try {
                    $i = 0;
                    foreach ($importData_arr as $importData) {
                        if ($i > 0) {
                            $date = new \DateTime();
                            $slug = Hash::make($request->name . $date->format('Y-m-d H:i:s'));
                            $product = Product::create([
                                'name' => $importData[1],
                                'price' => $importData[2],
                                'category_id' => getCategory($importData[3]),
                                'shop_id' => get_b(),
                                'description' => $importData[5],
                                'slug' => str_replace('/', '', $slug),
                                'logged_by' => \Auth::user()->id,
                                'image' => $importData[6],
                            ]);



                            // Retrieve the ProductUnit of the old product
                            $oldProductUnit = ProductUnit::where('product_id', $request->id)->first();

                            if ($oldProductUnit) {
                                // Create a new ProductUnit for the new product with the same attributes
                                ProductUnit::create([
                                    'product_id' => $product->id,
                                    'base_unit' => $oldProductUnit->base_unit,
                                    'box_unit' => $oldProductUnit->box_unit,
                                    'kg_unit' => $oldProductUnit->kg_unit,
                                    'pcs_unit' => $oldProductUnit->pcs_unit,
                                    
                                ]);
                            }

                            if ($importData[4] > 0) {
                                $purchase = new Purchase();
                                $purchase->slug = str_replace('/', '', Hash::make($request->name . $date->format('Y-m-d H:i:s')));
                                $purchase->shop_id = get_b();
                                $purchase->seller_id = \Auth::user()->id;
                                $purchase->amount = 0;
                                if ($request->name) {
                                    $purchase->supplier = 'Import Products from Template';
                                }

                                if ($request->date) {
                                    $purchase->created_at = $request->date . ' 00:00:00';
                                }
                                $purchase->save();

                                \App\PurchaseProduct::create([
                                    'purchase_id' => $purchase->id,
                                    'product_id' => $product->id,
                                    'quantity' => $importData[4],
                                    'price' => $importData[2],
                                ]);
                            }
                        }
                        $i++;
                    }

                    DB::commit();
                    Session::flash('success', 'Import process successful');

                    return redirect()->to(route('user.shop.products.index'));
                } catch (Exception $e) {
                    DB::rollback();
                    echo $e;
                }
            } else {
                Session::flash('error', 'Invalid File Extension.');
            }
        } else {
            Log::debug('invalide');
            Log::debug($request);
            $this->validate($request, [
                'name' => 'required',
                'price' => 'required',
                'category' => 'required',
                'description' => 'nullable',
                //                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,jpg|max:1024',
            ]);

            $date = new \DateTime();
            $slug = Hash::make($request->name . $date->format('Y-m-d H:i:s'));
            $input = $request->all();
            $input['slug'] = str_replace('/', '', $slug);
            $input['logged_by'] = \Auth::user()->id;
            $input['shop_id'] = $request->shop_id;
            $input['category_id'] = $request->category;
            $input['min'] = $request->min;
            $input['location'] = $request->location;
            $input['code'] = $request->code;
            $input['signal'] = $request->signal;
            if ($request->file('image') != null) {
                $image = explode('/', $request->image->store('files'))[1];
                $input['image'] = $image;
            }

              $product = Product::create($input);

            // Create accompanying ProductUnit
            ProductUnit::create([
                'product_id' => $product->id,
                // Add any default values for the product unit if needed
            ]);

            return $product;
        }
    }

    public function createCategory(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'description' => 'nullable',
            'type' => 'nullable',
        ]);

        $date = new \DateTime();
        $slug = Hash::make($request->name . $date->format('Y-m-d H:i:s'));

        return Category::create([
            'name' => $request->name,
            'business_id' => $request->business_id,
            'description' => $request->description,
            'slug' => str_replace('/', '', $slug),
            'type' => \request('type') ? \request('type') : 'product',
            'logged_by' => \Auth::user()->id,
        ]);
    }

    public function destroyP(Request $request, $slug)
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
                    $purchase->delete();

                    session()->flash('success', 'Purchase deleted');
                    DB::commit();
                } else {
                    session()->flash('error', $message);
                }
            }
        } catch (Exception $e) {
            DB::rollback();
            session()->flash('error', 'Something went wrong');
        }

        return redirect()->to(route('user.shop.transfers.index'));
    }

    public function destroyS(Request $request, $slug)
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
                    DB::commit();
                } else {
                    session()->flash('error', $message);
                }
            }
        } catch (Exception $e) {
            DB::rollback();
            session()->flash('error', 'Something went wrong');
        }

        return redirect()->to(route('user.shop.transfers.index'));
    }
}
