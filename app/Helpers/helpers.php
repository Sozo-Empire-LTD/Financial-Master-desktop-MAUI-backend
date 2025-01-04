<?php

use App\BusinessAllow;
use App\Product;
use App\Sales;
use App\SalesProduct;
use App\Business;
use App\ProductPromotion;
use Carbon\Carbon;
use App\Helpers\CurrencyConverter;
use Illuminate\Support\Facades\Session;

if (!function_exists('get_b')) {
    function get_b()
    {
        $slug = session()->get('current_business');
        if (App\Business::whereSlug($slug)->first() == null) {
            return null;
        } else {
            return App\Business::whereSlug($slug)->first()->id;
        }
    }
}

if (!function_exists('format_number')) {
    function format_number($number, $decimals = 2) {
        $formatted = number_format($number, $decimals, '.', ',');
        // Remove trailing .00 if decimals are all zero
        return strpos($formatted, '.') !== false ? rtrim(rtrim($formatted, '0'), '.') : $formatted;
    }
}


// In app/helpers.php

if (!function_exists('getValuationTotals')) {
    /**
     * Get the valuation totals (cost and selling) for products for the given businesses.
     *
     * @param array $businessIds
     * @param string $date
     * @return array
     */
    function getValuationTotals(array $businessIds, string $date = null)
    {
        // If no date is provided, use today's date
        $date = $date ?? date('Y-m-d');

        // Initialize totals array
        $totals = [
            'valuation_cost' => 0,
            'valuation_selling' => 0,
        ];

        // Fetch products for the provided business IDs
        Product::whereIn('shop_id', $businessIds)
            ->with([
                'sale' => function ($query) use ($date) {
                    $query ->join('sales', 'sales.id', '=', 'sales_product.sales_id')
                    ->where('sales.status', "Paid")
                    ->selectRaw('product_id, SUM(quantity) AS total_quantity, SUM(quantity * price) AS total_amount')
                    ->whereDate('sales_product.created_at', '<=', $date) // Specify sales_product or sales for clarity
                    ->groupBy('product_id');
                },
                'purchase' => function ($query) use ($date) {
                    $query->selectRaw('product_id, sum(quantity) as total_quantity, sum(quantity * price) as total_amount')
                        ->whereDate('created_at', '<=', $date)
                        ->groupBy('product_id');
                },
                'defect' => function ($query) use ($date) {
                    $query->selectRaw('product_id, sum(quantity) as total_quantity, sum(quantity * amount) as total_amount')
                        ->whereDate('created_at', '<=', $date)
                        ->groupBy('product_id');
                }
            ])
            ->get()
            ->each(function ($product) use (&$totals) {
                // Calculate CP, SP, and quantities
                $cp = CurrencyConverter::convert($product->cp());
                $sp = CurrencyConverter::convert($product->sp());
                $quantity = $product->C_quantity();

                // Update totals
                $totals['valuation_cost'] += $cp * $quantity;
                $totals['valuation_selling'] += $sp * $quantity;
            });

        return $totals;
    }
}


if (!function_exists('a_borrow')) {
    function a_borrow()
    {
        return BusinessAllow::where('business_id', get_b())->value('stock_borrow') === 'NO';
    }
}

if (!function_exists('get_r')) {
    function get_r()
    {
        $slug = session()->get('current_role');
        if (App\Roles::whereSlug($slug)->first() == null) {
            return null;
        } else {
            return App\Roles::whereSlug($slug)->first()->id;
        }
    }
}


if (!function_exists('net_income')) {
    function net_income($id)
    {
        // Directly sum the 'amount' field for incomes related to the given business ID
        $total = App\Income::where('business_id', $id)->sum('amount');

        return $total;
    }
}

if (!function_exists('net_expense')) {
    function net_expense($id)
    {
        // Use eager loading and sum directly in the database query
        $total = App\Expenses::where('business_id', $id)->sum('amount');

        return $total;
    }
}


if (!function_exists('net_sales')) {
    function net_sales($id)
    {
        // Sum up the total directly via the related sales and salesProduct
        $total = App\Sales::where('shop_id', $id)
            ->where('status', "Paid")
            ->with('salesProduct')
            ->get()
            ->sum(function($sale) {
                return $sale->salesProduct->sum(function($product) {
                    return $product->quantity * $product->price;
                });
            });

        return $total;
    }
}

