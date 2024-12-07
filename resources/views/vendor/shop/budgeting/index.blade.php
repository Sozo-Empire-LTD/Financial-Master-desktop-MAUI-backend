@extends('layout.vendor')
@section('style')
    <link href="{{ url('/assets') }}/libs/custombox/custombox.min.css" rel="stylesheet">
@endsection
@section('section')
    <x-bread stitle="Budgeting" route="user.shop.budgeting.index" :title="$title" />

    <div class="row">

        <div class="col-xl-12 order-xl-2 order-1x">
            <div class="card-box">
                <h4 class="header-title mb-3">Recent Budgeting</h4>
                <div class="filter">
                    <div class="row">
                        <div class="col-md-3 col-sm-12 mb-1 mt-1">
                            <div class="d-flex">
                                <button class="btn btn-outline-danger btn-sm btn-rounded waves-effect mr-2 forth"
                                    title="Filter results" type="button" data-toggle="collapse"
                                    data-target="#collapseFilter" aria-expanded="false" aria-controls="collapseFilter">
                                    <i class="mdi mdi-filter"></i>
                                </button>
                                <div class="dropdown firth">
                                    <button class="btn btn-outline-danger px-2 btn-sm" id="resultCount"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        {{ $search['limit'] ?: 20 }} <i class=" ml-2 fa fa-angle-down"></i>
                                    </button>
                                    <div class="dropdown-menu w-25 forth" aria-labelledby="resultCount">
                                        <a class="dropdown-item"
                                        href="{{ route('user.shop.budgeting.index', ['q' => $search['q'], 'limit' => 10, 'category' => $search['category'], 'year' => $search['year'], 'type' => $search['type']]) }}">10</a>
                                        <a class="dropdown-item"
                                        href="{{ route('user.shop.budgeting.index', ['q' => $search['q'], 'limit' => 20, 'category' => $search['category'], 'year' => $search['year'], 'type' => $search['type']]) }}">20</a>
                                        <a class="dropdown-item"
                                        href="{{ route('user.shop.budgeting.index', ['q' => $search['q'], 'limit' => 50, 'category' => $search['category'], 'year' => $search['year'], 'type' => $search['type']]) }}">50</a>
                                        <a class="dropdown-item"
                                        href="{{ route('user.shop.budgeting.index', ['q' => $search['q'], 'limit' => 100, 'category' => $search['category'], 'year' => $search['year'], 'type' => $search['type']]) }}">100</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-9 col-sm-12 mb-1">
                            <div class=" align-items-center">
                                <small>@lang('general.page') {{ $budgets->currentPage() }} of {{ $budgets->lastPage() }}
                                    @lang('general.result')</small>



                                <a type="button" href="{{ route('user.shop.budgeting.create') }}"
                                    class="btn btn-danger waves-effect waves-light ml-2 first"><i
                                        class="mdi mdi-plus-circle mr-1"></i>
                                    Record Budget </a>
                                

                                <button type="button" onclick="print()" title="Print Budgets"
                                    class="btn btn-light btn-md m-1 last">@lang('general.Print')</button>


                            </div>
                        </div>
                    </div>


                    <div class="collapse {{ $search['q'] ? 'show' : '' }}" id="collapseFilter">
                <form action="{{ route('user.shop.budgeting.index') }}">
                    <input type="hidden" name="limit" value="{{ $search['limit'] }}">
                    <div class="row mt-3">

                        <div class="m-1 form-group col-md-2">
                            <select class="form-control" id="type-select" name="type">
                                <option value="income" {{ $search['type'] == 'income' ? 'selected' : '' }}>Income</option>
                                <option value="expense" {{ $search['type'] == 'expense' ? 'selected' : '' }}>Expense</option>
                            </select>
                        </div>

                        <div class="m-1 form-group">
                            <select class="form-control" name="category" id="category-select">
                                @foreach (\App\Business::find(get_b())->i_norm_categories as $incomeCat)
                                    <option value="{{ $incomeCat->id }}" {{ $incomeCat->id == $search['category'] ? 'selected' : '' }}>{{ $incomeCat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <input type="text" name="q" value="{{ $search['q'] }}" class="form-control m-1 w-100"
                                   placeholder="@lang('general.Type here to search')...">
                        </div>

                        <div class="form-group col-md-2 m-1">
                            <select name="year" id="year" class="form-control">
                                <option selected disabled>Select Year</option>
                                @for ($year = \Carbon\Carbon::now()->year; $year >= 1900; $year--)
                                    <option value="{{ $year }}" {{ $year == $search['year'] ? 'selected' : '' }}>{{ $year }}</option>
                                @endfor
                            </select>
                        </div>

                        <div class="col-md-2 text-right d-flex align-items-start mb-4 mt-md-0">
                            <button class="btn btn-danger btn-md m-1 third" type="submit">@lang('general.Filter')</button>
                        </div>
                    </div>
                </form>
            </div>


                </div>



                <div id="layout" class="table-responsive">
                    <table class="table table-centered mb-0">
                        <thead class="thead-dark">
                            <tr>
                                <th>SN</th>
                                    <th class="second-col">@lang('general.Type')</th>
                                    <th>@lang('general.Budget Group')</th>
                                    <th>@lang('general.Name') </th>
                                    <th>@lang('general.Budget Code') </th>
                                    <th>@lang('general.Year')</th>
                                    <th>@lang('general.Description')</th>               
                                    <th>@lang('general.Budget')({{ App\Helpers\CurrencyConverter::getCurrencyCode() }})</th>   
                                    <th>@lang('general.Created At')</th>                           
                                    <th style="width: 125px;">@lang('general.Action')</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $total = 0;
                            @endphp
                            @foreach ($budgets as $k => $budget)
                                <tr>
                                    <td>
                                        {{ $k + 1 }}
                                    </td>
                                  
                                    <td>
                                        {{ $budget->budget_type }}
                                    </td>
                      
                                    <td>{{  $budget->budgetGroup ? $budget->budgetGroup->name : "None"  }}</td>
                                    <td>{{ $budget->category ? $budget->category->name : "None" }}</td>
                                   
                                    <td>
                                        {{ $budget->budget_code }}
                                    </td>
                                    
                                    <td>
                                        {{ $budget->year }}
                                    </td>
                                   
                                   
                                    <td>
                                        {{ $budget->description }}
                                    </td>
                                    @php
                                        $total += $budget->budget;
                                    @endphp
                                    <td>{{ App\Helpers\CurrencyConverter::convert($budget->budget) }}</td>
                                    <td>
                                        {{ $budget->created_at->format('d-m-Y') }}
                                    </td>
                                    <td>
                                        @if (\Auth::user()->hasPermissions(get_b(), 'delete_income'))
                                            <button data-toggle="modal" data-target="#modals{{ $budget->id }}"
                                                class="btn btn-outline-light action-icon text-red">
                                                <span>@lang('general.Delete')</span> <i class="mdi mdi-trash-can"></i>
                                            </button>
                                        @endif
                                        <div class="modal fade" id="modals{{ $budget->id }}" role="dialog">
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
                                                    {!! Form::open(['method' => 'DELETE', 'route' => ['user.shop.budgeting.show', $budget->slug]]) !!}
                                                        <div class="form-group">
                                                            {!! Form::submit('Delete', ['class' => 'button btn-primary btn-md']) !!}
                                                        </div>
                                                        {!! Form::close() !!}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                       

                                   
                                        @if (\Auth::user()->hasPermissions(get_b(), 'delete_income'))
                                            <button data-toggle="modal" data-target="#editModal{{ $budget->id }}" class="btn btn-outline-light action-icon text-primary">
                                                <span>@lang('general.Edit')</span> <i class="mdi mdi-pencil"></i>
                                            </button>
                                        @endif
                                    </td>


                                </tr>
                            @endforeach
                            <tr>
                                <th></th>
                                <th>@lang('general.Total')</th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                
                                {{-- <th>Payment Status</th> --}}
                                <th>{{ App\Helpers\CurrencyConverter::getCurrencyCode() }} {{ $total }}</th>
                                <th></th>
                                <th></th>
                                <th></th>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div> <!-- end card-box-->
    </div> <!-- end col -->
    @if(isset($budget))
    <div class="modal fade" id="editModal{{ $budget->id }}" tabindex="-1" role="dialog" aria-labelledby="editModalLabel{{ $budget->id }}" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel{{ $budget->id }}">Edit Budget</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="POST" action="{{ route('user.shop.budgeting.update', $budget->slug) }}">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <!-- Type selection -->
                        <!-- <div class="form-group">
                            <label for="budget_type">{{ __('general.Type') }}</label>
                            <select class="form-control" id="budget_type" name="budget_type" required>
                                <option value="income" {{ $budget->budget_type == 'income' ? 'selected' : '' }}>Income</option>
                                <option value="expense" {{ $budget->budget_type == 'expense' ? 'selected' : '' }}>Expense</option>
                            </select>
                        </div> -->

                        <!-- Parent Category selection -->
                        <div class="form-group">
                            <label for="parent_category">{{ __('general.Budget Group') }}</label>
                            <select class="form-control" name="parent_category" id="parent_category">
                                @foreach (\App\Business::find(get_b())->i_parent_categories as $parentCategory)
                                    <option value="{{ $parentCategory->id }}" {{ $budget->parent_category_id == $parentCategory->id ? 'selected' : '' }}>{{ $parentCategory->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Category selection -->
                        <div class="form-group">
                            <label for="category">{{ __('general.Budget Name') }}</label>
                            <select class="form-control" name="category" id="category">
                                @foreach (\App\Business::find(get_b())->i_norm_categories as $category)
                                    <option value="{{ $category->id }}" {{ $budget->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Year selection -->
                        <div class="form-group">
                            <label for="year">{{ __('general.Select Year') }}</label>
                            <select class="form-control" id="year" name="year">
                                @foreach(range(date('Y'), 1900) as $year)
                                    <option value="{{ $year }}" {{ $budget->year == $year ? 'selected' : '' }}>{{ $year }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Budget Code and Description fields -->
                        <div class="form-group">
                            <label for="budget_code">{{ __('general.Budget Code') }}</label>
                            <input type="text" class="form-control" id="budget_code" name="budget_code" value="{{ $budget->budget_code }}" required>
                        </div>

                        <div class="form-group">
                            <label for="description">{{ __('general.Description') }}</label>
                            <textarea class="form-control" id="description" name="description" required>{{ $budget->description }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="budget">{{ __('general.Budget') }}</label>
                            <input type="number" class="form-control" id="budget" name="budget" value="{{ $budget->budget }}" required>
                        </div>

                        <!-- Add other fields as necessary -->

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">@lang('general.Close')</button>
                        <button type="submit" class="btn btn-primary">@lang('general.Save')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif




    <div class="d-none">
        <div id="print" class="table-responsive print-content">
            <table style="font-size: 35px; font-family: monospace;" class="table table-centered mb-0">
                <thead class="thead-dark">
                    <tr>
                        <th>SN</th>
                        <th>@lang('general.Category')</th>
                        <th>@lang('general.Title')</th>
                        <th>@lang('general.Amount')</th>
                        <th>@lang('general.Actual Date')</th>
                        <th>@lang('general.Inserted Date')</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $total = 0;
                    @endphp
                    @foreach ($budgets as $k => $budget)
                        <tr>
                            <td>
                                {{ $k + 1 }}
                            </td>
                            <td>{{ $budget->category ? $budget->category->name : "None" }}</td>

                            <td>{{ $budget->title }}</td>
                            @php
                                $total += $budget->amount;
                            @endphp

                            <td>
                                {{ $budget->created_at->format('d/m/Y') }}
                            </td>
                            <td>
                                {{ $budget->updated_at->format('d/m/Y') }}
                            </td>
                            <td>{{ App\Helpers\CurrencyConverter::convert($budget->amount) }}</td>

                        </tr>
                    @endforeach
                    <tr>
                        <th></th>
                        <th>@lang('general.Total')</th>
                        <th></th>
                        <th></th>
                        <th style="float: right;">{{ App\Helpers\CurrencyConverter::getCurrencyCode() }}</th>

                        <th> {{ App\Helpers\CurrencyConverter::convert($total) }}</th>

                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    

    <div class="row">
        <div class="col-12">
            {{ $budgets->withPath(url()->full())->links('vendor.pagination.default') }}
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/intro.js/7.2.0/intro.min.js"></script>

    <!-- @if ($onboardStatus == 0)
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var intro = introJs().setOptions({
                    steps: [{
                            title: '@lang('onboarding.Welcome to the income page')',
                            intro: '@lang('onboarding.Follow the steps provided to know how to better handle this page')'
                        },
                        {
                            element: document.querySelector('.first'),
                            title: '@lang('onboarding.Record new income')',
                            intro: '@lang('onboarding.You can create new income here, click the button to create a new income')'
                        },
                        {
                            element: document.querySelector('.second'),
                            title: '@lang('onboarding.Import new income')',
                            intro: '@lang('onboarding.You can import new income here')'
                        },
                        {
                            element: document.querySelector('.third'),
                            title: '@lang('onboarding.Export new income')',
                            intro: '@lang('onboarding.You can export income records here')'
                        },
                        {
                            element: document.querySelector('.firth'),
                            title: '@lang('onboarding.Select income range')',
                            intro: '@lang('Set income range for filtering')'
                        },
                        {
                            element: document.querySelector('.forth'),
                            title: '@lang('onboarding.Filter income')',
                            intro: '@lang('onboarding.You can view your income for a choosen date range')'
                        },
                        {
                            element: document.querySelector('.last'),
                            title: '@lang('onboarding.Print income')',
                            intro: '@lang('onboarding.You can print this income page by clicking on this button')'
                        },
                        {
                            intro: '<div class="custom-step"><h3>@lang('onboarding.Do not show again')</h3><p>@lang('onboarding.Would you like to skip the tour in the future?')</p><div><button class="introjs-button do-not-show">@lang('onboarding.Yes')</button><button class="introjs-button">@lang('onboarding.No')</button></div></div>',
                        }

                    ],
                    exitOnOverlayClick: false,
                    showCloseButton: false,
                    showProgress: true,
                    showSkipButton: true,
                })
                var dontShow = false
                document.addEventListener('click', function(event) {
                    if (event.target.classList.contains('do-not-show')) {
                        // perform action
                        dontShow = true;
                    }
                });
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                intro.oncomplete(function() {
                    console.log(dontShow)
                    dntShow = dontShow
                    const endOnboarding = {
                        dontShow: dntShow,
                        type: 'income'
                    }
                    const url = './income-onboarding';
                    fetch(url, {
                        method: "POST",
                        headers: {

                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify(endOnboarding),
                    });

                });

                intro.start();
            })
        </script>
    @endif -->
@endsection

@section('script')
    <script src="{{ url('/assets') }}/libs/custombox/custombox.min.js"></script>
    <script>
        function print() {
            var printContents = $('#print').html();
            var thisYear = new Date().getFullYear();
            var copyrightText = '<div style="font-size: 50px;">&copy; ' + thisYear +
                ' Sozo Empire Ltd. All Rights Reserved.</div>';

            w = window.open();
            w.document.write('<html><head>');
            w.document.write(
                '<link rel="stylesheet" href="{{ url('/assets') }}/css/bootstrap.min.css" type="text/css" />');
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/app.min.css" type="text/css" />');
            w.document.write('<link rel="stylesheet" href="{{ url('/assets') }}/css/xeus.css" type="text/css" />');
            w.document.write('<style> .btn,a,button{ display: none} </style>');
            w.document.write('</head><body>');
            w.document.write('<div class="clearfix">' +
                '                    <div class="float-left">' +

                '                    </div>' +
                '                    <div class="float-right">' +
                '                        <h4 class="m-0 d-print-none">Budget Invoice</h4>' +
                '                    </div>' +
                '                </div>' +
                '               <div class="row">' +
                '                    <div class="col-md-4">' +
                '                        <div class="mt-3">' +
                '                            <p><b>Shop Name: {{ \App\Business::find(get_b())->name }}</b></p>' +
                '                            <p><b>Shop Address: {{ \App\Business::find(get_b())->address }}</b></p>' +
                '                            <p><b>Shop Phone: {{ \App\Business::find(get_b())->phone }}</b></p>' +
                '                            <p><b>Printed Date: {{ \Carbon\Carbon::now()->format('d M Y') }}</b></p>' +
                '                        </div>' +
                '' +
                '                    </div><!-- end col -->')
            {{--            w.document.write('<h2 class="mt-4">{{$title}}</h2>'); --}}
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
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const typeSelect = document.getElementById('type-select');
            const categorySelect = document.getElementById('category-select');

            typeSelect.addEventListener('change', function () {
                const selectedType = this.value;
                let categories = [];

                if (selectedType === 'income') {
                    categories = @json(\App\Business::find(get_b())->i_norm_categories);
                } else if (selectedType === 'expense') {
                    categories = @json(\App\Business::find(get_b())->x_norm_categories);
                }

                // Clear and populate the category dropdown
                categorySelect.innerHTML = '<option selected disabled>None</option>';
                categories.forEach(category => {
                    const option = document.createElement('option');
                    option.value = category.id;
                    option.textContent = category.name;
                    categorySelect.appendChild(option);
                });
            });
        });
    </script>
     <script>
    document.addEventListener('DOMContentLoaded', function () {
        const typeSelect = document.getElementById('type-select');
        const parentCategorySelect = document.getElementById('parent-category-select');
        const categorySelect = document.getElementById('category-select');

        typeSelect.addEventListener('change', function () {
            const selectedType = this.value;
            let parentCategories = [];
            let categories = [];

            if (selectedType === 'income') {
                parentCategories = @json(\App\Business::find(get_b())->i_parent_categories);
                categories = @json(\App\Business::find(get_b())->i_norm_categories);
            } else if (selectedType === 'expense') {
                parentCategories = @json(\App\Business::find(get_b())->x_parent_categories);
                categories = @json(\App\Business::find(get_b())->x_norm_categories);
            }

            // Clear and populate the parent category dropdown
            parentCategorySelect.innerHTML = '<option selected disabled>None</option>';
            parentCategories.forEach(category => {
                const option = document.createElement('option');
                option.value = category.id;
                option.textContent = category.name;
                parentCategorySelect.appendChild(option);
            });

            // Clear and populate the category dropdown
            categorySelect.innerHTML = '<option selected disabled>None</option>';
            categories.forEach(category => {
                const option = document.createElement('option');
                option.value = category.id;
                option.textContent = category.name;
                categorySelect.appendChild(option);
            });
        });
    });
</script>
@endsection
