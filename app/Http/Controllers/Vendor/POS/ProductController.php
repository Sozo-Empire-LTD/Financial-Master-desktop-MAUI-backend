<?php

namespace App\Http\Controllers\Vendor\POS;

use App\Business;
use App\Http\Controllers\Controller;
use App\Http\Resources\User;
use App\Notifications\ProductExpired;
use App\Notifications\ProductFinish;
use App\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Intervention\Image\ImageManagerStatic as Image;
use DateTime;
class ProductController extends Controller{
    protected $search = [
        'q' => null,
        'limit' => 20,
        'sort' => 'quantity'
    ];

    public function index(Request $request){
        $search = $this->search;
        $products = \App\Business::find(get_b())->products()->leftJoin('sales_product','products.id','=','sales_product.product_id')
            ->selectRaw('products.*, COALESCE(sum(sales_product.quantity),0) total')
             ->groupBy('products.id')
            ->orderBy('total','desc');



        if ($request->get('q')) {
            $search['q'] = $request->get('q');
            $products = $products->where('products.name', 'like', '%' . $search['q'] . '%')
                                ->orWhere('products.description', 'like', '%' . $search['q'] . '%');
        }

        if ($request->get('limit')) {
            $search['limit'] = $request->get('limit');
        }

        if ($request->get('sort')) {
            $search['limit'] = $request->get('limit');
        }

        $data['title'] = "Products";
        $data['products'] = $products->paginate($search['limit']);
        $data['search'] = $search;
        return view('vendor.shop.product.index')->with($data);
    }

    public function store(Request $request){
        if($request->action == 1){
            $file = $request->file('file');
            // File Details

            $extension = $file->getClientOriginalExtension();
            $filename = "Products.".$extension;
            // Valid File Extensions;
            $valid_extension = array("csv","xls", "xlsx");
            $objPHPExcel = PHPExcel_IOFactory::load("05featuredemo.xlsx");
            if(in_array(strtolower($extension),$valid_extension)){
                // File upload location
                $location = public_path().'/files/';
                // Upload file
                $file->move($location, $filename);
                $filepath = public_path('/files/'.$filename);
                $objPHPExcel = PHPExcel_IOFactory::load("05featuredemo.xlsx");

                $file = fopen($filepath,"r");

                $importData_arr = array();
                $i = 0;

                while (($filedata = fgetcsv($file, 1000, ",")) !== FALSE) {
                    $num = count($filedata );

                    for ($c=0; $c < $num; $c++) {
                        $importData_arr[$i][] = $filedata [$c];
                    }
                    $i++;
                }
                fclose($file);
                \DB::beginTransaction();
                try{
                    $i = 0;
                    foreach($importData_arr as $importData){
                        if($i > 0){
                            $date = new \DateTime();
                            $slug = \Hash::make($request->name.$date->format('Y-m-d H:i:s'));
                            Log::debug($importData[0]);
                            $product = \App\Product::create([
                                'name' => $importData[1],
                                'price' => $importData[2],
                                'category_id' => getCategory($importData[3]),
                                'shop_id' => get_b(),
                                'description' => $importData[5],
                                'slug' => str_replace("/","",$slug),
                                'logged_by' => \Auth::user()->id,
                                'image' => $importData[6]
                            ]);

                            if($importData[4] > 0){
                                $purchase = new \App\Purchase();
                                $purchase->slug = str_replace("/","", \Hash::make($request->name.$date->format('Y-m-d H:i:s')));
                                $purchase->shop_id = get_b();
                                $purchase->seller_id= \Auth::user()->id;
                                $purchase->amount = $importData[4] *$importData[2];
                                if($request->name){
                                    $purchase->supplier = "Import Products from Template";
                                }

                                if($request->date){
                                    $purchase->created_at = $request->date." 00:00:00";
                                }
                                $purchase->save();

                                \App\PurchaseProduct::create([
                                    'purchase_id' => $purchase->id,
                                    'product_id' =>$product->id,
                                    'quantity' =>$importData[4],
                                    'price'=> $importData[2],
                                ]);
                            }
                        }
                        $i++;
                    }

                    \DB::commit();
                    Session::flash('success','Import process successful');
                    return redirect()->to(route('user.shop.products.index'));
                }catch(\Exception $e){
                    \DB::rollback();
                    echo ($e);
                }
            }
            else{
                Session::flash('error','Invalid File Extension.');
            }

        }else{
            $this->validate($request, [
                'name' => 'required',
                'price' => 'required',
                'category' => 'required',
                'description' => 'nullable',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,jpg|max:1024',
            ]);

            $date = new \DateTime();
            $slug = \Hash::make($request->name.$date->format('Y-m-d H:i:s'));
            $input = $request->all();
            $input['slug'] = str_replace("/","",$slug);
            $input['logged_by'] = \Auth::user()->id;
            $input['shop_id'] = get_b();
            $input['category_id'] = $request->category;
            $input['min'] = $request->min;
            $input['location'] = $request->location;
            $input['code'] = $request->code;
            $input['signal'] = $request->signal;
            if($request->file('image')!=null){
                $image = explode('/', $request->image->store('files'))[1];
                $input['image'] = $image;
            }
            $product = \App\Product::create($input);
            return redirect()->to(route('user.shop.products.index'))->with('success', "Product created successfully");
        }
    }