if (!function_exists('net_salesa')) {
    function net_salesa($id)
    {
        // Sum up the total directly via the related sales and salesProduct
        $total = App\Sales::where('shop_id', $id)
            ->where('status', "Paid")
            ->with('salesService')
            ->get()
            ->sum(function($sale) {
                return $sale->salesService->sum(function($service) {
                    return $service->price;
                });
            });

        return $total;
    }
}



if (!function_exists('sales')) {
    function sales($id, $from, $to, $business)
    {

        $sales = App\SalesProduct::with('sale')->where('sales_id', $id)
            ->whereHas('sale', function ($query) {
                $query->where('type', 'NORMAL');
            })
            ->where('updated_at', '>=', Carbon::createFromFormat('Y-m-d', $from))
            ->where('updated_at', '<=', Carbon::createFromFormat('Y-m-d', $to)->addDay()->format('Y-m-d'))
            ->selectRaw('COALESCE(sum(quantity),0) quantity, COALESCE(sum(quantity*price),0) total')
            ->get();

        return $sales->first();
    }
}
if (!function_exists('getAggregatedAutoSalesData')) {
    function getAggregatedAutoSalesData($businessId, $from, $to)
    {
        // Fetch sales within the date range for the specified business
        $sales = Sales::where('shop_id', $businessId)
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->with(['salesProduct.product']) // Eager load the associated products
            ->get();

        // Extract unique product IDs from sales records
        $productIds = $sales->flatMap(function ($sale) {
            return $sale->salesProduct->pluck('product_id');
        })->unique();

        // Fetch sales products within the specified date range and group by product ID
        $salesProducts = SalesProduct::whereIn('product_id', $productIds)
            ->whereHas('sale', function ($query) use ($from, $to) {
                $query->whereDate('created_at', '>=', $from)
                    ->whereDate('created_at', '<=', $to);
            })
            ->get()
            ->groupBy('product_id');

        // Fetch the products
        $products = Product::whereIn('id', $productIds)->get();

        // Aggregate the data for each product
        $aggregatedData = $products->map(function ($product) use ($salesProducts) {
            $productSales = $salesProducts->get($product->id, collect());

            return [
                'product' => $product,
                'total_quantity' => $productSales->sum('quantity'),
                'avg_price' => $productSales->avg('price'),
                'total_sales' => $productSales->sum(function ($saleProduct) {
                    return $saleProduct->price * $saleProduct->quantity;
                }),
            ];
        });

        return $aggregatedData;
    }
}

if (!function_exists('getAggregatedAutoSalesServData')) {
    function getAggregatedAutoSalesServData($businessId, $from, $to)
    {
        // Fetch sales within the date range for the specified business
        $sales = Sales::where('shop_id', $businessId)
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->with(['salesService.service']) // Eager load the associated products
            ->get();

        // Extract unique product IDs from sales records
        $serviceIds = $sales->flatMap(function ($sale) {
            return $sale->salesService->pluck('service_id');
        })->unique();

        // Fetch sales products within the specified date range and group by product ID
        $salesServices = SalesService::whereIn('service_id', $serviceIds)
            ->whereHas('sale', function ($query) use ($from, $to) {
                $query->whereDate('created_at', '>=', $from)
                    ->whereDate('created_at', '<=', $to);
            })
            ->get()
            ->groupBy('service_id');

        // Fetch the products
        $services = Service::whereIn('id', $servicesIds)->get();

        // Aggregate the data for each product
        $aggregatedData = $services->map(function ($service) use ($salesServices) {
            $serviceSales = $salesServices->get($service->id, collect());

            return [
                'product' => $service,
                'total_quantity' => $serviceSales->count(),
                'avg_price' => $serviceSales->avg('price'),
                'total_sales' =>$serviceSales->sum(function ($saleService) {
                    return $saleService->price * $saleService->quantity;
                }),
            ];
        });

        return $aggregatedData;
    }
}

