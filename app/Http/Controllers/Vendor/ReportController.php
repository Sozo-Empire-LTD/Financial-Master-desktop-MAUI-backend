<?php

namespace App\Http\Controllers\Vendor\POS;

use App\Business;
use App\Category;
use App\Http\Controllers\Controller;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use DateTime;

class CategoriesController extends Controller
{
    protected $search = [
        'q' => null,
        'limit' => 20,
        'type' => 'product'
    ];
    public function __construct()
    {
        $this->middleware('permission:create_categories', ['only' => ['create', 'store']]);
        $this->middleware('permission:see_categories', ['only' => ['index', 'show']]);
        $this->middleware('permission:update_categories', ['only' => ['update']]);
        $this->middleware('permission:update_categories', ['only' => ['update']]);
        $this->middleware('permission:delete_categories', ['only' => ['delete']]);
        $this->middleware('permission:see_reports');
    }
    public function index(Request $request)
    {
        $search = $this->search;
        $categories = [];
        if (\request('type') == 'income') {
            $data['title'] = "Income Categories";
            $categories = Business::find(get_b())->i_categories();
        } else if (\request('type') == 'expense') {
            $data['title'] = "Expense Categories";
            $categories = Business::find(get_b())->x_categories();
        } else {
            $data['title'] = "Product Categories";
            $categories = Business::find(get_b())->categories();
        }

        if ($request->get('q')) {
            $search['q'] = $request->get('q');
            $categories = $categories->where('name', 'like', '%' . $search['q'] . '%')
                ->orWhere('description', 'like', '%' . $search['q'] . '%')->orderBy('name');
        }

        if ($request->get('limit')) {
            $search['limit'] = $request->get('limit');
        }

        if ($request->get('type')) {
            $search['type'] = $request->get('type');
        }

        $data['categories'] = $categories->paginate($search['limit']);
        $data['search'] = $search;
        return view('vendor.shop.category.index')->with($data);
    }

    public function store(Request $request)
    {

        //       return $request->get('business');
        $search = [
            'to' => Carbon::now()->format('d/m/Y'),
            'from' => Carbon::now()->subWeek()->format('d/m/Y'),
        ];

        $now = Carbon::now()->addDay()->toDateString();
        $data['value1'] = $this->net_sales2(Carbon::now());
        $data['value2'] = $this->net_sales3(Carbon::now()->endOfWeek()->subWeek()->toDateString(), $now);
        $data['value3'] = $this->net_sales3(Carbon::now()->startOfMonth()->toDateString(), $now);


        $data['business'] = [get_b()];
        $products = Product::whereIn('shop_id', $data['business']);

        if (!empty($request->from)) {
            $search['from'] = $request->get('from');
            $products = $products->whereDate('created_at', '>=', $search['from']);
        }

        if (!empty($request->to)) {
            $search['to'] = $request->get('to');
            $products = $products->whereDate('created_at', '<=', $search['to']);

        }

        Log::debug($search);

        $data['search'] = $search;
        if (!empty($request->business)) {
            $data['business'] = [];

            foreach ($request->business as $id) {
                array_push($data['business'], $id);
            }
        }

        $data['title'] = ucwords("Sales report from ") . Carbon::createFromFormat('d/m/Y', $search['from'])->format('d M, Y') . " to " .
            Carbon::createFromFormat('d/m/Y', $search['to'])->format('d M, Y');
        $data['products'] = Product::whereIn('shop_id', $data['business'])
            ->groupBy('name')
            ->orderBy('name', 'ASC')
            ->get(
                array(
                    DB::raw('name as name'),
                    DB::raw('shop_id as shop_id'),
                    DB::raw('date(created_at) as date'),
                    DB::raw('group_concat(id) as ids'),
                    DB::raw('COUNT(*) as "number"'),
                    DB::raw('SUM(quantity) as "quantity"'),
                    DB::raw('SUM(price) as "price"')
                )
            );

        // return $data['products'];
        return view('vendor.report.sales_report')->with($data);
    }


    /**
     * Summary of net_sales3
     * @param mixed $date
     * @param mixed $now
     * @return mixed
     */
    function net_sales3($date, $now)
    {
        $business = Business::find(get_b());
        if ($business) {
            $sales = $business->sales()->selectRaw('COALESCE(sum(amount),0) total')->
                whereDate('created_at', '>=', $date)->
                whereDate('created_at', '<=', $now)
                ->get();
            return $sales->first()->total;
        } else {
            return redirect()->to(route('user.shop.categories.index'))->with('success', "Product Category created successfully");
        }
    }


