<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Income;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use App\Transactions;
use DateTime;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class IncomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:create_income', ['only' => ['create', 'store']]);
        $this->middleware('permission:see_income', ['only' => ['index', 'show']]);
        $this->middleware('permission:update_income', ['only' => ['update']]);
        $this->middleware('permission:delete_income', ['only' => ['delete']]);
    }

    public function index(Request $request)
    {
        $search = [
            'q' => null,
            'limit' => 20,
            'to' => Carbon::now(),
            'from' => Carbon::now()->subWeek()
        ];
        $incomez = \App\Business::find(get_b())->incomes();

        if ($request->get('from')) {
            $search['from'] = $request->get('from');
            $incomez = $incomez->where('updated_at', '>=', Carbon::make($search['from']));
        }


        if ($request->get('to')) {
            $search['to'] = $request->get('to');
            $incomez = $incomez->where('updated_at', '<=', Carbon::make($search['to'])->addDay());
        }

        if ($request->get('limit')) {
            $search['limit'] = $request->get('limit');
            Session::put('per_page', $request->limit);
        } else {
            if (!empty(Session::get('per_page'))) {
                $search['limit'] = Session::get('per_page');
            }
        }

        $data['search'] = $search;
        $data['title'] = "All Income";
        $data['incomes'] = $incomez->orderBy('id', 'DESC')->paginate(10);
        return view('vendor.income.index')->with($data);
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $dData = $request->input('cart');

            Log::alert($dData);

            if (count($dData) == 0) {
                return redirect()->back()->with('error', "Add at list one expense to cart");
            }

            foreach ($dData as $item) {
                // Store each cart item as a separate Expense record
                $income = new Income();
                $income->amount = $item['amount'];
                $income->title = $item['title'];
                $income->comment = $item['comment'];
                $date = new DateTime();
                $slug = Hash::make($request->name . $date->format('Y-m-d H:i:s'));
                $income->income_category = $item['category_id'];
                $income->slug = str_replace("/", "", $slug);
                $income->logged_by = Auth::user()->id;
                $income->business_id = get_b();
                if (\request('date')) {
                    $income->created_at = $item['date'];
                }
                $income->save();

                // Store a corresponding Transaction record
                $transaction = new Transactions();
                $transaction->amount = $item['amount'];
                $transaction->business_id = get_b();
                $transaction->logged_by = Auth::user()->id;
                $transaction->type_id = 4; // Assuming 3 represents expense type
                $transaction->slug = $income->slug; // Make sure Expense model has a slug property
                $transaction->save();
            }

            DB::commit();

            // Return a response indicating success or failure
            return redirect()->to(route('user.income.index'))
                ->with('success', 'New Incomes saved successfully');
        } catch (Exception $e) {
            DB::rollback();
            echo ($e);
        }
    }

    public function show(Request $request, $slug)
    {
        $data['income'] = Income::whereSlug($slug)->first();
        if (!$data['income']) {
            abort(404);
        }
        $data['title'] = "Income Details";
        return view('vendor.income.show')->with($data);
    }

    public function create()
    {
        $data['title'] = "Create withdraw";
        return view('vendor.income.create')->with($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $slug
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $slug)
    {
        $income = Income::whereSlug($slug)->first();
        if (\Auth::user()->hasPermissions(get_b(), 'update_income') && $income->created_at->isToday()) {
            $this->validate($request, [
                'amount' => 'required',
                'title' => 'required',
                'date' => 'nullable',
                'income_category' => 'required'
            ]);

            $income->amount = $request->amount;
            $income->income_category = $request->income_category;
            $income->comment = $request->comment;
            $income->title = $request->title;

            $income->save();
            $request->session()->flash('success', "Income updated successfully");
        } else {
            $request->session()->flash('error', "Not permitted to perform this action");
        }
        return redirect()->to(route('user.income.show', $income->slug));
    }

    /**
     * Delete the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $slug
     * @return \Illuminate\Http\Response
     */
    public function destroy($slug)
    {
        $income = Income::whereSlug($slug)->first();

        try {
            DB::beginTransaction();
            if ($income) {
                $valid = true;
                $message = "";

                if ($valid) {
                    $income->delete();
                    session()->flash("success", "Income deleted");
                    DB::commit();
                } else {
                    session()->flash("error", "$message");
                }
            }
        } catch (Exception $e) {
            DB::rollBack();
            session()->flash("error", "Something went wrong");
        }
        return redirect()->to(route('user.income.index'));
    }
}