if (!function_exists('getAggregatedAutoPurchaseData')) {
    function getAggregatedAutoPurchaseData($businessId, $startDat, $endDat)
    {
        $startDate = Carbon::createFromFormat('Y-m-d', $startDat)->format('Y-m-d');
        // Set endDate to end of the specified day
        $endDate = Carbon::createFromFormat('Y-m-d', $endDat)->endOfDay()->format('Y-m-d H:i:s');
        // Fetch products with aggregated data
        $productz = Product::where('products.shop_id', $businessId)
            ->leftJoin('purchase_product', 'products.id', '=', 'purchase_product.product_id')
            ->leftJoin('purchases', 'purchase_product.purchase_id', '=', 'purchases.id')
            ->whereBetween('purchases.created_at', [$startDate, $endDate])
            ->groupBy('products.name')
            ->orderBy('products.name', 'ASC')
            ->get([
                'products.name',
                DB::raw('GROUP_CONCAT(products.id) as ids'),
                DB::raw('COUNT(purchase_product.product_id) as number'),
                DB::raw('SUM(purchase_product.quantity) as quantity'),
                DB::raw('SUM(purchase_product.price) as price'),
            ]);

        // Process additional data for each product
        $productz->map(function ($product) use ($startDate, $endDate) {
            $productIds = explode(',', $product->ids);

            // Fetch purchase data within date range
            $purchasedWithinDateRange = App\PurchaseProduct::whereIn('product_id', $productIds)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->whereHas('purchase', function ($query) {
                    $query->where('type', 'NORMAL');
                })
                ->get();

            // Calculate aggregated data
            $product->quantity = $purchasedWithinDateRange->sum('quantity');
            $product->price = $purchasedWithinDateRange->sum('price');
            $product->number = $purchasedWithinDateRange->count();

            return $product;
        });

        return $productz;
    }
}
if (!function_exists('getAggregatedAutoIncomeData')) {
    function getAggregatedAutoIncomeData($businessId, $fromDate, $toDate)
    {
        // Retrieve the business and its related incomes
        $incomes = Business::find($businessId)?->incomes();

        if (!$incomes) {
            // If the business or incomes relationship is not found, return an empty collection
            return collect([]);
        }

        // Apply date filters if provided
     
        $incomes->whereBetween('created_at', [$fromDate, $toDate]);

    

        // Return the filtered incomes
        return $incomes->get();
    }
}
if (!function_exists('getAggregatedAutoExpenseData')) {
    function getAggregatedAutoExpenseData($businessId, $fromDate, $toDate)
    {
        // Retrieve the business and its related incomes
        $expenses = Business::find($businessId)?->expenses();

        if (!$expenses) {
            // If the business or incomes relationship is not found, return an empty collection
            return collect([]);
        }

        // Apply date filters if provided
     
        $expenses->whereBetween('created_at', [$fromDate, $toDate]);

    

        // Return the filtered incomes
        return $expenses->get();
    }
}

