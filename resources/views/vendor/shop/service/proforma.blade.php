@extends('layout.vendor')

@section('section')
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>

<!-- Bootstrap 4 Bundle with Popper -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>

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
    </style>

    <div class="a4" id="printableArea">
        <!-- Top Image -->
        <div style="display: flex; flex-direction: row; align-items: center;">
            @php
                $business = App\Business::find(get_b());
            @endphp

            <!-- Left-aligned image -->
             <div style="width: 80%">
            <img class="d-flex" style="width: 15vw; height: auto; margin-right: 20px;" 
                        src="{{ $business->image_logo ? route('image.render', $business->image_logo) : asset('images/placeholder.png') }}"
                        alt="Logo">
            </div>
            <!-- Right-aligned business details -->
            <div style="text-align: left;  justify-item: end;">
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
        </div>

        <!-- Invoice Banner -->
        <div style="background-color: #3373C4; color: black;  margin-top: 20px; text-align: center; font-size: 24px; font-weight: bold;">
            <p >PROFORMA INVOICE</p>
        </div>

        <!-- Invoice Header (Dynamic or Default) -->
        <div style="padding-top: 10px;">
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
                            <td>{{ \Carbon\Carbon::parse($item->start_date)->format('d-m-Y H:i') }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->end_date)->format('d-m-Y H:i') }}</td>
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

    <br/>

    <!-- Buttons for Sending Email, Printing, and Updating Invoice Header -->
    <div style="text-align: center;">
        <form action="{{ route('send.proforma.email', $sales->slug) }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="btn btn-primary">Send Proforma Invoice Email</button>
        </form>

        <!-- Print Button -->
        <button class="btn btn-secondary" onclick="printDiv('printableArea')">Print A4</button>

        <!-- Update Invoice Header Button -->
        <!-- Update Invoice Header Button -->
    <button class="btn btn-warning" data-toggle="modal" data-target="#updateInvoiceHeaderModal">Update Invoice Header</button>
    
    <button class="btn btn-danger" type="button" onclick="goBackAndRefresh()">Cancel</button>

    </div>

    <!-- Update Invoice Header Modal -->
    <div class="modal fade" id="updateInvoiceHeaderModal" tabindex="-1" aria-labelledby="updateInvoiceHeaderModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('sales.updateInvoiceHeader', $sales->slug) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="modal-header">
                        <h5 class="modal-title" id="updateInvoiceHeaderModalLabel">Update Proforma Invoice Header</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="invoice_header">Invoice Header Text</label>
                            <textarea name="invoice_header" id="invoice_header" class="form-control" rows="3">{{ $sales->invoice_header }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>

                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

        
    <script>
    function goBackAndRefresh() {
        // Add a custom flag in session storage to trigger the refresh on the previous page
        sessionStorage.setItem('backAndRefresh', 'true');
        history.back();
    }
    function printDiv(divId) {
        var printContents = document.getElementById(divId).innerHTML;
        var originalContents = document.body.innerHTML;

        // Inline styles needed for printing
        var printStyle = `
            <style>
                .a4 {
                    width: 210mm;
                    height: 297mm;
                    margin: 0 auto;
                    padding: 20mm;
                    border: 1px solid #000;
                    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                    background-color: #fff;
                    color: black;
                    position: relative;
                    font-family: 'Times New Roman', serif;
                }
                .table-bordered {
                    border: 1px solid #000;
                }
                .table-centered th, .table-centered td {
                    text-align: center;
                    padding: 5px;
                }
                .thead-light th {
                    background-color: #f8f9fa;
                }
                /* Add any additional styles as needed */
            </style>
        `;

        document.body.innerHTML = printStyle + printContents;
        window.print();
        document.body.innerHTML = originalContents;
    }
</script>

@endsection
