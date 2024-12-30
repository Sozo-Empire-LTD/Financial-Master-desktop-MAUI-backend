@extends('layout.vendor')
@section('section')
    <x-bread stitle="Products" route="user.shop.products.index" :title="$title" />
    <div class="row">
        <div class="col-md-6 col-xl-4">
            <div class="widget-rounded-circle card-box">
                <div class="row">
                    <div class="col-6">
                        <div class="avatar-lg rounded bg-soft-primary">
                            <i class="dripicons-wallet font-24 avatar-title text-primary"></i>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-right">
                            <h3 class="text-dark mt-1"><span data-plugin="counterup">{{ $item->C_quantity() }}</span></h3>
                            <p class="text-muted mb-1 text-truncate">@lang('general.Quantity Available')</p>
                        </div>
                    </div>
                </div> <!-- end row-->
            </div> <!-- end widget-rounded-circle-->
        </div> <!-- end col-->

        <div class="col-md-6 col-xl-4">
            <div class="widget-rounded-circle card-box">
                <div class="row">
                    <div class="col-6">
                        <div class="avatar-lg rounded bg-soft-success">
                            <i class="dripicons-basket font-24 avatar-title text-success"></i>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-right">
                            <h3 class="text-dark mt-1"><span data-plugin="counterup">{{ $item->purchases() }}</span></h3>
                            <p class="text-muted mb-1 text-truncate">@lang('general.Purchases')</p>
                        </div>
                    </div>
                </div> <!-- end row-->
            </div> <!-- end widget-rounded-circle-->
        </div> <!-- end col-->

        <div class="col-md-6 col-xl-4">
            <div class="widget-rounded-circle card-box">
                <div class="row">
                    <div class="col-6">
                        <div class="avatar-lg rounded bg-soft-info">
                            <i class="dripicons-store font-24 avatar-title text-info"></i>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-right">
                            <h3 class="text-dark mt-1"><span data-plugin="counterup">{{ $item->sales() }}</span></h3>
                            <p class="text-muted mb-1 text-truncate">@lang('general.Sales')</p>
                        </div>
                    </div>
                </div> <!-- end row-->
            </div> <!-- end widget-rounded-circle-->
        </div> <!-- end col-->

    </div>
    <!-- end row -->

    <div class="row">
        <div class="col-12">
            <div class="card-box">
                <div class="row">
                    <div class="col-xl-4">
                        <div class="d-inline-flex align-items-center flex-nowrap mb-3">
                            <h4 class="">@lang('general.Item Details')</h4>
                            <a href="{{ route('user.shop.products.edit', $item->slug) }}"
                                class="btn btn-md btn-success border-radius-fix mx-2"><span><i
                                        class="fa fa-edit"></i></span>@lang('general.Edit')</a>
                            <button
                                onclick="addToCart('{{ $item->id }}','{{ addslashes($item->name) }}','{{ calculatePromoPrice($item->id) }}'
                                ,'{{ $item->image() }}','{{ addslashes($item->description) }}','{{ $item->slug }}','{{ $item->C_quantity() }}','{{ route('user.shop.sales.create') }}')"
                                class="btn-danger  btn btn-md waves-effect waves-light"><i
                                    class="mdi mdi-cart-plus"></i>@lang('general.Sell')</button>
                        </div>

                        <ul class="nav nav-pills nav-justified">
                            <li class="nav-item">
                                <img src="{{ route('image.render', $item->image ? $item->image : '') }}" alt=""
                                    onerror="this.onerror=null;
                                this.src='{{ url('public/') }}/image/product.png'"
                                    style="max-width: 150px" class="img-fluid mx-auto d-block rounded">
                            </li>
                        </ul>

                        <div class="pl-xl-3 mt-3 mt-xl-0">
                            <h4 class="mb-2">{{ $item->name }}</h4>
                            {{-- <h4 class="mb-2">@lang('general.Category') : <span class="text-muted mr-2"></span>
                                <b>{{ $item->category_id }}</b>
                            </h4> --}}
                            <h4 class="mb-2">@lang('general.Sale Price') : <span
                                    class="text-muted mr-2"></span>{{ App\Helpers\CurrencyConverter::getCurrencyCode() }}
                                <b>{{ format_number(App\Helpers\CurrencyConverter::convert($item->price)) }}</b>
                            </h4>
                            <h4 class="mb-2">@lang('general.Cost Price') : <span
                                    class="text-muted mr-2"></span>{{ App\Helpers\CurrencyConverter::getCurrencyCode() }}
                                <b>{{ format_number(App\Helpers\CurrencyConverter::convert($item->cost_price)) }}</b>
                            </h4>
                            <h4 class="mb-2">@lang('general.Quantity in Pcs') : <span class="text-muted mr-2"></span>
                                <b>{{ ($item->purchases() - $item->sales())* $item->unit->pcs_unit}}</b> Pcs
                            </h4>

                            <h4 class="mb-2">@lang('general.Quantity in Kg') : <span class="text-muted mr-2"></span>
                                <b>{{ ($item->purchases() - $item->sales())* ($item->unit->kg_unit) }}</b> Kg
                            </h4>

                            <h4 class="mb-2">@lang('general.Quantity in Boxes') : <span class="text-muted mr-2"></span>
                                <b>{{ ($item->purchases() - $item->sales())*($item->unit->box_unit) }}</b> Boxes
                            </h4>

                            <h4 class="mb-2">@lang('general.Base Unit') : <span class="text-muted mr-2"></span>
                                <b>{{ $item->unit->base_unit }}</b>
                            </h4>

                            <h4 class="mb-2">@lang('general.Category') : <span class="text-muted mr-2"></span>
                                <b>{{ $item->category->name }}</b>
                            </h4>

                          

                            @if ($item->signal != null)
                                <h4 class="mb-2">@lang('general.Signal Date') : <span class="text-muted mr-2"></span>
                                    <b>{{ $item->signal }}</b> @lang('general.Days')
                                </h4>
                            @endif
                            @if ($item->expires_on != null)
                                <h4 class="mb-2">@lang('general.Signal Date') : <span class="text-muted mr-2"></span>
                                    <b>{{ $item->expires_on }}</b>
                                </h4>
                            @endif
                            @if ($item->min != null)
                                <h4 class="mb-2">@lang('general.Minimum Amount') : <span class="text-muted mr-2"></span>
                                    <b>{{ $item->min }}</b>
                                </h4>
                            @endif
                            @if ($item->max != null)
                                <h4 class="mb-2">@lang('general.Maximum Amount') : <span class="text-muted mr-2"></span>
                                    <b>{{ $item->max }}</b>
                                </h4>
                            @endif


                            @if ($item->code != null)
                                <h4 class="mb-2">@lang('general.Product Code') : <span class="text-muted mr-2"></span>
                                    <b>{{ $item->code }}</b>
                                </h4>
                            @endif
                            @if ($item->location != null)
                                <h4 class="mb-2">@lang('general.Product Location') : <span class="text-muted mr-2"></span>
                                    <b>{{ $item->location }}</b>
                                </h4>
                            @endif
                            @if (count($item->promotions) > 0)
                                <h4 class="mb-2">@lang('general.Product Promotion') : <span class="text-muted mr-2"></span>
                                    @if ($item->promotions[0]->percentage)
                                        <b>{{ $item->promotions[0]->percentage }}%</b>
                                    @else
                                        {{ App\Helpers\CurrencyConverter::convert($item->promotions[0]->amount) }}
                                    @endif
                                </h4>
                            @endif
                            <p class="text-muted mb-4">
                                {{ $item->description }}
                            </p>

                            <h4 class="mb-2">@lang('general.QR Code') : <span class="text-muted mr-2"></span>
                                <b>{{ \SimpleSoftwareIO\QrCode\Facades\QrCode::size(100)->generate($item->name) }}</b>
                            </h4>

                        </div>
                    </div> <!-- end col -->
                    <div class="col-xl-8">
                        <div class="d-flex align-items-center justify-content-between flex-nowrap">
                            <h4 class="">@lang('general.Product Type')</h4>
                            <button type="button" class="btn btn-md btn-success border-radius-fix mx-2" data-toggle="modal"
                                data-target="#con-close-modal"><span><i class="fa fa-plus"></i></span>Add</button>
                        </div>
                        <div class="table-responsive mt-4">
                            <table class="table table-bordered table-centered mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>SN</th>
                                        <th>@lang('general.Name')</th>
                                        <th>@lang('general.Type')</th>
                                        {{--                                        <th>@lang("general.Quantity")</th> --}}
                                        <th>@lang('general.Price')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($item->type as $k => $type)
                                        <tr>
                                            <td>{{ $k + 1 }} </td>
                                            <td>{{ $type->property }} </td>
                                            <td>{{ $type->value }}</td>
                                            {{--                                            <td>{{App\Helpers\CurrencyConverter::getCurrencyCode()}}{{$type->item->C_quantity()}}</td> --}}
                                            <td>
                                                <div class="progress-w-percent mb-0">
                                                    <span
                                                        class="progress-value">{{ format_number(App\Helpers\CurrencyConverter::convert($type->price)) }}</span>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div> <!-- end col -->
                </div>
            </div> <!-- end card-->
        </div> <!-- end col-->
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card-box">
                <h4 class="header-title mb-3 text-capitalize">{{ $sub_title }}</h4>

                <div class="filter">
                    <div class="row">
                        <div class="col-md-8 col-sm-12 mb-2">
                            <div class="d-flex">
                                <button class="btn btn-outline-danger btn-sm btn-rounded waves-effect mr-2"
                                    title="Filter results" type="button" data-toggle="collapse"
                                    data-target="#collapseFilter" aria-expanded="false" aria-controls="collapseFilter">
                                    <i class="mdi mdi-filter"></i>
                                </button>
                                <div class="dropdown">
                                    <button class="btn btn-outline-danger px-2 btn-sm" id="resultCount"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        {{ $search['limit'] ?: 20 }} <i class=" ml-2 fa fa-angle-down"></i></button>
                                    <div class="dropdown-menu w-25" aria-labelledby="resultCount">
                                        <a class="dropdown-item"
                                            href="{{ route('user.shop.products.show', ['product' => $item->slug, 'limit' => 10, 'type' => $search['type'], 'from' => $search['from'], 'to' => $search['to']]) }}">10</a>
                                        <a class="dropdown-item"
                                            href="{{ route('user.shop.products.show', ['product' => $item->slug, 'limit' => 20, 'type' => $search['type'], 'from' => $search['from'], 'to' => $search['to']]) }}">20</a>
                                        <a class="dropdown-item"
                                            href="{{ route('user.shop.products.show', ['product' => $item->slug, 'limit' => 50, 'type' => $search['type'], 'from' => $search['from'], 'to' => $search['to']]) }}">50</a>
                                        <a class="dropdown-item"
                                            href="{{ route('user.shop.products.show', ['product' => $item->slug, 'limit' => 100, 'type' => $search['type'], 'from' => $search['from'], 'to' => $search['to']]) }}">100</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-12 ">
                            {{-- <small>page 1 of 20 result</small> --}}
                            <button type="button" onclick="print()"
                                class="btn btn-light waves-effect ml-3">@lang('general.Print')</button>
                        </div>
                    </div>


                    <div class="collapse" id="collapseFilter">
                        <form action="{{ route('user.shop.products.show', $item->slug) }}">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="dropdown">
                                        <button class="btn w-50 m-1 ml-4 btn-outline-primary flex-grow-1 px-2 btn"
                                            id="resultCount" data-toggle="dropdown" aria-haspopup="true"
                                            aria-expanded="false"> {{ $search['type'] }} <i
                                                class="ml-2 fa fa-angle-down"></i></button>
                                        <div class="dropdown-menu" aria-labelledby="resultCount">
                                            <a class="dropdown-item"
                                                href="{{ route('user.shop.products.show', ['product' => $item->slug, 'type' => 'sales', 'limit' => $search['limit'], 'from' => $search['from'], 'to' => $search['to']]) }}">@lang('general.Sales')</a>
                                            <a class="dropdown-item"
                                                href="{{ route('user.shop.products.show', ['product' => $item->slug, 'type' => 'purchases', 'limit' => $search['limit'], 'from' => $search['from'], 'to' => $search['to']]) }}">@lang('general.Purchases')</a>
                                            <a class="dropdown-item"
                                                href="{{ route('user.shop.products.show', ['product' => $item->slug, 'type' => 'defects', 'limit' => $search['limit'], 'from' => $search['from'], 'to' => $search['to']]) }}">@lang('general.Defects')</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-8">
                                    <div class="form-group">
                                        <div class="input-group w-50">
                                            <input type="date" placeholder="From..." value="{{ $search['from'] }}"
                                                class="form-control m-1" name="from">
                                            <span class="input-group-addon m-1 justify-content-center">To</span>
                                            <input type="date" placeholder="To..." value="{{ $search['to'] }}"
                                                class="form-control m-1" name="to">
                                            <div class="col-md-1 text-right d-flex ml-4 mb-1 align-items-end">
                                                <button class="btn btn-danger btn-md"
                                                    type="submit">@lang('general.Filter')</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div id="layout" class="table-responsive mt-4">
                    <table class="table table-bordered table-centered mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>SN</th>
                                <th>@lang('general.Created Date')</th>
                                <th>@lang('general.Actual Date')</th>
                                <th>@lang('general.Price')</th>
                                <th>@lang('general.Quantity')</th>
                                <th>@lang('general.Total')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transactions as $k => $transaction)
                                <tr>
                                    <td>{{ $k + 1 }}</td>
                                    <td>{{ ($transaction->sale->updated_at)->format('d/m/Y, ') }}
                                        <b>
                                            {{ ($transaction->sale->updated_at)->format('H:i') }}
                                        </b>
                                    </td>
                                    <td>{{ ($transaction->sale->created_at)->format('d/m/Y, ') }}
                                        <b>
                                            {{ ($transaction->sale->created_at)->format('H:i') }}
                                        </b>
                                    </td>

                                    <td>{{ App\Helpers\CurrencyConverter::getCurrencyCode() }}
                                        {{ format_number(App\Helpers\CurrencyConverter::convert($transaction->price)) }}</td>
                                    <td>
                                        <div class="progress-w-percent mb-0">
                                            <span class="progress-value">{{ $transaction->quantity }}</span>
                                        </div>
                                    </td>
                                    <td>{{ App\Helpers\CurrencyConverter::getCurrencyCode() }}
                                        {{ format_number(App\Helpers\CurrencyConverter::convert($transaction->price * $transaction->quantity)) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div> <!-- end card-->
        </div> <!-- end col-->
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card-box">
                <div id="layout" class="table-responsive mt-4">
                    <table class="table table-bordered table-centered mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>SN</th>
                                <th>@lang('general.Created Date')</th>
                                <th>@lang('general.Actual Date')</th>
                                <th>@lang('general.Agent')</th>
                                <th>@lang('general.Type')</th>
                                <th>@lang('general.Price')</th>
                                <th>@lang('general.Quantity')</th>
                                <th>@lang('general.Quantity Left')</th>
                                {{--                            <th>@lang("general.Total")</th> --}}
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($movements as $k => $transaction)
                                <tr>
                                    <td>{{ $k + 1 }}</td>

               
                                    @if ($transaction->sales_id)
                                        <td>{{ ($transaction->sale->updated_at)->format('d/m/Y, ') }}
                                            <b>
                                                {{ ($transaction->sale->updated_at)->format('H:i') }}
                                            </b>
                                        </td>
                                        <td>{{ ($transaction->sale->created_at)->format('d/m/Y, ') }}
                                            <b>
                                                {{ ($transaction->sale->created_at)->format('H:i') }}
                                            </b>
                                        </td>
                                    @elseif ($transaction->purchase_id)
                                        <td>{{($transaction->purchase->updated_at)->format('d/m/Y, ') }}
                                            <b>
                                                {{ ($transaction->purchase->updated_at)->format('H:i') }}
                                            </b>
                                        </td>
                                        <td>{{($transaction->purchase->created_at)->format('d/m/Y, ') }}
                                            <b>
                                                {{ ($transaction->purchase->created_at)->format('H:i') }}
                                            </b>
                                        </td>
                                    @else
                                        <td>{{ ($transaction->defect->updated_at)->format('d/m/Y, ') }}
                                            <b>
                                                {{ ($transaction->defect->updated_at)->format('H:i') }}
                                            </b>
                                        </td>
                                        <td>{{ ($transaction->defect->created_at)->format('d/m/Y, ') }}
                                            <b>
                                                {{($transaction->defect->created_at)->format('H:i') }}
                                            </b>
                                        </td>
                                    @endif
                                   

                                   
                                    <td>

                                        @if ($transaction->sales_id)
                                            <span>{{ ucwords($transaction->sale->user->first_name) }}
                                                {{ ucwords($transaction->sale->user->last_name) }}</span>
                                        @elseif ($transaction->purchase_id)
                                            <span>{{ ucwords($transaction->purchase->user->first_name) }}
                                                {{ ucwords($transaction->purchase->user->last_name) }}</span>
                                        @else
                                            <span>{{ ucwords($transaction->defect->user->first_name) }}
                                                {{ ucwords($transaction->defect->user->last_name) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($transaction->sales_id)
                                            @if ($transaction->sale->type == 'NORMAL')
                                                <span class="badge badge-success px-3">@lang('general.Sale')</span>
                                            @else
                                                <span class="badge badge-info px-3">@lang('general.Transfer Out')</span>
                                            @endif
                                        @elseif ($transaction->purchase_id)
                                            @if ($transaction->purchase->type == 'NORMAL')
                                                <span class="badge badge-warning px-3">@lang('general.Purchase')</span>
                                            @else
                                                <span class="badge badge-info px-3">@lang('general.Transfer In')</span>
                                            @endif
                                        @else
                                            <span class="badge badge-danger px-3">@lang('general.Defect')</span>
                                        @endif
                                    </td>
                                    <td>{{ App\Helpers\CurrencyConverter::getCurrencyCode() }}
                                        {{ format_number(format_number(App\Helpers\CurrencyConverter::convert($transaction->price))) }}</td>
                                    <td>
                                        <div class="progress-w-percent mb-0">
                                            <span class="progress-value">{{ $transaction->quantity }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $item->C_quantityDatedSpecific($transaction->updated_at) }}</td>
                                    {{--                                <td>{{App\Helpers\CurrencyConverter::getCurrencyCode()}} {{format_number(App\Helpers\CurrencyConverter::convert($transaction->price * $transaction->quantity))}}</td> --}}
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{--                    {{$movements->links('vendor.pagination.default')}} --}}
                </div>
            </div> <!-- end card-->
        </div> <!-- end col-->
    </div>

    <div id="con-close-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true" style="display: none;">
        <div class="modal-dialog">
            <form action="{{ route('user.shop.products.addSub', $item->slug) }}" enctype="multipart/form-data"
                method="post" class="modal-content">
                @csrf
                <input type="hidden" value="{{ $item->id }}" name="product_id">
                <div class="modal-header">
                    <h4 class="modal-title">Add Sub Item</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="field-1" class="control-label">@lang('general.Name')</label>
                                <input type="text" name="name" class="form-control" readonly id="field-1"
                                    value="{{ $item->name }}">
                                @error('name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="field-2" class="control-label">@lang('general.Property')</label>
                                <select class="form-control select2" name="property" id="product-category">
                                    @foreach (config('constants.ITEMTYPE') as $category)
                                        <option value="{{ $category }}"
                                            {{ old('property') == $category ? 'selected' : '' }}>{{ $category }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('property')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="field-3" class="control-label">@lang('general.Value')</label>
                                <input type="text" class="form-control" id="field-3" name="value"
                                    value="{{ old('value', $item->value) }}" placeholder="Enter Value">
                                @error('value')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror

                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="field-4" class="control-label">@lang('general.Price')</label>
                                <input type="text" name="price" class="form-control"
                                    value="{{ old('price') ? format_number(App\Helpers\CurrencyConverter::convert(old('price'))) : format_number(App\Helpers\CurrencyConverter::convert($item->price)) }}"
                                    id="field-4" placeholder="Price">
                                @error('price')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="field-1" class="control-label">@lang('general.Image')</label>
                                <input type="file" name="image" id="field-1">
                                @error('image')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group no-margin">
                                <label for="field-7" class="control-label">@lang('general.Description')</label>
                                <textarea class="form-control" name="description" id="field-7" placeholder="@lang('vendor/shop/purchase/index.Describe item here')">{{ old('description') }}</textarea>
                                @error('description')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect"
                        data-dismiss="modal">@lang('general.Close')</button>
                    <button type="submit" class="btn btn-info waves-effect waves-light">@lang('general.Save')</button>
                </div>
            </form>
        </div>
    </div><!-- /.modal -->


@endsection

@section('script')
    <script>
        @if (count($errors) > 0)
            $('#con-close-modal').modal('show');
        @endif

        function print() {
            var printContents = $('#layout').html();
            var thisYear = new Date().getFullYear();
            var copyrightText = '<div style="font-size: 50px;">&copy; ' + thisYear +
                ' Sozo Empire Ltd. All Rights Reserved.</div>';

            w = window.open();
            w.document.write('<html><head>');
            w.document.write(
                '<link rel="stylesheet" href="{{ url('/assets') }}/css/bootstrap.min.css" type="text/css" />');
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/app.min.css" type="text/css" />');
            w.document.write('<style> .btn,a,button{ display: none} </style>');
            w.document.write('</head><body>');
            w.document.write('<div class="clearfix">' +
                '                    <div class="float-left">' +
                '                        <img src="{{ url('public/image/logo-clr.png') }}" alt="" height="35">' +
                '                    </div>' +
                '                    <div class="float-right">' +
                '                        <h4 class="m-0 d-print-none">Sales Invoice</h4>' +
                '                    </div>' +
                '                </div>' +
                '' +
                '                <div class="row">' +
                '                    <div class="col-md-4">' +
                '                        <div class="mt-3">' +
                '                            <p><b>Shop Name: {{ \App\Business::find(get_b())->name }}</b></p>' +
                '                            <p><b>Shop Address: {{ \App\Business::find(get_b())->address }}</b></p>' +
                '                            <p><b>Shop Phone: {{ \App\Business::find(get_b())->phone }}</b></p>' +
                '                        </div>' +
                '' +
                '                    </div><!-- end col -->' +
                '                    <div class="col-md-4">' +
                '                        <div class="mt-3">' +
                '                            <img class="d-flex align-self-center mr-3 rounded-circle" src="{{ route('image.render', \App\Business::find(get_b())->logo) }}" onerror="this.onerror=null; this.src=\'{{ url('/assets/images/avatar.png') }}\'"  height="120">' +
                '                        </div>' +
                '                    </div><!-- end col -->' +
                '                    <div class="col-md-4">' +
                '                    </div><!-- end col -->' +
                '                </div>')
            w.document.write('<h2 class="mt-4">{{ $sub_title }}</h2>');
            w.document.write(printContents);
            w.document.write(copyrightText);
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
