<?php

namespace App\Http\Controllers;

use App\Customer;
use App\Debt;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class CustomerController extends Controller
{
    protected $search = [
        'q' => null,
        'limit' => 20,
        'sort' => 'quantity',
    ];

    public function index(Request $request)
    {
        $search = [
            'q' => null,
            'limit' => 20,
            'to' => Carbon::now(),
            'from' => Carbon::now()->subWeek(),
        ];
        $customers = \App\Business::find(get_b())->customers();
        if ($request->get('q')) {
            $search['q'] = $request->get('q');
            $customers = $customers->where('name', 'like', '%' . $search['q'] . '%');
        }

        if ($request->get('limit')) {
            $search['limit'] = $request->get('limit');
            Session::put('per_page', $request->limit);
        } else {
            if (!empty(Session::get('per_page'))) {
                $search['limit'] = Session::get('per_page');
            }
        }

        $data['title'] = 'Customers';
        $data['customers'] = $customers->paginate($search['limit']);
        $data['search'] = $search;

        return view('vendor.shop.debt_company.customers.index')->with($data);
    }

    public function companyCustomers($company_id)
    {
        $customers = Customer::where('company_id', $company_id)->get();
    }

    public function create()
    {
        $data['title'] = 'Register Customer';
        $data['companies'] = \App\Business::find(get_b())->companies();
        Log::debug($data['companies']->get());

        return view('vendor.shop.debt_company.customers.create')->with($data);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
        ]);
        if ($request->company) {
            $request->merge(['company_id' => $request->company]);
        } else {
            $request->merge(['company_id' => null]);
        }
        Customer::create([
            'name' => $request->name,
            'company_id' => $request->company_id,
            'percentage' => $request->percentage,
            'business_id' => get_b(),
        ]);

        return redirect()->to(route('user.shop.customers.index'));
    }

    public function show(Request $request, $customer_id)
    {
        $search = [
            'limit' => 20,
            'type' => 'Transactions',
            'from' => Carbon::now(),
            'to' => Carbon::now()->addDay(),
        ];

        if ($request->get('limit')) {
            $search['limit'] = $request->get('limit');
            Session::put('per_page', $request->limit);
        }
        $debts = Debt::where('customer_id', $customer_id);
        if ($request->get('from')) {
            $search['from'] = $request->get('from');
            $debts = $debts->where('updated_at', '>=', Carbon::make($search['from']));
        }
        if ($request->get('to')) {
            $search['to'] = $request->get('to');
            $debts = $debts->where('updated_at', '<=', Carbon::make($search['to'])->addDay());
        }
        $customer = Customer::findOrFail($customer_id);
        $data['title'] = $customer->name;
        $data['customer'] = $customer;
        $data['debts'] = $debts->paginate($search['limit']);
        $data['sub_title'] = $search['type'] . ' ' . 'history for ' . $customer->name . ' from   ' . Carbon::make($search['from']) . '   to   '
            . Carbon::make($search['to']);
        $data['search'] = $search;

        return view('vendor.shop.debt_company.customers.show')->with($data);
    }

    public function edit($customer_id)
    {
        $customer = Customer::findOrFail($customer_id);
        $data['title'] = "Edit {$customer->name} Details";
        $data['companies'] = \App\Business::find(get_b())->companies();
        $data['item'] = $customer;

        return view('vendor.shop.debt_company.customers.edit')->with($data);
    }

    public function update(Request $request, $customer_id)
    {
        $this->validate($request, [
            'name' => 'required',
            'percentage' => 'required',
        ]);
        if ($request->company) {
            $request->merge(['company_id' => $request->company]);
        } else {
            $request->merge(['company_id' => null]);
        }
        $customer = Customer::findOrFail($customer_id);
        $customer->name = $request->name;
        $customer->percentage = $request->percentage;
        $customer->company_id = $request->company_id;
        $customer->save();

        return redirect()->to(route('user.shop.customers.index'));
    }
}
