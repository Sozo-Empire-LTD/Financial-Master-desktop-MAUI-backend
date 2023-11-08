<?php

namespace App\Http\Controllers\Vendor\POS;

use App\Business;
use App\Category;
use App\Http\Controllers\Controller;
use App\Income;
use App\Product;
use App\TransactionType;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use DateTime;

class CategoriesController extends Controller
{
    protected $search = [
        'q' => null,
        'limit' => 20,
        'type' => 'product'
    ];
    public function __construct()
    {
        $this->middleware('permission:create_categories', ['only' => ['create', 'store']]);
        $this->middleware('permission:see_categories', ['only' => ['index', 'show']]);
        $this->middleware('permission:update_categories', ['only' => ['update']]);
        $this->middleware('permission:update_categories', ['only' => ['update']]);
        $this->middleware('permission:delete_categories', ['only' => ['delete']]);
        $this->middleware('permission:see_reports');
    }
    public function index(Request $request)
    {
        $search = $this->search;
        $categories = [];
        if (\request('type') == 'income') {
            $data['title'] = "Income Categories";
            $categories = Business::find(get_b())->i_categories();
        } else if (\request('type') == 'expense') {
            $data['title'] = "Expense Categories";
            $categories = Business::find(get_b())->x_categories();
        } else {
            $data['title'] = "Product Categories";
            $categories = Business::find(get_b())->categories();
        }

        if ($request->get('q')) {
            $search['q'] = $request->get('q');
            $categories = $categories->where('name', 'like', '%' . $search['q'] . '%')
                ->orWhere('description', 'like', '%' . $search['q'] . '%')->orderBy('name');
        }

        if ($request->get('limit')) {
            $search['limit'] = $request->get('limit');
        }

        if ($request->get('type')) {
            $search['type'] = $request->get('type');
        }

        $data['categories'] = $categories->paginate($search['limit']);
        $data['search'] = $search;
        return view('vendor.shop.category.index')->with($data);
    }

    public function store(Request $request)
    {
        if ($request->category_id == 'null') {
            $category_id = null;
        } else
            $category_id = $request->category_id;
        $this->validate($request, [
            'name' => 'required',
            'description' => 'nullable',
            'type' => 'nullable'
        ]);

        foreach ($request->name as $k => $name) {
            if (!empty($name)) {
                $date = new DateTime();
                $slug = \Hash::make($name . $date->format('Y-m-d H:i:s'));

                $category = Category::create([
                    'name' => $name,
                    'category_id' => $category_id,
                    'business_id' => get_b(),
                    'description' => $request->description[$k],
                    'slug' => str_replace("/", "", $slug),
                    'type' => \request('type') ? \request('type') : 'product',
                    'logged_by' => \Auth::user()->id
                ]);
            }
        }

        if (\request('type') == "income") {
            return redirect()->to(route('user.shop.categories.index') . "?type=income")->with('success', "Income category creates successfully!");
        } else if (\request('type') == "expense") {
            return redirect()->to(route('user.shop.categories.index') . "?type=expense")->with('success', "Expense Category created successfully");
        } else {
            return redirect()->to(route('user.shop.categories.index'))->with('success', "Product Category created successfully");
        }
    }

    public function edit(Request $request, $slug)
    {
        $data['category'] = Category::whereSlug($slug)->first();
        $data['title'] = "Edit " . $data['category']->name;
        return view('vendor.shop.category.edit')->with($data);
    }
    public function show(Request $request, $slug)
    {
        $data['category'] = Category::whereSlug($slug)->first();
        $data['title'] = $data['category']->name;
        return view('vendor.shop.category.show')->with($data);
    }

    public function create()
    {
        $data['title'] = "Create Category";
        return view('vendor.shop.category.create')->with($data);
    }


    public function update(Request $request, $slug)
    {
        //
        $this->validate($request, [
            'name' => 'required',
        ]);

        $category = Category::whereSlug($slug)->first();

        $category->name = $request->input('name');
        $category->description = $request->input('description');
        $category->save();

        return redirect()->to(route('user.shop.categories.index', ['type' => $category->type]))->with('s', "Update was done successfully");
    }

    /**
     * Delete the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $slug
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $slug)
    {
        $search = [
            'to' => Carbon::now(),
            // date('d/m/Y'),
            'type' => 'income',
            'from' => Carbon::now()->subWeek()
            // ->format('d/m/Y')
        ];

        $data['business'] = [get_b()];
        if (!empty($request->business)) {
            $data['business'] = [];

            foreach ($request->business as $id) {
                array_push($data['business'], $id);
            }
        }

        if ($request->get('from')) {
            $search['from'] = $request->get('from');
        }

        if ($request->get('to')) {
            $search['to'] = $request->get('to');
        }
        $search['type'] = $request->get('type', 'income');

        if ($request->get('type', 'income') == 'income') {

            $data['title'] = ucwords("Income category report");
            $data['categories'] = Category::whereIn('business_id', $data['business'])
                ->where('type', 'income')->whereHas(
                    'incomes',
                    function ($q) use ($search) {

                        $q->where('created_at', '>=', Carbon::make($search['from'])->format('Y-m-d'))
                            ->where('created_at', '<=', Carbon::make($search['to'])->format('Y-m-d'));
                    }
                )->paginate(20);
        } else {
            $category->delete();
            $request->session()->flash('success', "Category deleted successfully");
        }

        return redirect()->back();
    }

}
