<?php

namespace App\Http\Controllers\Vendor;

use App\Category;
use App\Expenses;
use App\Helpers\CurrencyConverter;
use App\Http\Controllers\Controller;
use App\Imports\ExpenseImport;
use App\Transactions;
use Carbon\Carbon;
use DateTime;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Maatwebsite\Excel\Facades\Excel;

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
            'category' => 0,
            'to' => Carbon::now(),
            'from' => Carbon::now()->subWeek(),
        ];

        $expenses = Expenses::where('business_id', get_b());

        if ($request->get('category')) {
            $search['category'] = $request->get('category') ?? 0;
            $expenses = $expenses->where('expenses_category', $search['category']);
        }
        
        if ($request->get('from')) {
            $search['from'] = $request->get('from');
            $expenses = $expenses->where('created_at', '>=', Carbon::make($search['from']));
        }
        
        if ($request->get('to')) {
            $search['to'] = $request->get('to');
            $expenses = $expenses->where('created_at', '<=', Carbon::make($search['to']));
        }
        
        if ($request->get('q')) {
            $search['q'] = $request->get('q');
            $expenses = $expenses->where(function ($query) use ($search) {
                $query->where('expenses.title', 'like', '%' . $search['q'] . '%')
                      ->orWhere('expenses.comment', 'like', '%' . $search['q'] . '%');
            });
        }
        
        if ($request->get('limit')) {
            $search['limit'] = $request->get('limit');
        }
        
        $expenses = $expenses->orderBy('id', 'DESC')->get();

        // check onboarding status for expense
        $onboard = \DB::table('onboarding')->where('business_id', get_b())->where('type', 'expense')->first();
        if ($onboard != []) {
            $data['onboardStatus'] = $onboard->dontShow;
        } else {
            $data['onboardStatus'] = 0;
        }
        $data['search'] = $search;
        $data['title'] = 'All Expenditures';
        $data['expenses'] = $expenses->paginate($search['limit']);

        // $data['expenses'] = \App\Business::find(get_b())->expenses()->orderBy('id', 'DESC')->paginate(10);
        return view('vendor.expenses.index')->with($data);
    }

    public function store(Request $request)
    {
        set_time_limit(0);
        DB::beginTransaction();
       

        try {
            if ($request->action) {
                $file = $request->file('file');

                // File Details
                $extension = $file->getClientOriginalExtension();
                $filename = 'Expenses.' . $extension;

                // Valid File Extensions;
                $valid_extension = ['csv', 'xls', 'xlsx'];

                if (in_array(strtolower($extension), $valid_extension)) {
                    $collection = Excel::toArray(new ExpenseImport(), $file);

                    $file->move(storage_path('app/files'), $filename);

                    foreach ($collection[0] as $expense) {
                        $businessId = get_b();
                        $categoryName = $expense['category'];
                        $categoryType = 'expense';

                        // Retrieve the category based on both name and type
                        $category = Category::where('business_id', $businessId)
                            ->where('name', $categoryName)
                            ->where('type', $categoryType)
                            ->first();

                        $catId = $category ? $category->id : null;

                        if ($catId === null) {
                            // If category doesn't exist, create a new one
                            $date = new DateTime();
                            $slug = Hash::make($categoryName . $date->format('Y-m-d H:i:s'));

                            $newCategory = Category::create([
                                'name' => $categoryName,
                                'category_id' => null, // You may set the parent category ID if applicable
                                'business_id' => $businessId,
                                'description' => 'Description for the new category', // You may customize this
                                'slug' => str_replace('/', '', $slug),
                                'type' => $categoryType,
                                'logged_by' => Auth::user()->id,
                            ]);

                            $catId = $newCategory->id; // Assign the ID of the new category
                        }

                        $date = new DateTime();
                        $slug = Hash::make($expense['title'] . $date->format('Y-m-d H:i:s'));
                        $expense['expenses_category'] = $catId;
                        $expense['slug'] = str_replace('/', '', $slug);
                        $expense['business_id'] = $businessId;
                        $expense['logged_by'] = Auth::user()->id;

                        Expenses::create($expense);
                    }

                    DB::commit();

                    return redirect()->to(route('user.expenses.index'))->with('success', 'Expenses imported successfully');
                } else {
                    Session::flash('error', 'Invalid File Extension.');
                }
            } else {
                // For Storing expenses using multiple input from cart
                try {
                    $dData = json_decode($request->input('cart'), true);

                    Log::alert($dData);

                    if (count($dData) == 0) {
                        return redirect()->back()->with('error', 'Add at least one expense to cart');
                    }

                    foreach ($dData as $index => $item) {
                        // Store each cart item as a separate Expense record
                        $expense = new Expenses();
                        $expense->amount = CurrencyConverter::invert($item['amount']);
                        $expense->title = $item['title'];
                        $expense->comment = $item['comment'];
                        $date = new DateTime();
                        $slug = Hash::make($item['title'] . $date->format('Y-m-d H:i:s'));
                        $expense->expenses_category = $item['category_id'];
                        $expense->slug = str_replace('/', '', $slug);
                        $expense->logged_by = Auth::user()->id;
                        $expense->business_id = get_b();

                        // Handle the image upload
                        if ($request->hasFile('images.' . $item['id'])) {
                            $image = $request->file('images.' . $item['id']);
                            $imageName = time() . '_' . $index . '.' . $image->getClientOriginalExtension();
                            $image->storeAs('public/files', $imageName);
                            $expense->image = 'files/' . $imageName;
                        }

                        if ($item['date']) {
                            $expense->created_at = $item['date'];
                        }

                        $expense->save();

                        // Store a corresponding Transaction record
                        $transaction = new Transactions();
                        $transaction->amount = CurrencyConverter::invert($item['amount']);
                        $transaction->business_id = get_b();
                        $transaction->logged_by = Auth::user()->id;
                        $transaction->type_id = 3; // Assuming 3 represents expense type
                        $transaction->slug = $expense->slug; // Make sure Expense model has a slug property
                        $transaction->save();
                    }

                    DB::commit();

                    session()->flash('success', __('New Expenses saved successfully'));

                    return response()->json(['redirect_url' => route('user.expenses.index')]);
                } catch (Exception $e) {
                    DB::rollback();
                    echo $e;
                }
            }
        } catch (Exception $e) {
            DB::rollback();

            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(Request $request, $slug)
    {
        $data['expense'] = Expenses::whereSlug($slug)->first();
        if (!$data['expense']) {
            abort(404);
        }
        $data['title'] = 'Expense Detail';

        return view('vendor.expenses.show')->with($data);
    }

    public function create()
    {
        $data['title'] = 'Create Expenditure';

        return view('vendor.expenses.create')->with($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int $slug
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $slug)
    {
        $expense = Expenses::whereSlug($slug)->first();
       
            $this->validate($request, [
                'amount' => 'required',
                'title' => 'required',
                'date' => 'nullable',
                
            ]);

            $expense->amount = CurrencyConverter::invert($request->amount);
            $expense->expenses_category = $request->expenses_category;
            $expense->comment = $request->comment;
            $expense->title = $request->title;

            $expense->save();
            $request->session()->flash('success', 'Expense updated successfully');

        // if (\Auth::user()->hasPermissions(get_b(), 'update_expenses') && $expense->updated_at->isToday()) {

        //     REIMPLEMENT LATER TO HANDLE EXPENSE UPDATING
        // } else {
        //     $request->session()->flash('error', 'Not permitted to perform this action');
        // }

        return redirect()->to(route('user.expenses.show', $expense->slug));
    }

    /**
     * Delete the specified resource in storage.
     *
     * @param Request $request
     * @param int $slug
     * @return \Illuminate\Http\Response
     */
    public function destroy($slug)
    {
        $expense = Expenses::whereSlug($slug)->first();

        try {
            DB::beginTransaction();
            if ($expense) {
                // Find and delete the related transaction
                $transaction = Transactions::where('slug', $expense->slug)->first();
                if ($transaction) {
                    $transaction->delete();
                }

                // Delete the expense record
                $expense->delete();

                session()->flash('success', 'Expense deleted');
                DB::commit();
            } else {
                session()->flash('error', 'Expense not found');
            }
        } catch (Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Something went wrong');
        }

        return redirect()->to(route('user.expenses.index'));
    }

    // expense onboarding
    public function onboarding(Request $request)
    {
        $business_id = get_b();
        $data = $request->json()->all();
        $onboardExits = \DB::table('onboarding')->where('business_id', get_b())->where('type', $data['type'])->first();
        if ($onboardExits != []) {
            \DB::table('onboarding')->where('business_id', get_b())->where('type', $data['type'])
                ->update(['dontShow' => $data['dontShow']]);
        } else {
            DB::table('onboarding')->insert([
                'business_id' => $business_id,
                'type' => $data['type'],
                'dontShow' => $data['dontShow'],
            ]);
        }
    }
}
