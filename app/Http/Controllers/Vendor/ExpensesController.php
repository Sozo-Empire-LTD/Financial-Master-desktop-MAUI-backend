<?php

namespace App\Http\Controllers\Vendor;

use App\Expenses;
use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Transactions;
use Illuminate\Support\Facades\Session;
use DateTime;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ExpensesController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:create_expenses', ['only' => ['create', 'store']]);
        $this->middleware('permission:see_expenses', ['only' => ['index', 'show']]);
        $this->middleware('permission:update_expenses', ['only' => ['update']]);
        $this->middleware('permission:delete_expenses', ['only' => ['delete']]);
    }

    public function index(Request $request)
    {

        $search = [
            'q' => null,
            'limit' => 20,
            'to' => Carbon::now(),
            'from' => Carbon::now()->subWeek()
        ];
        $expensez = \App\Business::find(get_b())->expenses();

        if ($request->get('from')) {
            $search['from'] = $request->get('from');
            $expensez = $expensez->where('updated_at', '>=', Carbon::make($search['from']));
        }


        if ($request->get('to')) {
            $search['to'] = $request->get('to');
            $expensez = $expensez->where('updated_at', '<=', Carbon::make($search['to'])->addDay());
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




        $data['title'] = "All Expenses";
        $data['expenses'] = $expensez->orderBy('id', 'DESC')->paginate(10);
        // $data['expenses'] = \App\Business::find(get_b())->expenses()->orderBy('id', 'DESC')->paginate(10);
        return view('vendor.expenses.index')->with($data);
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
                $expense = new Expenses();
                $expense->amount = $item['amount'];
                $expense->title = $item['title'];
                $expense->comment = $item['comment'];
                $date = new DateTime();
                $slug = Hash::make($request->name . $date->format('Y-m-d H:i:s'));
                $expense->expenses_category = $item['category_id'];
                $expense->slug = str_replace("/", "", $slug);
                $expense->logged_by = Auth::user()->id;
                $expense->business_id = get_b();
                if (\request('date')) {
                    $expense->created_at = $item['date'];
                }
                $expense->save();

                // Store a corresponding Transaction record
                $transaction = new Transactions();
                $transaction->amount = $item['amount'];
                $transaction->business_id = get_b();
                $transaction->logged_by = Auth::user()->id;
                $transaction->type_id = 3; // Assuming 3 represents expense type
                $transaction->slug = $expense->slug; // Make sure Expense model has a slug property
                $transaction->save();
            }

            DB::commit();

            // Return a response indicating success or failure
            return redirect()->to(route('user.expenses.index'))
                ->with('success', 'New Expenses saved successfully');
        } catch (Exception $e) {
            DB::rollback();
            echo ($e);
        }
    }


    public function show(Request $request, $slug)
    {
        $data['expense'] = Expenses::whereSlug($slug)->first();
        if (!$data['expense']) {
            abort(404);
        }
        $data['title'] = "Expense Detail";
        return view('vendor.expenses.show')->with($data);
    }

    public function create()
    {
        $data['title'] = "Create expense";
        return view('vendor.expenses.create')->with($data);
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
        $expense = Expenses::whereSlug($slug)->first();
        if (\Auth::user()->hasPermissions(get_b(), 'update_expenses') && $expense->created_at->isToday()) {
            $this->validate($request, [
                'amount' => 'required',
                'title' => 'required',
                'date' => 'nullable',
                'expenses_category' => 'required'
            ]);

            $expense->amount = $request->amount;
            $expense->expenses_category = $request->expenses_category;
            $expense->comment = $request->comment;
            $expense->title = $request->title;

            $expense->save();
            $request->session()->flash('success', "Expense updated successfully");
        } else {
            $request->session()->flash('error', "Not permitted to perform this action");
        }
        return redirect()->to(route('user.expenses.show', $expense->slug));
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
        $expense = Expenses::whereSlug($slug)->first();
        try {
            DB::beginTransaction();
            if ($expense) {
                $valid = true;
                $message = "";

                if ($valid) {
                    $expense->delete();
                    session()->flash("success", "Expense deleted");
                    DB::commit();
                } else {
                    session()->flash("error", "$message");
                }
            }
        } catch (Exception $e) {
            DB::rollBack();
            session()->flash("error", "Something went wrong");
        }
        return redirect()->to(route('user.expenses.index'));
    }
}
