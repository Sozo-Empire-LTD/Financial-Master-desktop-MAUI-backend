<?php

use App\BusinessAllow;
use App\Product;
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

if (!function_exists('auto_sales')) {
    function auto_sales($id, $from, $to, $business)
    {

        $sales = App\SalesProduct::with('sale')->where('sales_id', $id)
            ->whereHas('sale', function ($query) {
                $query->where('type', 'NORMAL');
            })
            ->where('updated_at', '>=', Carbon::createFromFormat('Y-m-d', $from))
            ->where('updated_at', '<=', Carbon::createFromFormat('Y-m-d', $to)->addDay()->format('Y-m-d'))
            ->selectRaw('COALESCE(sum(quantity),0) quantity, COALESCE(sum(quantity*price),0) total')
            ->get();

        return $sales->first() ?? (object) ['quantity' => 0, 'total' => 0];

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
