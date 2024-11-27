<?php

namespace App\Http\Controllers\Vendor;

use App\Business;
use App\Category;
use App\Helpers\CurrencyConverter;
use App\Http\Controllers\Controller;
use App\Imports\IncomeImport;
use App\Income;
use App\Transactions;
use Carbon\Carbon;
use DateTime;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Maatwebsite\Excel\Facades\Excel;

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
            'category' => 0,
            'to' => Carbon::now(),
            'from' => Carbon::now()->subWeek(),
        ];
        $incomes = Income::where('business_id', get_b());


        if ($request->get('category')) {
            $search['category'] = $request->get('category') ?? 0;
            $incomes = $incomes->where('income_category', $search['category']);
        }
        
        if ($request->get('from')) {
            $search['from'] = $request->get('from');
            $incomes = $incomes->where('created_at', '>=', Carbon::make($search['from']));
        }
        
        if ($request->get('to')) {
            $search['to'] = $request->get('to');
            $incomes = $incomes->where('created_at', '<=', Carbon::make($search['to']));
        }
        
        if ($request->get('q')) {
            $search['q'] = $request->get('q');
            $incomes = $incomes->where(function ($query) use ($search) {
                $query->where('income.title', 'like', '%' . $search['q'] . '%')
                      ->orWhere('income.comment', 'like', '%' . $search['q'] . '%');
            });
        }
        
        if ($request->get('limit')) {
            $search['limit'] = $request->get('limit');
        }
        
        $incomes = $incomes->orderBy('id', 'DESC')->get();

        // check onboarding status for income
        $onboard = \DB::table('onboarding')->where('business_id', get_b())->where('type', 'income')->first();
        if ($onboard != []) {
            $data['onboardStatus'] = $onboard->dontShow;
        } else {
            $data['onboardStatus'] = 0;
        }
        $data['search'] = $search;
        $data['title'] = 'All Income';
        $data['incomes'] = $incomes->paginate($search['limit']);

        return view('vendor.income.index')->with($data);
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
                $filename = 'Incomes.' . $extension;

                // Valid File Extensions;
                $valid_extension = ['csv', 'xls', 'xlsx'];

                if (in_array(strtolower($extension), $valid_extension)) {
                    $collection = Excel::toArray(new IncomeImport(), $file);

                    $filePath = storage_path('app/files/' . $filename);
                    $file->move(storage_path('app/files'), $filename);

                    foreach ($collection[0] as $income) {
                        $businessId = get_b();
                        $categoryName = $income['category'];
                        $categoryType = 'income';

                        // Retrieve the category based on both name and type
                        if($categoryName && $categoryType){
                            $category = Category::where('business_id', $businessId)
                                ->where('name', $categoryName)
                                ->where('type', $categoryType)
                                ->first();


                            $catId = $category ? $category->id : null;

                            if ($catId === null) {
                                $date = new DateTime();
                                $slug = Hash::make($categoryName . $date->format('Y-m-d H:i:s'));
    
                                $newCategory = Category::create([
                                    'name' => $categoryName,
                                    'category_id' => null,
                                    'business_id' => $businessId,
                                    'description' => 'Description for the new category',
                                    'slug' => str_replace('/', '', $slug),
                                    'type' => $categoryType,
                                    'logged_by' => Auth::user()->id,
                                ]);
    
                                $catId = $newCategory->id;
                            }
                        }

                        

                        

                        $date = new DateTime();
                        $slug = Hash::make($income['title'] . $date->format('Y-m-d H:i:s'));
                        $income['income_category'] = $catId;
                        $income['slug'] = str_replace('/', '', $slug);
                        $income['business_id'] = $businessId;
                        $income['logged_by'] = Auth::user()->id;

                        Income::create($income);
                    }

                    DB::commit();

                    return redirect()->to(route('user.income.index'))->with('success', 'Incomes imported successfully');
                } else {
                    Session::flash('error', 'Invalid File Extension.');
                }
            } else {
                try {
                    $dData = json_decode($request->input('cart'), true);

                    if (count($dData) == 0) {
                        return redirect()->back()->with('error', 'Add at least one income to cart');
                    }

                    foreach ($dData as $index => $item) {
                        $income = new Income();
                        $income->amount = CurrencyConverter::invert($item['amount']);
                        $income->title = $item['title'];
                        $income->comment = $item['comment'];
                        $date = new DateTime();
                        $slug = Hash::make($item['title'] . $date->format('Y-m-d H:i:s'));
                        $income->income_category = $item['category_id'];
                        $income->slug = str_replace('/', '', $slug);
                        $income->logged_by = Auth::user()->id;
                        $income->business_id = get_b();

                        // Handle the image upload
                        if ($request->hasFile('images.' . $item['id'])) {
                            $image = $request->file('images.' . $item['id']);
                            $imageName = time() . '_' . $item['id'] . '.' . $image->getClientOriginalExtension();
                            $image->storeAs('public/files', $imageName);
                            $income->image = 'files/' . $imageName;
                        }

                        if ($item['date']) {
                            $income->created_at = $item['date'];
                        }

                        $income->save();

                        $transaction = new Transactions();
                        $transaction->amount = CurrencyConverter::invert($item['amount']);
                        $transaction->business_id = get_b();
                        $transaction->logged_by = Auth::user()->id;
                        $transaction->type_id = 4; // Assuming 3 represents income type
                        $transaction->slug = $income->slug; // Make sure Income model has a slug property
                        $transaction->save();
                    }

                    DB::commit();

                    session()->flash('success', __('New Incomes saved successfully'));

                    return response()->json(['redirect_url' => route('user.income.index')]);

                } catch (Exception $e) {
                    DB::rollback();

                    return redirect()->back()->withInput()->with('error', $e->getMessage());
                }
            }
        } catch (Exception $e) {
            DB::rollback();

            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(Request $request, $slug)
    {
        $data['income'] = Income::whereSlug($slug)->first();
        if (!$data['income']) {
            abort(404);
        }
        $data['title'] = 'Income Details';

        return view('vendor.income.show')->with($data);
    }

    public function create()
    {
        $data['title'] = 'Create Income';

        return view('vendor.income.create')->with($data);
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
        $income = Income::whereSlug($slug)->first();
        if (\Auth::user()->hasPermissions(get_b(), 'update_income') && $income->updated_at->isToday()) {
            $this->validate($request, [
                'amount' => 'required',
                'title' => 'required',
                'date' => 'nullable',
                
            ]);

            $income->amount = CurrencyConverter::invert($request->amount);
            $income->income_category = $request->income_category;
            $income->comment = $request->comment;
            $income->title = $request->title;

            $income->save();
            $request->session()->flash('success', 'Income updated successfully');
        } else {
            $request->session()->flash('error', 'Not permitted to perform this action');
        }

        return redirect()->to(route('user.income.show', $income->slug));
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
        $income = Income::whereSlug($slug)->first();

        try {
            DB::beginTransaction();
            if ($income) {
                // Find and delete the related transaction
                $transaction = Transactions::where('slug', $income->slug)->first();
                if ($transaction) {
                    $transaction->delete();
                }

                // Delete the income record
                $income->delete();

                session()->flash('success', 'Income deleted');
                DB::commit();
            } else {
                session()->flash('error', 'Income not found');
            }
        } catch (Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Something went wrong');
        }

        return redirect()->to(route('user.income.index'));
    }

    // income onboarding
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