if (!function_exists('getAggregatedAutoTransfersData')) {
    function getAggregatedAutoTransfersData($businessId, $startDate, $endDate)
    {
        // Fetch product data based on sales within the date range
        $products = Product::where('products.shop_id', $businessId) // Specify table for shop_id
            ->leftJoin('sales_product', 'products.id', '=', 'sales_product.product_id') // Left join for sales
            ->leftJoin('sales', 'sales_product.sales_id', '=', 'sales.id')
            ->leftJoin('purchase_product', 'products.id', '=', 'purchase_product.product_id') // Left join for purchases
            ->leftJoin('purchases', 'purchase_product.purchase_id', '=', 'purchases.id')
            ->where(function ($query) use ($startDate, $endDate) {
                // Condition to check if there is a sale or a purchase within the date range
                $query->whereBetween('sales.created_at', [$startDate, $endDate])
                      ->orWhereBetween('purchases.created_at', [$startDate, $endDate]);
            })
            ->select(
                'products.name',
                'products.shop_id', // Specify table for shop_id
                DB::raw('DATE(IFNULL(sales.created_at, purchases.created_at)) as date'), // Use the sale or purchase date
                DB::raw('GROUP_CONCAT(products.id) as ids'),
                DB::raw('COUNT(sales_product.product_id) as number'), // Count of sales
                DB::raw('SUM(sales_product.quantity) as quantity'), // Sum of sold quantity
                DB::raw('SUM(sales_product.price) as price'), // Sum of sales price
                DB::raw('COUNT(purchase_product.product_id) as purchase_number'), // Count of purchases
                DB::raw('SUM(purchase_product.quantity) as purchase_quantity'), // Sum of purchased quantity
                DB::raw('SUM(purchase_product.price) as purchase_price') // Sum of purchase price
            )
            ->groupBy('products.name')
            ->orderBy('products.name', 'ASC')
            ->get();

        // Map additional data to products
        $products = $products->map(function ($product) use ($startDate, $endDate) {
            $productIds = explode(',', $product->ids);

            // Get purchase data within date range
            $purchasedWithinDateRange = \App\PurchaseProduct::whereIn('purchase_product.product_id', $productIds) // Specify table for product_id
                ->whereBetween('purchase_product.created_at', [$startDate, $endDate]) // Specify table for created_at
                ->join('purchases', 'purchases.id', '=', 'purchase_product.purchase_id')
                ->where('purchases.type', "TRANSFER")
                ->get();

            // Get sales data within date range
            $soldWithinDateRange = \App\SalesProduct::whereIn('sales_product.product_id', $productIds) // Specify table for product_id
                ->whereBetween('sales_product.created_at', [$startDate, $endDate]) // Specify table for created_at
                ->join('sales', 'sales.id', '=', 'sales_product.sales_id')
                ->where('sales.type', "TRANSFER")
                ->get();

            // Calculate quantities and prices
            $product->purchase_quantity = $purchasedWithinDateRange->sum('quantity');
            $product->purchase_price = $purchasedWithinDateRange->sum('price');

            $product->sales_quantity = $soldWithinDateRange->sum('quantity');
            $product->sales_price = $soldWithinDateRange->sum('price');
            $product->price = $soldWithinDateRange->isNotEmpty() ? $soldWithinDateRange->first()->price : 0;

            return $product;
        });

        return $products;
    }
}

if (!function_exists('getAggregatedAutoValuationData')) {
    function getAggregatedAutoValuationData(int $businessId, string $searchFrom, string $searchTo)
    {
        $products = Product::where('shop_id', $businessId)
            ->with([
                'sale' => function ($query) use ($searchFrom, $searchTo) {
                    $query->selectRaw('product_id, SUM(quantity) AS total_quantity, SUM(quantity * price) AS total_amount')
                        ->join('sales', 'sales.id', '=', 'sales_product.sales_id')
                        ->where('sales.status', "Paid")
                        ->where('sales_product.created_at', '<=', $searchTo)
                        ->groupBy('product_id');
                },
                'purchase' => function ($query) use ($searchFrom, $searchTo) {
                    $query->selectRaw('product_id, SUM(quantity) AS total_quantity, SUM(quantity * price) AS total_amount')
                        ->where('created_at', '<=', $searchTo)
                        ->groupBy('product_id');
                },
                'defect' => function ($query) use ($searchFrom, $searchTo) {
                    $query->selectRaw('product_id, SUM(quantity) AS total_quantity, SUM(quantity * amount) AS total_amount')
                        ->where('created_at', '<=', $searchTo)
                        ->groupBy('product_id');
                }
            ])
            ->get();

        $totals = [
            'quantity' => 0,
            'sold' => 0,
            'purchased' => 0,
            'defected' => 0,
            'valuation' => 0,
            'selling_valuation' => 0,
        ];

        foreach ($products as $product) {
            $cp = CurrencyConverter::convert($product->cp() ?? 0);
            $sp = CurrencyConverter::convert($product->sp() ?? 0);
            $quantity = $product->C_quantity() ?? 0;

            $salesQuantity = $product->sale->sum('total_quantity') ?? 0;
            $purchasesQuantity = $product->purchase->sum('total_quantity') ?? 0;
            $defectsQuantity = $product->defect->sum('total_quantity') ?? 0;

            if ($quantity > 0) {
                $totals['quantity'] += $quantity;
                $totals['sold'] += $salesQuantity;
                $totals['purchased'] += $purchasesQuantity;
                $totals['defected'] += $defectsQuantity;
                $totals['valuation'] += $cp * $quantity;
                $totals['selling_valuation'] += $sp * $quantity;
            }

            $product->average_cp = $cp;
            $product->average_sp = $sp;
            $product->quantity_available = $quantity;
            $product->quantity_sold = $salesQuantity;
            $product->quantity_purchased = $purchasesQuantity;
            $product->quantity_defected = $defectsQuantity;
            $product->valuation_cost = $cp * $quantity;
            $product->valuation_selling = $sp * $quantity;
        }

        return [
            'products' => $products,
            'totals' => $totals,
            'currencyCode' => CurrencyConverter::getShopCurrencyCode($businessId),
        ];
    }
}





