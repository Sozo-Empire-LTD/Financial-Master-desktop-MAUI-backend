<?php

namespace App\Http\Controllers;

use App\Company;
use App\Customer;
use App\Debt;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class CompanyController extends Controller
{
    protected $search = [
        'q' => null,
        'limit' => 20,
        'sort' => 'quantity'
    ];
    public function index(Request $request){
        $search = $this->search;
        $companies = \App\Business::find(get_b())->companies();
        if ($request->get('q')) {
            $search['q'] = $request->get('q');
            $companies = $companies->where('name', 'like', '%' . $search['q'] . '%');
        }

        if ($request->get('limit')) {
            $search['limit'] = $request->get('limit');
            Session::put('per_page', $request->limit);
        }
        else {
            if(!empty(Session::get('per_page'))){
                $search['limit'] = Session::get('per_page');
            }
        }

        $data['title'] = "Companies";
        $data['companies'] = $companies->paginate($search['limit']);
        $data['search'] = $search;
        return view('vendor.shop.debt_company.index')->with($data);
    }

    public function create(){
        $data['title'] = "Create Company";
        return view('vendor.shop.debt_company.create')->with($data);
    }

    public function store(Request $request){
        $this->validate($request, [
            'name' => 'required',
        ]);
        $company = Company::create([
            'name' => $request->name,
            'description' => $request->description,
            'business_id' => get_b(),
        ]);
        return redirect()->to(route('user.shop.companies.index'));
    }

    public function show(Request $request, $company_id){
        $search  = [
            'q' => null,
            'limit' => 20,
            'to' => Carbon::now(),
            'from' => Carbon::now()->subWeek()
        ];
        $debts = Debt::with(['customer', 'company'])->where('company_id', $company_id);


        if ($request->get('limit')) {
            $search['limit'] = $request->get('limit');
            Session::put('per_page', $request->limit);
        }
        if ($request->get('from')) {
            $search['from'] = $request->get('from');
            $debts  = $debts->where('updated_at', '>=', Carbon::make( $search['from']));
        }


        if ($request->get('to')) {
            $search['to'] = $request->get('to');
            $debts  = $debts->where('updated_at', '<=', Carbon::make( $search['to'])->addDay());
        }
        $company = Company::findOrFail($company_id);
        $customers = Customer::where('company_id', $company_id)->take(10)->get();
        $data['title'] = $company->name;
        $data['company'] = $company;
        $data['customers'] = $customers;
        $data['debts'] = $debts->paginate($search['limit']);
        $data['search'] = $search;
        return view('vendor.shop.debt_company.show')->with($data);
    }

    public function edit($company_id){
        $company = Company::findOrFail($company_id);
        $data['title'] = "Edit {$company->name} Company";
        $data['item'] = $company;
        return view('vendor.shop.debt_company.edit')->with($data);
    }

    public function update(Request $request, $company_id){
        $this->validate($request, [
            'name' => 'required',
        ]);
        $company = Company::findOrFail($company_id);
        $company->fill($request->all());
        $company->save();
        return redirect()->to(route('user.shop.companies.index'));
    }

    public function destroy($company_id){
        $company = Company::findOrFail($company_id);

        // Delete Customers
        $company->delete();
        return redirect()->to(route('user.shop.companies.index'));
    }

}
