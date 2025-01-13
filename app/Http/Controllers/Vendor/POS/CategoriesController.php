<?php

namespace App\Http\Controllers\Vendor\POS;

use App\Business;
use App\Category;
use App\Http\Controllers\Controller;
use App\Imports\CategoryImport;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Maatwebsite\Excel\Facades\Excel;

class CategoriesController extends Controller
{
    protected $search = [
        'q' => null,
        'limit' => 20,
        'type' => 'product',
    ];

    public function __construct()
    {
        $this->middleware('permission:create_categories', ['only' => ['create', 'store']]);
        $this->middleware('permission:see_categories', ['only' => ['index', 'show']]);
        $this->middleware('permission:update_categories', ['only' => ['update']]);
        $this->middleware('permission:update_categories', ['only' => ['update']]);
        $this->middleware('permission:delete_categories', ['only' => ['delete']]);
    }

    public function index(Request $request)
    {
        $search = $this->search;  // Initialize the search array
        $categories = [];
    
        // Determine which category type to fetch based on the 'type' filter
        if ($request->get('type') == 'income') {
            $data['title'] = 'Income Categories';
            $categories = Business::find(get_b())->i_categories();
        } elseif ($request->get('type') == 'expense') {
            $data['title'] = 'Expense Categories';
            $categories = Business::find(get_b())->x_categories();
        } elseif ($request->get('type') == 'service') {
            $data['title'] = 'Service Categories';
            $categories = Business::find(get_b())->s_categories();
        } elseif ($request->get('type') == 'location') {
            $data['title'] = 'Location Categories';
            $categories = Business::find(get_b())->l_categories();
        } else {
            $data['title'] = 'Product Categories';
            $categories = Business::find(get_b())->categories();
        }
    
        // Apply the search query filter ('q')
        if ($request->get('q')) {
            $search['q'] = $request->get('q');
            $categories = $categories->where(function($query) use ($search) {
                $query->where('name', 'like', '%' . $search['q'] . '%')
                      ->orWhere('description', 'like', '%' . $search['q'] . '%');
            });
        }
    
        // Apply the parent category filter ('parentcat')
        if ($request->has('parentcat')) {  // Check if 'parentcat' exists in the request
            $search['parentcat'] = $request->get('parentcat');
            if ($search['parentcat'] == 'parentcat') {
                $categories = $categories->where('parent', 1);  // Filter for parent categories
            } elseif ($search['parentcat'] == 'normalcat') {
                $categories = $categories->where('parent', 0);  // Filter for normal categories
            }
        } else {
            $search['parentcat'] = '';  // Default value if 'parentcat' is not set
        }
    
        // Apply the 'type' filter (income, expense, product, etc.)
        if ($request->get('type')) {
            $search['type'] = $request->get('type');
        }
    
        // Apply the limit filter for pagination
        if ($request->get('limit')) {
            $search['limit'] = $request->get('limit');
        } else {
            $search['limit'] = 20;  // Default value if 'limit' is not set
        }
    
        // Fetch filtered and paginated results
        $data['categories'] = $categories->paginate($search['limit']);
        $data['search'] = $search;
    
        return view('vendor.shop.category.index')->with($data);
    }
    

