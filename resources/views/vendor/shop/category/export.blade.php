@extends('layout.vendor')
@section('section')
    <x-bread stitle="Home" route="user.dashboard" :title="$title" />

    <form method="post" action="">
        @csrf
        <div class="d-flex justify-content-between">
            <h4 class="header-title mb-3">@lang('vendor/shop/purchase/index.Select category to export')</h4>
            <div class="dropdown">
                <button class="btn btn-outline-danger px-2 btn-sm text-nowrap" id="resultCount" data-toggle="dropdown"
                    aria-haspopup="true" aria-expanded="false">
                    {{ $search['limit'] ?: 100 }} <i class=" ml-2 fa fa-angle-down"></i></button>
                <div class="dropdown-menu w-25" aria-labelledby="resultCount">
                    <a class="dropdown-item" href="{{ route('user.shop.export_categories', ['q' => $search['q'], 'type' => $search['type'], 'limit' => 100]) }}">100</a>
                    <a class="dropdown-item" href="{{ route('user.shop.export_categories', ['q' => $search['q'], 'type' => $search['type'],'limit' => 200]) }}">200</a>
                    <a class="dropdown-item" href="{{ route('user.shop.export_categories', ['q' => $search['q'], 'type' => $search['type'],'limit' => 500]) }}">500</a>
                    <a class="dropdown-item" href="{{ route('user.shop.export_categories', ['q' => $search['q'], 'type' => $search['type'],'limit' => 1000]) }}">1000</a>
                </div>
            </div>
            <div>
                <button type="submit" class="btn btn-success waves-effect mb-2"><i class="mdi mdi-download"></i>
                    @lang('general.Export')</button>
               
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                            <tr>
                                <th>SN</th>
                                <th>@lang('general.Category Name')</th>
                                <th>@lang('general.Parent Category')</th>
                                <th>@lang('general.Category Type')</th>
                                <th>@lang('general.Category Base')</th>
                                
                                <th>@lang('general.Description')</th>
                               
                              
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

                        
                    </tr>
                    @foreach ($categories as $k => $category)
                                    <tr>
                                        <td>
                                            {{ $k + 1 }}
                                        </td>
                                        <td>
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" value="{{ $category->id }}" class="custom-control-input toggle "
                                                    id="{{ $category->slug }}" name="category[]" checked>
                                                <label class="custom-control-label"
                                                    for="{{ $category->slug }}">{{ $category->name }}</label>
                                            </div>
                                        </td>
                                        <td>
                                            {{ $category->supCategories->name ?? 'None' }}
                                        </td>

                                        <td>
                                            @if($category->parent == 1)
                                                <b>Parent Category</b>
                                            @else
                                                Normal Category
                                            @endif
                                        </td>
                                        <td>
                                            {{ $category->type ?? 'None' }}
                                        </td>
                                      
                                        <td>
                                            {{ $category->description }}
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
                    @foreach ($categories as $category)
                        <tr>
                            <td style="padding-bottom: 30px;">{{ $category->name }}</td>
                            <td style="padding-bottom: 30px;">
                                <b>{{ \SimpleSoftwareIO\QrCode\Facades\QrCode::size(100)->generate($category->name) }}</b>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            {{ $categories->withPath(url()->full())->links('vendor.pagination.default') }}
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
            w.document.write('<html><head><title>Category Names </title></head><body>');
            w.document.write('<h2>Category Names</h2>');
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
