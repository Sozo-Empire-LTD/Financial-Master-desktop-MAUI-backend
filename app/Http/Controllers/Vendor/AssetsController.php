<?php

namespace App\Http\Controllers\Vendor;

use App\Asset;
use App\Business;
use App\Helpers\CurrencyConverter;
use App\Http\Controllers\Controller;
use App\Transactions;
use Carbon\Carbon;
use DateTime;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

// use

class AssetsController extends Controller
{
    public function index(Request $request)
    {
        $search = [
            'q' => null,
            'limit' => 20,
            'category' => 0,
            'to' => Carbon::now(),
            'from' => Carbon::now()->subWeek(),
        ];

        $assets = Business::find(get_b())->assets();

        if ($request->get('category')) {
            $search['category'] = $request->get('category');
            $assets = $assets->where('category', $search['category']);
        }
        if ($request->get('from')) {
            $search['from'] = $request->get('from');
            $assets = $assets->where('created_at', '>=', Carbon::make($search['from']));
        }

        if ($request->get('to')) {
            $search['to'] = $request->get('to');
            $assets = $assets->where('created_at', '<=', Carbon::make($search['to']));
        }

        if ($request->get('q')) {
            $search['q'] = $request->get('q');
            $assets = $assets->where('assets.title', 'like', '%' . $search['q'] . '%')
                ->orWhere('assets.description', 'like', '%' . $search['q'] . '%')
                ->orWhere('assets.category', 'like', '%' . $search['q'] . '%');
        }

        if ($request->get('limit')) {
            $search['limit'] = $request->get('limit');
        }

        $onboard = DB::table('onboarding')->where('business_id', get_b())->where('type', 'assets')->first();
        if ($onboard != []) {
            $data['onboardStatus'] = $onboard->dontShow;
        } else {
            $data['onboardStatus'] = 0;
        }
        $data['search'] = $search;
        $data['assets'] = $assets->orderBy('id', 'DESC')->paginate($search['limit']);

        $data['title'] = 'Assets';

        return view('vendor.shop.assets.index')->with($data);
    }

    public function store(Request $request)
    {
        set_time_limit(0);
        DB::beginTransaction();

        try {
            $submissionToken = $request->input('submission_token');
            if ($submissionToken !== session('submission_token')) {
                return redirect()->back()->with('error', 'Invalid or duplicate submission');
            }

            // Clear the token from the session to prevent reuse
            session()->forget('submission_token');

            // Your existing logic for storing expenses
            if (!$request->action) {
                try {
                    $dData = $request->input('cart');

                    Log::alert($dData);

                    if (count($dData) == 0) {
                        return redirect()->back()->with('error', 'Add at least one expense to cart');
                    }

                    foreach ($dData as $item) {
                        // Store each cart item as a separate Expense record
                        $asset = new Asset();
                        $asset->amount = CurrencyConverter::invert($item['amount']);
                        $asset->title = $item['title'];
                        $asset->description = $item['comment'];
                        $date = new DateTime();
                        $slug = Hash::make($request->name . $date->format('Y-m-d H:i:s'));
                        $asset->category = $item['category_id'];
                        $asset->slug = str_replace('/', '', $slug);
                        $asset->logged_by = Auth::user()->id;
                        $asset->business_id = get_b();
                        if (\request('date')) {
                            $asset->created_at = $item['date'];
                        }
                        $asset->save();

                        // Store a corresponding Transaction record
                        $transaction = new Transactions();
                        $transaction->amount = CurrencyConverter::invert($item['amount']);
                        $transaction->business_id = get_b();
                        $transaction->logged_by = Auth::user()->id;
                        $transaction->type_id = 4; // Assuming 3 represents expense type
                        $transaction->slug = $asset->slug; // Make sure Expense model has a slug property
                        $transaction->save();
                    }

                    DB::commit();

                    // Return a response indicating success or failure
                    return response()->json(['redirect_url' => route('user.assets.index'), 'message' => 'New Assets saved successfully']);
                } catch (Exception $e) {
                    DB::rollback();
                    echo $e;
                }
            } else {

            }
        } catch (Exception $e) {
            DB::rollback();

            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }


    public function create()
    {
        $submissionToken = bin2hex(random_bytes(32));
        session(['submission_token' => $submissionToken]);
    
        $data['title'] = 'Create Asset';
        $data['submissionToken'] = $submissionToken;
    
        return view('vendor.shop.assets.create')->with($data);
    }
    

    public function show(Request $request, $slug)
    {
        $data['assets'] = Asset::whereSlug($slug)->first();
        if (!$data['assets']) {
            abort(404);
        }
        $data['title'] = 'Assets Details';

        return view('vendor.shop.assets.show')->with($data);
    }

    public function update(Request $request, $slug)
    {
        $assets = Asset::whereSlug($slug)->first();
        if (\Auth::user()->hasPermissions(get_b(), 'update_report')) {
            $this->validate($request, [
                'amount' => 'required',
                'title' => 'required',
                'date' => 'nullable',
                'category' => 'required',
            ]);

            $assets->amount = CurrencyConverter::invert($request->amount);
            $assets->category = $request->category;
            $assets->comment = $request->description;
            $assets->title = $request->title;

            $assets->save();
            $request->session()->flash('success', 'Asset updated successfully');
        } else {
            $request->session()->flash('error', 'Not permitted to perform this action');
        }

        return redirect()->to(route('user.shop.assets.show', $assets->slug));
    }
}