    /**
     * Summary of purchase
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View|mixed
     */
      public function purchase(Request $request)
      {
        $search = [
            'to' => Carbon::now()->format('d/m/Y'),
            'from' => Carbon::now()->subWeek()->format('d/m/Y')
        ];
        $data['business'] = [get_b()];

        Product::whereIn('shop_id', $data['business']);

        if (!empty($request->business)) {
            $data['business'] = [];

            foreach ($request->business as $id) {
                array_push($data['business'], $id);
            }
        }

        if ($request->get('from')) {
            $search['from'] = $request->get('from');
        }

        if ($request->get('to')) {
            $search['to'] = $request->get('to');
        }

        $data['search'] = $search;

        $data['value1'] = $this->net_purchase2(Carbon::now());
        $data['value2'] = $this->net_purchase(Carbon::now()->startOfWeek(Carbon::MONDAY)->subWeek()->format('d/m/Y'), );
        $data['value3'] = $this->net_purchase(Carbon::now()->startOfMonth()->subMonth()->format('d/m/Y'));

        $data['title'] = "Purchase report from " . Carbon::createFromFormat('d/m/Y', $search['from'])->format('d M, Y') . " to " .
            Carbon::createFromFormat('d/m/Y', $search['to'])->format('d M, Y');

        $startDate = Carbon::createFromFormat('d/m/Y', $search['from'])->format('Y-m-d');
        // Replace with your desired start date
        $endDate = Carbon::createFromFormat('d/m/Y', $search['to'])->format('Y-m-d');
        // Replace with your desired end date

        $data['products'] = Product::where('shop_id', $data['business'])
            ->groupBy('name')
            ->orderBy('name', 'ASC')
            ->get([
                DB::raw('name as name'),
                DB::raw('date(created_at) as date'),
                DB::raw('group_concat(id) as ids'),
                DB::raw('COUNT(*) as "number"'),
                DB::raw('SUM(quantity) as "quantity"'),
                DB::raw('SUM(price) as "price"')
            ])
            ->map(function ($product) use ($startDate, $endDate) {

                $purchasedWithinDateRange = $product->where('created_at', '>=', $startDate)->where('created_at', '<=', $endDate)->
                    whereDate(DB::raw('DATE(created_at)'), [$startDate, $endDate])
                    ->get();
                $product->quantity = $purchasedWithinDateRange->sum('pivot.quantity');
                $product->price = $purchasedWithinDateRange->sum('pivot.price');
                $product->number = $purchasedWithinDateRange->count('pivot.number');
                $product->id = $purchasedWithinDateRange->find('pivot.id');

                return $product;
            });

        return view('vendor.report.purchase_report')->with($data);
    }


    public function update(Request $request, $slug)
    {
        //
        $this->validate($request, [
            'name' => 'required',
        ]);

        $category = Category::whereSlug($slug)->first();

        $category->name = $request->input('name');
        $category->description = $request->input('description');
        $category->save();

        return redirect()->to(route('user.shop.categories.index', ['type' => $category->type]))->with('s', "Update was done successfully");
    }

    /**
     * Delete the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $slug
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $slug)
    {
        $search = [
            'to' => Carbon::now(),
            // date('d/m/Y'),
            'type' => 'income',
            'from' => Carbon::now()->subWeek()
            // ->format('d/m/Y')
        ];

        $data['business'] = [get_b()];
        if (!empty($request->business)) {
            $data['business'] = [];

            foreach ($request->business as $id) {
                array_push($data['business'], $id);
            }
        }

        if ($request->get('from')) {
            $search['from'] = $request->get('from');
        }

        if ($request->get('to')) {
            $search['to'] = $request->get('to');
        }
        $search['type'] = $request->get('type', 'income');

        if ($request->get('type', 'income') == 'income') {

            $data['title'] = ucwords("Income category report");
            $data['categories'] = Category::whereIn('business_id', $data['business'])
                ->where('type', 'income')->whereHas(
                    'incomes',
                    function ($q) use ($search) {

                        $q->where('created_at', '>=', Carbon::make($search['from'])->format('Y-m-d'))
                            ->where('created_at', '<=', Carbon::make($search['to'])->format('Y-m-d'));
                    }
                )->paginate(20);
        } else {
            $category->delete();
            $request->session()->flash('success', "Category deleted successfully");
        }

        return redirect()->back();
    }

}
