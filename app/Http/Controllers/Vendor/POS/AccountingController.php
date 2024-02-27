<?php

namespace App\Http\Controllers\Vendor\POS;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Business;

class AccountingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    public function balanceSheet()
    {
        //
        $business = Business::find(get_b());
        $sales = $business->sales()->where('status', 'paid')->get();
        $incomes = Business::find(get_b())->incomes()->get();
        $debts = Business::find(get_b())->debts()->get();
        $defects = Business::find(get_b())->defects()->get();
        $purchases = Business::find(get_b())->purchases()->where('status', 'paid')->get();
        $prepaid = Business::find(get_b())->assets()->where('category', 'prepaid')->get();
        $data['ppe'] = Business::find(get_b())->assets()->where('category', 'pp&e')->get()->sum('amount');
        $data['l_investment'] = Business::find(get_b())->assets()->where('category', 'l_investment')->get()->sum('amount');
        $data['s_investment'] = Business::find(get_b())->assets()->where('category', 's_investment')->get()->sum('amount');

        $data['s_debts'] = Business::find(get_b())->liabilities()->where('category', 's_debts')->get()->sum('amount');
        $data['l_debts'] = Business::find(get_b())->liabilities()->where('category', 'l_debts')->get()->sum('amount');
        $data['tax'] = Business::find(get_b())->liabilities()->where('category', 'tax')->get()->sum('amount');
        $data['wages'] = Business::find(get_b())->liabilities()->where('category', 'wages')->get()->sum('amount');
        $data['others'] = Business::find(get_b())->liabilities()->where('category', 'others')->get()->sum('amount');
        $data['expenses'] = Business::find(get_b())->expenses()->where('status', 'spent')->get()->sum('amount');


        $debtOwed = 0;
        $purch = 0;
        $saleT = 0;
        foreach ($debts as $debt) {
            if ($debt->total && $debt->paid) {
                $d = $debt->total - $debt->paid;
                $debtOwed += $d;
            }
        };
        foreach ($purchases as $purchase) {
            $purch += $purchase->amount;
        }
        foreach ($sales as $sale) {
            $saleT += $sale->amount;
        }


        $data['purchT'] = $purch;
        $data['inventory'] = $purch - $saleT;
        $data['debtOwed'] = $debtOwed;
        $data['incomes'] = $incomes->sum('amount');
        $data['purchases'] = $purchases->sum('amount');
        $data['sales'] = $sales->sum('amount');
        $data['defects'] = $defects->sum('amount');
        $data['prepaid'] = $prepaid->sum('amount');
        $data['title'] = "Balance Sheet Report";
        return view('vendor.shop.accounting.balance_sheet_report')->with($data);
    }

    public function PLStatement()
    {

       
        $data['title'] = "Profit Loss Statement";
        return view('vendor.shop.accounting.profit_loss_statement')->with($data);
        
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
