<?php

namespace App\Http\Controllers\Vendor\POS;

use App\Http\Controllers\Controller;
use App\Product;
use App\Promotion;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class PromotionController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:create_promotion', ['only' => ['create', 'store']]);
        $this->middleware('permission:see_promotion', ['only' => ['index', 'show']]);
        $this->middleware('permission:update_promotion', ['only' => ['update', 'edit']]);
        $this->middleware('permission:delete_promotion', ['only' => ['delete']]);
    }

    public function index(Request $request)
    {
        $search = [
            'q' => null,
            'limit' => 20,
            'to' => date('d/m/Y'),
            'from' => Carbon::now()->subWeek()->format('d/m/Y'),
        ];

        if ($request->get('q')) {
            $search['q'] = $request->get('q');
            $promotions = Promotion::with(['products'])->where('business_id', get_b())->where('name', 'like', '%' . $search['q'] . '%')
                ->orWhere('description', 'like', '%' . $search['q'] . '%')->paginate(10);
        } else {
            $promotions = Promotion::with(['products'])->where('business_id', get_b())->paginate(10);
        }
        ////        return $promotions->paginate(10);
        //        $title ="All Promotions from ".Carbon::createFromFormat('d/m/Y', $search['from'])->format('d, M Y')." to "
        //            .Carbon::createFromFormat('d/m/Y', $search['to'])->format('d, M Y');
        $title = 'All Promotions';

        return view('vendor.shop.promotions.index', compact(['promotions', 'title', 'search']));
    }

    public function create()
    {
        $data['title'] = 'Create new Promotion';

        return view('vendor.shop.promotions.create')->with($data);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'submission_token' => 'required|unique:submissions,token',
        ]);

        if (empty($request->percentage) && empty($request->amount)) {
            Session::flash('error', 'Either Percentage or Amount must be filled.');

            return back();
        }

        $request->merge(['business_id' => get_b()]);
        $promotion = Promotion::create($request->all());

        // Fill and save start_date and end_date
        $promotion->start_date = $request->start_date;
        $promotion->end_date = $request->end_date;

        DB::table('submissions')->insert([
            'token' => $request->submission_token,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $promotion->save();

        session()->flash('success', 'Promotion Created ');

        return redirect()->to(route('user.shop.promotions.index'));
    }

    public function shows($promotion_id)
    {
        return Promotion::with(['products'])->findOrFail($promotion_id);
    }

    public function show($id)
    {
        $promotion = $this->shows($id);
        $data['promotion'] = $promotion;
        $data['title'] = 'Promotion Details';

        return view('vendor.shop.promotions.show')->with($data);
    }

    public function edit($promotion_id)
    {
        $promotion = $this->shows($promotion_id);
        $data['title'] = 'Edit ' . $promotion->name;
        $data['promotion'] = $promotion;

        return view('vendor.shop.promotions.edit')->with($data);
    }

    public function update(Request $request, $id)
    {
        $promotion = Promotion::findOrFail($id);


        if (empty($request->percentage) && empty($request->amount)) {
            Session::flash('error', 'Either Percentage or Amount must be filled.');

            return back();
        }
    
        $this->validate($request, [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);
    
        $promotion->name = $request->name;
        $promotion->description = $request->description;
        $promotion->percentage = $request->percentage;
        $promotion->amount = $request->amount;
        $promotion->start_date = $request->start_date;
        $promotion->end_date = $request->end_date;
    
        $promotion->save();
    
        return redirect()->route('user.shop.promotions.index')->with('success', 'Promotion updated successfully.');
    }
    

    public function destroy($promotion_id)
    {
        $promotion = $this->shows($promotion_id);
        $promotion->delete();

        // Delete all those on the other table
        return redirect()->back();
    }

    public function promotionProductDelete($product_id, $promotion_id)
    {
        DB::table('product_promotion')->where('product_id', $product_id)->where('promotion_id', $promotion_id)->delete();
        session()->flash('success', 'Product Removed From Promotion ');

        return redirect()->back();
    }

    public function promotionProductsShow($promotion_id)
    {
        $promotion = $this->shows($promotion_id);
        $data['title'] = 'Assign Products' . $promotion->name;
        $data['promotion'] = $promotion;

        return view('vendor.shop.promotions.product_promotion')->with($data);
    }

    public function promotionProductAssign(Request $request)
    {

        $products = json_decode($request->data);
        foreach ($products as $product_detail) {
            $product = Product::with(['promotions'])->findOrFail($product_detail->id);
            if ($product->promotions && count($product->promotions) == 0) {
                DB::table('product_promotion')->insert([
                    'product_id' => $product->id,
                    'promotion_id' => $request->promotion_id,
                ]);
            }
        }
        $promotion = $this->shows($request->promotion_id);
        $data['promotion'] = $promotion;
        $data['title'] = 'Promotion Details';

        return view('vendor.shop.promotions.show')->with($data);
    }
}
