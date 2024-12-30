

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>PROFORMA INVOICE #{{$sales->invoice_number}}</title>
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
           @if($business->image_logo)
           <img src="{{ storage_path('app/files/' . $business->image_logo) }}" alt="Business Logo" style="width: 100%;">
           <br/>
          
   
           @else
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
      <div style="margin-left: 15mm; margin-right:  15mm; text-align: center; background-color: #3373C4; color: black;  margin-top: 20px;  font-weight: bold;">
            <h3 style="text-align: center;">PROFORMA INVOICE #{{$sales->invoice_number}}</h3>
        </div>

        <!-- Invoice Header (Dynamic or Default) -->
        <div style="margin-left: 15mm; margin-right:  15mm; padding-top: 10px;">
            <p style="text-align: right; padding-right: 20px;">Date: {{ \Carbon\Carbon::parse($sales->created_at)->format('jS F Y') }}</p>
            <h5>To: <br/><br/> {{ $sales->client_name }}, {{ $sales->client_email ?? '' }} </h5>
            <br/>
            <h4 style="text-align: center;">
                <u>{{ $sales->invoice_header ?? '' }}</u>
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
                                {{ format_number(App\Helpers\CurrencyConverter::convert($item->price)) }}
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
                        <th>{{ App\Helpers\CurrencyConverter::getCurrencyCode() }} {{format_number( $tot )}}</th>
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
                <p style="font-size: 15px;">Discount: {{ format_number($sales->sale_discount )}} </p>
                <p style="font-size: 15px;">Quote Total: {{ format_number($sales->amount) }}</p>
            @endif
        </div><p style="text-align: center; font-size: 15px;">
        Printed From FinancialMaster.app
    </p>

</body>

</html>
