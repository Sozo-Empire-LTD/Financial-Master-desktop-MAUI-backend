@extends('layout.vendor')

@section('style')
    <link href="{{ url('/assets/libs/custombox/custombox.min.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/css/bootstrap-select.min.css" rel="stylesheet">
@endsection

@section('section')
    <x-bread-crump stitle="Services" route="user.shop.services.index" :title="$title" />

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
                                    {{ $search['limit'] ?? 20 }} <i class="ml-2 fa fa-angle-down"></i>
                                </button>
                                <div class="dropdown-menu w-25" aria-labelledby="resultCount">
                                    @foreach([10, 20, 50, 100] as $limit)
                                        <a class="dropdown-item"
                                           href="{{ route('user.shop.services.index', array_merge(request()->all(), ['limit' => $limit])) }}">
                                           {{ $limit }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-nowrap align-items-center">
                            <small class="mx-2 d-none d-lg-flex">
                                @lang('general.page') {{ $services->currentPage() }} of {{ $services->total() }} @lang('general.result')
                            </small>

                            @if (\Auth::user()->hasPermissionTo(get_b(), 'create_products'))
                                <div class="text-lg-right d-flex flex-nowrap mt-3 mt-lg-0">
                                  
                                    <a href="{{ route('user.shop.services.create') }}"
                                       class="btn btn-danger m-1 waves-effect waves-light" title="Add Service">
                                        <i class="mdi mdi-plus-circle mr-1"></i> @lang('general.Add Service')
                                    </a>
                                    <a href="{{ url('pos/services/restore') }}"
                                       class="btn btn-info m-1 waves-effect waves-light" title="Restore services">
                                        <i class="mdi mdi-plus-circle mr-1"></i> @lang('general.Restore Service')
                                    </a>

                                    <a href="{{ url('pos/services/service_sales') }}"
                                       class="btn btn-blue m-1 waves-effect waves-light" title="Service Sales">
                                       <i class="mdi mdi-plus-circle mr-1"></i> @lang('general.Service Sales')
                                    </a>
                                  

                                    <a href="{{url('pos/services/record')}}"
                                       class="btn btn-blue m-1 waves-effect waves-light" title="Offer a service">
                                        <i class="mdi mdi-plus-circle mr-1"></i> @lang('general.Offer a Service')
                                    </a>
                                 
                                   
                                    
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="collapse {{ request()->hasAny(['q', 'sort', 'location', 'category']) ? 'show' : '' }}" id="collapseFilter">
                        <form action="{{ route('user.shop.services.index') }}">
                            <input type="hidden" name="limit" value="{{ $search['limit'] ?? 20 }}">

                            <div class="row">
                                <!-- Search Query Input -->
                                <div class="col-md-5 mt-3 mt-md-0">
                                    <input type="text" name="q" value="{{ $search['q'] ?? '' }}"
                                           class="form-control m-3" placeholder="@lang('general.Type here to search')...">
                                </div>

                                <!-- Sort Selection -->
                                <div class="col-md-4 mt-3 mr-md-3 mt-md-0">
                                    <select class="selectpicker show-tick border border-4 m-3 rounded" data-style="btn-white text-dark" name="sort">
                                        <option value="all" {{ $search['sort'] === 'all' ? 'selected' : '' }}>@lang('general.Name')</option>
                                        <option value="price" {{ $search['sort'] === 'price' ? 'selected' : '' }}>@lang('general.Price')</option>
                                    </select>
                                </div>

                                <!-- Filter Button -->
                                <div class="col-md-2 text-right d-flex align-items-end">
                                    <button class="btn btn-success btn-sm h-50 m-3" type="submit">@lang('general.Filter')</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Products Grid -->
    <div class="row">
        @foreach ($services as $service)

        @if (\Auth::user()->hasPermissionTo(get_b(), 'update_products'))
                <div class="modal fade" id="modals{{ $service->id }}" role="dialog">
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
                                {!! Form::open(['method' => 'DELETE', 'route' => ['user.shop.services.destroy', $service->slug]]) !!}
                                <div onclick="removeItem({{ $service->id }})" class="form-group">
                                    {!! Form::submit('Delete', ['class' => 'button btn-primary btn-md']) !!}
                                </div>
                                {!! Form::close() !!}
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            @if (\Auth::user()->hasPermissionTo(get_b(), 'update_products'))
                <div class="modal fade" id="modalsTemp{{ $service->id }}" role="dialog">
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

                                <form action="{{ url('pos/services/softDelete/' . $service->slug) }}" method="POST">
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
                            <a href="{{ route('user.shop.services.edit', $service->slug) }}"
                                class="btn btn-success btn-xs waves-effect waves-light"><i class="mdi mdi-pencil"></i>
                                @lang('general.Edit')</a>
                            <a href="{{ route('user.shop.services.show', $service->slug) }}"
                                class="btn btn-primary btn-xs waves-effect waves-light"><i class="mdi mdi-eye"></i>
                                @lang('general.View')</a>
                     

                            @if (\Auth::user()->hasPermissions(get_b(), 'delete_products' && \Auth::user()->isAdmin()))
                                <button data-toggle="modal" data-target="#modalsTemp{{ $service->id }}"
                                    class="btn btn-danger btn-xs waves-effect waves-light text-white"> <i
                                        class="mdi mdi-delete"></i> @lang('general.Soft delete')</button>
                            @endif
                            @if (\Auth::user()->hasPermissions(get_b(), 'delete_products' && \Auth::user()->isAdmin()))
                                <button data-toggle="modal" data-target="#modals{{ $service->id }}"
                                    class="btn btn-danger btn-xs waves-effect waves-light text-white mt-1"> <i
                                        class="mdi mdi-delete"></i> @lang('general.Delete')</button>
                            @endif


                        </div>
                    @endif
                    <div>
                        <img src="{{ route('image.render', $service->image ? $service->image : '') }}"
                            onerror="this.onerror=null; this.src='{{ url('public/') }}/image/product.png'"
                            alt="service-pic" class="img-fluid" />
                    </div>
                    <div class="product-info">
                        <div class="row align-items-center">
                            <div class="col-12">
                                <h5 class=" m-0">{{ $service->name }}</h5>
                            </div>
                            <div class="col-6">
                               <h5 class="m-0">
                               
                            </h5>
                            </div>
                            <div class="col-6">
                                <!-- {{ App\Helpers\CurrencyConverter::getCurrencyCode() }} -->
                               
                                <!-- {{ $service->price }} -->
                                
                            </div>
                        </div> <!-- end row -->
                    </div> <!-- end service info-->
                </div> <!-- end card-box-->
            </div> <!-- end col-->
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="row">
        <div class="col-12">
            {{ $services->links('vendor.pagination.default') }}
        </div>
    </div>

   
  

@endsection

@section('script')
    <script src="{{ url('/assets/libs/custombox/custombox.min.js') }}"></script>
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
