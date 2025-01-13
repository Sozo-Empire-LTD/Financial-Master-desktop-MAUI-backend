@extends('layout.vendor')
@section('style')
    <link href="{{ url('/assets') }}/libs/custombox/custombox.min.css" rel="stylesheet">
    
@endsection
@section('section')
    <x-bread stitle="Categories" route="user.shop.categories.index" :title="$title" />

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="filter mb-3">
                        <div class="d-flex justify-content-md-between justify-content-end mb-3">
                            <div class="d-none d-md-flex">
                                <button class="btn btn-outline-danger btn-sm btn-rounded waves-effect mr-2"
                                    title="Filter results" type="button" data-toggle="collapse"
                                    data-target="#collapseFilter" aria-expanded="false" aria-controls="collapseFilter">
                                    <i class="fa fa-search"></i>
                                </button>
                                <div class="dropdown">
                                    <button class="btn btn-outline-danger px-2 btn-sm" id="resultCount"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        {{ $search['limit'] ?: 20 }} <i class=" ml-2 fa fa-angle-down"></i></button>
                                    <div class="dropdown-menu w-25" aria-labelledby="resultCount">
                                        <a class="dropdown-item"
                                            href="{{ route('user.shop.categories.index', ['q' => $search['q'], 'type' => $search['type'], 'limit' => 10]) }}">10</a>
                                        <a class="dropdown-item"
                                            href="{{ route('user.shop.categories.index', ['q' => $search['q'], 'type' => $search['type'], 'limit' => 20]) }}">20</a>
                                        <a class="dropdown-item"
                                            href="{{ route('user.shop.categories.index', ['q' => $search['q'], 'type' => $search['type'], 'limit' => 50]) }}">50</a>
                                        <a class="dropdown-item"
                                            href="{{ route('user.shop.categories.index', ['q' => $search['q'], 'type' => $search['type'], 'limit' => 100]) }}">100</a>
                                    </div>
                                </div>
                            </div>

                            <div class="  d-flex flex-nowrap align-items-center">
                                <small>page {{ $categories->currentPage() }} of {{ $categories->lastPage() }} result</small>
                                @if (\Auth::user()->hasPermissionTo(get_b(), 'create_categories'))
                                
                                    <div class="text-lg-right">
                                    <a href="#import" data-animation="fadein" data-plugin="custommodal"
                                        data-overlaycolor="#38414a" class="btn btn-success waves-effect m-1 waves-light"
                                        title="Import categories">
                                        <i class="mdi mdi-import mr-1"></i> @lang('general.Import')</a>

                                    <a href="{{ route('user.shop.export_categories', [
                                        'q' => $search['q'] ?? '',
                                        'limit' => $search['limit' == 100] ?? '',
                                        'type' => $search['type']
                                    ]) }}"
                                        class="btn btn-primary waves-effect m-1 waves-light" title="Export categories">
                                        <i class="mdi mdi-export mr-1"></i> @lang('general.Export')
                                    </a>
                                        <a type="button"
                                            href="{{ route('user.shop.categories.create') }}?type={{ request('type') }}"
                                            class="btn btn-danger waves-effect waves-light ml-2"><i
                                                class="mdi mdi-basket mr-1"></i> @lang('general.Add Category')</a>
                                    </div>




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
                            </div>
                        </div>

                        <div class="collapse {{ $search['q'] ? 'show' : '' }}" id="collapseFilter">
                            <form action="{{ route('user.shop.categories.index') }}">
                                <input type="hidden" name="limit" value="{{ $search['limit'] }}">
                                <div class="row">
                                    <div class="col-md-4">
                                        <input type="text" name="q" value="{{ $search['q'] }}"
                                            class="form-control" placeholder="@lang('general.Type here to search')...">
                                    </div>

                                    <div class="col-md-3">
                                        <select class="custom-select" name="type" id="status-select">
                                            <option {{ $search['type'] == 'income' ? 'selected' : '' }} value="income">
                                                @lang('general.Income Category')</option>
                                            <option {{ $search['type'] == 'expense' ? 'selected' : '' }} value="expense">
                                                @lang('general.Expenses Category')</option>
                                            <option {{ $search['type'] == 'product' ? 'selected' : '' }} value="product">
                                                @lang('general.Product Category')</option>
                                            <option {{ $search['type'] == 'service' ? 'selected' : '' }} value="service">
                                                @lang('general.Service Categories')</option>
                                            <option {{ $search['type'] == 'location' ? 'selected' : '' }} value="location">
                                                @lang('general.Location Category')</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <select class="custom-select" name="parentcat" id="parent-select">
                                            <option {{ $search['parentcat'] == 'normalcat' ? 'selected' : '' }} value="normalcat">
                                                @lang('general.Normal Category')
                                            </option>
                                            <option {{ $search['parentcat'] == 'parentcat' ? 'selected' : '' }} value="parentcat">
                                                @lang('general.Parent Category')
                                            </option>
                                        </select>
                                    </div>
                                    <div
                                        class="col-md-1 text-right d-flex align-items-end justify-content-end mt-3 mt-md-0">
                                        <button class="btn btn-success btn-sm" type="submit">@lang('general.Filter')</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-centered mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>SN</th>
                                    <th>@lang('general.Category Name')</th>
                                    <th>@lang('general.Parent Category')</th>
                                    <th>@lang('general.Category Type')</th>
                                    {{-- @if (!request('type'))
                                        <th>@lang('general.Categories')</th>
                                    @endif --}}
                                    <th>@lang('general.Description')</th>
                                    {{-- <th>@lang('general.Created by')</th> --}}
                                    <th style="width: 125px;">@lang('general.Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($categories as $k => $category)
                                    <tr>
                                        <td>
                                            {{ $k + 1 }}
                                        </td>
                                        <td><a href="{{ route('user.shop.categories.edit', $category->slug) }}"
                                                class="text-body font-weight-bold">{{ $category->name }}</a> </td>
                                            <td>
                                            {{ $category->supCategories->name ?? 'None' }}
                                        </td>
                                        {{-- @if (!request('type'))
                                            <td>
                                                @foreach ($category->products()->paginate(4) as $product)
                                                    <a href="{{ route('user.shop.products.show', $product->slug) }}"><img
                                                            src="{{ route('image.render', $product->image ? $product->image : '') }}"
                                                            onerror="this.onerror=null; this.src='{{ url('public/') }}/image/product.png'"
                                                            alt="product-img" height="32" /></a>
                                                @endforeach
                                            </td>
                                        @endif --}}
                                        <td>
                                            @if($category->parent == 1)
                                                <b>Parent Category</b>
                                            @else
                                                Normal Category
                                            @endif
                                        </td>
                                      

                                        <td>
                                            {{ $category->description }}
                                        </td>
                                        {{-- <td>
                                            {{ ucwords($category->creator->first_name) }}
                                            {{ ucwords($category->creator->last_name) }}
                                        </td> --}}
                                        <td>
                                            @if (\Auth::user()->hasPermissions(get_b(), 'update_categories', 'delete_categories' && \Auth::user()->isAdmin()))
                                                <a href="{{ route('user.shop.categories.edit', $category->slug) }}"
                                                    class="action-icon text-primary"> <span>Edit</span> <i
                                                        class="mdi mdi-square-edit-outline"></i> </a>
                                            @endif

                                            @if (\Auth::user()->hasPermissions(get_b(), 'delete_categories'))
                                                <button data-toggle="modal" data-target="#modals{{ $category->id }}"
                                                    class="btn btn-outline-light action-icon text-red">
                                                    <span>@lang('general.Delete')</span> <i
                                                        class="mdi mdi-trash-can"></i></button>
                                                <div class="modal fade" id="modals{{ $category->id }}" role="dialog">
                                                    <div class="modal-dialog">

                                                        <!-- Modal content-->
                                                        <div class="modal-content">
                                                            <div class="modal-header d-flex justify-content-between">
                                                                <h4 class="modal-title">@lang('general.Confirm action')</h4>
                                                                <button type="button" class="close"
                                                                    data-dismiss="modal">&times;</button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <p>@lang('general.Are you sure about this ?')</p>
                                                            </div>
                                                            <div class="modal-footer">
                                                                {!! Form::open(['method' => 'DELETE', 'route' => ['user.shop.categories.destroy', $category->slug]]) !!}
                                                                <div class="form-group">
                                                                    {!! Form::submit('Delete', ['class' => 'button btn-primary btn-md']) !!}
                                                                </div>
                                                                {!! Form::close() !!}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                   
                    {{ $categories->links('vendor.pagination.default') }}
                </div> <!-- end card-body-->
            </div> <!-- end card-->
        </div> <!-- end col -->
    </div>
                   
    <!-- end row -->
@endsection
@section('script')
    <script src="{{ url('/assets') }}/libs/custombox/custombox.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/bootstrap-select.min.js"></script>
@endsection