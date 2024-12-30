<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>SALES REPORT</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
        }

        .header p {
            margin: 5px 0;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .table th,
        .table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        .table th {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>
    <div class="header">
           
     
        @if($mainbusiness->image_logo)
        <img src="{{ storage_path('app/files/' . $mainbusiness->image_logo) }}" alt="Business Logo" style="width: 100%;">
        <br/>
        <h2>{{ $title }}</h2>
        @php
            $businessList = App\Business::whereIn('id', $business)->get();
        @endphp
        <p> <b>Businesses: </b>
        @foreach ($businessList as $businessItem)
            - {{ $businessItem->name }}
        @endforeach</p>

       


        @else
        <h1>{{ $mainbusiness->name }}</h1>
        <p>{{ $mainbusiness->address }}</p>
        <p>{{ $mainbusiness->local }}</p>
        <h2>{{ $title }}</h2>
        @php
            $businessList = App\Business::whereIn('id', $business)->get();
        @endphp
        <p> <b>Businesses: </b>
        @foreach ($businessList as $businessItem)
            - {{ $businessItem->name }}
        @endforeach</p>

        @endif
    </div>

    <table class="table table-centered mb-0">
                            <thead class="thead-light">
                                <tr class="ptexthead">
                                    <th>#</th>
                                    <th>@lang('general.Product Name')</th>
                                    <th>@lang('general.Average Cost')</th>
                                    <th>@lang('general.Quantity Available')</th>

                                    <th>@lang('general.Sold')</th>
                                    <!-- <th>@lang('general.Transfer In')</th> -->
                                    <th>@lang('general.Purchased')</th>
                                    <!-- <th>@lang('general.Transfer Out')</th> -->
                                    <th>@lang('general.Defect')</th>

                                    <th>@lang('general.Profit') ({{ App\Helpers\CurrencyConverter::getCurrencyCode() }})</th>
                                    <th>@lang('general.Loss') ({{ App\Helpers\CurrencyConverter::getCurrencyCode() }})</th>
                                </tr>
                            </thead>
                            <tbody class="ptext">
                                <?php $totalQuantity = 0;
                                $totalQuantitySoled = 0;
                                $totalQuantityPurchased = 0;
                                $totalQuantityDefected = 0;

                                $totalTransferInQ = 0;
                                $totalTransferInP = 0;
                                $totalTransferOutQ = 0;
                                $totalTransferOutP = 0;

                                $totalSales = 0;
                                $totalPurchases = 0;
                                $totalDefects = 0;
                                $totalProfit = 0;
                                $totalLoss = 0;
                                $i = 0;
                                ?>

                                @foreach ($products as $k => $product)
                                    <?php
                                    $sales = ['quantity' => 0, 'price' => 0];
                                    $purchase = ['quantity' => 0, 'price' => 0];
                                    $defect = ['quantity' => 0, 'price' => 0];
                                    $totalPQuantity = 0;
                                    $loss = 0;
                                    $profit = 0;
                                    $sales = (object) $sales;
                                    $purchase = (object) $purchase;
                                    $defect = (object) $defect;
                                    $transfer_in = (object) ['quantity' => 0, 'price' => 0];
                                    $transfer_out = (object) ['quantity' => 0, 'price' => 0];

                                    $ids = collect(explode(',', $product->ids));
                                    $ids = $ids->unique()->all();

                                    foreach ($ids as $id) {
                                        $productForLoop = \App\Product::find($id);
                                        $salesW = $productForLoop->t_sales($date);
                                        $sales->quantity += $salesW->quantity;
                                        $sales->price += $salesW->price;

                                        $defectW = $productForLoop->t_defect($date);
                                        $defect->quantity += $defectW->quantity;
                                        $defect->price += $defectW->price;

                                        // $profit += getProfit2($date, $productForLoop);
                                        $profit += $sales->price - ($purchase->price + $defect->price) ;
                                        $totalPQuantity += $productForLoop->C_quantityDated($date);
                                    }

                                    if ($profit < 0) {
                                        $loss = -$profit;
                                        $totalLoss += -$profit;
                                        $profit = 0;
                                    } else {
                                        $totalProfit += $profit;
                                    }
                                    ?>

                                    @if ($sales->quantity > 0)
                                        <tr>
                                            <td>{{ $k + 1 }}</td>
                                            <td>{{ $product->name }}</td>
                                            <td>{{ App\Helpers\CurrencyConverter::convert($product->price) }}</td>
                                            <td>{{ $totalPQuantity }}</td>
                                            <td><b>{{ $sales->quantity }}</b>
                                                <div>{{format_number(App\Helpers\CurrencyConverter::convert($sales->price)) }}
                                                </div>
                                            </td>
                                            <!-- <td><b>{{ $transfer_in->quantity }}</b> <div>{{ round($transfer_in->price, 2) }}</div></td> -->
                                            <td><b>{{ $purchase->quantity }}</b>
                                                <div>
                                                    {{ format_number(App\Helpers\CurrencyConverter::convert($purchase->price)) }}
                                                </div>
                                            </td>
                                            <!-- <td><b>{{ $transfer_out->quantity }}</b> <div>{{ round($transfer_out->price, 2) }}</div></td> -->
                                            <td><b>{{ $defect->quantity }}</b>
                                                <div>{{ format_number(App\Helpers\CurrencyConverter::convert($defect->price)) }}
                                                </div>
                                            </td>
                                            <td>{{ format_number(App\Helpers\CurrencyConverter::convert($profit)) }}</td>
                                            <td>{{ format_number(App\Helpers\CurrencyConverter::convert($loss)) }}</td>
                                        </tr>
                                  
                                        <?php
                                        $totalQuantity += $totalPQuantity;
                                        $totalQuantitySoled += $sales->quantity;
                                        // $totalTransferInQ += $transfer_in->quantity;
                                        // $totalTransferInP += $transfer_in->price;
                                        // $totalTransferOutQ += $transfer_out->quantity;
                                        // $totalTransferOutP += $transfer_out->price;

                                        $totalQuantityPurchased += $purchase->quantity;
                                        $totalQuantityDefected += $defect->quantity;
                                        $totalSales += $sales->price;
                                        $totalPurchases += $purchase->price;
                                        $totalDefects += $defect->price;
                                        ?>
                                    @endif
                                @endforeach


                                <tr>
                                    <td colspan="3"><b>@lang('general.Total')</b></td>
                                    <td><b>{{ $totalQuantity }}</b></td>
                                    <td><b>{{ $totalQuantitySoled }}</b>
                                        <div> {{ format_number(App\Helpers\CurrencyConverter::convert($totalSales)) }}</div>
                                    </td>

                                    <!-- <td><b>{{ $totalTransferInQ }}</b> <div> {{ round($totalTransferInP, 2) }}</div></td> -->
                                    <td><b>{{ $totalQuantityPurchased }}</b>
                                        <div> {{ format_number(App\Helpers\CurrencyConverter::convert($totalPurchases)) }}</div>
                                    </td>

                                    <!-- <td><b>{{ $totalTransferOutQ }}</b> <div> {{ round($totalTransferOutP, 2) }}</div></td> -->
                                    <td><b>{{ $totalQuantityDefected }}</b>
                                        <div> {{ format_number(App\Helpers\CurrencyConverter::convert($totalDefects)) }}</div>
                                    </td>
                                    <td><b>{{ format_number(App\Helpers\CurrencyConverter::convert($totalProfit)) }}</b></td>
                                    <td> <b>{{ format_number(App\Helpers\CurrencyConverter::convert($totalLoss)) }}</b></td>
                                </tr>
                            </tbody>
                        </table>
    <p style="text-align: center; font-size: 15px;">
        Printed From FinancialMaster.app
    </p>

</body>

</html>