if (!function_exists('purchase')) {
    function purchase($id, $from, $to, $business)
    {
        $sales = App\PurchaseProduct::with('purchase')->where('product_id', $id)
            ->whereHas('purchase', function ($query) {
                $query->where('type', 'NORMAL');
            })
            ->whereDate('created_at', '>=', Carbon::createFromFormat('Y-m-d', $from))
            ->whereDate('created_at', '<=', Carbon::createFromFormat('Y-m-d', $to)->addDay()->format('Y-m-d'))
            ->selectRaw('COALESCE(sum(quantity),0) quantity, COALESCE(sum(quantity*price),0) total')
            ->get();

        return $sales->first();
    }
}

if (!function_exists('net_purchases')) {
    function net_purchases($id)
    {
        // Eager load purchases and purchaseProduct in a single query
        $business = App\Business::with('purchases.purchaseProduct')->find($id);

        // Use the sum directly in the database query to reduce PHP processing
        $total = $business->purchases->sum(function ($purchase) {
            return $purchase->purchaseProduct->sum(function ($s) {
                return $s->quantity * $s->price;
            });
        });

        return $total;
    }
}


if (!function_exists('getCategory')) {
    function getCategory($name)
    {
        $business = App\Business::find(get_b());
        $category = App\Category::where('business_id', get_b())->where('id', $name)->first();
        if (empty($category)) {
            $category = App\Category::where('business_id', get_b())->where('name', $name)->first();
        }
        $date = new DateTime();
        $slug = Hash::make($name . $date->format('Y-m-d H:i:s'));

        if (!$category) {
            $category = App\Category::create([
                'name' => $name,
                'business_id' => get_b(),
                'description' => '',
                'slug' => str_replace('/', '', $slug),
                'type' => 'product',
                'logged_by' => Auth::user()->id,
            ]);
        }

        return $category->id;
    }
}

