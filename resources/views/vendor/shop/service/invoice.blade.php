@extends('layout.vendor')

@section('section')


<!-- Bootstrap 4 Bundle with Popper -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>

<style>
    /* Standard Print Styles */
    .a4 {
            width: 210mm;  /* A4 width */
            height: 297mm; /* A4 height */
            margin: 0 auto; /* Center the section */
            /* padding: 20mm;  */
            border: 1px solid #000; /* Optional border */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Optional shadow */
            background-color: #fff; /* Background color */
            color: black;
            position: relative; /* To position images */
            font-family: 'Times New Roman', serif; 
        }
@media print {
    body * {
        visibility: hidden;
        width: 210mm;  /* A4 width */
        height: 297mm; /* A4 height */
        margin: 0 auto; /* Center the section */
        padding: 20%;
        border: 1px solid #000; /* Optional border */
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Optional shadow */
        background-color: #fff; /* Background color */
        color: black;
        font-family: 'Times New Roman', serif; /* Ensure proper font */
    } 
    
    #printableArea, #printableArea * {
        visibility: visible;
    }
    #printableArea {
        
    }
    .a4 img {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        margin: 0;
        position: relative;
        width: 100%; /* Allow the image to occupy full width */
    }
    .a4 {
        width: 100%;
        height: 100%;
        padding: 10mm;
    }
    .a4 h5, .a4 h4 {
        text-align: left;
        font-size: 12pt;
    }
}

</style>

<div class="a4" id="printableArea">
    <!-- Top Image -->
    <div style="display: flex; flex-direction: row; align-items: center;">
        @php
            $business = App\Business::find(get_b());
        @endphp

        <!-- Left-aligned image -->
        @if ($business->image_logo)
            <div class="im4">
                <img src="{{ route('image.render', $business->image_logo) }}" alt="Logo" style="max-width: 100%; height: auto;">
            </div>
        @else
        <!-- Right-aligned business details -->
            <div style="width: 50vw;"></div>
            <div style="margin-top: 15mm; margin-right: 15mm;text-align: left; justify-item: end;">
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
    <div style="margin-left: 20mm; margin-right: 20mm; background-color: #3373C4; color: black; margin-top: 20px; text-align: center; font-size: 24px; font-weight: bold;">
        <p>INVOICE #{{$sales->invoice_number}}</p>
    </div>

    <!-- Invoice Header (Dynamic or Default) -->
    <div style="padding-top: 10px; margin-left: 20mm; margin-right: 20mm;">
        <p style="text-align: right; padding-right: 20px;">Date: {{ \Carbon\Carbon::parse($sales->created_at)->format('jS F Y') }}</p>
        <h5>To: <br/><br/> {{ $sales->client_name }}, {{ $sales->client_email ?? '' }} </h5>
        <br/>
        <h4 style="text-align: center;">
            <u>{{ !empty($sales->invoice_header) ? $sales->invoice_header : 'ADD HEADER HERE' }}</u>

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
                    <th>{{ App\Helpers\CurrencyConverter::getCurrencyCode() }} {{ format_number($tot) }}</th>
                </tr>
                <tr>
                    <th colspan="7">
                        @lang('general.In Words:') {{ App\Helpers\CurrencyConverter::getCurrencyCode() }} {{App\Helpers\NumberToWords::convert($tot) }}
                    </th>
                </tr>
            </tbody>
        </table>
        <br/><br/>

        @if($sales->sale_discount)
            <p style="font-size: 15px;">Discount: {{ format_number($sales->sale_discount) }} </p>
            <p style="font-size: 15px;">Quote Total: {{format_number( $sales->amount )}}</p>
        @endif
    </div>
</div>

<br/>

<!-- Buttons for Sending Email, Printing, and Updating Invoice Header -->
<div style="text-align: center;">
    <form action="{{ route('send.finalinv.email', $sales->slug) }}" method="POST" style="display: inline;">
        @csrf
        <button type="submit" class="btn btn-primary">Send Invoice Email</button>
    </form>

  
    <a href="{{ route('print.invoice.a4', [
                                                    'slug' => $sales->slug,
                                                   
                                                       
                                                ]) }}" 
                                                class="btn btn-secondary">
                                                Print A4
                                                </a>
                                 
    <button class="btn btn-warning" data-toggle="modal" data-target="#updateInvoiceHeaderModal">Update Invoice Header</button>
</div>

<!-- Update Invoice Header Modal -->
<div class="modal fade" id="updateInvoiceHeaderModal" tabindex="-1" aria-labelledby="updateInvoiceHeaderModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('sales.updateInvoiceHeader', $sales->slug) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-header">
                    <h5 class="modal-title" id="updateInvoiceHeaderModalLabel">Update Invoice Header</h5>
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
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>



@endsection
