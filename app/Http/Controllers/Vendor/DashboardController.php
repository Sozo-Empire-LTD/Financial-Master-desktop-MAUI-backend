<?php

namespace App\Http\Controllers\Vendor;

use App\Business;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:user');
    }


    public function index()
    {
        Log::debug(Carbon::now()->startOfMonth()->format('d/m/Y'));
        $data['title'] = "Dashboard";
        $data['value1'] = $this->net_income(Carbon::now()->subDay()->format('d/m/Y')) + $this->net_sales2(Carbon::now());
        $data['value2'] = $this->net_income(Carbon::now()
            ->startOfWeek(Carbon::MONDAY)->setTime(00, 00, 00)->subWeek()->format('d/m/Y')) +
            $this->net_sales3(Carbon::now()->endOfWeek(Carbon::SUNDAY)->setTime(23, 59, 59)->subWeek()->format('d/m/Y'));
        $data['value3'] = $this->net_income(Carbon::now()->startOfMonth()->format('d/m/Y')) + $this->net_sales3(Carbon::now()->startOfMonth()->format('d/m/Y'));
        $data['value4'] = $this->net_income(Carbon::now()->startOfYear()->format('d/m/Y')) + $this->net_sales3(Carbon::now()->startOfYear()->format('d/m/Y'));
        return view('vendor.index')->with($data);

    }

    function net_income($date)
    {
        $now = Carbon::now()->addDay()->format('d/m/Y');
        $business = Business::find(get_b());
        if ($business) {
            $incomes = $business->incomes()->where('updated_at', '>=', Carbon::createFromFormat('d/m/Y', $date))->
                where('updated_at', '<=', Carbon::createFromFormat('d/m/Y', $now)->addDay()->format('Y-m-d'))
                ->get();
            $total = 0;
            foreach ($incomes as $income) {
                $total += $income->amount;
            }
            return $total;
        } else {
            return 0;
        }
    }

    function net_sales($date)
    {
        $now = Carbon::now()->format('d/m/Y');
        $business = Business::find(get_b());
        if ($business) {
            $sales = $business->sales()->selectRaw('COALESCE(sum(amount),0) total')->where('type','=','NORMAL')->
                where('updated_at', '>=', Carbon::createFromFormat('d/m/Y', $date))->
                where('updated_at', '<=', Carbon::createFromFormat('d/m/Y', $now)->addDay()->format('Y-m-d'))
                ->get();
            return $sales->first()->total;
        } else {
            return 0;
        }
    }
    function net_sales3($date)
    {
        $now = Carbon::now()->format('d/m/Y');
        $business = Business::find(get_b());
        if ($business) {
            $sales = $business->sales()->selectRaw('COALESCE(sum(amount),0) total')->where('type','=','NORMAL')->
                whereDate('created_at', '>=', Carbon::createFromFormat('d/m/Y', $date))->
                whereDate('created_at', '<=', Carbon::createFromFormat('d/m/Y', $now)->addDay()->format('Y-m-d'))
                ->get();
            return $sales->first()->total;
        } else {
            return 0;
        }
    }

    function net_sales2($date)
    {
        Log::debug($date);
        $business = Business::find(get_b());
        if ($business) {
            $sales = $business->sales()->selectRaw('COALESCE(sum(amount),0) total')->where('type','=','NORMAL')->
                whereDate('created_at', $date)
                ->get();
            return $sales->first()->total;
        } else {
            return 0;
        }
    }
}