if (!function_exists('getProfit')) {

    function getProfit($date, $product)
    {
        $now = Carbon::make($date);
        $yesterday = $now->subDay();
        $purchases = $product->purchase()->latest()->get();
        $sales = $product->sale()->whereDate('updated_at', '=', $date)->get();
        $defects = $product->total_defects($date)->price;
        $purchase_quantity = $product->total_purchases($date)->quantity;
        $profit = 0;
        $purchase_last_index = null;
        $purchase_quantity_sum = 0;
        $product_left = $product->C_quantityDated($yesterday) + $purchase_quantity;
        $new_purchase_array = collect([]);
        $total_sales_quantity = $sales->pluck('quantity')->sum();
        $total_sales_array = $sales->map(function ($item, $key) {
            return $item->quantity * $item->price;
        });
        $total_sales_price = collect($total_sales_array)->sum();
        foreach ($purchases as $index => $purchase) {
            $purchase_quantity_sum += $purchase->quantity;
            if ($purchase_quantity_sum >= $product_left) {
                $purchase_last_index = $index;
                if ($index != 0) {
                    $purchase->quantity = ($purchase->quantity + $product_left) - $purchase_quantity_sum;
                    $new_purchase_array->prepend($purchase);
                    break;
                } else {
                    $purchase->quantity = $total_sales_quantity;
                    $new_purchase_array->prepend($purchase);
                    break;
                }
            } else {
                $new_purchase_array->prepend($purchase);
            }
        }

        $purchase_sum_price = 0;
        $purchase_new_sum_quantity = 0;
        if (count($sales) > 0) {
            foreach ($new_purchase_array as $index => $purchase) {
                $new_purchase_sum = $purchase_new_sum_quantity + $purchase->quantity;
                if ($new_purchase_sum > $total_sales_quantity) {
                    if ($index == 0) {
                        $price = $total_sales_quantity * $purchase->price;
                        $purchase_sum_price += $price;
                    } else {
                        $quantity = $total_sales_quantity + $purchase->quantity - $new_purchase_sum;
                        $price = $quantity * $purchase->price;
                        $purchase_sum_price += $price;
                    }
                    break;
                } elseif ($new_purchase_sum == $total_sales_quantity) {
                    $price = $purchase->quantity * $purchase->price;
                    $purchase_sum_price += $price;
                    break;
                } else {
                    $price = $purchase->quantity * $purchase->price;
                    $purchase_sum_price += $price;
                    $purchase_new_sum_quantity = $new_purchase_sum;
                }
            }
        }

        return $total_sales_price - $purchase_sum_price - $defects;
    }
    function getProfit2($date, $product)
    {
        $now = Carbon::make($date);
        $yesterday = $now->subDay();
        $purchases = $product->purchase()->latest()->get();
        $sales = $product->sale()->whereDate('created_at', '=', $date)->get();
        $defects = $product->total_defects($date)->price;
        $purchase_quantity = $product->total_purchases($date)->quantity;
        $profit = 0;
        $purchase_last_index = null;
        $purchase_quantity_sum = 0;
        $product_left = $product->C_quantityDated($yesterday) + $purchase_quantity;
        $new_purchase_array = collect([]);
        $total_sales_quantity = $sales->pluck('quantity')->sum();
        $total_sales_array = $sales->map(function ($item, $key) {
            return $item->quantity * $item->price;
        });
        $total_sales_price = collect($total_sales_array)->sum();
        foreach ($purchases as $index => $purchase) {
            $purchase_quantity_sum += $purchase->quantity;
            if ($purchase_quantity_sum >= $product_left) {
                $purchase_last_index = $index;
                if ($index != 0) {
                    $purchase->quantity = ($purchase->quantity + $product_left) - $purchase_quantity_sum;
                    $new_purchase_array->prepend($purchase);
                    break;
                } else {
                    $purchase->quantity = $total_sales_quantity;
                    $new_purchase_array->prepend($purchase);
                    break;
                }
            } else {
                $new_purchase_array->prepend($purchase);
            }
        }

        $purchase_sum_price = 0;
        $purchase_new_sum_quantity = 0;
        if (count($sales) > 0) {
            foreach ($new_purchase_array as $index => $purchase) {
                $new_purchase_sum = $purchase_new_sum_quantity + $purchase->quantity;
                if ($new_purchase_sum > $total_sales_quantity) {
                    if ($index == 0) {
                        $price = $total_sales_quantity * $purchase->price;
                        $purchase_sum_price += $price;
                    } else {
                        $quantity = $total_sales_quantity + $purchase->quantity - $new_purchase_sum;
                        $price = $quantity * $purchase->price;
                        $purchase_sum_price += $price;
                    }
                    break;
                } elseif ($new_purchase_sum == $total_sales_quantity) {
                    $price = $purchase->quantity * $purchase->price;
                    $purchase_sum_price += $price;
                    break;
                } else {
                    $price = $purchase->quantity * $purchase->price;
                    $purchase_sum_price += $price;
                    $purchase_new_sum_quantity = $new_purchase_sum;
                }
            }
        }

        return $total_sales_price - $purchase_sum_price - $defects;
    }

    function getProfits($date, $product)
    {
        $purchases = $product->purchase;
        $sales = $product->sale()->whereDate('updated_at', '=', $date)->get();
        $defects = $product->total_defects($date)->price;
        $profit = 0;
        $index = 0;
        foreach ($sales as $k => $sale) {
            $lastSale = $sale->quantity;
            if (count($purchases) > 0 && $purchases[$index] && $purchases[$index]->quantity >= $sale->quantity) {
                $pPrice = $purchases[$index]->price;
                $profit += ($sale->quantity * $sale->price) - ($sale->quantity * $pPrice);
                $purchases[$index]->quantity = $purchases[$index]->quantity - $sale->quantity;
                if ($purchases[$index]->quantity == 0) {
                    $index += 1;
                }
            } else {
                while (($purchases->count() > $index) && $sale->quantity > 0) {
                    if ($sale->quantity == 0) {
                        break;
                    } elseif ($purchases[$index]->quantity <= $sale->quantity) {
                        $pPrice = $purchases[$index]->price;
                        $profit += (($purchases[$index]->quantity * $sale->price) - ($purchases[$index]->quantity * $pPrice));
                        $sale->quantity = $sale->quantity - $purchases[$index]->quantity;
                        $purchases[$index]->quantity = 0;
                        $index += 1;
                    } elseif ($purchases[$index]->quantity > $sale->quantity) {
                        $pPrice = $purchases[$index]->price;
                        $profit += ($sale->quantity * $sale->price) - ($sale->quantity * $pPrice);
                        $purchases[$index]->quantity = $purchases[$index]->quantity - $sale->quantity;
                        if ($purchases[$index]->quantity == 0) {
                            $index += 1;
                        }
                        $sale->quantity = 0;
                    }
                }
            }
        }

        return $profit - $defects;
    }
}

