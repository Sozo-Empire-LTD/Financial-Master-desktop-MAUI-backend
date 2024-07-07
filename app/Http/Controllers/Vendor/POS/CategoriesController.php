<?php

namespace App\Http\Controllers\Vendor\POS;

use App\Business;
use App\Category;
use App\Http\Controllers\Controller;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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
        $search = $this->search;
        $categories = [];

        if (\request('type') == 'income') {
            $data['title'] = 'Income Categories';
            $categories = Business::find(get_b())->i_categories();
        } elseif (\request('type') == 'expense') {
            $data['title'] = 'Expense Categories';
            $categories = Business::find(get_b())->x_categories();
        } elseif (\request('type') == 'location') {
            $data['title'] = 'Location Categories';
            $categories = Business::find(get_b())->l_categories();
        } else {
            $data['title'] = 'Product Categories';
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

        foreach ($request->name as $k => $name) {
            $category_id = $request->input('parentCategory_' . $k);

            $this->validate($request, [
                'name' => [
                    'nullable',
                    Rule::unique('categories', 'name')->where(function ($query) use ($category_id) {
                        return $query->where('business_id', get_b())
                                    ->where('category_id', $category_id);
                    })->ignore($request->category_id),
                ],
                'description' => 'nullable',
                'type' => 'nullable',
            ], [
                'name.unique' => 'The combination of name and Parent already exists. Please choose a different name or Parent.',
            ]);
        }

        foreach ($request->name as $k => $name) {
            if (!empty($name)) {
                $date = new DateTime();
                $slug = \Hash::make($name . $date->format('Y-m-d H:i:s'));

                $category = Category::create([
                    'name' => $name,
                    'category_id' => $request->input('parentCategory_' . $k), // Access parent category using unique name
                    'business_id' => get_b(),
                    'description' => $request->description[$k],
                    'slug' => str_replace('/', '', $slug),
                    'type' => \request('type') ? \request('type') : 'product',
                    'logged_by' => \Auth::user()->id,
                ]);
            }
        }

        if (\request('type') == 'income') {
            return redirect()->to(route('user.shop.categories.index') . '?type=income')->with('success', 'Income category creates successfully!');
        } elseif (\request('type') == 'expense') {
            return redirect()->to(route('user.shop.categories.index') . '?type=expense')->with('success', 'Expense Category created successfully');
        } elseif (\request('type') == 'location') {
            return redirect()->to(route('user.shop.categories.index') . '?type=location')->with('success', 'Location Category created successfully');
        } else {
            return redirect()->to(route('user.shop.categories.index'))->with('success', 'Product Category created successfully');
        }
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

    public function create()
    {
        $cat_type = (\request('type'));
        $data['title'] = 'Create Category';
        $data['cat_type'] = $cat_type;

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

        return redirect()->to(route('user.shop.categories.index', ['type' => $category->type]))->with('s', 'Update was done successfully');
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
