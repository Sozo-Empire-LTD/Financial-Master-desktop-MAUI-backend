<?php

namespace App\Http\Controllers\Vendor\POS;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Business;
use Illuminate\Support\Facades\DB;
use App\Category;
use App\Expenses;
use App\Product;

class AccountingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    public function balanceSheet()
    {
        //
        $business = Business::find(get_b());
        $data['defects'] = Business::find(get_b())->defects()->get()->sum('amount');
        $data['incomes'] = Business::find(get_b())->incomes()->get()->sum('amount');
        $data['sales'] = $business->sales()->where('status', 'paid')->get()->sum('amount');
        $data['expenses'] = Business::find(get_b())->expenses()->where('status', 'spent')->get()->sum('amount');


        // tax
        $taxExpId = DB::table('inventory_categories')->where('slug', 'taxes')->first()->id;
        $taxExp = Category::whereIn('category_id', [$taxExpId])->get();
        $data['tax'] = Expenses::whereIn('expenses_category', $taxExp->pluck('id')->toArray())->sum('amount');


        $prepaidId = DB::table('inventory_categories')->where('slug', 'prepaid')->value('id');
        $ppeId = DB::table('inventory_categories')->where('slug', 'pp$e')->value('id');
        $lInvestId = DB::table('inventory_categories')->where('slug', 'l_investment')->value('id');
        $sInvestId = DB::table('inventory_categories')->where('slug', 's_investment')->value('id');
        $vAssetsId = DB::table('inventory_categories')->where('slug', 'v_assets')->value('id');
        $otherAId = DB::table('inventory_categories')->where('slug', 'other_assets')->value('id');

        $wagesId = DB::table('inventory_categories')->where('slug', 'wages')->value('id');
        $lDebtId = DB::table('inventory_categories')->where('slug', 'l_debts')->value('id');
        $sDebtId = DB::table('inventory_categories')->where('slug', 's_debts')->value('id');
        $otherLId = DB::table('inventory_categories')->where('slug', 'other_liabilities')->value('id');



        $data['cash'] = $data['sales'] + $data['incomes'];
        $data['debts'] = Business::find(get_b())->debts()->where('status', 'PENDING')->get()->sum('amount');
        $data['prepaid'] = Business::find(get_b())->assets()->where('category', $prepaidId)->get()->sum('amount');
        $data['purchases'] = Business::find(get_b())->purchases()->where('status', 'paid')->get()->sum('amount');
        $data['s_investment'] = Business::find(get_b())->assets()->where('category', $sInvestId)->get()->sum('amount');

        $data['ppe'] = Business::find(get_b())->assets()->where('category', $ppeId)->get()->sum('amount');
        $data['v_assets'] = Business::find(get_b())->assets()->where('category', $vAssetsId)->get()->sum('amount');
        $data['l_investment'] = Business::find(get_b())->assets()->where('category', $lInvestId)->get()->sum('amount');

        $data['other'] = Business::find(get_b())->assets()->where('category', $otherAId)->get()->sum('amount');
        $data['t_asset_a'] = $data['cash'] + $data['prepaid'] + $data['s_investment'] + $data['debts'] + $data['s_investment'] ;
        $data['t_asset_b'] = $data['ppe'] + $data['l_investment'] + $data['v_assets'];

        $data['t_assets'] = $data['t_asset_a'] + $data['t_asset_b'];


        $data['s_debts'] = Business::find(get_b())->liabilities()->where('category', $sDebtId)->get()->sum('amount');
        $data['l_debts'] = Business::find(get_b())->liabilities()->where('category', $sDebtId)->get()->sum('amount');
        $data['wages'] = Business::find(get_b())->liabilities()->where('category', $wagesId)->get()->sum('amount');
      
        $data['others'] = Business::find(get_b())->liabilities()->where('category', $otherLId)->get()->sum('amount');

//         $data['t_liab_a'] = $data['s_debts'] + $data['expenses'];
        // add stock borrow later when calculated
//         $data['t_liab_b'] = $data['l_debts'] + $data['tax'] + $data['others'];
//         $data['t_liab'] = $data['t_liab_a'] + $data['t_liab_b'];



        $products = Product::all();

        // Iterate over each product
        $Inventory = 0 ;
        $cogs = 0 ;
        $grossp = 0;
        $stockborrow = 0;

        foreach ($products as $product) {
            // Retrieve the total quantity sold for the current product
            $salesQty = $product->totalQuantitySold();

            // Initialize variables for tracking accumulated quantity and total purchase price
            $accumulatedQuantity = 0;
            $totalPurchasePrice = 0;

            // Retrieve purchase records for the current product until sales quantity is reached
            $purchaseRecords = DB::table('product_purchase_order')
                ->where('product_id', $product->id)
                ->orderBy('created_at')
                ->get();

            // Iterate over each purchase record
            foreach ($purchaseRecords as $purchaseRecord) {
                // Calculate the remaining quantity needed to reach the sales quantity
                $remainingQuantity = $salesQty - $accumulatedQuantity;

                // Determine the quantity to consider for this purchase record
                $quantityToConsider = min($purchaseRecord->quantity, $remainingQuantity);

                // Accumulate the purchase quantity
                $accumulatedQuantity += $quantityToConsider;

                // Calculate the total purchase price for this product
                $totalPurchasePrice += $quantityToConsider * $purchaseRecord->price;

                $cogs += $totalPurchasePrice;
                $EndingInventory = $Inventory - $cogs;
                // Check if the accumulated quantity matches or exceeds the sales quantity
                if ($accumulatedQuantity >= $salesQty) {
                    break; // Exit the loop if the sales quantity is reached
                }
            }
            foreach ($purchaseRecords as $purchaseRecord) {
                $InventoryValue = $purchaseRecord->quantity * $purchaseRecord->price ;
                $Inventory += $InventoryValue ;
            }

            // Calculate the profit for this product
            $profit = $product->price * $salesQty - $totalPurchasePrice;
            $grossp += $profit ;

            if($product->C_quantity() < 0){
                $neg = $product->C_quantity() * $product->price;
                $stockborrow += $neg;
            };
            
        }

        
        $data['Inventory'] = $Inventory + $data['incomes'] + $data['t_assets'];
      
        $data['cogs'] = $cogs;
        $data['stockborrow'] = -($stockborrow);
        $data['t_liab_a'] = $data['s_debts']+  $data['expenses'] + $data['stockborrow']; 
        $data['t_liab_b'] = $data['l_debts']+  $data['tax'] + $data['others'];
        $data['t_liab'] = $data['t_liab_a'] + $data['t_liab_b'];
        $data['EndingInventory'] = $EndingInventory;
        $data['grossp'] = $grossp;

        $data['commonS'] = $Inventory ;
        $data['retainedE'] = $data['commonS'] - $data['expenses'] - $data['t_liab'];
        $data['tsEquity'] = $data['commonS'];
        $data['title'] = "Balance Sheet Report";
        return view('vendor.shop.accounting.balance_sheet_report')->with($data);
    }

    public function PLStatement()
    {
        $business = Business::find(get_b());
        $sales = $business->sales()->where('status', 'paid')->get()->sum('amount');
        $incomes = Business::find(get_b())->incomes()->get()->sum('amount');
        $data['purchases'] = Business::find(get_b())->purchases()->where('status', 'paid')->get()->sum('amount');

     // COST OF SERVICE ID
        // Retrieve the IDs of the inventory categories
        $laborCostId = DB::table('inventory_categories')->where('slug', 'labor_costs')->value('id');
        $swSubscriptionId = DB::table('inventory_categories')->where('slug', 'lsoftware_subs_licenses')->value('id');
        $researchDevId = DB::table('inventory_categories')->where('slug', 'dev_expenses')->value('id');
        $trainingExpId = DB::table('inventory_categories')->where('slug', 'training_expenses')->value('id');
        $packagingExpId = DB::table('inventory_categories')->where('slug', 'packaging_expenses')->value('id');

        // Fetch all associated records from the categories table
        $categoryIds = [$laborCostId, $swSubscriptionId, $researchDevId, $trainingExpId, $packagingExpId];
        $categoryRecords = Category::whereIn('category_id', $categoryIds)->get();

        $expenseRecords = Expenses::whereIn('expenses_category', $categoryRecords->pluck('id'))->get()->sum('amount');


    // OPERATING EXPENSES
        // Retrieve the IDs of the inventory categories
        $rentOrLeaseId = DB::table('inventory_categories')->where('slug', 'rent_or_lease')->first()->id;
        $utilitiesId = DB::table('inventory_categories')->where('slug', 'utilities_expenses')->first()->id;
        $suppliesId = DB::table('inventory_categories')->where('slug', 'supplies')->first()->id;
        $maintenanceId = DB::table('inventory_categories')->where('slug', 'maintenance_repairs')->first()->id;
        $travelId = DB::table('inventory_categories')->where('slug', 'entertainment_expenses')->first()->id;
        $bankFeesId = DB::table('inventory_categories')->where('slug', 'bank_fees')->first()->id;
        $equipmentRentalId = DB::table('inventory_categories')->where('slug', 'equipment_rental_expenses')->first()->id;
        $salariesWagesId = DB::table('inventory_categories')->where('slug', 'wages')->first()->id;
        $employeeBId = DB::table('inventory_categories')->where('slug', 'employee_benefits')->first()->id;
        $marketingExpId = DB::table('inventory_categories')->where('slug', 'marketing_advertising')->first()->id;

        $rentOrLeaseC = Category::whereIn('category_id', [$rentOrLeaseId])->get();
        $utilitiesC = Category::whereIn('category_id', [$utilitiesId])->get();
        $suppliesC = Category::whereIn('category_id', [$suppliesId])->get();
        $maintenanceC = Category::whereIn('category_id', [$maintenanceId])->get();
        $travelC = Category::whereIn('category_id', [$travelId])->get();
        $bankFeesC = Category::whereIn('category_id', [$bankFeesId])->get();
        $equipmentRentalC = Category::whereIn('category_id', [$equipmentRentalId])->get();
        $salariesWagesC = Category::whereIn('category_id', [$salariesWagesId])->get();
        $employeeBC = Category::whereIn('category_id', [$employeeBId])->get();
        $marketingExpC = Category::whereIn('category_id', [$marketingExpId])->get();

        $data['rentOrLease'] = Expenses::whereIn('expenses_category', $rentOrLeaseC->pluck('id')->toArray())->sum('amount');
        $data['utilities'] = Expenses::whereIn('expenses_category', $utilitiesC->pluck('id')->toArray())->sum('amount');
        $data['supplies'] = Expenses::whereIn('expenses_category', $suppliesC->pluck('id')->toArray())->sum('amount');
        $data['maintenance'] = Expenses::whereIn('expenses_category', $maintenanceC->pluck('id')->toArray())->sum('amount');
        $data['travel'] = Expenses::whereIn('expenses_category', $travelC->pluck('id')->toArray())->sum('amount');
        $data['bankFees'] = Expenses::whereIn('expenses_category', $bankFeesC->pluck('id')->toArray())->sum('amount');
        $data['equipmentRental'] = Expenses::whereIn('expenses_category', $equipmentRentalC->pluck('id')->toArray())->sum('amount');
        $data['salariesWages'] = Expenses::whereIn('expenses_category', $salariesWagesC->pluck('id')->toArray())->sum('amount');
        $data['employeeB'] = Expenses::whereIn('expenses_category', $employeeBC->pluck('id')->toArray())->sum('amount');
        $data['marketingExp'] = Expenses::whereIn('expenses_category', $marketingExpC->pluck('id')->toArray())->sum('amount');


        // TAX EXPENSE
        $taxExpId = DB::table('inventory_categories')->where('slug', 'taxes')->first()->id;
        $taxExp = Category::whereIn('category_id', [$taxExpId])->get();
        $data['taxExpense'] = Expenses::whereIn('expenses_category', $taxExp->pluck('id')->toArray())->sum('amount');

        $insureExpId = DB::table('inventory_categories')->where('slug', 'insurance_expenses')->first()->id;
        $insureExp = Category::whereIn('category_id', [$insureExpId])->get();
        $data['insureExp'] = Expenses::whereIn('expenses_category', $insureExp->pluck('id')->toArray())->sum('amount');

        $data['taxExp'] = $data['taxExpense'] + $data['insureExp'];

        $data['grossP'] = $sales + $incomes + $expenseRecords;
        $data['total'] = $data['rentOrLease'] + $data['utilities'] + $data['supplies'] + $data['maintenance'] + $data['travel'] + $data['bankFees'] + $data['equipmentRental'] + $data['salariesWages'] + $data['employeeB'] + $data['marketingExp'];
        $data['profit_b_tax'] = $data['grossP'] - $data['total'];
        $data['profit_a_tax'] = $data['profit_b_tax'] - $data['taxExp'];
      
        $data['expenseRecords'] = $expenseRecords + $data['purchases'];
        $data['revenue'] = $sales + $incomes;
        $data['title'] = "Profit Loss Statement";
        return view('vendor.shop.accounting.profit_loss_statement')->with($data);
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