if (!function_exists('getRangeProfit')) {
    function getRangeProfits($start, $end, $product)
    {
        $purchases = $product->purchase()->whereDate('updated_at', '<=', $end)->whereDate('updated_at', '>=', $start)->get();
        $sales = $product->sale()->whereDate('updated_at', '<=', $end)->whereDate('updated_at', '>=', $start)->get();
        $defects = $product->total_defects_range($start, $end)->price;
        $profit = 0;
        $index = 0;
        foreach ($sales as $k => $sale) {
            $lastSale = $sale->quantity;
            if (count($purchases) > 0 && $purchases[$index]->quantity >= $sale->quantity) {
                $pPrice = $purchases[$index]->price;
                $profit += ($sale->quantity * $sale->price) - ($sale->quantity * $pPrice);
                $purchases[$index]->quantity = $purchases[$index]->quantity - $sale->quantity;
                if ($purchases[$index]->quantity == 0) {
                    $index += 1;
                }
            } else {
                while (($purchases->count() > $index) && $sale->quantity > 0) {
                    if ($sale->quantity == 0) {
                        break;
                    } elseif ($purchases[$index]->quantity <= $sale->quantity) {
                        $pPrice = $purchases[$index]->price;
                        $profit += (($purchases[$index]->quantity * $sale->price) - ($purchases[$index]->quantity * $pPrice));
                        $sale->quantity = $sale->quantity - $purchases[$index]->quantity;
                        $purchases[$index]->quantity = 0;
                        $index += 1;
                    } elseif ($purchases[$index]->quantity > $sale->quantity) {
                        $pPrice = $purchases[$index]->price;
                        $profit += ($sale->quantity * $sale->price) - ($sale->quantity * $pPrice);
                        $purchases[$index]->quantity = $purchases[$index]->quantity - $sale->quantity;
                        if ($purchases[$index]->quantity == 0) {
                            $index += 1;
                        }
                        $sale->quantity = 0;
                    }
                }
            }
        }

        return $profit - $defects;
    }
    function getRangeProfit($start, $end, $product)
    {
        //        $now = Carbon::make($date);
        //        $yesterday = $now->subDay();
        $purchases = $product->purchase()->latest()->get();
        $sales = $product->sale()->whereDate('updated_at', '<=', $end)->whereDate('updated_at', '>=', $start)->get();
        $defects = $product->total_defects_range($start, $end)->price;
        $purchase_quantity = $product->total_purchases_range($start, $end)->quantity;
        $profit = 0;
        $purchase_last_index = null;
        $purchase_quantity_sum = 0;
        $product_left = $product->C_quantityDatedRange($start, $end) + $purchase_quantity;
        $new_purchase_array = collect([]);
        $total_sales_quantity = $sales->pluck('quantity')->sum();
        $total_sales_array = $sales->map(function ($item, $key) {
            return $item->quantity * $item->price;
        });
        $total_sales_price = collect($total_sales_array)->sum();
        foreach ($purchases as $index => $purchase) {
            $purchase_quantity_sum += $purchase->quantity;
            if ($purchase_quantity_sum >= $product_left) {
                $purchase_last_index = $index;
                if ($index != 0) {
                    $purchase->quantity = ($purchase->quantity + $product_left) - $purchase_quantity_sum;
                    $new_purchase_array->prepend($purchase);
                    break;
                } else {
                    $purchase->quantity = $total_sales_quantity;
                    $new_purchase_array->prepend($purchase);
                    break;
                }
            } else {
                $new_purchase_array->prepend($purchase);
            }
        }

        $purchase_sum_price = 0;
        $purchase_new_sum_quantity = 0;
        if (count($sales) > 0) {
            foreach ($new_purchase_array as $index => $purchase) {
                $new_purchase_sum = $purchase_new_sum_quantity + $purchase->quantity;
                if ($new_purchase_sum > $total_sales_quantity) {
                    if ($index == 0) {
                        $price = $total_sales_quantity * $purchase->price;
                        $purchase_sum_price += $price;
                    } else {
                        $quantity = $total_sales_quantity + $purchase->quantity - $new_purchase_sum;
                        $price = $quantity * $purchase->price;
                        $purchase_sum_price += $price;
                    }
                    break;
                } elseif ($new_purchase_sum == $total_sales_quantity) {
                    $price = $purchase->quantity * $purchase->price;
                    $purchase_sum_price += $price;
                    break;
                } else {
                    $price = $purchase->quantity * $purchase->price;
                    $purchase_sum_price += $price;
                    $purchase_new_sum_quantity = $new_purchase_sum;
                }
            }
        }

        return $total_sales_price - $purchase_sum_price - $defects;
    }

}

