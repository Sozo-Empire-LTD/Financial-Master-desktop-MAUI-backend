<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>{{ env('APP_NAME', 'Proforma Invoice') }}</title>
    <style>
        .a4 {
            width: 210mm;
            height: 297mm;
            margin: 0 auto;
           
            border: 1px solid #000;
            background-color: #fff;
            color: black;
            font-family: 'Times New Roman', serif;
            position: relative;
        }
        .header, .footer {
            text-align: center;
        }
        .business-details, .invoice-header, .invoice-date, .client-info {
            text-align: left;
            margin-bottom: 10px;
        }
        .invoice-header {
            background-color: #3373C4;
            color: white;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            padding: 5px 0;
        }
    </style>
</head>

<body>

<div class="a4" >
        <!-- Top Image -->
        <div style="display: flex; flex-direction: row; align-items: center;">
            @php
                $business = App\Business::find(get_b());
            @endphp

            <!-- Left-aligned image -->
             @if ($business->image_logo)
                <div>

                <img src="{{ $message->embed(storage_path('app/files/' . $business->image_logo)) }}" alt="Business Logo" style="width: 100%;">

                </div>
            @else
            <!-- Right-aligned business details -->
            <div style="width: 50vw;"></div>
            <div style="margin-top: 15mm; margin-right: 15mm; text-align: left;  justify-item: end;">
                <h5>{{ $business->name }}</h5>
                @if($business->state || $business->town || $business->country)
                    <h5>{{ $business->state }}, {{ $business->town }}, {{ $business->country }}</h5>
                @endif
                @if($business->address)
                    <h5>{{ $business->address }}</h5>
                @endif
                @if($business->reg_no)
                    <h5>Reg. No: {{ $business->reg_no }}</h5>
                @endif
                @if($business->tax_payers_no)
                    <h5>Tax Payer No: {{ $business->tax_payers_no }}</h5>
                @endif
                @if($business->website)
                    <h5>Website: {{ $business->website }}</h5>
                @endif
                <h5>Email: {{ $business->email }}</h5>
                <h5>{{ $business->phone }} @if($business->phone2) / {{ $business->phone2 }} @endif</h5>
            </div>
            @endif
        </div>

        <!-- Invoice Banner -->
        <div style=" margin-left: 15mm; margin-right:  15mm; text-align: center; background-color: #3373C4; color: black;  margin-top: 20px;  font-weight: bold;">
            <h3 style="text-align: center;">PROFORMA INVOICE</h3>
        </div>

        <!-- Invoice Header (Dynamic or Default) -->
        <div style="margin-left: 15mm; margin-right:  15mm; padding-top: 10px;">
            <p style="text-align: right; padding-right: 20px;">Date: {{ \Carbon\Carbon::parse($sales->created_at)->format('jS F Y') }}</p>
            <h5>To: <br/><br/> {{ $sales->client_name }}, {{ $sales->client_email ?? '' }} </h5>
            <br/>
            <h4 style="text-align: center;">
                <u>{{ $sales->invoice_header ?? 'FEE FOR FINANCIAL MASTER MONTHLY HOSTING, MAINTENANCE AND UPGRADES' }}</u>
            </h4>
            <br/>

            <!-- Table for Invoice Items -->
            <table style=" width:100%;" class="table table-bordered table-centered mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>@lang('general.Service Name')</th>
                        <th>@lang('general.Plan')</th>
                        <th>@lang('general.Location')</th>
                        <th>@lang('general.Duration')</th>
                        <th>@lang('general.Start')</th>
                        <th>@lang('general.End')</th>
                        <th>@lang('general.Total')</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $total = 0;
                    @endphp
                    @foreach ($sales->salesService as $item)
                        <tr>
                            <td>{{ $item->service->name }}</td>
                            <td>{{ $item->servicePlan->name }}</td>
                            <td>{{ $item->location }}</td>
                            <td>{{ $item->duration }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->startDate)->format('d-m-Y H:i') }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->endDate)->format('d-m-Y H:i') }}</td>
                            <td>
                                @php
                                    $total += floatval($item->price);
                                @endphp
                                {{ App\Helpers\CurrencyConverter::convert($item->price) }}
                            </td>
                        </tr>
                    @endforeach
                    @php
                        $tot = $sales->amount;
                        if ($sales->sale_discount != null) {
                            $tot += $sales->sale_discount;
                        }
                    @endphp

                    <tr>
                        <th colspan="6">@lang('general.Total')</th>
                        <th>{{ App\Helpers\CurrencyConverter::getCurrencyCode() }} {{ $tot }}</th>
                    </tr>
                    <tr>
                        <th colspan="7">
                            @lang('general.In Words:') {{ App\Helpers\CurrencyConverter::getCurrencyCode() }} {{ App\Helpers\NumberToWords::convert($tot) }}
                        </th>
                    </tr>

                </tbody>
            </table>
            <br/><br/>

            @if($sales->sale_discount)
                <p style="font-size: 15px;">Discount: {{ $sales->sale_discount }} </p>
                <p style="font-size: 15px;">Quote Total: {{ $sales->amount }}</p>
            @endif
        </div>
    </div>
    
    <div class="mt-5  d-flex justify-content-center" style="font-size: 5px;">
        @include('layout.reportfooter')
    </div>
</body>



</html>
