<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>{{ env('APP_NAME', 'Proforma Invoice') }}</title>
    <style>
        .a4 {
            width: 210mm;  /* A4 width */
            height: 297mm; /* A4 height */
            margin: 0 auto; /* Center the section */
            padding: 20mm; /* Optional padding */
            border: 1px solid #000; /* Optional border */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Optional shadow */
            background-color: #fff; /* Background color */
            color: black;
            position: relative; /* To position images */
            font-family: 'Times New Roman', serif;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>

<body>

    <div class="a4">
        <!-- Top Image -->
        <img src="{{ getBase64Image('image/top.png') }}" alt="Top Image" style="width: 100%; height: auto; display: block; margin: 0 auto;"/>

        <div style="padding-top: 10px;"> <!-- Adjust padding as necessary -->
            <p style="text-align: right; padding-right: 20px;">Date: {{ \Carbon\Carbon::parse($sales->created_at)->format('jS F Y') }}</p>

            <h5>To: <br/><br/> {{$sales->client_name}}, {{ $sales->client_email ?? 'N/A' }} </h5>

            <br/>
            <h4 style="text-align:center;"><u>FEE FOR FINANCIAL MASTER MONTHLY HOSTING, MAINTENANCE AND UPGRADES</u></h4><br/>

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
                    @foreach ($sales->salesService as $k => $item)
                        <tr>
                            <td>{{ $item->service->name }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->location }}</td>
                            <td>{{ $item->duration }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($item->startDate)->format('d-m-Y') }}<br/>
                                {{ \Carbon\Carbon::parse($item->startDate)->format('H:i') }} 
                            </td>
                            <td>
                                {{ \Carbon\Carbon::parse($item->endDate)->format('d-m-Y') }}<br/>
                                {{ \Carbon\Carbon::parse($item->endDate)->format('H:i') }}
                            </td>
                            <td>
                                @php
                                    $total += floatval($item->price);
                                @endphp
                                {{ App\Helpers\CurrencyConverter::convert($item->price) }}
                            </td>
                        </tr>
                    @endforeach
                    <tr>
                        <th colspan="6">@lang('general.Total')</th>
                        <th>{{ App\Helpers\CurrencyConverter::getCurrencyCode() }} {{ $total }}</th>
                    </tr>
                </tbody>
            </table>
            <br/><br/>
            <p>Discount:</p>
        </div>

        <!-- Bottom Image -->
        <img src="{{ getBase64Image('image/bottom.png') }}" alt="Bottom Image" style="width: 70%; height: auto; display: block; margin: 0 auto; position: absolute; bottom: 0; left: 0; right: 0;"/>
    </div>

    <footer class="footer">
        &copy; <script>document.write(new Date().getFullYear());</script> {{ env('APP_NAME', 'Your Company Name') }}. All Rights Reserved
    </footer>

</body>

</html>