    public function store(Request $request)
    {

        try {
         

            set_time_limit(0);
    
            if ($request->action == 1) {
                $file = $request->file('file');
            
                // File Details
                $extension = $file->getClientOriginalExtension();
                $filename = 'Categories.' . $extension;
            
                // Valid File Extensions
                $valid_extension = ['csv', 'xls', 'xlsx'];
            
                if (in_array(strtolower($extension), $valid_extension)) {
                    try {
                        DB::beginTransaction(); // Start a transaction
            
                        // Load file into an array
                        $collection = Excel::toArray(new CategoryImport(), $file);
            
                        // Move file to storage
                        $file->move(storage_path('app/files'), $filename);
            
                        $skippedCategories = []; // Array to store skipped categories
            
                        foreach ($collection[0] as $category) {
                            // Check for duplicate category
                            $existingCategory = Category::where('business_id', get_b())
                                ->where('name', $category['name'])
                                ->where('type', $category['categorytype'])
                                ->first();
            
                            if ($existingCategory) {
                                $skippedCategories[] = $category['name'];
                                continue; // Skip duplicate categories
                            }
            
                            // Generate slug
                            $slug = str_replace('/', '', Hash::make($category['name'] . now()));
            
                            // Create category
                            Category::create([
                                'name' => $category['name'],
                                'description' => $category['description'],
                                'business_id' => get_b(),
                                'slug' => $slug,
                                'logged_by' => Auth::user()->id,
                                'type' => $category['categorytype'],
                                'parent' => $category['categorystatus'] === 'parent' ? 1 : 0,
                            ]);
                        }
            
                        DB::commit(); // Commit the transaction
            
                        // Handle skipped categories
                        if (!empty($skippedCategories)) {
                            $skippedCategoriesList = implode(', ', $skippedCategories);
                            session()->flash('error', "The following categories already exist and were skipped: {$skippedCategoriesList}");
                        } else {
                            session()->flash('success', 'Categories imported successfully!');
                        }
                    } catch (\Exception $e) {
                        DB::rollBack(); // Rollback on error
                        session()->flash('error', 'An error occurred during import: ' . $e->getMessage());
                    }
            
                    return redirect()->route('user.shop.categories.index');
                } else {
                    session()->flash('error', 'Invalid File Extension.');
                }
            }
            else{
                foreach ($request->name as $k => $name) {
                    $category_id = $request->input('parentCategory_' . $k);
                    $type = $request->input('type'); // Assuming 'type' is passed as part of the request
                
                    $this->validate($request, [
                        'name.' . $k => [
                            'required',
                            Rule::unique('categories', 'name')->where(function ($query) use ($category_id, $type) {
                                return $query->where('business_id', get_b())
                                             ->where('category_id', $category_id)
                                             ->where('type', $type); // Include 'type' in the uniqueness check
                            }),
                        ],
                        'description.' . $k => 'nullable',
                        'type' => 'nullable',
                    ], [
                        'name.' . $k . '.unique' => 'The combination of name, Parent, and Type already exists. Please choose a different name, Parent, or Type.',
                    ]);
                }
                
        
                // Store the categories
                foreach ($request->name as $k => $name) {
                    if (!empty($name)) {
                        $date = new DateTime();
                        $slug = \Hash::make($name . $date->format('Y-m-d H:i:s'));
        
                        Category::create([
                            'name' => $name,
                            'category_id' => $request->input('parentCategory_' . $k), // Access parent category using dynamic key
                            'business_id' => get_b(),
                            'description' => $request->description[$k],
                            'slug' => str_replace('/', '', $slug),
                            'type' => $request->type ? $request->type : 'product',
                            'logged_by' => \Auth::user()->id,
                        ]);
                    }
                }
        
                if ($request->type == 'income') {
                    return redirect()->to(route('user.shop.categories.index') . '?type=income')->with('success', 'Income category created successfully!');
                } elseif ($request->type == 'expense') {
                    return redirect()->to(route('user.shop.categories.index') . '?type=expense')->with('success', 'Expense Category created successfully');
                } elseif ($request->type == 'service') {
                    return redirect()->to(route('user.shop.categories.index') . '?type=service')->with('success', 'Service Category created successfully');
                } elseif ($request->type == 'location') {
                    return redirect()->to(route('user.shop.categories.index') . '?type=location')->with('success', 'Location Category created successfully');
                } else {
                    return redirect()->to(route('user.shop.categories.index'))->with('success', 'Product Category created successfully');
                }

            }
            // Validate the request
        
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error creating categories: " . $e->getMessage());
            $request->session()->flash('error', 'An error occurred: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function storeParent(Request $request)
    {
        // Validate the request for parent category
       

        $request->validate([
            'categories.0.name' => [
                'required',
                Rule::unique('categories', 'name')->where(function ($query) use ($request) {
                    return $query->where('type', $request->input('categories.0.type')); // Include 'type' in the uniqueness check
                }),
            ],
            'categories.0.description' => 'nullable|string', // Description is optional
        ], [
            'categories.0.name.required' => 'Category name is required.',
            'categories.0.name.unique' => 'This category name already exists for the same type. Please choose a different name or type.',
        ]);
        

        // Store the parent category
        $categoryData = $request->categories[0];
        
        $category = Category::create([
            'name' => $categoryData['name'],
            'description' => $categoryData['description'],
            'business_id' => get_b(), // Get the business ID dynamically
            'category_id' => null, // Parent category (null indicates it's a root/parent category)
            'slug' => str_replace('/', '', \Hash::make($categoryData['name'] . now())),
            'type' => $categoryData['type'] ? $categoryData['type'] : 'product', // Set a default type, or fetch dynamically if required
            'parent' => 1,
            'logged_by' => \Auth::user()->id, // Logged in user ID
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Parent category created successfully!',
            'category' => $category
        ], 201);
    }


    public function edit(Request $request, $slug)
    {
        $data['category'] = Category::whereSlug($slug)->first();
        $data['title'] = 'Edit ' . $data['category']->name;

        return view('vendor.shop.category.edit')->with($data);
    }

    public function show(Request $request, $slug)
    {
        $data['category'] = Category::whereSlug($slug)->first();
        $data['title'] = $data['category']->name;

        return view('vendor.shop.category.show')->with($data);
    }

    public function create(Request $request)
    {
        $cat_type = (\request('type'));
        $data['title'] = 'Create Category';
        $data['cat_type'] = $cat_type;

        if ($request->get('type') == 'income') {
            $data['title'] = 'Create Income Categories';
            $categories = Business::find(get_b())->i_categories();
        } elseif ($request->get('type') == 'expense') {
            $data['title'] = 'Create Expenditure Categories';
            $categories = Business::find(get_b())->x_categories();
        } elseif ($request->get('type') == 'location') {
            $data['title'] = 'Create Location Categories';
            $categories = Business::find(get_b())->l_categories();
        } elseif ($request->get('type') == 'service') {
            $data['title'] = 'Create Service Categories';
            $categories = Business::find(get_b())->s_categories();
        } else {
            $data['title'] = 'Create Product Categories';
            $categories = Business::find(get_b())->categories();
        }

        // Retrieve unique category IDs associated with the current shop
        $categories_id = $categories->pluck('id')->unique();


        $new_category = [];
        foreach ($categories_id as $id) {
            $category = Category::where('id', $id)->first();
            if ($category) {
                array_push($new_category, $category);
            }
        }
        $categories = collect($new_category);

        $data['categories'] = $categories;
        $data['cattype'] = $request->get('type');
        return view('vendor.shop.category.create')->with($data);
    }

    public function update(Request $request, $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
    
        // Validate incoming request data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id', // Validate parent category ID
            'description' => 'nullable|string',
        ]);
    
        // Update the category attributes
        $category->name = $validatedData['name'];
        $category->category_id = $validatedData['category_id'] ?? null; // Assign parent category ID or null
        $category->description = $validatedData['description'] ?? null;
    
        // Save the updated category
        $category->save();
    
        return redirect()->route('user.shop.categories.index', ['type' => $category->type])
            ->with('s', __('Update was done successfully'));
    }
    
    /**
     * Delete the specified resource in storage.
     *
     * @param Request $request
     * @param int $slug
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $slug)
    {

        $category = Category::whereSlug($slug)->first();
        if ($category->products->count() > 0 || $category->expenses->count() > 0 || $category->incomes->count() > 0) {
            $request->session()->flash('error', 'Can not delete this category, it has some saved products and transactions');
        } else {
            $category->delete();
            $request->session()->flash('success', 'Category deleted successfully');
        }

        return redirect()->back();
    }
}
