<?php

namespace App\Http\Controllers\Vendor\POS;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Business;
use App\Customer;
use App\Debt;
use App\Product;
use App\Purchase;
use App\Sales;
use App\SalesProduct;
use App\Transactions;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Intervention\Image\ImageManagerStatic as Image;
use DateTime;

class CashierController extends Controller
{

    public function __construct()
    {
        // $this->middleware('permission:create_cashier', ['only' => ['create', 'store']]);
        $this->middleware('permission:see_cashier', ['only' => ['index', 'show']]);
        $this->middleware('permission:update_cashier', ['only' => ['update']]);
        $this->middleware('permission:delete_cashier', ['only' => ['delete']]);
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
        $data['title'] = "All Sales from " . Carbon::make($search['from'])->format('d M, Y')
            . " to " . Carbon::make($search['to'])->format('d M, Y');
        $data['sales'] = $sales->where('type', 'NORMAL')->orderBy('updated_at', 'DESC')->paginate($search['limit']);
        return view('vendor.shop.cashier.index')->with($data);
    }

    public function show(Request $request, $slug)
    {
        $sales = Sales::whereSlug($slug)->first();
        $data['sales'] = $sales;
        $data['title'] = "Order Details";
        return view('vendor.shop.cashier.show')->with($data);

    }

    public function accept_order($id)
    {
        $data = Sales::find($id);
        $data->status = 'Paid';
        $data->save();
        return redirect()->back();
    }
    public function deny_order($id)
    {
        $data = Sales::find($id);
        $data->status = 'Payment failed';
        $data->save();
        return redirect()->back();
    }
    public function cancel_order($id)
    {
        $data = Sales::find($id);
        $data->status = 'Cancelled';
        $data->save();
        return redirect()->back();
    }

    public function accept_order($id)
    {
        $data = Sales::find($id);
        $data->status='Paid';
        $data->save();
        return redirect()->back();
    }
    public function deny_order($id)
    {
        $data = Sales::find($id);
        $data->status='Denied';
        $data->save();
        return redirect()->back();
    }
    public function cancel_order($id)
    {
        $data = Sales::find($id);
        $data->status='Cancelled';
        $data->save();
        return redirect()->back();
    }



    


}
