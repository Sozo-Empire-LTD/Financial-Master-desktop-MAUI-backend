@extends('layout.vendor')
@section('section')
    <x-bread stitle="Home" route="user.dashboard" :title="$title" />

    <form method="post" action="">
        @csrf
        <div class="d-flex justify-content-between">
            <h4 class="header-title mb-3">@lang('vendor/shop/purchase/index.Select product to export')</h4>
            <div class="dropdown">
                <button class="btn btn-outline-danger px-2 btn-sm text-nowrap" id="resultCount" data-toggle="dropdown"
                    aria-haspopup="true" aria-expanded="false">
                    {{ ['limit' => 200] }} <i class=" ml-2 fa fa-angle-down"></i></button>
                <div class="dropdown-menu w-25" aria-labelledby="resultCount">
                    <a class="dropdown-item"
                        href="{{ route('user.shop.export_product', ['limit' => 100]) }}">100</a>
                    <a class="dropdown-item"
                        href="{{ route('user.shop.export_product', ['limit' => 200]) }}">200</a>
                    <a class="dropdown-item"
                        href="{{ route('user.shop.export_product', ['limit' => 500]) }}">500</a>
                    <a class="dropdown-item"
                        href="{{ route('user.shop.export_product', ['limit' => 1000]) }}">1000</a>
                </div>
            </div>
            <div>
                <button type="submit" class="btn btn-success waves-effect mb-2"><i class="mdi mdi-download"></i>
                    @lang('general.Export')</button>
                <button type="button" onclick="exportPdf()"
                    class="btn btn-light waves-effect mb-2">@lang('general.Print QR Code')</button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th scope="col">@lang('general.Select Product')</th>
                        <th scope="col">@lang('general.Image')</th>
                        <th scope="col">@lang('general.Price') ({{ App\Helpers\CurrencyConverter::getCurrencyCode() }})</th>
                        <th scope="col">@lang('general.Quantity')</th>
                        <th scope="col">@lang('general.QrCode')</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="1">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input toggle" id="select-all" checked>
                                <label class="custom-control-label font-weight-bold"
                                    for="select-all">@lang('general.Select All')</label>
                            </div>
                        </td>

                        <td colspan="3">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" name="quantity" value="true" class="custom-control-input"
                                    id="quantity" checked>
                                <label class="custom-control-label font-weight-bold"
                                    for="quantity">@lang('general.Export with quantity')</label>
                            </div>
                        </td>
                    </tr>
                    @foreach ($products as $product)
                        <tr>
                            <td>
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" value="{{ $product->id }}" class="custom-control-input toggle "
                                        id="{{ $product->slug }}" name="product[]" checked>
                                    <label class="custom-control-label"
                                        for="{{ $product->slug }}">{{ $product->name }}</label>
                                </div>
                            </td>
                            <td><img src="{{ route('image.render', $product->image ? $product->image : '') }}"
                                    onerror="this.onerror=null; this.src='{{ url('public/') }}/image/product.png'"
                                    alt="product-img" height="32" />
                            </td>
                            <td>{{ App\Helpers\CurrencyConverter::getCurrencyCode() }}
                                {{ App\Helpers\CurrencyConverter::convert($product->price) }}</td>
                            <td>{{ $product->C_quantity() }} pcs</td>
                            <td> <b>{{ \SimpleSoftwareIO\QrCode\Facades\QrCode::size(100)->generate($product->name) }}</b>
                            </td>
                        </tr>
                    @endforeach


                </tbody>
            </table>
        </div>
    </form>

    <div class="d-none">
        <div id="pdf-print" class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th style="padding-bottom: 40px; padding-top: 40px;" scope="col">@lang('general.Product Name')</th>
                        <th style="padding-bottom: 40px; padding-top: 40px;" scope="col">@lang('general.QR Code')</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td style="padding-bottom: 30px;">{{ $product->name }}</td>
                            <td style="padding-bottom: 30px;">
                                <b>{{ \SimpleSoftwareIO\QrCode\Facades\QrCode::size(100)->generate($product->name) }}</b>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            {{ $products->withPath(url()->full())->links('vendor.pagination.default') }}
        </div> <!-- end col-->
    </div>
@endsection

@section('extrascript')
    $('#select-all').click(function(event) {
    var $that = $(this);
    $('.toggle').each(function() {
    this.checked = $that.is(':checked');
    });
    });
@endsection
@section('script')
    <script>
        function exportPdf() {
            var printContents = $('#pdf-print').html();
            var w = window.open();
            w.document.write('<html><head><title>Products Name and QR Code</title></head><body>');
            w.document.write('<h2>Products Name and QR Code</h2>');
            w.document.write(printContents);
            w.document.write('</body>');
            w.document.write('<scr' + 'ipt type="text/javascript">' +
                'window.onload = function() { window.print(); window.close(); };' + '</sc' + 'ript>');
            w.document.write('</html>');
            w.document.close();
            w.focus();
            return true;
        }
    </script>
@endsection
