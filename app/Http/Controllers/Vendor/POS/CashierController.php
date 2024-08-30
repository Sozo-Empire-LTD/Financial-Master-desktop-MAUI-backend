<?php

namespace App\Http\Controllers\Vendor\POS;

use App\Business;
use App\Http\Controllers\Controller;
use App\Product;
use App\Sales;
use App\SalesProduct;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CashierController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:create_cashier', ['only' => ['create', 'store']]);
        $this->middleware('permission:see_cashier', ['only' => ['index', 'show']]);
        $this->middleware('permission:update_cashier', ['only' => ['update']]);
        $this->middleware('permission:delete_cashier', ['only' => ['delete']]);
    }

    public function index(Request $request)
    {
        $search = [
            'q' => $request->get('q'),
            'limit' => $request->get('limit') ?? Session::get('per_page', 20),
            'to' => $request->get('to') ? Carbon::make($request->get('to'))->endOfDay() : Carbon::now(),
            'from' => $request->get('from') ? Carbon::make($request->get('from'))->startOfDay() : Carbon::now()->subWeek(),
        ];
    
        $sales = Business::find(get_b())->sales()
            ->with(['user', 'products'])
            ->where('type', 'NORMAL')
            ->whereBetween('updated_at', [$search['from'], $search['to']]);
    
        if ($search['q']) {
            $sales = $sales->where(function ($query) use ($search) {
                $query->where('client_name', 'LIKE', '%' . $search['q'] . '%')
                      ->orWhere('amount', 'LIKE', '%' . $search['q'] . '%')
                      ->orWhereHas('products', function ($q) use ($search) {
                          $q->where('name', 'LIKE', '%' . $search['q'] . '%');
                      })
                      ->orWhereHas('user', function ($q) use ($search) {
                          $q->where('first_name', 'LIKE', '%' . $search['q'] . '%')
                            ->orWhere('last_name', 'LIKE', '%' . $search['q'] . '%');
                      });
            });
        }
    
        $sales = $sales->where('status', 'Awaiting Approval')
                       ->orderBy('updated_at', 'DESC')
                       ->paginate($search['limit']);
    
        $data = [
            'search' => $search,
            'title' => ucwords('All Sales from ') . $search['from']->format('d M, Y') . ' to ' . $search['to']->format('d M, Y'),
            'sales' => $sales
        ];
    
        return view('vendor.shop.cashier.index')->with($data);
    }
    

    public function show(Request $request, $slug)
    {
        $sales = Sales::whereSlug($slug)->first();
        $data['sales'] = $sales;
        $data['title'] = 'Order Details';

        return view('vendor.shop.cashier.show')->with($data);
    }

    public function accept_order($id)
    {
        $data = Sales::find($id);
        $data->status = 'Paid';
        $data->cashier_id = \Auth::user()->id;
        $data->save();

        return redirect()->back();
    }

    public function deny_order($id)
    {
        $data = Sales::find($id);
        $data->status = 'Denied';

        $salesProducts = SalesProduct::where('sales_id', $id)->get();

        foreach ($salesProducts as $salesP) {
            $product = Product::find($salesP->product_id);

            // Calculate the new C_quantity by subtracting the sales quantity
            $newCQuantity = $product->C_quantity() - $salesP->quantity;

            // No need to save C_quantity to the database
        }

        $data->save();

        return redirect()->back()->with('success', 'Sales order denied successfully.');
    }
}
