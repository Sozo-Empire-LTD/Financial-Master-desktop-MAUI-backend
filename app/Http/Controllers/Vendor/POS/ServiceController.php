<?php

namespace App\Http\Controllers\Vendor\POS;


use App\Http\Controllers\Controller;
use App\Helpers\CurrencyConverter;

use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use App\Product;
use App\Purchase;
use App\ProductUnit;
use App\Sales;
use App\SalesService;
use App\Transactions;
use Carbon\Carbon;

use App\Service;
use App\Category;
use App\Business;
use App\Customer;
use App\Debt;

class ServiceController extends Controller
{
    /**
     * Display a listing of the services.
     *
     * @return \Illuminate\Http\Response
     */
    protected $search = [
        'q' => null,
        'limit' => 20,
        'sort' => 'All',
    ];
    public function index(Request $request)
    {
        $search = $this->search;
    
       
    
        $filteredServicesQuery = Service::where('business_id', get_b());

    
        $locationCategories = Category::where('business_id', get_b())
            ->where('type', 'location')
            ->pluck('name', 'id')
            ->map(function ($name, $id) {
                return (object) ['id' => $id, 'name' => $name];
            });
    
        $productLocations = Service::where('business_id', get_b())
            ->whereNotNull('location')
            ->pluck('location', 'id')
            ->map(function ($location, $id) {
                return (object) ['id' => $id, 'name' => $location];
            });
        
        
    
       
        if ($request->get('limit')) {
            $search['limit'] = $request->get('limit');
            Session::put('per_page', $request->limit);
        } else {
            $search['limit'] = Session::get('per_page', 10); // Default to 10 if not set
        }
    
        $categories = Category::whereIn('id', Service::where('business_id', get_b())
            ->pluck('category_id')
            ->unique()
        )->pluck('name');
    
        if ($request->has('category')) {
            $search['category'] = $request->get('category');
            $filteredServicesQuery->whereHas('category', function ($query) use ($search) {
                $query->where('name', $search['category']);
            });
        }

        $data['title'] = 'Services';
        $data['services'] = $filteredServicesQuery->paginate($search['limit']);
        $data['search'] = $search;
        return view('vendor.shop.service.index')->with($data);
    }

