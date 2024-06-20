<?php

namespace App\Http\Controllers\Vendor;

use App\Business;
use App\Helpers\CurrencyConverter;
use App\Http\Controllers\Controller;
use App\Income;
use App\Liability;
use App\Transactions;
use Carbon\Carbon;
use DateTime;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class LiabilitiesController extends Controller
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
        $liabilities = Business::find(get_b())->liabilities();

        if ($request->get('category')) {
            $search['category'] = $request->get('category');
            $liabilities = $liabilities->where('category', $search['category']);
        }
        if ($request->get('from')) {
            $search['from'] = $request->get('from');
            $liabilities = $liabilities->where('created_at', '>=', Carbon::make($search['from']));
        }

        if ($request->get('to')) {
            $search['to'] = $request->get('to');
            $liabilities = $liabilities->where('created_at', '<=', Carbon::make($search['to']));
        }

        if ($request->get('q')) {
            $search['q'] = $request->get('q');
            $liabilities = $liabilities->where('liabilities.title', 'like', '%' . $search['q'] . '%')
                ->orWhere('liabilities.description', 'like', '%' . $search['q'] . '%')
                ->orWhere('liabilities.category', 'like', '%' . $search['q'] . '%');
        }

        if ($request->get('limit')) {
            $search['limit'] = $request->get('limit');
        }

        // check onboarding status for income
        $onboard = \DB::table('onboarding')->where('business_id', get_b())->where('type', 'liabilities')->first();
        if ($onboard != []) {
            $data['onboardStatus'] = $onboard->dontShow;
        } else {
            $data['onboardStatus'] = 0;
        }
        $data['search'] = $search;
        $data['liabilities'] = $liabilities->orderBy('id', 'DESC')->paginate($search['limit']);
        //
        $data['title'] = 'Liabilities';

        return view('vendor.shop.liabilities.index')->with($data);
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
                        // Store each cart item as a separate Liability record
                        $liability = new Liability();
                        $liability->amount = CurrencyConverter::invert($item['amount']);
                        $liability->title = $item['title'];
                        $liability->description = $item['comment'];
                        $date = new DateTime();
                        $slug = Hash::make($request->name . $date->format('Y-m-d H:i:s'));
                        $liability->category = $item['category_id'];
                        $liability->slug = str_replace('/', '', $slug);
                        $liability->logged_by = Auth::user()->id;
                        $liability->business_id = get_b();
                        if (\request('date')) {
                            $liability->created_at = $item['date'];
                        }
                        $liability->save();
    
                        // Store a corresponding Transaction record
                        $transaction = new Transactions();
                        $transaction->amount = CurrencyConverter::invert($item['amount']);
                        $transaction->business_id = get_b();
                        $transaction->logged_by = Auth::user()->id;
                        $transaction->type_id = 4; // Assuming 4 represents liability type
                        $transaction->slug = $liability->slug; // Make sure Liability model has a slug property
                        $transaction->save();
                    }
    
                    DB::commit();
    
                    // Return a response indicating success or failure
                    return response()->json(['redirect_url' => route('liabilities.index'), 'message' => 'New Liabilities saved successfully']);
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
    

    public function show(Request $request, $slug)
    {
        $data['liabilities'] = Liability::whereSlug($slug)->first();
        if (!$data['liabilities']) {
            abort(404);
        }
        $data['title'] = 'Liability Details';

        return view('vendor.shop.liabilities.show')->with($data);
    }

    public function update(Request $request, $slug)
    {
        $liabilities = Liability::whereSlug($slug)->first();
        if (\Auth::user()->hasPermissions(get_b(), 'update_report')) {
            $this->validate($request, [
                'amount' => 'required',
                'title' => 'required',
                'date' => 'nullable',
                'category' => 'required',
            ]);

            $liabilities->amount = CurrencyConverter::invert($request->amount);
            $liabilities->category = $request->category;
            $liabilities->comment = $request->description;
            $liabilities->title = $request->title;

            $liabilities->save();
            $request->session()->flash('success', 'Liabilities updated successfully');
        } else {
            $request->session()->flash('error', 'Not permitted to perform this action');
        }

        return redirect()->to(route('user.shop.liabilities.show', $liabilities->slug));
    }

    public function create()
    {
        $submissionToken = bin2hex(random_bytes(32));
        session(['submission_token' => $submissionToken]);

        $data['title'] = 'Create Liability';
        $data['submissionToken'] = $submissionToken;

        return view('vendor.shop.liabilities.create')->with($data);
    }
}