    public function edit(Request $request, $slug){
        $data['item'] = \App\Product::whereSlug($slug)->first();
        $data['title'] = "Edit ".$data['item']->name;
        return view('vendor.shop.product.edit')->with($data);
    }
    public function show(Request $request, $slug){
        $search = [
            'limit' => 20,
            'type' => 'sales',
            'from' => date('d/m/Y'),
            'to' => Carbon::now()->addDay()->format('d/m/Y')
        ];

        $product = \App\Product::whereSlug($slug)->first();
        $data['item'] = $product;
        $data['title'] = $data['item']->name;


        if($request->type == 'sales'){
            $transactions = $product->sale();
        }else if($request->type == 'purchases'){
            $transactions = $product->purchase();
        }else{
            $transactions = $product->defect();
        }

        if($request->type){
            $search['type'] = $request->type;
        }


        if($request->get('from')) {
            $search['from'] = $request->get('from');
        }
        if($request->get('limit')) {
            $search['limit'] = $request->get('limit');
        }
        if($request->get('to')) {
            $search['to'] = $request->get('to');
        }
        $transactions  = $transactions->where('updated_at', '>=', Carbon::createFromFormat('d/m/Y', $search['from'])->format('Y-m-d'));
        $transactions  = $transactions->where('updated_at', '<=', Carbon::createFromFormat('d/m/Y', $search['to'])->format('Y-m-d'));

        $data['search'] = $search;
        $data['sub_title'] = $search['type']." "."history for ".$product->name." from   ".Carbon::createFromFormat('d/m/Y', $search['from'])->format('d M Y')."   to   "
            .Carbon::createFromFormat('d/m/Y', $search['to'])->format('d M Y');

        $data['transactions'] = $transactions->orderBy('updated_at','DESC')->paginate($search['limit']);

        return view('vendor.shop.product.show')->with($data);
    }

    public function create(){
        $data['title'] = "Create Product";
        return view('vendor.shop.product.create')->with($data);
    }

    public function update(Request $request, $slug)
    {
        //
        $this->validate($request, [
            'name' => 'required',
            'description' => 'nullable',
            'category'=>'required'
        ]);

        $item =\App\Product::whereSlug($slug)->first();
        if($item == null){
           return  redirect()->back();
        }
        $item->name = $request->name;
        $item->price = $request->price;
        $item->description = $request->description;
        $item->category_id = $request->category;
        $item->min = $request->min;
        $item->location = $request->location;
        $item->code = $request->code;
        $item->signal = $request->signal;
        if($request->file('image')!=null){
            $image = explode('/', $request->image->store('files'))[1];
            $item->image = $image;
        }
        $item->save();
        return redirect()->to(route('user.shop.products.show', $slug))->with('success', "Product Updated Successfully !");
    }

    public function destroy(Request  $request, $slug){
        $item = \App\Product::whereSlug($slug)->first();
        if($item->purchase->count() > 0 || $item->sale->count() > 0 || $item->type->count() > 0 ){
            $request->session()->flash('error',"Can not delete this product, it has some saved transactions");
        }else{
            $item->delete();
            $request->session()->flash('success',"Product deleted successfully");
        }
        return redirect()->back();
    }


    public function addSub(Request $request, $slug)
    {
        //
        $this->validate($request, [
            'product_id' => 'required',
            'description' => 'nullable',
            'price'=>'required',
            'property'=>'required',
            'value'=>'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,jpg|max:1024',
        ]);


        $date = new \DateTime();
        $input = $request->all();
        if($request->file('image')!=null){
            $image = explode('/', $request->image->store('files'))[1];
            $input['image'] = $image;
        }
        $product = \App\ProductType::create($input);
        return redirect()->back()->with('success', "Sub Product added Successfully !");
    }

    public function expiredProducts(){

        $products = Product::all();

        foreach ($products as $product){
            if($product->expires_on != null){
                $now = Carbon::now();
                $expire = Carbon::make($product->expires_on);
                $notify_date = $now->addDays($product->signal);
                if($expire->lt($notify_date)){
                    $business = Business::findOrFail($product->shop_id);
                    $user_ids = DB::table('business_users')->where('business_id', $product->shop_id)->pluck('user_id');
                    $users = \App\User::whereIn('id', $user_ids)->get();
                    foreach ($users as $user){
                        $user->notify(new ProductExpired($product, $business, $user));
                    }
                }
            }
        }
    }

    public function minProducts(){
        $products = Product::all();

        foreach ($products as $index => $product){
            $quantity = $product->C_quantity();
            if($product->min != null && $product->min >= $quantity){
                $user_ids = DB::table('business_users')->where('business_id', $product->shop_id)->pluck('user_id');
                $users = \App\User::whereIn('id', $user_ids)->get();
                $business = Business::findOrFail($product->shop_id);

                foreach ($users as $user){
                    $user->notify(new ProductFinish($product, $business, $user, $quantity));
                }
            }
        }
    }
}
