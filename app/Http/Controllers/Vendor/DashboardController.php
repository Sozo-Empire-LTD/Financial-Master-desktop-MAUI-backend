<?php

namespace App\Http\Controllers\Vendor;

use App\Business;
use App\Helpers\CurrencyConverter;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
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

        $selectedDayNumeric = Business::getSelectedDayNumeric();
        $carbonStartOfWeek = Carbon::now()->startOfWeek($selectedDayNumeric);
        $carbonEndOfWeek = Carbon::now();
        $mostRecentDay = $this->getMostRecentDay($selectedDayNumeric);

        $business = Business::find(get_b());
        $data['business'] = $business;
        $data['title'] = 'Dashboard';

        $data['value1'] = CurrencyConverter::convert($this->net_income_single(Carbon::now()->format('d/m/Y')) + $this->net_sales3(Carbon::now()->format('d/m/Y')));

        $data['value2'] = CurrencyConverter::convert($this->net_income($mostRecentDay->format('d/m/Y')) +
        $this->net_sales3($carbonStartOfWeek->format('d/m/Y')));

        $data['mostRecentDay'] = $mostRecentDay;
        $data['carbonStartOfWeek'] = $carbonStartOfWeek;
        $data['carbonEndOfWeek'] = $carbonEndOfWeek;
        $data['value3'] = CurrencyConverter::convert($this->net_income(Carbon::now()->startOfMonth()->format('d/m/Y')) + $this->net_sales3(Carbon::now()->startOfMonth()->format('d/m/Y')));

        // this the function chaining that was causing the bug
        // if (Business::find(get_b())->isOrg()){

        if ($business && $business->isOrg()){
            $data['value4'] = CurrencyConverter::convert($this->net_income(Carbon::now()->startOfYear()->format('d/m/Y')));
        }else{
            $data['value4'] = CurrencyConverter::convert($this->net_income(Carbon::now()->startOfYear()->format('d/m/Y')) + $this->net_sales3(Carbon::now()->startOfYear()->format('d/m/Y')));
        }


        return view('vendor.index')->with($data);
    }

    private function getMostRecentDay($dayOfWeek)
    {
        $today = Carbon::now();
        $mostRecentDay = $today->copy()->startOfWeek()->addDays($dayOfWeek - 1);

        if ($today->dayOfWeek < $dayOfWeek) {
            $mostRecentDay->subWeek();
        }

        return $mostRecentDay;
    }

    public function selectDay(Request $request)
    {
        $selectedDay = $request->input('selectedDay');
        $this->setSelectedDay($selectedDay);

        return redirect()->route('user.dashboard');
    }

    private function setSelectedDay($selectedDay)
    {
        $business = Business::where('id', get_b())->first();

        if ($business) {
            $carbonSelectedDay = Carbon::parse($selectedDay);

            // Ensure the start week is exactly the selected day
            $business->startWeek = $carbonSelectedDay->dayOfWeek == 0 ? 7 : $carbonSelectedDay->dayOfWeek; // 1 (Monday) to 7 (Sunday)

            // Calculate the end of the week (6 days after the start of the week)
            $business->endWeek = (($business->startWeek + 5) % 7) + 1;

            $business->save();
        }
    }

    public function net_income($date)
    {
        $now = Carbon::now()->addDay()->format('d/m/Y');
        $business = Business::find(get_b());

        if ($business) {
            $incomes = $business->incomes()
                ->where('created_at', '>=', Carbon::createFromFormat('d/m/Y', $date))
                ->where('created_at', '<=', Carbon::createFromFormat('d/m/Y', $now)->addDay()->format('Y-m-d'))
                ->get();


            $total = 0;


            foreach ($incomes as $income) {
                $total += $income->amount;
            }


            // Convert total to the business currency using CurrencyConverter
            $businessCurrency = $business->business_currency;

            return $total;
        } else {
            return 0;
        }
    }

    public function net_income_single($date)
    {
        $business = Business::find(get_b());

        if ($business) {
            // Filter incomes for the exact $date only
            $incomes = $business->incomes()
                ->whereDate('created_at', Carbon::createFromFormat('d/m/Y', $date))
                ->get();

            $total = 0;

            foreach ($incomes as $income) {
                $total += $income->amount;
            }

            // Convert total to the business currency using CurrencyConverter
            $businessCurrency = $business->business_currency;

            return $total;
        } else {
            return 0;
        }
    }


    public function net_sales($date)
    {
        $now = Carbon::now()->format('d/m/Y');
        $date = $date->subDay()->format('Y-m-d');
        $business = Business::find(get_b());
        if ($business) {
            $sales = $business->sales()->selectRaw('COALESCE(sum(amount),0) total')->whereIn('type', ['NORMAL', 'SERVICE'])->
                where('created_at', '>=', Carbon::createFromFormat('d/m/Y', $date))->
                where('created_at', '<=', Carbon::createFromFormat('d/m/Y', $now)->addDay()->format('Y-m-d'))
                ->get();

            return $sales->first()->total;
        } else {
            return 0;
        }
    }

    public function net_sales3($date)
    {
        $now = Carbon::now()->format('d/m/Y');
        $business = Business::find(get_b());
        if ($business) {
            $sales = $business->sales()->selectRaw('COALESCE(sum(amount),0) total')->whereIn('type', ['NORMAL', 'SERVICE'])->
                whereDate('created_at', '>=', Carbon::createFromFormat('d/m/Y', $date))->
                whereDate('created_at', '<=', Carbon::createFromFormat('d/m/Y', $now)->addDay()->format('Y-m-d'))->
                where('status', "Paid")
                ->get();

            return $sales->first()->total;
        } else {
            return 0;
        }
    }


}
