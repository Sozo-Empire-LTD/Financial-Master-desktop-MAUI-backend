<?php

namespace App\Http\Controllers\Vendor;

use App\Business;
use App\Category;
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
        $data['products'] = Business::find(get_b())->products;
        $data['title'] = "Export Product";
        return view('vendor.shop.product.export')->with($data);
    }

    public function incometitle(Request $request)
    {
        $data['incomes'] = Business::find(get_b())->incomes;
        $data['title'] = "Export Income";
        return view('vendor.income.export')->with($data);
    }
    public function expensestitle(Request $request)
    {
        $data['expenses'] = Business::find(get_b())->expenses;
        $data['title'] = "Export Expenses";
        return view('vendor.expenses.export')->with($data);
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
            'Category_id',
            'Quantity',
            'Description',
            'Image',
            'Code',
            'Location',
            'max',
            'Min',
            'signal',
            'expires_on',
            'cost_price',
        );
        $delimiter = ",";

        fputcsv($file_pointer, $column_header, $delimiter);

        //output each row of the data ,format as csv and write to file pointer
        $counter = 1;
        $cats = Business::find(get_b())->categories();

        foreach ($products as $product) {
            $cat = Business::find(get_b())->categories()
            ->where('id', $product->category_id)
            ->first();
            $catz = $cat->name;
            $lineData = array(
                $counter,
                $product->name,
                $product->price,
                $catz,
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

    public function exportinc(Request $request)
    {

        $business = Business::find(get_b());
        $filename = $business->name . '-Income' . '.csv';
        if (!$request->income) {
            session()->flash("error", "No Income Selected to Export");
            return redirect()->back();
        }

        $incomes = Business::find(get_b())->incomes;
        $file_pointer = fopen('php://memory', 'w');

        // set column header
        $column_header = array(
            '#',
            'Category',
            'Title',
            'Amount',
            'Actual Date',
            'Inserted Date',

        );
        $delimiter = ",";

        fputcsv($file_pointer, $column_header, $delimiter);

        //output each row of the data ,format as csv and write to file pointer
        $counter = 1;
        $total = 0;

        foreach ($incomes as $income) {
            $lineData = array(
                $counter,
                $income->category->name,
                $income->title,
                $income->amount,
                $income->created_at->format('d/m/Y'),
                $income->updated_at->format('d/m/Y'),
            );

            fputcsv($file_pointer, $lineData, $delimiter);
            $total += $income->amount;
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
            session()->flash("error", "No Expense Selected to Export");
            return redirect()->back();
        }

        $expenses = Business::find(get_b())->expenses;
        $file_pointer = fopen('php://memory', 'w');

        // set column header
        $column_header = array(
            '#',
            'Category',
            'Title',
            'Amount',
            'Actual Date',
            'Inserted Date',

        );
        $delimiter = ",";

        fputcsv($file_pointer, $column_header, $delimiter);

        //output each row of the data ,format as csv and write to file pointer
        $counter = 1;
        $total = 0;

        foreach ($expenses as $expense) {
            $lineData = array(
                $counter,
                $expense->category->name,
                $expense->title,
                $expense->amount,
                $expense->created_at->format('d/m/Y'),
                $expense->updated_at->format('d/m/Y'),
            );
            fputcsv($file_pointer, $lineData, $delimiter);
            $total += $expense->amount;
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
