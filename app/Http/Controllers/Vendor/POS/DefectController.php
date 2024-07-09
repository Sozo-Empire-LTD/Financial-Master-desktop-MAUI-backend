<?php

namespace App\Http\Controllers\Vendor\POS;

use App\Business;
use App\Helpers\CurrencyConverter;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DefectController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:create_defects', ['only' => ['create', 'store']]);
        $this->middleware('permission:see_defects', ['only' => ['index', 'show']]);
        $this->middleware('permission:update_defects', ['only' => ['update']]);
        $this->middleware('permission:delete_defects', ['only' => ['delete']]);
    }

    public function index(Request $request)
    {
        $search = [
            'q' => null,
            'limit' => 20,
            'to' => date('d/m/Y'),
            'from' => Carbon::now()->subWeek()->format('d/m/Y'),
        ];
        $defects = Business::find(get_b())->defects();
        $defectAgents = Business::find(get_b())->defects()
        ->join('users', 'defects.user_id', '=', 'users.id')
        ->select('users.*')
        ->distinct()
        ->get();

        if ($request->get('from')) {
            $search['from'] = $request->input('from');
            $search['from'] = Carbon::createFromFormat('d/m/Y', $search['from'])->format('Y-m-d');

            $defects = $defects->where('updated_at', '>=', Carbon::parse($search['from']));
        }

        if ($request->get('to')) {
            $search['to'] = $request->input('to');
            $search['to'] = Carbon::createFromFormat('d/m/Y', $search['to'])->format('Y-m-d');

            $defects = $defects->where('updated_at', '<=', Carbon::parse($search['to'])->addDay());
        }
        if ($request->filled('agent_name')) {
            $search['agent_name'] = $request->input('agent_name');
            $defects = $defects->where('user_id', $search['agent_name']);
        }

        if ($request->get('limit')) {
            $search['limit'] = $request->get('limit');
        }

        $data['agents'] = $defectAgents;
        $data['search'] = $search;
        $data['title'] = 'All Defects from ' . Carbon::createFromFormat('d/m/Y', $search['from'])->format('d M, Y') . ' to '
        . Carbon::createFromFormat('d/m/Y', $search['to'])->format('d M, Y');

        $data['defects'] = $defects->orderBy('updated_at', 'DESC')->paginate($search['limit']);

        return view('vendor.shop.defects.index')->with($data);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'date' => 'nullable',
            'data' => 'required',
            'submission_token' => 'required|unique:submissions,token',
        ]);
        try {
            \DB::beginTransaction();
            $date = new DateTime();
            $slug = \Hash::make($request->name . $date->format('Y-m-d H:i:s'));
            $defect = new \App\Defects();
            $defect->slug = str_replace('/', '', $slug);
            $defect->shop_id = get_b();
            $defect->user_id = \Auth::user()->id;
            $defect->amount = 0;
            if ($request->date) {
                $defect->created_at = $request->date . ' 00:00:00';
            }
            $defect->save();
            $data = json_decode($request->data);
            $total = 0;
            foreach ($data as $d) {
                $pProduct = new \App\DefectsProduct();
                $pProduct->defect_id = $defect->id;
                $pProduct->product_id = $d->id;
                $pProduct->quantity = $d->quantity;
                if ($d->quantity > \App\Product::find($d->id)->C_quantity()) {
                    return redirect()->back()->with('error', 'Something Went wrong, refresh page and try again');
                }
                $pProduct->amount = CurrencyConverter::invert($d->price);
                $pProduct->save();
                $total += $d->quantity * (CurrencyConverter::invert($d->price));
            }
            $defect->amount = $total;
            $defect->save();

            $transaction = [];
            $transaction['amount'] = $total;
            $transaction['business_id'] = get_b();
            $transaction['logged_by'] = \Auth::user()->id;
            $transaction['type_id'] = 5;
            $transaction['slug'] = $defect->slug;
            \App\Transactions::create($transaction);

            DB::table('submissions')->insert([
                'token' => $request->submission_token,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            \DB::commit();

            return redirect()->to(route('user.shop.defects.index'))->with('success', 'Defect saved successfully');
        } catch (\Exception $e) {
            \DB::rollback();
            echo $e;
        }
    }

    public function edit(Request $request, $slug)
    {
        $defect = \App\Defects::whereSlug($slug)->first();
        $data['defect'] = $defect;
        $data['title'] = 'Edit Defect';
        if ((\Auth::user()->hasPermissions(get_b(), 'update_defects') && $defect->created_at->isToday()) || Business::find(get_b())->isMine()) {
            return view('vendor.shop.defects.edit')->with($data);
        }
        session()->flash('error', 'Not allowed to perform this action');
        $data['title'] = 'Defect Details';

        return view('vendor.shop.defects.show')->with($data);
    }

    public function show(Request $request, $slug)
    {
        $defect = \App\Defects::whereSlug($slug)->first();
        $data['defect'] = $defect;
        $data['title'] = 'Defect Details';

        return view('vendor.shop.defects.show')->with($data);
    }

    public function create()
    {
        $data['title'] = 'Create new Defects';

        return view('vendor.shop.defects.create')->with($data);
    }

    public function update(Request $request, $slug)
    {
        $defect = \App\Defects::whereSlug($slug)->first();
        if ((\Auth::user()->hasPermissions(get_b(), 'update_defects') && $defect->created_at->isToday()) || Business::find(get_b())->isMine()) {
            $this->validate($request, [
                'date' => 'nullable',
                'data' => 'required',
            ]);
            try {
                \DB::beginTransaction();

                $defect->save();
                $data = json_decode($request->data);

                if ($request->date) {
                    $defect->updated_at = $request->date . ' 00:00:00';
                }

                foreach ($defect->defectProduct as $product) {
                    $product->delete();
                }

                $total = 0;
                foreach ($data as $d) {
                    $pProduct = new \App\DefectsProduct();
                    $pProduct->defect_id = $defect->id;
                    $pProduct->product_id = $d->id;
                    $pProduct->quantity = $d->quantity;
                    if ($d->quantity > \App\Product::find($d->id)->C_quantity()) {
                        return redirect()->back()->with('error', 'Something Went wrong, refresh page and try again');
                    }
                    $pProduct->amount = CurrencyConverter::invert($d->price);
                    $pProduct->save();
                    $total += $d->quantity * (CurrencyConverter::invert($d->price));
                }

                $transaction = \App\Transactions::where('slug', $slug)->first();
                $transaction->amount = $total;
                $transaction->save();

                $defect->amount = $total;
                $defect->save();

                \DB::commit();
            } catch (\Exception $e) {
                \DB::rollback();
                echo $e;
            }
            $request->session()->flash('success', 'Defect updated successfully');
        } else {
            $request->session()->flash('error', 'Not permitted to perform this action');
        }

        return redirect()->to(route('user.shop.defects.show', $defect->slug));
    }

    public function destroy(Request $request, $slug)
    {
        $defect = \App\Defects::whereSlug($slug)->first();
        try {
            \DB::beginTransaction();
            if ($defect) {
                // Find and delete the related transaction
                $transaction = \App\Transactions::where('slug', $defect->slug)->first();
                if ($transaction) {
                    $transaction->delete();
                }
                
                // Delete the related defect products
                foreach ($defect->defectProduct as $product) {
                    $product->delete();
                }

                // Delete the defect record
                $defect->delete();
                session()->flash('success', 'Defect deleted');
                \DB::commit();
            } else {
                session()->flash('error', 'Defect not found');
            }
        } catch (\Exception $e) {
            \DB::rollback();
            session()->flash('error', 'Something went wrong');
        }
    
        return redirect()->to(route('user.shop.defects.index'));
    }
    
}
