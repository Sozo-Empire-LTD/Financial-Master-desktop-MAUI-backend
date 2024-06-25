<?php

namespace App\Http\Controllers;

use App\Business;
use App\ScheduledReport;
use App\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReportSettingsController extends Controller
{
    //
    public function showPopupModal(Request $request)
    {
        $businessId = get_b();

        // Check if the record exists for the current business
        $existingRecord = ScheduledReport::where('business_id', $businessId)->first();

        $data['frequencies'] = $existingRecord;

        return view('settings.index')->with($data);
    }

    public function savePreferences(Request $request)
    {
        $businessId = get_b();
        $reportPreferences = ScheduledReport::where('business_id', $businessId)->first();

        if ($reportPreferences) {
            // Update report preferences
            $reportPreferences->report_intervals = $request->input('frequency');
            $reportPreferences->valuation = $request->input('valuation');
            $reportPreferences->income = $request->input('income');
            $reportPreferences->expense = $request->input('expense');
            $reportPreferences->sales = $request->input('sales');
            $reportPreferences->transfers = $request->input('transfers');
            $reportPreferences->purchases = $request->input('purchases');
            $reportPreferences->general = $request->input('general');
            $reportPreferences->save();

            $request->session()->flash('success', 'Report preferences updated successfully');

            return redirect(route('user.org.show', Business::find(get_b())->slug));
        } else {
            // Handle the case where the record does not exist
            return redirect()->back()->with('error', 'Report preferences record not found');
        }
    }

    public function showSettings()
    {
        $intervals = getUserPreferences(auth()->user());

        return view('settings', ['intervals' => $intervals]);
    }

    public function salesGenerateReport(Request $request)
    {
        $currentDate = Carbon::now();

        $search = [
            'to' => $request->get('to', $currentDate->format('Y-m-d')),
            'from' => $request->get('from', $currentDate->subWeek()->format('Y-m-d')),
        ];

        $now = $currentDate->addDay()->toDateString();

        $data = [
            'value1' => $this->net_sales2($currentDate),
            'value2' => $this->net_sales3($currentDate->endOfWeek()->subWeek()->toDateString(), $now),
            'value3' => $this->net_sales3($currentDate->startOfMonth()->toDateString(), $now),
            'business' => [$request->get('business_id', null)], // Assuming business_id is present in the request
            'search' => $search,
            'title' => ucwords('Sales report from ') . Carbon::parse($search['from'])->format('d M, Y') . ' to ' .
                Carbon::parse($search['to'])->format('d M, Y'),
        ];

        // No need to check for 'business' in the request, directly use 'business_id' if present
        // If 'business_id' is not present, 'business' will be an array with null, you might want to handle this accordingly.

        $products = Product::whereIn('shop_id', $data['business'])
            ->when(!empty($request->start_date), function ($query) use ($search) {
                $query->whereDate('created_at', '>=', $search['from']);
            })
            ->when(!empty($request->to), function ($query) use ($search) {
                $query->whereDate('created_at', '<=', $search['to']);
            })
            ->groupBy('name', 'shop_id', DB::raw('date(created_at)'))
            ->orderBy('name', 'ASC')
            ->get([
                DB::raw('name'),
                DB::raw('shop_id'),
                DB::raw('date(created_at) as date'),
                DB::raw('group_concat(id) as ids'),
                DB::raw('COUNT(*) as number'),
                DB::raw('SUM(quantity) as quantity'),
                DB::raw('SUM(price) as price'),
            ]);

        $data['products'] = $products;

        $pdf = PDF::loadView('vendor.report_print.sales_print', $data);

        return $pdf->download('sales_print.pdf', 'Sales Report');
    }
}
