<?php

namespace App\Http\Controllers\Vendor\POS;

use App\Business;
use App\Helpers\CurrencyConverter;
use App\Http\Controllers\Controller;
use App\Budgeting;
use App\BudgetSection;
use App\Transactions;
use App\Product;
use App\Sales;
use App\SalesProduct;
use Carbon\Carbon;
use DateTime;
use Exception;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Maatwebsite\Excel\Facades\Excel;

class BudgetingController extends Controller
{
    /**
     * Display a listing of the budgets.
     */
    public function index(Request $request)
    {
        $search = [
            'q' => null,
            'limit' => 20,
            'category' => 0,
            'type' => "income",
            'to' => Carbon::now(),
            'from' => Carbon::now()->subWeek(),
            'year' => null, // Added year to search criteria
        ];
    
        $budgets = Budgeting::where('business_id', get_b());
    
        // Filter by category
        if ($request->get('category')) {
            $search['category'] = $request->get('category') ?? 0;
            $budgets = $budgets->where('category_id', $search['category']);
        }
    
        // Filter by year if selected
        if ($request->get('year')) {
            $search['year'] = $request->get('year');
            $budgets = $budgets->whereYear('created_at', $search['year']);
        }
    
       
    
    
        // Search by query text (budget_code and category_name)
        if ($request->get('q')) {
            $search['q'] = $request->get('q');
            $budgets = $budgets->where(function ($query) use ($search) {
                $query->where('budget_code', 'like', '%' . $search['q'] . '%')
                      ->orWhereHas('category', function($query) use ($search) {
                          $query->where('name', 'like', '%' . $search['q'] . '%');
                      });
            });
        }
    
    
        // Set the limit for pagination
        if ($request->get('limit')) {
            $search['limit'] = $request->get('limit');
        }
        if ($request->get('type')) {
            $search['type'] = $request->get('type');
        }
    
        // Retrieve budgets based on filters
        $budgets = $budgets->orderBy('id', 'DESC')->get();
    
        // Check onboarding status for income
        $onboard = \DB::table('onboarding')->where('business_id', get_b())->where('type', 'budget')->first();
        $data['onboardStatus'] = $onboard ? $onboard->dontShow : 0;
    
        // Pass data to the view
        $data['search'] = $search;
        $data['title'] = 'All Budgets';
        $data['budgets'] = $budgets->paginate($search['limit']);
    
        return view('vendor.shop.budgeting.index')->with($data);
    }
    public function budgetSectionIndex(Request $request)
    {
        $search = [
            'q' => null,
            'limit' => 20,
            'category' => 0,
            'type' => "income",
            'to' => Carbon::now(),
            'from' => Carbon::now()->subWeek(),
            'year' => null, // Added year to search criteria
        ];
    
        $budgets = BudgetSection::where('business_id', get_b());
    
      
    
        // Search by query text (budget_code and category_name)
        if ($request->get('q')) {
            $search['q'] = $request->get('q');
            $budgets = $budgets->where(function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search['q'] . '%');
                     
            });
        }
    
    
        // Set the limit for pagination
        if ($request->get('limit')) {
            $search['limit'] = $request->get('limit');
        }
        if ($request->get('type')) {
            $search['type'] = $request->get('type');
        }
    
        // Retrieve budgets based on filters
        $budgets = $budgets->orderBy('id', 'DESC')->get();
    
        // Check onboarding status for income
     
      
    
        // Pass data to the view
        $data['search'] = $search;
        $data['title'] = 'All Budgets';
        $data['budgets'] = $budgets->paginate($search['limit']);
    
        return view('vendor.shop.budgeting.budgetsectionindex')->with($data);
    }
    



    /**
     * Show the form for creating a new budget.
     */
    public function create()
    {
        $data['title'] = 'Create new Budget';

        return view('vendor.shop.budgeting.create')->with($data);
    }

    /**
     * Store a newly created budget in storage.
     */
    public function store(Request $request)
    {
        set_time_limit(0);
        DB::beginTransaction();
    
        try {
            $dData = json_decode($request->input('cart'), true);
    
            if (empty($dData)) {
                return $this->handleErrorResponse($request, 'Add at least one Budget to cart.');
            }
    
            foreach ($dData as $index => $item) {
                // Validation to prevent invalid entries
                if (
                    empty($item['parent_category_id']) || $item['parent_category_id'] == 0 || 
                    empty($item['category_id']) || $item['category_id'] == 0 || 
                    empty($item['budget_section_id']) || strtolower($item['budget_section_id']) == 'none'
                ) {
                    return $this->handleErrorResponse($request, 'Invalid data in cart. Please ensure all fields are properly filled.');
                }
    
                $businessId = get_b();
    
                // Check if a budget already exists with the same budget_code for this business
                $existingBudgetCode = Budgeting::where('business_id', $businessId)
                    ->where('budget_code', $item['budget_code'])
                    ->where('budget_type', $item['type'])
                    ->where('year', $item['year'])
                    ->exists();
    
                if ($existingBudgetCode) {
                    return $this->handleErrorResponse($request, "A budget with the code '{$item['budget_code']}' already exists for this businesses '{$item['type']}' '{$item['year']}'.");
                }
    
                // Check if a budget already exists with the same category_id for this business
                $existingCategory = Budgeting::where('business_id', $businessId)
                    ->where('category_id', $item['category_id'])
                    ->where('budget_type', $item['type'])
                    ->where('year', $item['year'])
                    ->exists();
    
                if ($existingCategory) {
                    return $this->handleErrorResponse($request, "A budget for the category '{$item['category_id']}' already exists for this business '{$item['type']}' '{$item['year']}'.");
                }
    
                // Create a new entry in the budgeting table
                $budgeta = new Budgeting();
                $budgeta->budget_type = $item['type'];
                $budgeta->budget = CurrencyConverter::invert($item['amount']);
                $budgeta->description = $item['comment'];
                $budgeta->budget_group_id = $item['parent_category_id'];
                $budgeta->category_id = $item['category_id'];
                $budgeta->budgeting_section = $item['budget_section_id'];
                $budgeta->year = $item['year'];
                $budgeta->budget_code = $item['budget_code'];
                $budgeta->business_id = $businessId;
    
                // Generate a slug
                $slug = Hash::make($item['category_id'] . now());
                $budgeta->slug = str_replace('/', '', $slug);
                $budgeta->save();
    
                // Store transaction details
                $transaction = new Transactions();
                $transaction->amount = CurrencyConverter::invert($item['amount']);
                $transaction->business_id = $businessId;
                $transaction->logged_by = Auth::user()->id;
                $transaction->type_id = 9; // Assuming 9 represents budgets
                $transaction->slug = $budgeta->slug;
                $transaction->save();
            }
    
            DB::commit();
    
            return response()->json([
                'redirect_url' => route('user.shop.budgeting.index'),
                'success' => 'New budgeting entries saved successfully'
            ]);
    
        } catch (Exception $e) {
            DB::rollback();
            return $this->handleErrorResponse($request, $e->getMessage());
        }
    }
    
    /**
     * Handle error responses for both AJAX and non-AJAX requests.
     */
    protected function handleErrorResponse(Request $request, string $message)
    {
        if ($request->ajax()) {
            return response()->json(['error' => $message], 422);
        }
        return redirect()->back()->withInput()->with('error', $message);
    }
    


    /**
     * Display the specified budget.
     */
    public function show($id)
    {
        // Fetch a specific budget
        return view('budgeting.show', [
            'budget' => [], // Replace with a query to fetch a specific budget
        ]);
    }

    /**
     * Show the form for editing the specified budget.
     */
    public function edit($id)
    {
        // Fetch the budget to edit
        return view('budgeting.edit', [
            'budget' => [], // Replace with a query to fetch a specific budget
        ]);
    }

    /**
     * Update the specified budget in storage.
     */
    public function update(Request $request, $slug)
    {
        set_time_limit(0);
        DB::beginTransaction();

        try {
            // Find the budget entry to update based on the provided slug
            $budgeta = Budgeting::where('slug', $slug)->firstOrFail();

            // Get the data from the request
            $dData = $request->only([
        
                'budget', 
                'description', 
                'parent_category', 
                'category', 
                'year'
            ]);

            // Validate necessary fields
            $validatedData = $request->validate([
            
                'budget' => 'required|numeric',
                'description' => 'nullable|string|max:255',
            
                'category' => 'required|exists:categories,id',  // Adjust table name
                'year' => 'required|numeric|digits:4',
            ]);

            // Update the budget record with the new data
            // $budgeta->budget_type = $dData['budget_type'];
            $budgeta->budget = CurrencyConverter::invert($dData['budget']);
            $budgeta->description = $dData['description'];
            $budgeta->budget_group_id = $dData['parent_category'];
            $budgeta->category_id = $dData['category'];
            $budgeta->year = $dData['year'];
            $budgeta->business_id = get_b();

            // Save the changes to the database
            $budgeta->save();

            

            DB::commit();

            session()->flash('success', __('Budget Updated successfully'));
            return redirect()->route('user.shop.budgeting.index');


        } catch (Exception $e) {
            DB::rollback();
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified budget from storage.
     */
    public function destroy($slug)
    {
        $budget = Budgeting::whereSlug($slug)->first();

        try {
            DB::beginTransaction();
            if ($budget) {
                // Find and delete the related transaction
                $transaction = Transactions::where('slug', $budget->slug)->first();
                if ($transaction) {
                    $transaction->delete();
                }

                // Delete the income record
                $budget->delete();

                session()->flash('success', 'Budget deleted');
                DB::commit();
            } else {
                session()->flash('error', 'Budget not found');
            }
        } catch (Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Something went wrong');
        }

        return redirect()->to(route('user.shop.budgeting.index'));
    }

    public function budgetSectionStore(Request $request)
    {
        // Validation
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:income,expense',
        ]);

        DB::beginTransaction();

        try {
            // Create a new budget section
            $budgetSection = new BudgetSection();
            $budgetSection->slug = Str::slug($request->name . '-' . now());
            $budgetSection->business_id = get_b(); // Assuming `get_b()` returns the current business ID
            $budgetSection->name = $request->name;
            $budgetSection->type = $request->type;
            $budgetSection->save();

            DB::commit();

            session()->flash('success', __('Budget section created successfully'));
            return redirect()->route('user.shop.budgeting.budgetsection'); // Adjust this as per your route
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function budgetSectionUpdate(Request $request, $id)
{
    try {
        // Validate request data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:income,expense',
        ]);

        // Fetch the BudgetSection for the current business
        $budgetSection = BudgetSection::where('business_id', get_b())->findOrFail($id);

        // Update the BudgetSection
        $budgetSection->update($validatedData);

        // Redirect back with success message
        return redirect()->back()->with('success', 'Budget Section updated successfully');
    } catch (\Illuminate\Validation\ValidationException $e) {
        return redirect()->back()->withErrors($e->errors()); // Validation error
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Something went wrong. ' . $e->getMessage()); // General error
    }
}

    
    
    public function budgetSectionDestroy($id)
    {
        $budgetSection = BudgetSection::where('business_id', get_b())->findOrFail($id);
        $budgetSection->delete();

        return response()->json(['message' => 'Budget Section deleted successfully']);
    }

    public function fetchPreviousBudget(Request $request)
    {
        $categoryId = $request->input('category_id');
        $year = $request->input('year'); // Use the previous year

        $previousBudget = Budgeting::where('business_id', get_b())
            ->where('category_id', $categoryId)
            ->where('year', $year)
            ->first();

        if (!$previousBudget) {
            return response()->json(['budget' => null]); // No previous budget found
        }

        // Determine the start and end of the previous year's relevant period
        $startDate = now()->setYear($year)->startOfYear()->addMonths(7); // July 1st
        $endDate = now()->setYear($year)->startOfYear()->addMonths(12)->subSecond(); // Dec 31st 23:59:59

        // Fetch the income or expense sum for the previous year
        $amount = 0;
        if ($previousBudget->budget_type === 'income') {
            $amount = $previousBudget->category->incomes()
                ->whereBetween('created_at', [$startDate, $endDate])
                ->sum('amount');
        } else {
            $amount = $previousBudget->category->expenses()
                ->whereBetween('created_at', [$startDate, $endDate])
                ->sum('amount');
        }

        // Calculate the average
        $averageBudget = ($previousBudget->budget + $amount) / 2;

        return response()->json([
            'budget' => $averageBudget, // Placeholder is the calculated average
        ]);
    }


}
