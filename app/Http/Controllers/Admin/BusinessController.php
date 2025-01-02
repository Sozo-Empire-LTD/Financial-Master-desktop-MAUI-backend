<?php

namespace App\Http\Controllers\Admin;

use App\Business;
use App\Currency;
use App\Http\Controllers\Controller;
use App\Mail\Businesses;
use App\Product;
use App\ProductUnit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class BusinessController extends Controller
{
    protected $search = [
        'q' => null,
        'limit' => 20,
    ];

    public function index(Request $request)
    {
        $search = $this->search;
        $businesses = new Business();

        if ($request->get('q')) {
            $search['q'] = $request->get('q');
            $businesses = $businesses->where('name', 'like', '%' . $search['q'] . '%');
        }

        if ($request->get('limit')) {
            $search['limit'] = $request->get('limit');
        }
        $businesses = $businesses->paginate($search['limit']);
        $data['title'] = 'Organisation';
        $data['businesses'] = $businesses;
        $data['search'] = $search;

        return view('admin.business.index')->with($data);
    }

    public function updateRateChange(Request $request, $id)
    {
        $orgsid = $id;

        DB::table('business_allow')->updateOrInsert(
            ['business_id' => $orgsid],
            ['rate_change' => $request->input('rate_change')]
        );

        return redirect()->back()->with('success', 'Rate Change updated successfully!');
    }

    public function updateSplitSale(Request $request, $id)
    {
        $orgsid = $id;

        DB::table('business_allow')->updateOrInsert(
            ['business_id' => $orgsid],
            ['split_sales' => $request->input('split_sales')]
        );

        return redirect()->back()->with('success', 'Split Sale updated successfully!');
    }

    public function updateStockBorrow(Request $request, $id)
    {
        $orgsid = $id;

        DB::table('business_allow')->updateOrInsert(
            ['business_id' => $orgsid],
            ['stock_borrow' => $request->input('stock_borrow')]
        );

        return redirect()->back()->with('success', 'Stock Borrow updated successfully!');
    }

    public function updateAccounting(Request $request, $id)
    {
        $orgsid = $id;

        DB::table('business_allow')->updateOrInsert(
            ['business_id' => $orgsid],
            ['accounting' => $request->input('accounting')]
        );

        return redirect()->back()->with('success', 'Accounting updated successfully!');
    }

    public function updateReports(Request $request, $id)
    {
        $orgsid = $id;

        DB::table('business_allow')->updateOrInsert(
            ['business_id' => $orgsid],
            ['see_reports' => $request->input('see_reports')]
        );

        return redirect()->back()->with('success', 'Reports updated successfully!');
    }

    public function updateUseProductUnit(Request $request, $id)
    {
        $orgsid = $id;

        DB::table('business_allow')->updateOrInsert(
            ['business_id' => $orgsid],
            ['use_product_unit' => $request->input('use_product_unit')]
        );

        return redirect()->back()->with('success', 'Product Unit Use updated successfully!');
    }

    public function updateCompaniesDebtsAllow(Request $request, $id)
    {
        $orgsid = $id;

        DB::table('business_allow')->updateOrInsert(
            ['business_id' => $orgsid],
            ['allow_companies_debts' => $request->input('allow_companies_debts')]
        );

        return redirect()->back()->with('success', 'Companies/Debts View updated successfully!');
    }
    public function updateBudgeting(Request $request, $id)
    {
        $orgsid = $id;

        DB::table('business_allow')->updateOrInsert(
            ['business_id' => $orgsid],
            ['allow_budgeting' => $request->input('allow_budgeting')]
        );

        return redirect()->back()->with('success', 'Budgeting Use updated successfully!');
    }

    public function updateRatez(Request $request)
    {
        try {
            // Validate the form data
            $request->validate([
                'xaf' => 'required|numeric|min:0',
                'ngn' => 'required|numeric|min:0',
                'usd' => 'required|numeric|min:0',
                'eur' => 'required|numeric|min:0',
            ]);

            // Update rates in the Currency table
            $this->updateRate(1, $request->input('xaf')); // XAF
            $this->updateRate(2, $request->input('ngn')); // NGN
            $this->updateRate(3, $request->input('usd')); // USD
            $this->updateRate(4, $request->input('eur')); // EUR

            return redirect()->back()->with('success', 'Currency rates updated successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error updating currency rates: ' . $e->getMessage());
        }
    }

    private function updateRate($currencyId, $newRate)
    {
        // Find the Currency record by ID
        $currency = Currency::find($currencyId);

        if ($currency) {
            // Update the rate for the found Currency record
            $currency->rate = $newRate;
            $currency->save();
        }
    }

    public function updateCurrency(Request $request, $id)
    {
        $business = Business::findOrFail($id);

        // Check if the logged-in user is associated with the business
        if (auth()->user()->id == $business->logged_by) {
            $business->update(['previous_currency' => $business->business_currency]);
            $business->update(['business_currency' => $request->business_currency]);

            // Redirect back with a success message
            return redirect()->back()->with('success', 'Currency updated successfully');
        }

        // Redirect back with an error message
        return redirect()->back()->with('error', 'Unauthorized action');
    }

    public function update_business_members(Request $request)
    {

        $business = Business::findOrFail($request->business_id);
        $business->members_limit = $request->members;
        $business->save();
        $request->session()->flash('success', 'Business Members Updated');

        return back();
    }

    public function update_business_products(Request $request)
    {

        $business = Business::findOrFail($request->business_id);
        $business->max_product = $request->max_product;
        $business->save();
        $request->session()->flash('success', __('code.Max product Update'));

        return back();
    }

    public function pending(Request $request)
    {
        $search = $this->search;
        $businesses = new Business();

        if ($request->get('q')) {
            $search['q'] = $request->get('q');
            $businesses = $businesses->where('name', 'like', '%' . $search['q'] . '%');
        }

        if ($request->get('limit')) {
            $search['limit'] = $request->get('limit');
        }
        $businesses = $businesses->where('status', 'pending')->paginate($search['limit']);
        $data['title'] = 'Organisation';
        $data['businesses'] = $businesses;
        $data['search'] = $search;

        return view('admin.business.index')->with($data);
    }

    public function deleted(Request $request)
    {
        $search = $this->search;
        $businesses = Business::onlyTrashed(); // Retrieve only soft deleted records

        if ($request->get('q')) {
            $search['q'] = $request->get('q');
            $businesses = $businesses->where('name', 'like', '%' . $search['q'] . '%');
        }

        if ($request->get('limit')) {
            $search['limit'] = $request->get('limit');
        }

        $businesses = $businesses->paginate($search['limit']);
        $data['title'] = 'Deleted Businesses';
        $data['businesses'] = $businesses;
        $data['search'] = $search;

        return view('admin.business.index')->with($data);
    }

    public function status(Request $request, $slug)
    {
        // Retrieve the business including soft deleted records
        $findb = Business::withTrashed()->whereSlug($slug)->first();

        if ($findb) {
            // Load related data
            $data['org'] = $findb;
            $data['businessallow'] = \App\BusinessAllow::where('business_id', $findb->id)->first();
            $data['title'] = $data['org']->name;

            return view('admin.business.show')->with($data);
        } else {

        }
    }

    public function update(Request $request, $slug)
    {
        $business = Business::whereSlug($slug)->first();

        if ($business == null) {
            abort(404);
        }
        $action = $request->action;
        $data['business'] = $business;
        if ($action == 'activate') {
            $business->activate();
            $request->session()->flash('success', 'Business Activated successfully');
            // business activate
            $data['email'] = $business->email;


            try {
                Mail::to($data['email'])->send(new Businesses($data));
                return back()->with('success', 'Business Activated successfully!');
            } catch (\Exception $e) {
                // Log the error for debugging if necessary
                \Log::error('Email sending failed: ' . $e->getMessage());
                return back()->with('error', 'Email not sent. Check Internet connection.');
            }
        }
        if ($action == 'suspend') {
            $business->suspend();
            $request->session()->flash('success', 'Business Suspended Successfully');
        }

        return redirect()->back();
    }

    public function softDelete($request)
    {
        $item = Business::find($request);

        if (!$item) {
            session()->flash('error', "Cannot delete this product because it doesn't exist or has some saved transactions.");
        } else {
            $item->delete(); // Soft delete the record
            $item->status = 'deleted'; // Set status to 'deleted'
            $item->save(); // Save the changes
            session()->flash('success', 'Product deleted successfully.');
        }

        return redirect()->route('admin.business.all');
    }

    public function softRestore($id)
    {
        // Find the soft-deleted record by its ID
        $item = Business::withTrashed()->find($id);

        // Check if the record exists (including soft deleted)
        if (!$item) {
            session()->flash('error', "Cannot restore this record because it doesn't exist or has some saved transactions.");
        } else {
            // Restore the soft-deleted record
            $item->restore();

            // Change the status to 'pending'
            $item->status = 'pending';
            $item->save();

            session()->flash('success', 'Record restored successfully.');
        }

        return redirect()->route('admin.business.all');
    }

    public function unitRestore($id)
    {
        // Find the business by its ID
        $business = Business::findOrFail($id);

        // Get the associated products for the business
        $products = Product::where('shop_id', $business->id)->get();

        // Loop through each product
        foreach ($products as $product) {
            // Get the associated units for the product
            $units = ProductUnit::where('product_id', $product->id)->get();

            // Loop through each unit record and update the values
            foreach ($units as $unit) {
                $unit->update([
                    'base_unit' => 'pcs',
                    'kg_unit' => 1,
                    'pcs_unit' => 1,
                    'box_unit' => 1,
                ]);
            }
        }
        session()->flash('success', 'Units restored to 1 successfully.');

        return redirect()->back();
    }
}
