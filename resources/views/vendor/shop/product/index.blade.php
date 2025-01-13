@extends('layout.vendor')
@section('style')
    <link href="{{ url('/assets') }}/libs/custombox/custombox.min.css" rel="stylesheet">
    
@endsection

@section('section')
    <x-bread-crump stitle="Products" route="user.shop.products.index" :title="$title" />

    <div class="row">
        
        
        <div class="col-12">
            <div class="card-box">
                <div class="filter">
                    <div class="d-flex justify-content-between flex-wrap mb-3">
                        <div class="d-flex flex-nowrap align-items-center">
                            <button class="btn btn-outline-danger btn-sm btn-rounded waves-effect mr-2"
                                title="Filter results" type="button" data-toggle="collapse" data-target="#collapseFilter"
                                aria-expanded="false" aria-controls="collapseFilter">
                                <i class="fa fa-search"></i>
                            </button>
                            <div class="dropdown">
                                <button class="btn btn-outline-danger px-2 btn-sm text-nowrap" id="resultCount"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    {{ $search['limit'] ?: 20 }} <i class=" ml-2 fa fa-angle-down"></i></button>
                                <div class="dropdown-menu w-25" aria-labelledby="resultCount">
                                    <a class="dropdown-item"
                                        href="{{ route('user.shop.products.index', ['q' => $search['q'], 'limit' => 10]) }}">10</a>
                                    <a class="dropdown-item"
                                        href="{{ route('user.shop.products.index', ['q' => $search['q'], 'limit' => 20]) }}">20</a>
                                    <a class="dropdown-item"
                                        href="{{ route('user.shop.products.index', ['q' => $search['q'], 'limit' => 50]) }}">50</a>
                                    <a class="dropdown-item"
                                        href="{{ route('user.shop.products.index', ['q' => $search['q'], 'limit' => 100]) }}">100</a>
                                </div>
                            </div>
                        </div>
                       


                        <div class="d-flex flex-nowrap align-items-center">
                            <small class="mx-2 d-none d-lg-flex">@lang('general.page') {{ $products->currentPage() }} of
                                {{ $products->total() }} @lang('general.result')</small>
                            @if (\Auth::user()->hasPermissionTo(get_b(), 'create_products'))
                                <div class="text-lg-right d-flex flex-nowrap mt-3 mt-lg-0">
                                    <a href="#import" data-animation="fadein" data-plugin="custommodal"
                                        data-overlaycolor="#38414a" class="btn btn-success waves-effect m-1 waves-light"
                                        title="Import products">
                                        <i class="mdi mdi-import mr-1"></i> @lang('general.Import')</a>
                                    <a href="{{ route('user.shop.export_product', [
                                        'q' => $search['q'] ?? '',
                                        'sort' => $search['sort'] ?? '',
                                        'location' => $search['location'] ?? '',
                                        'category' => $search['category'] ?? '',
                                        'limit' => $search['limit' == 100] ?? '',
                                    ]) }}"
                                        class="btn btn-primary waves-effect m-1 waves-light" title="Export products">
                                        <i class="mdi mdi-export mr-1"></i> @lang('general.Export')
                                    </a>
                                    <a href="{{ route('user.shop.products.create') }}"
                                        class="btn btn-danger m-1 waves-effect waves-light" title="Add products">
                                        <i class="mdi mdi-plus-circle mr-1"></i> @lang('general.Add Product')</a>
                                    <a href="{{ url('pos/products/restore') }}"
                                        class="btn btn-info m-1 waves-effect waves-light" title="Restore products">
                                        <i class="mdi mdi-plus-circle mr-1"></i> @lang('general.Restore Products')</a>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="collapse {{ $search['q'] || (isset($search['sort']) && $search['sort'] !== 'all') || (isset($search['location']) && $search['location'] !== 'Select Location') || (isset($search['category']) && $search['category'] !== 'Select Category') ? 'show' : '' }}"
                        id="collapseFilter">
                        <form action="{{ route('user.shop.products.index') }}">
                            <input type="hidden" name="limit" value="{{ $search['limit'] }}">
                            <div class="row">
                                <div class="col-md-3 mt-3 mt-md-0">
                                    <input type="text" name="q" value="{{ $search['q'] }}"
                                        class="form-control m-3" placeholder="@lang('general.Type here to search')...">
                                </div>
                                <div class="col-md-2 mt-3 mr-md-3 mt-md-0">
                                    <select class="selectpicker show-tick border border-4 m-3 rounded"
                                        data-style="btn-white text-dark" date-width='100px' name="sort"
                                        id="status-select">

                                        <option value="all"
                                            {{ !isset($search['sort']) && $search['sort'] === 'all' ? 'selected' : '' }}>
                                            @lang('general.Name')</option>

                                        <option value="price"
                                            {{ isset($search['sort']) && $search['sort'] === 'price' ? 'selected' : '' }}>
                                            @lang('general.Price')</option>
                                    </select>
                                    
                                </div>


                                <div class="col-md-2 mt-3 ml-md-3 mt-md-3">
                                    <select class="selectpicker border rounded show-tick" data-live-search="true" data-size="auto"
                                        data-max-options="5" data-size="s" data-live-search-style="contains"
                                        data-width="fit" data-style="btn-white" class="custom-select m-3" name="location"
                                        id="status-select">
                                        
                                        <option {{ !isset($search['location']) ? 'selected' : '' }} value="">
                                            @lang('general.Select Location')</option>

                                        @foreach ($locationCategories as $location)
                                            @if ($location != null)
                                                <option 
                                                    {{ isset($search['location']) && $search['location'] == $location->id ? 'selected' : '' }}
                                                    value="{{ $location->id }}">
                                                    {{ $location->name }}
                                                </option>
                                            @endif
                                        @endforeach

                                    </select>
                                </div>



                                <div class="col-md-2 mt-3 mt-md-3">
                                    <select name="category" class="selectpicker border rounded show-tick" data-size="auto" data-actions-box="true"
                                        data-live-search="true" data-width="fit" data-style="btn-white"
                                        data-live-search-style="contains">
                                        <option {{ !isset($search['category']) ? 'selected' : '' }} value="">
                                            @lang('general.Select Category')</option>
                                        @foreach ($categories as $category)
                                            <option
                                                {{ isset($search['category']) && $category == $search['category'] ? 'selected' : '' }}
                                                value="{{ $category }}">{{ $category }}</option>
                                        @endforeach
                                    </select>
                                </div>


                                <div class="col-md-2 text-right d-flex align-items-end">
                                    <button class="btn btn-success btn-sm h-50 m-3"
                                        type="submit">@lang('general.Filter')</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end row-->

    <div class="row">
        @foreach ($products as $product)
            @if (\Auth::user()->hasPermissionTo(get_b(), 'update_products'))
                <div class="modal fade" id="modals{{ $product->id }}" role="dialog">
                    <div class="modal-dialog">
                        <!-- Modal content-->
                        <div class="modal-content">
                            <div class="modal-header d-flex justify-content-between">
                                <h4 class="modal-title">@lang('general.Confirm action')</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <p>@lang('general.Are you sure about this ?')</p>
                            </div>
                            <div class="modal-footer">
                                {!! Form::open(['method' => 'DELETE', 'route' => ['user.shop.products.destroy', $product->slug]]) !!}
                                <div onclick="removeItem({{ $product->id }})" class="form-group">
                                    {!! Form::submit('Delete', ['class' => 'button btn-primary btn-md']) !!}
                                </div>
                                {!! Form::close() !!}
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            @if (\Auth::user()->hasPermissionTo(get_b(), 'update_products'))
                <div class="modal fade" id="modalsTemp{{ $product->id }}" role="dialog">
                    <div class="modal-dialog">
                        <!-- Modal content-->
                        <div class="modal-content">
                            <div class="modal-header d-flex justify-content-between">
                                <h4 class="modal-title">@lang('general.Confirm action')</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <p>@lang('general.Are you sure about this ?')</p>
                            </div>
                            <div class="modal-footer">

                                <form action="{{ url('pos/products/softDelete/' . $product->slug) }}" method="POST">
                                    @csrf
                                    <button class="button btn-primary btn-md" type="submit">@lang('general.Delete')</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            <div class="col-md-6 col-xl-3">
                <div class="card-box product-box">
                    @if (\Auth::user()->hasPermissionTo(get_b(), 'update_products'))
                        <div class="product-action justify-content-between">
                            <a href="{{ route('user.shop.products.edit', $product->slug) }}"
                                class="btn btn-success btn-xs waves-effect waves-light"><i class="mdi mdi-pencil"></i>
                                @lang('general.Edit')</a>
                            <a href="{{ route('user.shop.products.show', $product->slug) }}"
                                class="btn btn-primary btn-xs waves-effect waves-light"><i class="mdi mdi-eye"></i>
                                @lang('general.View')</a>
                            
                            @if (Auth::user()->hasPermissions(get_b(), 'see_sales'))
                            <button
                                onclick="addToCart('{{ $product->id }}','{{ addslashes($product->name) }}','{{ calculatePromoPrice($product->id) }}','{{ $product->image() }}','{{ addslashes($product->description) }}','{{ addslashes($product->slug) }}','{{ $product->C_quantity() }}','{{ route('user.shop.sales.create') }}')"
                                class="btn btn-warning btn-xs waves-effect waves-light"><i class="mdi mdi-cart-plus"></i>
                                @lang('general.Sell')
                            </button>
                            @else
                                <button
                                    onclick="addToCart('{{ $product->id }}','{{ addslashes($product->name) }}','{{ calculatePromoPrice($product->id) }}','{{ $product->image() }}','{{ addslashes($product->description) }}','{{ addslashes($product->slug) }}','{{ $product->C_quantity() }}','{{ route('user.shop.attendant.create') }}')"
                                    class="btn btn-warning btn-xs waves-effect waves-light"><i class="mdi mdi-cart-plus"></i>
                                    @lang('general.Sell')
                                </button>
                            @endif

                            @if (\Auth::user()->hasPermissions(get_b(), 'delete_products' && \Auth::user()->isAdmin()))
                                <button data-toggle="modal" data-target="#modalsTemp{{ $product->id }}"
                                    class="btn btn-danger btn-xs waves-effect waves-light text-white"> <i
                                        class="mdi mdi-delete"></i> @lang('general.Soft delete')</button>
                            @endif
                            @if (\Auth::user()->hasPermissions(get_b(), 'delete_products' && \Auth::user()->isAdmin()))
                                <button data-toggle="modal" data-target="#modals{{ $product->id }}"
                                    class="btn btn-danger btn-xs waves-effect waves-light text-white mt-1"> <i
                                        class="mdi mdi-delete"></i> @lang('general.Delete')</button>
                            @endif


                        </div>
                    @endif
                    <div>
                        <img src="{{ route('image.render', $product->image ? $product->image : '') }}"
                            onerror="this.onerror=null; this.src='{{ url('public/') }}/image/product.png'"
                            alt="product-pic" class="img-fluid" />
                    </div>
                    <div class="product-info">
                        <div class="row align-items-center">
                            <div class="col-12">
                                <h5 class=" m-0">{{ $product->name }}</h5>
                            </div>
                            <div class="col-6">
                               <h5 class="m-0">
                                <span class="text-muted">
                                {{ 
                                    $product->unit && $product->unit->base_unit 
                                        ? ( 
                                            $product->unit->base_unit == 'box'
                                                ? ($product->C_quantity() * $product->unit->box_unit)
                                                : (
                                                    $product->unit->base_unit == 'pcs'
                                                        ? ($product->C_quantity() * $product->unit->pcs_unit)
                                                        : ($product->C_quantity() * $product->unit->kg_unit)
                                                )
                                        ): $product->C_quantity()
                                }}
                                {{ 
                                    $product->unit && $product->unit->base_unit ? $product->unit->base_unit : 'pcs' 
                                  
                                }}
                                </span>
                            </h5>
                            </div>
                            <div class="col-6">
                                {{ App\Helpers\CurrencyConverter::getCurrencyCode() }}
                                {{ format_number(App\Helpers\CurrencyConverter::convert($product->price) )}}
                            </div>
                        </div> <!-- end row -->
                    </div> <!-- end product info-->
                </div> <!-- end card-box-->
            </div> <!-- end col-->
        @endforeach
    </div>

    @if (\Auth::user()->hasPermissionTo(get_b(), 'create_products'))
        <div id="import" class="modal-demo">
            <button type="button" class="close" onclick="Custombox.modal.close();">
                <span>&times;</span><span class="sr-only">@lang('general.Close')</span>
            </button>
            <h4 class="custom-modal-title">@lang('vendor/shop/purchase/index.Import categories from file')</h4>
            <div class="custom-modal-text text-left">
                <form method="post" action="" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="form-control" value="1" required name="action" id="action">
                    <div class="form-group">
                        <p>
                            <strong class="text-danger">@lang('general.NOTE') :</strong>
                            @lang('vendor/shop/purchase/index.File must be downloaded from another shop.')
                        </p>
                    </div>

                    <div class="form-group">
                        <label for="file">@lang('general.Select file')</label>
                        <input type="file" class="form-control" required name="file" id="file">
                    </div>

                    <div class="text-right">
                        <button type="button" class="btn btn-danger waves-effect waves-light m-l-10"
                            onclick="Custombox.modal.close();">@lang('general.Cancel')</button>
                        <button type="submit"
                            class="btn btn-success waves-effect waves-light">@lang('general.Import')</button>
                    </div>
                </form>
            </div>
        </div>
    @endif


    <div class="row">
        <div class="col-12">
            {{ $products->withPath(url()->full())->links('vendor.pagination.default') }}
        </div> <!-- end col-->
    </div>
@endsection

@section('script')
    <script src="{{ url('/assets') }}/libs/custombox/custombox.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/bootstrap-select.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.selectpicker').selectpicker();

            // Ensure the dropdown menu is scrollable
            $('.selectpicker').on('shown.bs.select', function() {
                $('.dropdown-menu').css({
                    'max-height': '700px',
                    'overflow-y': 'auto'
                });
            });
        });

        function removeItem(id) {
            console.log(id);
            cart = JSON.parse(sessionStorage.getItem('cart'));
            console.log("we are heh")
            console.dir(cart);

            let item_index = cart.map((product) => {
                return product.id
            }).indexOf(id);
            cart = []
            sessionStorage.setItem('cart', JSON.stringify(cart));

            let purchase = JSON.parse(sessionStorage.getItem('purchase'));
            console.log("we are heh")
            console.dir(purchase);
            item_index = cart.map((product) => {
                return product.id
            }).indexOf(id);
            purchase = []
            sessionStorage.setItem('purchase', JSON.stringify(purchase));
        }
    </script>
@endsection

