<?php

namespace App\Http\Controllers\Vendor;

use App\Business;
use App\Http\Controllers\Controller;
use App\Mail\Invitation;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ExportController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:admin')
            ->only(['index', 'show', 'add', 'activate', 'suspend']);
    }

    public function index(Request $request)
    {
        $data['products'] = Business::find(get_b())->products;
        $data['title'] = "Export Product";
        return view('vendor.shop.product.export')->with($data);
    }

    public function export(Request $request)
    {

        $business = Business::find(get_b());
        $filename = $business->name . '-Products' . '.csv';
        if (!$request->product) {
            session()->flash("error", "No Product Selected to Export");
            return redirect()->back();
        }

        $products = \App\Product::whereIn('id', $request->product)->get();
        $file_pointer = fopen('php://memory', 'w');

        // set column header
        $column_header = array(
            '#',
            'Name',
            'Price',
            'Category Name',
            'Quantity',
            'Description',
            'Image',
        );
        $delimiter = ",";

        fputcsv($file_pointer, $column_header, $delimiter);

        //output each row of the data ,format as csv and write to file pointer
        $counter = 1;

        foreach ($products as $product) {
            $lineData = array(
                $counter,
                $product->name,
                $product->price,
                $product->category->name,
                $request->quantity ? $product->C_quantity() : 0,
                $product->description ? $product->description : " ",
                $product->image,
            );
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

}