    /**
     * Show the form for creating a new service.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['title'] = 'Create Service';
       

        return view('vendor.shop.service.create')->with($data);
    }

    /**
     * Store a newly created service in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        set_time_limit(0);
    
        try {
            DB::beginTransaction();
            
                // Check if barcode already exists
                if ($request->code) {
                    $product = Service::where('code', $request->code)->where('business_id', get_b())->first();
                    if (!empty($product)) {
                        $request->session()->flash('error', "Bar Code Belongs to {$product->name}");
                        return redirect()->back()->withInput();
                    }
                }
    
                // Product name similarity check
                $products = Service::where('business_id', get_b())->get();
                
    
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
                    'prices' => 'required',
                    'locations' => 'required',
                    'durations' => 'required',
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
                $input['created_by'] = Auth::user()->id;
                $input['business_id'] = get_b();
                $input['category_id'] = $request->category;
                $input['code'] = $request->code;
               
                $input['cost'] = null;
    
                // Handle image upload
                if ($request->file('image') != null) {
                    $image = explode('/', $request->image->store('public/files'))[1];
                    $input['image'] = $image;
                }
                // Process dynamic inputs for prices
                if ($request->has('prices')) {
                    // Convert locations array to JSON or serialize it for storage
                    $input['price'] = json_encode($request->prices);
                }
                // Process dynamic inputs for locations and durations
                if ($request->has('locations')) {
                    // Convert locations array to JSON or serialize it for storage
                    $input['locations'] = json_encode($request->locations);
                }

                if ($request->has('durations')) {
                    // Convert durations array to JSON or serialize it for storage
                    $input['durations'] = json_encode($request->durations);
                }
    
                // Create product
                $product = Service::create($input);
    
               
    
                DB::commit();
                $request->session()->flash('success', 'Service created successfully!');
                return redirect()->to(route('user.shop.services.index'));
            
    
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error creating service: " . $e->getMessage());
            $request->session()->flash('error', 'An error occurred: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    /**
     * Display the specified service.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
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
        $product = Service::whereSlug($slug)->first();
        $data['item'] = $product;
        $data['title'] = $data['item']->name;
        $data['search'] = $search;
        

        return view('vendor.shop.service.show')->with($data);
    }

    /**
     * Show the form for editing the specified service.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        // Fetch the service by ID
        $service = Service::findOrFail($id);
        return view('services.edit', compact('service'));
    }

    /**
     * Update the specified service in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        // Validate the incoming request
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
        ]);

        // Update the service
        $service = Service::findOrFail($id);
        $service->name = $request->input('name');
        $service->description = $request->input('description');
        $service->price = $request->input('price');
        $service->save();

        return redirect()->route('services.index')->with('success', 'Service updated successfully.');
    }

    /**
     * Remove the specified service from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $slug)
    {
        $item = Service::whereSlug($slug)->first();
        $user = Auth::user();

        // Check if the item exists
        if (!$item) {
            $request->session()->flash('error', 'Service not found');
            return redirect()->back();
        }

        // Safely handle null relationships and check count
        $hasSales = $item->sale ? $item->sale->count() > 0 : false;
        $hasTypes = $item->type ? $item->type->count() > 0 : false;

        if ($hasSales || $hasTypes) {
            // User needs permissions to delete transactions or products
            if ($user->hasPermissions(get_b(), ['delete_transactions', 'delete_products'])) {
                $item->forceDelete();
                $request->session()->flash('success', 'Service deleted successfully by admin');
            } else {
                $request->session()->flash('error', 'Cannot delete this service, it has some saved transactions or related types.');
            }
        } else {
            // Check if the user has permission to delete the product
            if ($user->hasPermissions(get_b(), 'delete_products')) {
                $item->forceDelete();
                $request->session()->flash('success', 'Service deleted successfully');
            } else {
                $request->session()->flash('error', 'You do not have permission to delete this service');
            }
        }

        return redirect()->back();
    }

    public function recordServ()
    {

        $search = [
            'limit' => 20,
            'type' => 'service',
            'from' => Carbon::now(),
            'to' => Carbon::now()->addDay(),
        ];
        $data['title'] = 'Offer A Service ';
        $data['debt'] = null;
        $data['service'] = null;
        $data['services_item'] = null;

       
       
        $data['search'] = $search;
        

        return view('vendor.shop.service.record')->with($data);
    
    }
    public function storerecordServ(Request $request)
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
            $sale->type = 'Service';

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
                $product = Service::findOrFail($d->id);
              
                $pProduct = new SalesService();
                $pProduct->sales_id = $sale->id;
                $pProduct->service_id = $d->id;
              
                $pProduct->percentage = '1';
                if ($request->date) {
                    $pProduct->created_at = $request->date;
                }

            
                $pProduct->location = $d->locations;
                $pProduct->duration = $d->durations;
                $pProduct->start_date = $d->startDate;
                $pProduct->end_date = $d->endDate;
                $pProduct->price = floatval($d->price); // Convert price to a float
                $pProduct->save();

                $total += floatval($d->price); // Convert price to a float before adding to total

            }

            $sale->amount = $total;
            $sale->save();

            $transaction = [
                'amount' => $total,
                'business_id' => get_b(),
                'logged_by' => \Auth::user()->id,
                'type_id' => 8,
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
            $data['service'] = Sales::with(['debt.customer', 'debt.company', 'salesProduct'])->findOrFail($sale->id);
            $data['services_item'] = $sales_item;
            $data['title'] = 'Create new Sales';
            

            //return $data;
            session()->flash('success', __('code.Sales saved successfully'));

            return view('vendor.shop.service.record')->with($data);

            return redirect()->to(route('user.shop.services.create')->with($data));
        } catch (Exception $e) {
            \DB::rollback();
            return redirect()->back()->with('error', 'An error occurred while processing the sale.');
        }
    
}


    public function softDelete(Request $request, $slug)
    {
        $item = Service::whereSlug($slug)->first();
        $user = Auth::user();

        if (!$item) {
            session()->flash('error', 'Service not found');

            return redirect()->back();
        }

        // Ensure that purchase, sale, and type relationships are checked properly
       
        $hasSales = $item->sale ? $item->sale->count() > 0 : false;
       

        if ($hasSales) {
            if ($user->hasPermissions(get_b(), ['delete_transactions', 'delete_products'])) {
                $item->delete();
                session()->flash('success', 'Service soft deleted successfully by admin');
            } else {
                session()->flash('error', 'Cannot delete this service, it has some saved transactions');
            }
        } else {
            if ($user->hasPermissions(get_b(), 'delete_products')) {
                $item->delete();
                session()->flash('success', 'Service soft deleted successfully');
            } else {
                session()->flash('error', 'You do not have permission to delete this service');
            }
        }

        return redirect()->back();
    }

    public function restoreService()
    {
        $trashedProducts = Service::onlyTrashed()->get();
        $data['title'] = 'Restore Services';
        $data['products'] = $trashedProducts;

        return view('vendor.shop.service.restore')->with($data);
    }

    public function restore($productId)
    {
        $allTrashedProducts = Service::onlyTrashed()->get();
        $product = $allTrashedProducts->where('id', $productId)->first();
        $product->restore();
        session()->flash('success', 'Product restored successfully');

        return redirect()->back();
    }

}
