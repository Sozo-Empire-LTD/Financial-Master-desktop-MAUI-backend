<?php

namespace App\Http\Controllers\Vendor;

use App\Business;
use App\Transactions;
use App\Helpers\CurrencyConverter;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:user,api');
    }

    public function index()
    {
        Log::debug(Carbon::now()->startOfMonth()->format('d/m/Y'));

        $selectedDayNumeric = Business::getSelectedDayNumeric();
        $carbonStartOfWeek = Carbon::now()->startOfWeek($selectedDayNumeric);
        $carbonEndOfWeek = Carbon::now();
        $mostRecentDay = $this->getMostRecentDay($selectedDayNumeric);

        // dd($selectedDayNumeric,$carbonStartOfWeek,$carbonEndOfWeek,$mostRecentDay);

        $business = Business::find(get_b());
        $businessId = get_b();
        $data['business'] = $business;
        $data['title'] = 'Dashboard';

        $data['value1'] = CurrencyConverter::convert($this->net_income_single(Carbon::now()->format('d/m/Y'), $businessId) + $this->net_sales3(Carbon::now()->format('d/m/Y'), $businessId));

        $data['value2'] = CurrencyConverter::convert($this->net_income($mostRecentDay->format('d/m/Y'), $businessId) +
        $this->net_sales3($carbonStartOfWeek->format('d/m/Y'), $businessId));

        $data['mostRecentDay'] = $mostRecentDay;
        $data['carbonStartOfWeek'] = $carbonStartOfWeek;
        $data['carbonEndOfWeek'] = $carbonEndOfWeek;
        $data['value3'] = CurrencyConverter::convert($this->net_income(Carbon::now()->startOfMonth()->format('d/m/Y'), $businessId) + $this->net_sales3(Carbon::now()->startOfMonth()->format('d/m/Y'), $businessId));

        // this the function chaining that was causing the bug
        // if (Business::find(get_b())->isOrg()){

        if ($business && $business->isOrg()){
            $data['value4'] = CurrencyConverter::convert($this->net_income(Carbon::now()->startOfYear()->format('d/m/Y'), $businessId));
        }else{
            $data['value4'] = CurrencyConverter::convert($this->net_income(Carbon::now()->startOfYear()->format('d/m/Y'), $businessId) + $this->net_sales3(Carbon::now()->startOfYear()->format('d/m/Y'), $businessId));
        }


        return view('vendor.index')->with($data);
    }

    public function dashBoardDetails(REQUEST $request, $businessId)
    {
        try {
            // Log the start of the month for debugging purposes
            Log::debug(Carbon::now()->startOfMonth()->format('d/m/Y'));

            // Get the selected numeric day for the start of the week
            $selectedDayNumeric = Business::getSelectedDayNumeric();
            $carbonStartOfWeek = Carbon::now()->startOfWeek($selectedDayNumeric);
            $carbonEndOfWeek = Carbon::now(); // End of the week is today
            $mostRecentDay = $this->getMostRecentDay($selectedDayNumeric);



            // Fetch business details
            $business = Business::find($businessId);

            // If business does not exist, return a 404 error response
            if (!$business) {
                return response()->json(['error' => 'Business not found'], 404);
            }

            // Prepare financial data for the dashboard
            $data = [
                'selectedDayNumeric' => $selectedDayNumeric,
                'business' => $business,
                'value1' => CurrencyConverter::convert(
                    $this->net_income_single(Carbon::now()->format('d/m/Y'), $businessId) +
                    $this->net_sales3(Carbon::now()->format('d/m/Y'), $businessId)

                ),
                'value2' => CurrencyConverter::convert(
                    $this->net_income($mostRecentDay->format('d/m/Y'), $businessId) +
                    $this->net_sales3($carbonStartOfWeek->format('d/m/Y'), $businessId)
                ),
                'mostRecentDay' => $mostRecentDay,
                'carbonStartOfWeek' => $carbonStartOfWeek,
                'carbonEndOfWeek' => $carbonEndOfWeek,
                'value3' => CurrencyConverter::convert(
                    $this->net_income(Carbon::now()->startOfMonth()->format('d/m/Y'), $businessId) +
                    $this->net_sales3(Carbon::now()->startOfMonth()->format('d/m/Y'), $businessId)
                ),
            ];

            // Determine value4 based on whether the business is an organization
            if ($business->isOrg()) {
                $data['value4'] =  CurrencyConverter::convert($this->net_income(Carbon::now()->startOfYear()->format('d/m/Y'), $businessId));

            } else {
                $data['value4'] =  CurrencyConverter::convert($this->net_income(Carbon::now()->startOfYear()->format('d/m/Y'), $businessId) + $this->net_sales3(Carbon::now()->startOfYear()->format('d/m/Y'), $businessId));
            }

            // // Fetch the latest 10 transactions for the business
            // $transactions = $business->transactions()->latest()->take(20)->get();
            $transactions = Transactions::getBusinessTransactions($businessId);


            // Add transactions to response data
            $data['transactions'] = $transactions;

            // Return a successful JSON response with the dashboard data
            return response()->json(['success' => true, 'data' => $data], 200);
        } catch (\Exception $e) {
            // Catch any unexpected errors and return a 500 response
            return response()->json([
                'error' => 'An error occurred',
                'message' => $e->getMessage()
            ], 500);
        }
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

    public function net_income($date, $businessId)
    {
        $now = Carbon::now()->addDay()->format('d/m/Y');
        $business = Business::find($businessId);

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

    public function net_income_single($date, $businessId)
    {
        $business = Business::find($businessId);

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


    public function net_sales($date , $businessId)
    {
        $now = Carbon::now()->format('d/m/Y');
        $date = $date->subDay()->format('Y-m-d');
        $business = Business::find($businessId);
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

    public function net_sales3($date, $businessId)
    {
        $now = Carbon::now()->format('d/m/Y');
        $business = Business::find($businessId);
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