function getLastEditedSalesMessage()
{
    $lastEditedSale = App\Sales::whereDate('updated_at', '<=', Carbon::now())->first();

    foreach ($lastEditedSale as $saleEdit) {
        $editedBy = $saleEdit->user->last_name;
        $editedAt = $saleEdit->updated_at->format('Y-m-d H:i:s');

        return "Edited by <i>{$editedBy->last_name}</i> at <i>{$editedAt}</i>";
    }

    return null;
}

function getLastEditedPurchasesMessage()
{
    $editedPurchases = App\Purchase::whereDate('created_at', '>=', Carbon::now()->subMinutes(1))->get();
    foreach ($editedPurchases as $purchase) {
        $editedBy = $purchase->user->name;
        $editedAt = $purchase->updated_at->format('Y-m-d H:i:s');

        return "Edited by <i>{$editedBy}</i> at <i>{$editedAt}</i>";
    }

    return null;
}

if (!function_exists('calculatePromoPrice')) {
    function calculatePromoPrice($productId)
    {
        $productPromotion = ProductPromotion::where('product_id', $productId)->first();
        $prod = Product::find($productId);
        if ($productPromotion) {
            $promo = $productPromotion->promotion;

            // Check if the promotion has an end date and if it has already passed
            if ($promo->end_date && strtotime($promo->end_date) < time()) {
                // The promotion has ended, so return the original price
                return $productPromotion->product->price;
            }

            // The promotion is still valid, so apply the discount
            return calculateDiscount($productPromotion->product->price, $promo);
        } else {
            // Handle the case where $productPromotion is not found
            return $prod->price; // or return some default value
        }
    }
}

if (!function_exists('getBase64Image')) {
    function getBase64Image($path) {
        return 'data:image/png;base64,' . base64_encode(file_get_contents(public_path($path)));
    }
}

function calculateDiscount($price, $promo)
{
    if ($promo) {
        if ($promo->percentage && floatval($promo->percentage) > 0) {
            return $price - (ceil($promo->percentage / 100 * $price));
        } else {
            if ($price - $promo->amount <= 0) {
                return 0;
            } else {
                return $price - $promo->amount;
            }
        }
    } else {
        return $price;
    }
}
