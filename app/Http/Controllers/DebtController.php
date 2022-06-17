<?php

namespace App\Http\Controllers;

use App\Debt;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class DebtController extends Controller
{
    public function index(Request $request){
        $search  = [
            'q' => null,
            'limit' => 20,
            'to' => Carbon::now(),
            'from' => Carbon::now()->subWeek()
        ];
        $debts = \App\Business::find(get_b())->debts(['customer', 'company']);


        if ($request->get('limit')) {
            $search['limit'] = $request->get('limit');
        }
        if($request->get('q')){
            $search['q'] = $request->get('q');
            $debts = $debts->where('company_id', $request->get('q'));
        }
        if ($request->get('from')) {
            $search['from'] = $request->get('from');
            $debts  = $debts->where('updated_at', '>=', Carbon::make( $search['from']));
        }


        if ($request->get('to')) {
            $search['to'] = $request->get('to');
            $debts  = $debts->where('updated_at', '<=', Carbon::make( $search['to'])->addDay());
        }

        $data['title'] = "Debts";
        $data['debts'] = $debts->paginate($search['limit']);
        $data['search'] = $search;
        return view('vendor.shop.debt_company.debts.index')->with($data);
    }

    public function show($debt_id){
        $debt = Debt::with(['company', 'customer'])->findOrFail($debt_id);
        $data['title'] = $debt->name;
        $data['debt'] = $debt;

        return view('vendor.shop.debt_company.debts.show')->with($data);
    }

    public function payDebt($debt_id){
        $debt = Debt::findOrFail($debt_id);
        $debt->status = 'PAID';
        $debt->save();
        return redirect()->back()->with('success', "Debt Payment Successful");

    }

}
