<?php

namespace App\Http\Controllers\Vendor;

use App\Business;
use App\Category;
use App\Helpers\CurrencyConverter;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:admin')
            ->only(['index', 'show', 'add', 'activate', 'suspend']);
    }

    public function index(Request $request)
    {
        $search = [
            'q' => null,
            'limit' => 100,
        ];

        $q = $request->query('q');
        $sort = $request->query('sort');
        $location = $request->query('location');
        $category = $request->query('category');
        $limit = $request->query('limit');

        $baseProductsQuery = Business::find(get_b())->products()
            ->leftJoin('sales_product', 'products.id', '=', 'sales_product.product_id')
            ->selectRaw('products.*, COALESCE(sum(sales_product.quantity),0) total')
            ->with('category')
            ->groupBy('products.id')
            ->orderBy('products.name');

        $filteredProductsQuery = clone $baseProductsQuery;

        // Step 1: Search by name, description, or category
        if ($q) {
            $search['q'] = $q;

            $filteredProductsQuery = $filteredProductsQuery->where(function ($query) use ($search) {
                $query->where('products.name', 'like', '%' . $search['q'] . '%')
                    ->orWhere('products.description', 'like', '%' . $search['q'] . '%')
                    ->orWhereHas('category', function ($categoryQuery) use ($search) {
                        $categoryQuery->where('name', 'like', '%' . $search['q'] . '%');
                    });
            });
        }

        // Step 2: Sort the products based on the selected option
        if ($sort) {
            $search['sort'] = $sort;

            switch ($search['sort']) {
                case 'quantity':
                    $filteredProductsQuery = $filteredProductsQuery->orderBy('total', 'desc');
                    break;

                case 'price':
                    $filteredProductsQuery = $filteredProductsQuery->orderBy('products.price', 'asc');
                    break;

                    // Add more cases as needed for different sorting options

                default:
                    // Default sorting if 'all' or an unsupported option is selected
                    $filteredProductsQuery = $filteredProductsQuery->orderBy('products.name', 'asc');
                    break;
            }
        }

        // Step 3: Filter by location
        if ($location) {
            $search['location'] = $location;
            $filteredProductsQuery = $filteredProductsQuery->where('location', $search['location']);
        }

        // Step 4: Filter by category
        if ($category) {
            $search['category'] = $category;
            $filteredProductsQuery = $filteredProductsQuery->whereHas('category', function ($categoryQuery) use ($search) {
                $categoryQuery->where('name', 'like', '%' . $search['category'] . '%');
            });
        }
        if ($limit) {
            $search['limit'] = $limit;
        }

        $filteredProducts = $filteredProductsQuery->get();
        $data['search'] = $search;
        $data['products'] = $filteredProducts->paginate($search['limit']);
        $data['title'] = 'Export Product';

        return view('vendor.shop.product.export')->with($data);
    }

    public function cat_index(Request $request)
    {
        $search = [
            'q' => null,
            'limit' => 100,
        ];

        $q = $request->query('q');
        $sort = $request->query('sort');
        $limit = $request->query('limit');
        $type = $request->query('type');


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


        if ($request->get('q')) {
            $search['q'] = $request->get('q');
            $categories = $categories->where(function($query) use ($search) {
                $query->where('name', 'like', '%' . $search['q'] . '%')
                      ->orWhere('description', 'like', '%' . $search['q'] . '%');
            });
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

        return view('vendor.shop.category.export')->with($data);
    }

    public function incometitle(Request $request)
    {
        $data['incomes'] = Business::find(get_b())->incomes;
        $data['title'] = 'Export Income';

        return view('vendor.income.export')->with($data);
    }

    public function expensestitle(Request $request)
    {
        $data['expenses'] = Business::find(get_b())->expenses;
        $data['title'] = 'Export Expenses';

        return view('vendor.expenses.export')->with($data);
    }

    public function export(Request $request)
    {

        $business = Business::find(get_b());
        $filename = $business->name . '-Products' . '.csv';
        if (!$request->product) {
            session()->flash('error', 'No Product Selected to Export');

            return redirect()->back();
        }

        $products = \App\Product::whereIn('id', $request->product)->get();
        $file_pointer = fopen('php://memory', 'w');

        // set column header
        $column_header = [
            '#',
            'Name',
            'Price',
            'cost_price',
            'Category_id',
            'Quantity',
            'Description',
            'Image',
            'currency',
            'Code',
            'Location',
            'max',
            'Min',
            'signal',
            'expires_on',

        ];
        $delimiter = ',';

        fputcsv($file_pointer, $column_header, $delimiter);

        //output each row of the data ,format as csv and write to file pointer
        $counter = 1;
        $cats = Business::find(get_b())->categories();

        foreach ($products as $product) {
            $cat = Business::find(get_b())->categories()
                ->where('id', $product->category_id)
                ->first();
            $catz = $cat->name;
            $curr = CurrencyConverter::getCurrencyCode() ?? 'XAF';
            $lineData = [
                $counter,
                $product->name,
                CurrencyConverter::convert($product->price),
                CurrencyConverter::convert($product->cost_price),
                $catz,
                $request->quantity ? $product->C_quantity() : 0,
                $product->description ? $product->description : ' ',
                $product->image,
                $curr,
            ];
            fputcsv($file_pointer, $lineData, $delimiter);
            $counter++;
        }
        //move back to beginning of file
        fseek($file_pointer, 0);

        //set headers to download file rather than displayed
        header('Content-Type: text/cvs');
        header('Content-Disposition: attachment; filename ="' . $filename . '";');

        //output all remaining data on a file pointer
        fpassthru($file_pointer);
    }

    public function cat_export(Request $request)
    {

        $business = Business::find(get_b());
        $filename = $business->name .'-'. $request->type . '-Categories' . '.csv';
        if (!$request->category) {
            session()->flash('error', 'No Product Selected to Export');

            return redirect()->back();
        }

        $categories = \App\Category::whereIn('id', $request->category)->get();
        $file_pointer = fopen('php://memory', 'w');

        // set column header
        $column_header = [
            '#',
            'Name',
            'Categorystatus',
            'Categorytype',
            'Description',
            

        ];
        $delimiter = ',';

        fputcsv($file_pointer, $column_header, $delimiter);

        //output each row of the data ,format as csv and write to file pointer
        $counter = 1;
        $cats = Business::find(get_b())->categories();

        foreach ($categories as $category) {
           
            $lineData = [
                $counter,
                $category->name,
                $category->parent == 1 ? 'Parent' : 'Normal',
                $category->type ? $category->type : ' ',
                $category->description ? $category->description : 'None',
                
            ];
            fputcsv($file_pointer, $lineData, $delimiter);
            $counter++;
        }
        //move back to beginning of file
        fseek($file_pointer, 0);

        //set headers to download file rather than displayed
        header('Content-Type: text/cvs');
        header('Content-Disposition: attachment; filename ="' . $filename . '";');

        //output all remaining data on a file pointer
        fpassthru($file_pointer);
    }

    public function exportinc(Request $request)
    {

        $business = Business::find(get_b());
        $filename = $business->name . '-Income' . '.csv';
        if (!$request->income) {
            session()->flash('error', 'No Income Selected to Export');

            return redirect()->back();
        }

        $incomes = Business::find(get_b())->incomes;
        $file_pointer = fopen('php://memory', 'w');

        // set column header
        $column_header = [
            '#',
            'Category',
            'Title',
            'Amount',
            'Currency',
            'Comment',
            'Actual Date',
            'Inserted Date',

        ];
        $delimiter = ',';

        fputcsv($file_pointer, $column_header, $delimiter);

        //output each row of the data ,format as csv and write to file pointer
        $counter = 1;
        $total = 0;

        foreach ($incomes as $income) {
            $conamount = str_replace(',', '', CurrencyConverter::convert($income->amount));
            // dd($conamount);
            $lineData = [
                $counter,
                $income->category->name,
                $income->title,
                $conamount,
                CurrencyConverter::getCurrencyCode(),
                $income->comment,
                $income->created_at->format('d/m/Y'),
                $income->updated_at->format('d/m/Y'),
            ];

            fputcsv($file_pointer, $lineData, $delimiter);
            $total += $conamount;
            $counter++;
        }

        //move back to beginning of file
        fseek($file_pointer, 0);

        //set headers to download file rather than displayed
        header('Content-Type: text/cvs');
        header('Content-Disposition: attachment; filename ="' . $filename . '";');

        //output all remaining data on a file pointer
        fpassthru($file_pointer);
    }

    public function exportexp(Request $request)
    {

        $business = Business::find(get_b());
        $filename = $business->name . '-Expenses' . '.csv';
        if (!$request->expenses) {
            session()->flash('error', 'No Expense Selected to Export');

            return redirect()->back();
        }

        $expenses = Business::find(get_b())->expenses;
        $file_pointer = fopen('php://memory', 'w');

        // set column header
        $column_header = [
            '#',
            'Category',
            'Title',
            'Amount',
            'Currency',
            'Comment',
            'Actual Date',
            'Inserted Date',
        ];
        $delimiter = ',';

        fputcsv($file_pointer, $column_header, $delimiter);

        //output each row of the data ,format as csv and write to file pointer
        $counter = 1;
        $total = 0;

        foreach ($expenses as $expense) {
            $conamount = str_replace(',', '', CurrencyConverter::convert($expense->amount));
            $lineData = [
                $counter,
                $expense->category->name,
                $expense->title,
                $conamount,
                CurrencyConverter::getCurrencyCode(),
                $expense->comment,
                $expense->created_at->format('d/m/Y'),
                $expense->updated_at->format('d/m/Y'),
            ];
            fputcsv($file_pointer, $lineData, $delimiter);
            $total += $conamount;
            $counter++;
        }

        //move back to beginning of file
        fseek($file_pointer, 0);

        //set headers to download file rather than displayed
        header('Content-Type: text/cvs');
        header('Content-Disposition: attachment; filename ="' . $filename . '";');

        //output all remaining data on a file pointer
        fpassthru($file_pointer);
    }
}
