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
use DateInterval;

use App\Product;
use App\Purchase;
use App\ProductUnit;
use App\Sales;
use App\ServicePlan;
use App\SalesService;
use App\Transactions;
use Carbon\Carbon;
use Illuminate\Support\Str;
use App\Mail\ProformaEmail;
use App\Mail\InvoiceEmail;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;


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
    
        // Start by defining the query for services
        $filteredServicesQuery = Service::where('business_id', get_b());
    
        // Pagination: Set the 'limit' value from request or default to session
        if ($request->get('limit')) {
            $search['limit'] = $request->get('limit');
            Session::put('per_page', $request->limit);
        } else {
            $search['limit'] = Session::get('per_page', 10); // Default to 10 if not set
        }
    
        // Handle the search query for general filtering by name or other attributes
        if ($request->get('q')) {
            $search['q'] = $request->get('q');
            $filteredServicesQuery->where(function ($query) use ($search) {
                $query->where('services.name', 'like', '%' . $search['q'] . '%');
            });
        }
    
        // Sorting: Check if a sort parameter is present
        if ($request->has('sort')) {
            $search['sort'] = $request->get('sort');
            switch ($search['sort']) {
                case 'price':
                    // Modify the query for sorting by price (ascending or descending)
                    $filteredServicesQuery->orderBy('services.cost');
                    break;
    
                // Add more sorting cases as needed (e.g., by name, rating, etc.)
                default:
                    // Default sorting (by name or whatever is the default)
                    $filteredServicesQuery->orderBy('services.name');
                    break;
            }
        } else {
            // If no sort is set, default to ordering by service name
            $filteredServicesQuery->orderBy('services.name');
        }
    
        // Retrieve the paginated results
        $data['title'] = 'Services';
        $data['services'] = $filteredServicesQuery->paginate($search['limit']);
        $data['search'] = $search;
    
        return view('vendor.shop.service.index')->with($data);
    }
    

    public function serviceSales(Request $request)
    {
        $businessId = get_b();
        $business = Business::find($businessId);
    
        // Initialize search parameters
        $search = [
            'q' => $request->get('q', null),
            'limit' => is_numeric($request->get('limit')) && $request->get('limit') > 0 && $request->get('limit') <= 100
                ? $request->get('limit')
                : Session::get('per_page', 20),
            'to' => $request->get('to') ? Carbon::make($request->get('to'))->endOfDay() : Carbon::now()->endOfDay(),
            'from' => $request->get('from') ? Carbon::make($request->get('from'))->startOfDay() : Carbon::now()->subWeek()->startOfDay(),
        ];
    
        // Start building the query
        $salesQuery = $business->sales()->where('type', "SERVICE")->where('status', "Paid");
    
        // Condition for searching by query string
        if ($search['q']) {
            $salesQuery->where(function ($query) use ($search) {
                $columns = ['client_name', 'amount'];
                foreach ($columns as $column) {
                    $query->orWhere($column, 'LIKE', '%' . $search['q'] . '%');
                }
                $query->orWhereHas('services', function ($q) use ($search) {
                    $q->where('name', 'LIKE', '%' . $search['q'] . '%');
                });
                $query->orWhereHas('user', function ($q) use ($search) {
                    $q->where('first_name', 'LIKE', '%' . $search['q'] . '%')
                      ->orWhere('last_name', 'LIKE', '%' . $search['q'] . '%');
                });
            });
        }
    
        // Date range filtering
        $salesQuery->whereBetween('created_at', [$search['from'], $search['to']]);
    
        // Filter by agent if provided
        if ($request->filled('agent_name')) {
            $agentId = User::where('name', 'LIKE', '%' . $request->input('agent_name') . '%')->value('id');
            $salesQuery->where('agent_id', $agentId);
        }
    
        // Save limit to session
        Session::put('per_page', $search['limit']);
    
        // Fetch the sales
        $sales = $salesQuery->with(['services', 'user'])->orderBy('updated_at', 'DESC')->paginate($search['limit']);
    
        // Fetch distinct sales agents
        $salesAgents = $business->sales()
            ->where('type', "SERVICE")
            ->join('users', 'sales.agent_id', '=', 'users.id')
            ->select('users.*')
            ->distinct()
            ->get();
    
        // Check onboarding status for purchase
        $onboard = \DB::table('onboarding')->where('business_id', $businessId)->where('type', 'service')->first();
        $data['onboardStatus'] = $onboard ? $onboard->dontShow : 0;
    
        // Prepare data for view
        $data['agents'] = $salesAgents;
        $data['setfrom'] = $search['from']->format('Y-m-d');
        $data['setto'] = $search['to']->format('Y-m-d');
        $data['search'] = $search;
        $data['pendz'] = false;
        $data['title'] = ucwords(__('general.All Services from ')) . $search['from']->format('d M, Y')
            . ' to ' . $search['to']->format('d M, Y');
        $data['onbtitle'] = "Service Orders";
        $data['sales'] = $sales;
    
        return view('vendor.shop.service.sales')->with($data);
    }
    

    public function pendingServiceSales(Request $request)
    {
        $businessId = get_b();
        $business = Business::find($businessId);
    
        // Initialize search parameters
        $search = [
            'q' => $request->get('q', null),
            'limit' => is_numeric($request->get('limit')) && $request->get('limit') > 0 && $request->get('limit') <= 100
                ? $request->get('limit')
                : Session::get('per_page', 20),
            'to' => $request->get('to') ? Carbon::make($request->get('to'))->endOfDay() : Carbon::now()->endOfDay(),
            'from' => $request->get('from') ? Carbon::make($request->get('from'))->startOfDay() : Carbon::now()->subWeek()->startOfDay(),
        ];
    
        // Start building the query
        $salesQuery = $business->sales()->where('type', "SERVICE")->where('status', "Awaiting Approval");
    
        // Condition for searching by query string
        if ($search['q']) {
            $salesQuery->where(function ($query) use ($search) {
                $columns = ['client_name', 'amount'];
                foreach ($columns as $column) {
                    $query->orWhere($column, 'LIKE', '%' . $search['q'] . '%');
                }
                $query->orWhereHas('services', function ($q) use ($search) {
                    $q->where('name', 'LIKE', '%' . $search['q'] . '%');
                });
                $query->orWhereHas('user', function ($q) use ($search) {
                    $q->where('first_name', 'LIKE', '%' . $search['q'] . '%')
                      ->orWhere('last_name', 'LIKE', '%' . $search['q'] . '%');
                });
            });
        }
    
        // Date range filtering
        $salesQuery->whereBetween('created_at', [$search['from'], $search['to']]);
    
        // Filter by agent if provided
        if ($request->filled('agent_name')) {
            $agentId = User::where('name', 'LIKE', '%' . $request->input('agent_name') . '%')->value('id');
            $salesQuery->where('agent_id', $agentId);
        }
    
        // Save limit to session
        Session::put('per_page', $search['limit']);
    
        // Fetch the sales
        $sales = $salesQuery->with(['services', 'user'])->orderBy('updated_at', 'DESC')->paginate($search['limit']);
    
        // Fetch distinct sales agents
        $salesAgents = $business->sales()
            ->where('type', "SERVICE")
            ->join('users', 'sales.agent_id', '=', 'users.id')
            ->select('users.*')
            ->distinct()
            ->get();
    
        // Check onboarding status for purchase
        $onboard = \DB::table('onboarding')->where('business_id', $businessId)->where('type', 'service')->first();
        $data['onboardStatus'] = $onboard ? $onboard->dontShow : 0;
    
        // Prepare data for view
        $data['agents'] = $salesAgents;
        $data['setfrom'] = $search['from']->format('Y-m-d');
        $data['setto'] = $search['to']->format('Y-m-d');
        $data['search'] = $search;
        $data['pendz'] = false;
        $data['title'] = ucwords(__('general.All Services from ')) . $search['from']->format('d M, Y')
            . ' to ' . $search['to']->format('d M, Y');
        $data['onbtitle'] = "Service Orders";
        $data['sales'] = $sales;
    
        return view('vendor.shop.service.salespend')->with($data);
    }
    

    public function failedServiceSales(Request $request)
    {
        $businessId = get_b();
        $business = Business::find($businessId);
    
        // Initialize search parameters
        $search = [
            'q' => $request->get('q', null),
            'limit' => is_numeric($request->get('limit')) && $request->get('limit') > 0 && $request->get('limit') <= 100
                ? $request->get('limit')
                : Session::get('per_page', 20),
            'to' => $request->get('to') ? Carbon::make($request->get('to'))->endOfDay() : Carbon::now()->endOfDay(),
            'from' => $request->get('from') ? Carbon::make($request->get('from'))->startOfDay() : Carbon::now()->subWeek()->startOfDay(),
        ];
    
        // Start building the query
        $salesQuery = $business->sales()->where('type', "SERVICE")->where('status', "Payment failed");
    
        // Condition for searching by query string
        if ($search['q']) {
            $salesQuery->where(function ($query) use ($search) {
                $columns = ['client_name', 'amount'];
                foreach ($columns as $column) {
                    $query->orWhere($column, 'LIKE', '%' . $search['q'] . '%');
                }
                $query->orWhereHas('services', function ($q) use ($search) {
                    $q->where('name', 'LIKE', '%' . $search['q'] . '%');
                });
                $query->orWhereHas('user', function ($q) use ($search) {
                    $q->where('first_name', 'LIKE', '%' . $search['q'] . '%')
                      ->orWhere('last_name', 'LIKE', '%' . $search['q'] . '%');
                });
            });
        }
    
        // Date range filtering
        $salesQuery->whereBetween('created_at', [$search['from'], $search['to']]);
    
        // Filter by agent if provided
        if ($request->filled('agent_name')) {
            $agentId = User::where('name', 'LIKE', '%' . $request->input('agent_name') . '%')->value('id');
            $salesQuery->where('agent_id', $agentId);
        }
    
        // Save limit to session
        Session::put('per_page', $search['limit']);
    
        // Fetch the sales
        $sales = $salesQuery->with(['services', 'user'])->orderBy('updated_at', 'DESC')->paginate($search['limit']);
    
        // Fetch distinct sales agents
        $salesAgents = $business->sales()
            ->where('type', "SERVICE")
            ->join('users', 'sales.agent_id', '=', 'users.id')
            ->select('users.*')
            ->distinct()
            ->get();
    
        // Check onboarding status for purchase
        $onboard = \DB::table('onboarding')->where('business_id', $businessId)->where('type', 'service')->first();
        $data['onboardStatus'] = $onboard ? $onboard->dontShow : 0;
    
        // Prepare data for view
        $data['agents'] = $salesAgents;
        $data['setfrom'] = $search['from']->format('Y-m-d');
        $data['setto'] = $search['to']->format('Y-m-d');
        $data['search'] = $search;
        $data['pendz'] = false;
        $data['title'] = ucwords(__('general.All Services from ')) . $search['from']->format('d M, Y')
            . ' to ' . $search['to']->format('d M, Y');
        $data['onbtitle'] = "Service Orders";
        $data['sales'] = $sales;

        return view('vendor.shop.service.salesfail')->with($data);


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
                'category' => 'required',
                'description' => 'nullable',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,jpg|max:1024',
                'plan_durations' => 'required|array',
                'plan_durations.*' => 'required|string|max:255',
                'plan_prices' => 'required|array',
                'plan_prices.*' => 'required|numeric',
                'locations' => 'required|array',
                'locations.*' => 'required|string|max:255',
            ]);
    
            // Prepare data for service creation
            $date = new DateTime();
            $slug = Hash::make($request->name . $date->format('Y-m-d H:i:s'));
            $input = $request->all();
            $input['slug'] = str_replace('/', '', $slug);
            $input['created_by'] = Auth::user()->id;
            $input['business_id'] = get_b();
            $input['category_id'] = $request->category;
           
            $input['locations'] = implode(',', $input['locations']);
            $input['cost'] = null;
    
            // Handle image upload
            if ($request->file('image') != null) {
                $image = explode('/', $request->image->store('public/files'))[1];
                $input['image'] = $image;
            }
    
            // Create service
            $service = Service::create($input);
    
            // Process and create service plans
            if ($request->has('plan_names')) {
                foreach ($request->plan_names as $index => $planName) {
                    $datee = new DateTime();
                    $slug = \Hash::make($planName . $datee->format('Y-m-d H:i:s'));
                    // Create each service plan and associate it with the service
                    ServicePlan::create([
                        'service_id' => $service->id,
                        'name' => $planName,
                        'slug' => $slug,
                        'duration' => $request->plan_durations[$index],
                        'location' => $planName,
                        'price' => $request->plan_prices[$index],
                    ]);
                }
            }
    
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
        $product = Service::whereSlug($slug)->with('servicePlans')->firstOrFail();
        $data['item'] = $product;
        $data['title'] = $data['item']->name;
    
        return view('vendor.shop.service.show')->with($data);
    }
    

    /**
     * Show the form for editing the specified service.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $slug)
    {
        $data['locationCategories'] = Category::where('business_id', get_b())
            ->where('type', 'location')
            ->get();
    
        // Get the service by slug
        $service = Service::whereSlug($slug)->firstOrFail();
    
        // Load service plans
        $data['servicePlans'] = ServicePlan::where('service_id', $service->id)->get();
    
        // Decode locations and durations if they are JSON strings
        $data['service'] = $service;
      
        $data['title'] = 'Edit ' . $data['service']->name;
    
        return view('vendor.shop.service.edit')->with($data);
    }

    public function editserv(Request $request, $slug)
    {
        $sales = Sales::whereSlug($slug)->first();
        $data['sales'] = $sales;
        $data['title'] = 'Edit ' . $sales->type;
        $data['service'] = null;
        $data['services_item'] = null;

    
        if ((\Auth::user()->hasPermissions(get_b(), 'update_sales') && $sales->created_at->isToday()) || Business::find(get_b())->isMine()) {
            
            // Prepare service plans and sales service items for the cart
            $cartItems = [];
            foreach ($sales->salesService as $product) {
                $servicePlans = $product->service->servicePlans->map(function ($plan) {
                    return [
                        'id' => $plan->id,
                        'name' => $plan->name,
                        'price' => $plan->price,
                        'duration' => $plan->duration,
                        'location' => $plan->location,
                    ];
                });
    
                $cartItems[] = [
                    'id' => $product->service->id,
                    'name' => $product->service->name,
                    'image' => $product->service->image,
                    'description' => $product->service->description,
                    'slug' => $product->service->slug,
                    'servicePlans' => $servicePlans,
                    'selectedPlanId' => $product->service_plan_id,
                    'startDate' => $product->start_date,
                    'endDate' => $product->end_date,
                    'price' => $product->price,
                ];

                $service = Service::where('id', $product->service_id)->get();
                $sales->salesService->service = $service;

            }
    
            // Pass cartItems as JSON to the frontend
            $data['cartItems'] = json_encode($cartItems);
            
            return view('vendor.shop.sales.editserv')->with($data);
        }
        
        session()->flash('error', 'Not allowed to perform this action');
        $data['title'] = 'Sales Details';
        
        return view('vendor.shop.sales.show')->with($data);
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
        set_time_limit(0);
        DB::beginTransaction();
    
        try {
            // Validate the incoming request data
            $request->validate([
                'name' => 'required|string|max:255',
                'category' => 'required|exists:categories,id',
                'description' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:1024',
                'plan_names' => 'required|array',
                'plan_names.*' => 'required|string|max:255',
                'plan_durations' => 'required|array',
                'plan_durations.*' => 'required|string|max:255',
                'plan_prices' => 'required|array',
                'plan_prices.*' => 'required|numeric',
                'plan_ids' => 'required|array',
                'locations' => 'required|array',
                'locations.*' => 'required|string|max:255',
            ]);
    
            // Find the existing service
            $service = Service::findOrFail($id);
            // Handle deletion of plans (if any)
            $deletedPlanIds = $request->input('deleted_plan_ids');
            $deletedPlanIdsArray = array_map('intval', explode(',', $deletedPlanIds));

            
            if (!empty($deletedPlanIdsArray)) {
                ServicePlan::whereIn('id', $deletedPlanIdsArray)->delete();
            }
            
            // Update the service's general details
            $service->name = $request->input('name');
            $service->description = $request->input('description');
            $service->category_id = $request->input('category');
    
            // Handle the image upload
            if ($request->hasFile('image')) {
                if ($service->image) {
                    Storage::delete($service->image);
                }
                $service->image = $request->file('image')->store('public/files');
            }

              // Update the locations
            // Concatenate locations into a single string separated by commas
            $locations = implode(',', array_map('trim', $request->input('locations')));
            $service->locations = $locations;
    
            // Save the updated service
            $service->save();
    
            
    
            // Update existing service plans
            foreach ($request->plan_ids as $index => $planId) {
                if (isset($request->plan_names[$index], $request->plan_durations[$index], $request->plan_prices[$index])) {
                    $plan = ServicePlan::findOrFail($planId);
    
                    $plan->name = $request->plan_names[$index];
                    $plan->duration = $request->plan_durations[$index];
                    $plan->location = $request->plan_names[$index];
                    $plan->price = $request->plan_prices[$index];
                    $plan->slug = Hash::make($request->plan_names[$index] . now()->format('Y-m-d H:i:s')); // Update slug
                    $plan->save();
                }
            }
    
            // Handle new service plans (if any)
            if ($request->has('new_plan_names')) {
                foreach ($request->new_plan_names as $index => $newPlan) {
                    // Only create if the necessary keys are set
                    if (isset($newPlan, $request->new_plan_durations[$index],  $request->new_plan_prices[$index])) {
                        $date = new DateTime();
                        $slug = Hash::make($newPlan . $date->format('Y-m-d H:i:s'));
                        ServicePlan::create([
                            'service_id' => $service->id,
                            'name' => $newPlan,
                            'slug' => $slug,
                            'duration' => $request->new_plan_durations[$index],
                            'location' => $newPlan,
                            'price' => $request->new_plan_prices[$index],
                        ]);
                    }
                }
            }
    
            // Commit the transaction
            DB::commit();
            return redirect()->route('user.shop.services.index')->with('success', 'Service updated successfully.');
    
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error updating service: " . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'An error occurred: ' . $e->getMessage());
        }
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
            if ($user->hasPermissions(get_b(), ['delete_transactions', 'delete_services'])) {
                $item->forceDelete();
                $request->session()->flash('success', 'Service deleted successfully by admin');
            } else {
                $request->session()->flash('error', 'Cannot delete this service, it has some saved transactions or related types.');
            }
        } else {
            // Check if the user has permission to delete the product
            if ($user->hasPermissions(get_b(), 'delete_services')) {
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

    public function validateServiceReceipt(Request $request)
    {
        // Validate the request
        $request->validate([
            'sale_id' => 'required|exists:sales,id', // Ensure sale ID exists
            'receipt' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048' // Validate the receipt image
        ]);

        try {
            // Find the sale by ID
            $sale = Sales::findOrFail($request->sale_id);

            // Handle the receipt upload
            if ($request->hasFile('receipt')) {
                // Generate a unique file name
                $fileName = time().'_'.$request->file('receipt')->getClientOriginalName();
                
                // Store the receipt in the public directory or cloud storage
                $filePath = $request->file('receipt')->storeAs('receipts', $fileName, 'public');
                
                // Update the sale with the receipt path
                $sale->receipt = $filePath;
              
                $sale->save();
            }

            return redirect()->back()->with('success', 'Sale validated successfully with receipt uploaded.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error validating sale: ' . $e->getMessage());
        }
    }
    public function validateService(Request $request, $slug)
    {
        try {
            // Ensure you are looking for the correct model attribute
            $sale = Sales::where('slug', $slug)->firstOrFail();

            // Update the sale's status
            $sale->status = 'Paid';
            $sale->verified_by = \Auth::user()->id;
            $sale->save();

            return redirect()->back()->with(['success' => 'Sale validated successfully.', 'print' => true]);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error validating sale: ' . $e->getMessage());
        }
    }
    public function failedService(Request $request, $slug)
    {
        try {
            // Ensure you are looking for the correct model attribute
            $sale = Sales::where('slug', $slug)->firstOrFail();

            // Update the sale's status
            $sale->status = 'Payment failed';
            $sale->save();

            return redirect()->back()->with('success', 'Sale Failed successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error validating sale: ' . $e->getMessage());
        }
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
            $percentage = $customer->percentage ?? (int) $request->payed * 100 / $request->amount;
        } elseif ($request->payed != null || $request->payed != '') {
            $percentage = (int) $request->payed * 100 / $request->amount;
            $customer = Customer::create([
                'name' => $request->name,
                'business_id' => get_b(),
            ]);
        }
    
        if (count(json_decode($request->data)) == 0) {
            return redirect()->back()->with('error', 'Add at least one product to cart');
        }
    
        try {
            \DB::beginTransaction();
            $date = new DateTime();
            $slug = \Hash::make($request->name . $date->format('Y-m-d H:i:s'));
            $sale = new Sales();
            $sale->slug = str_replace('/', '', $slug);
            $sale->shop_id = get_b();
            if ($request->paymentStatus === 'Pending') {
                $sale->status = 'Awaiting Approval';
            } else {
                $sale->status = 'Paid';
            }
            
            $sale->agent_id = \Auth::user()->id;
            $sale->type = 'SERVICE';
            
            $sale->amount = 0;
    
            if ($request->name) {
                $sale->client_name = $request->name;
            }
            if ($request->clientEmail) {
                $sale->client_email = $request->clientEmail;
            }
            if ($request->paymentStatus === "Paid") {
                $sale->payment_method = $request->paymentMethod;
                $sale->verified_by = \Auth::user()->id;
            }
    
            if ($request->date) {
                $sale->created_at = $request->date . ' 00:00:00';
                $sale->updated_at = $request->date . ' 00:00:00';
            }
    
            Log::info($sale);
            $sale->save();

            $sale->invoice_number = $sale->shop_id . '' . $sale->id;
            $sale->save();
    
            $sales_item = json_decode($request->data);
            $total = 0;
            foreach ($sales_item as $d) {
                $product = Service::findOrFail($d->id);
            
                // Validate required properties before creating SalesService
                if (!isset($d->startDate)) {
                    return redirect()->back()->with('error', 'Start date is required for each service.');
                }
            
                $pProduct = new SalesService();
                $pProduct->sales_id = $sale->id;
                $pProduct->service_id = $d->id;
                $pProduct->service_plan_id = $d->selectedPlanId;
            
                // Ensure these properties exist and are correctly referenced
                $pProduct->location = $d->location ?? null;
                $pProduct->duration = $d->duration ?? null;
                $pProduct->duration_value = $d->duration_value ?? 1;
                $pProduct->start_date = $d->startDate ?? null;
                $pProduct->price = floatval($d->price); // Use the price from the selected plan
            
                // Calculate end date based on start date, duration, and duration value
                $startDate = new DateTime($d->startDate);
                $durationValue = $pProduct->duration_value;
            
                switch ($pProduct->duration) {
                    case 'Minutely':
                        $interval = "PT{$durationValue}M";
                        break;
                    case 'Hourly':
                        $interval = "PT{$durationValue}H";
                        break;
                    case 'Daily':
                        $interval = "P{$durationValue}D";
                        break;
                    case 'Monthly':
                        $interval = "P{$durationValue}M";
                        break;
                    case 'Yearly':
                        $interval = "P{$durationValue}Y";
                        break;
                    default:
                        return redirect()->back()->with('error', 'Invalid duration type.');
                }
            
                $startDate->add(new DateInterval($interval));
                $pProduct->end_date = $startDate->format('Y-m-d H:i:s'); // Save calculated end date
                $d->endDate = $startDate->format('Y-m-d H:i:s'); // Save calculated end date
                $pProduct->save();
                $total += floatval($pProduct->price); // Update total
            }
            
            $total = $total - $request->discount;
            $sale->sale_discount = $request->discount;

            $sale->amount = $total ;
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
                $paid = $customer->percentage == null ? (int) $request->payed : $percentage / 100 * $sale->amount;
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
           
    
            session()->flash('success', __('code.Sales saved successfully'));




            $soles = Sales::whereSlug($sale->slug)->first(); // Fetch the sales data
            $business = Business::find(get_b());
    
            if ($soles && $soles->client_email) {
                $data = [
                    'sales' => $soles,
                    'email' => $soles->client_email, // Ensure you have the client's email
                    'business' => $business,
                ];
    
                
                try {
                    Mail::to($data['email'])->send(new ProformaEmail($data));
                } catch (\Exception $e) {
                    // Log the error for debugging purposes
                    \Log::error('Proforma email sending failed: ' . $e->getMessage());
                    // Return a user-friendly error message
                    return redirect()->back()->with('error', 'Proforma email not sent. Check Internet connection.');
                }
                
                $dato['debt'] = $debt;
                $dato['service'] = Sales::with(['debt.customer', 'debt.company', 'salesProduct'])->findOrFail($sale->id);
                $dato['services_item'] = $sales_item;
                $dato['title'] = 'Create new Sales';

                if ($request->paymentStatus === 'Pending') {
                    return redirect()
                        ->route('user.shop.sales.proforma', $soles->slug)
                        ->with('success', 'Proforma invoice sent successfully!');
                } else {
                    // Use session()->flash for success message if loading the view
                    session()->flash('success', 'Proforma invoice sent successfully!');
                    return view('vendor.shop.service.record', $dato);
                }
                
            }
    
           
            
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
            if ($user->hasPermissions(get_b(), ['delete_transactions', 'delete_services'])) {
                $item->delete();
                session()->flash('success', 'Service soft deleted successfully by admin');
            } else {
                session()->flash('error', 'Cannot delete this service, it has some saved transactions');
            }
        } else {
            if ($user->hasPermissions(get_b(), 'delete_services')) {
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

    public function proformaInvoice($slug)
    {
        // Retrieve the sale instance using the slug
        $sale = Sales::whereSlug($slug)->first();
    
        // Check if the sale exists
        if (!$sale) {
            // Optionally, you can redirect or throw a 404 error if the sale doesn't exist
            return redirect()->back()->with('error', 'Sale not found.');
        }
    
        // Pass the sale instance to the view
        $data['sales'] = $sale;
        
        return view('vendor.shop.service.proforma')->with($data);
    }
    public function servInvoice($slug)
    {
        // Retrieve the sale instance using the slug
        $sale = Sales::whereSlug($slug)->first();
    
        // Check if the sale exists
        if (!$sale) {
            // Optionally, you can redirect or throw a 404 error if the sale doesn't exist
            return redirect()->back()->with('error', 'Sale not found.');
        }
    
        // Pass the sale instance to the view
        $data['sales'] = $sale;
        
        return view('vendor.shop.service.invoice')->with($data);
    }

    protected function generatePInvoicePdf(string $slug, $business): string
    {
        $sales = Sales::whereSlug($slug)->first();
        $data = [
            'sales' => $sales,
            'business' => $business,
            'title' => 'PROFORMA INVOICE',
        ];
    
        // Generate and return raw PDF content
        return Pdf::loadView('vendor.auto.proformainvoice_autoreport', $data)->output();
    }
    


    public function sendProformaEmail(string $slug)
    {
        $sales = Sales::whereSlug($slug)->first();
        $business = Business::find(get_b());
    
        if ($sales && $sales->client_email) {
            $data = [
                'sales' => $sales,
                'business' => $business,
            ];
    
            // Generate raw PDF content
            $pdfContent = $this->generatePInvoicePdf($slug, $business);
    
            try {
                // Send email with the raw PDF attached
                Mail::to($sales->client_email)->send(new ProformaEmail($data, $pdfContent));
                return back()->with('success', 'Proforma Invoice sent successfully!');
            } catch (\Exception $e) {
                \Log::error('Email sending failed: ' . $e->getMessage());
                return back()->with('error', 'Email not sent. Check Internet connection.');
            }
        }
    
        return back()->with('error', 'Email for Sale not found.');
    }
    


    public function sendInvoiceEmail($slug)
    {
        $sales = Sales::whereSlug($slug)->first();
        $business = Business::find(get_b());

        if ($sales && $sales->client_email) {
            $data = [
                'sales' => $sales,
                'business' => $business,
            ];

            // Generate raw PDF content
            $pdfContent = Pdf::loadView('vendor.auto.invoice_autoreport', $data)->output();

            try {
                // Send email with the PDF attached
                Mail::to($sales->client_email)->send(new InvoiceEmail($data, $pdfContent));
                return back()->with('success', 'Invoice sent successfully!');
            } catch (\Exception $e) {
                \Log::error('Email sending failed: ' . $e->getMessage());
                return back()->with('error', 'Email not sent. Check Internet connection.');
            }
        }

        return back()->with('error', 'Email for Sale not found.');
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

    public function updateInvoiceHeader(Request $request, $slug)
    {
        // Validate the input
        $request->validate([
            'invoice_header' => 'nullable|string|max:255',
        ]);

        // Find the sale by slug
        $sale = Sales::where('slug', $slug)->firstOrFail();

        // Set the invoice header, defaulting to the specified text if it's empty
        $sale->invoice_header = strtoupper(
            $request->input('invoice_header') ?: null
        );

        $sale->save();

        // Redirect back with a success message
        return redirect()->back()->with('success', 'Invoice header updated successfully.');
    }



    public function printInvoiceA4(Request $request)
    {

        $slug = $request->get('slug');
        $sales = Sales::whereSlug($slug)->first();
        $business = Business::find(get_b());

       
            $data = [
                'sales' => $sales,
                'business' => $business,
            ];


             // Generate the PDF using the prepared data
            $pdf = Pdf::loadView('vendor.auto.invoice_autoreport', $data);

            // Stream the PDF to the browser for viewing
            return $pdf->stream('Invoice_' . now()->format('Ymd_His') . '.pdf');


       
      
    }

    public function printProformaA4(Request $request)
    {

        $slug = $request->get('slug');
        $sales = Sales::whereSlug($slug)->first();
        $business = Business::find(get_b());

        if ($sales && $sales->client_email) {
            $data = [
                'sales' => $sales,
                'business' => $business,
            ];
        }
        

        // Generate the PDF using the prepared data
        $pdf = Pdf::loadView('vendor.auto.proformainvoice_autoreport', $data);

        // Stream the PDF to the browser for viewing
        return $pdf->stream('Proforma_Invoice_' . now()->format('Ymd_His') . '.pdf');
    }


    

}
