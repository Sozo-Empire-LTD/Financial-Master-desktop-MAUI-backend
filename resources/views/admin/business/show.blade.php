@extends('layout.admin')
@section('section')
    <x-bread stitle="Home" route="admin.business.all" title="Businesses" />
    <div class="row">
        <div class="col-xl-6">
            <div class="card-box">
                <div class="media mb-3">
                    <img class="d-flex mr-3 rounded-circle avatar-lg" src="{{ route('image.render', $org->logo) }}"
                        alt=" image">
                    <div class="media-body">
                        <h4 class="mt-0 mb-1">{{ $org->name }}</h4>
                        <p class="text-muted"><i class="mdi mdi-office-building"></i> {{ $org->short_name }}</p>
                        <x-status :status="$org->status" />
                        <form method="post" action="{{ route('admin.business.status.update', $org->slug) }}">
                            @csrf
                            @if ($org->status == 'pending' || $org->status == 'suspended')
                                <input type="hidden" name="action" value="activate">
                                <button class="btn btn-md btn-success border-radius-fix mt-2">@lang('general.Activate')</button>
                            @elseif($org->status == 'deleted')

                            @else
                                <input type="hidden" name="action" value="suspend">
                                <button class="btn btn-md btn-danger border-radius-fix mt-2">@lang('general.Suspend')</button>
                            @endif
                        </form>

                        @csrf
                            @if ($org->deleted_at == null )

                        <button data-toggle="modal" data-target="#modalsTemp{{ $org->id }}"
                                    class="btn btn-danger waves-effect waves-light border-radius-fix mt-2 text-white"> <i
                                        class="mdi mdi-delete"></i> @lang('general.Soft delete')</button>
                            @else
                            <button data-toggle="modal" data-target="#modalsTempA{{ $org->id }}"
                                    class="btn btn-primary waves-effect waves-light border-radius-fix mt-2 text-white"> <i
                                        class="mdi mdi-delete"></i> @lang('general.Restore')</button>
                            @endif
                            <br>
                            <button data-toggle="modal" data-target="#modalsTempB{{ $org->id }}"
                                class="btn btn-primary waves-effect waves-light border-radius-fix mt-2 text-white"> <i
                                    class="mdi mdi-delete"></i> @lang('general.Restore Units')</button>
                        <br>
                        <br>


                        @if(\App\Business::find($org->id)->isShop())
                        <form id="rateChangeForm" action="{{ route('admin.business.rate.update', $org->id) }}" method="post">
                            @csrf
                            @method('POST')
                            <label for="rate_change">Can Change Rate?</label>
                            <select name="rate_change" id="rate_change" onchange="submitRateChangeForm()">
                                <option value="NO" {{ isset($businessallow) && $businessallow->rate_change === 'NO' ? 'selected' : '' }}>NO</option>
                                <option value="YES" {{ isset($businessallow) && $businessallow->rate_change === 'YES' ? 'selected' : '' }}>YES</option>

                            </select>

                        </form>
                        <form id="stockBorrowForm" action="{{ route('admin.business.stockborrow.update', $org->id) }}" method="post">
                            @csrf

                            <label for="split_sales">Can borrow Stock?</label>
                            <select name="stock_borrow" id="stock_borrow" onchange="submitStockBorrowForm()">
                                <option value="NO" {{ isset($businessallow) && $businessallow->stock_borrow === 'NO' ? 'selected' : '' }}>NO</option>
                                <option value="YES" {{ isset($businessallow) && $businessallow->stock_borrow === 'YES' ? 'selected' : '' }}>YES</option>

                            </select>

                        </form>
                        <form id="splitSalesForm" action="{{ route('admin.business.splitsale.update', $org->id) }}" method="post">
                            @csrf

                            <label for="split_sales">Can Split the Sales?</label>
                            <select name="split_sales" id="rate_change" onchange="submitSplitSalesForm()">
                                <option value="NO" {{ isset($businessallow) && $businessallow->split_sales === 'NO' ? 'selected' : '' }}>NO</option>
                                <option value="YES" {{ isset($businessallow) && $businessallow->split_sales === 'YES' ? 'selected' : '' }}>YES</option>

                            </select>

                        </form>
                        @endif
                        <form id="allowCompaniesDebtsForm" action="{{ route('admin.business.allowcomdebts.update', $org->id) }}" method="post">
                            @csrf

                            <label for="allow_companies_debts">Can Access Companies/Debts?</label>
                            <select name="allow_companies_debts" id="allow_debts" onchange="submitAllowCompaniesDebtsForm()">
                                <option value="NO" {{ isset($businessallow) && $businessallow->allow_companies_debts === 'NO' ? 'selected' : '' }}>NO</option>
                                <option value="YES" {{ isset($businessallow) && $businessallow->allow_companies_debts === 'YES' ? 'selected' : '' }}>YES</option>

                            </select>

                        </form>

                        <form id="accountingForm" action="{{ route('admin.business.accounting.update', $org->id) }}" method="post">
                            @csrf

                            <label for="accounting">Can Access Accounting?</label>
                            <select name="accounting" id="allow_accounting" onchange="submitAccountingForm()">
                                <option value="NO" {{ isset($businessallow) && $businessallow->accounting === 'NO' ? 'selected' : '' }}>NO</option>
                                <option value="YES" {{ isset($businessallow) && $businessallow->accounting === 'YES' ? 'selected' : '' }}>YES</option>

                            </select>

                        </form>
                        <form id="useProductUnitForm" action="{{ route('admin.business.useprodunit.update', $org->id) }}" method="post">
                            @csrf

                            <label for="use_product_unit">Can Access Product Unit?</label>
                            <select name="use_product_unit" id="use_product_unit" onchange="submitUseProductUnitForm()">
                                <option value="NO" {{ isset($businessallow) && $businessallow->use_product_unit === 'NO' ? 'selected' : '' }}>NO</option>
                                <option value="YES" {{ isset($businessallow) && $businessallow->use_product_unit === 'YES' ? 'selected' : '' }}>YES</option>

                            </select>

                        </form>
                        <form id="seeReportsForm" action="{{ route('admin.business.reports.update', $org->id) }}" method="post">
                            @csrf

                            <label for="see_reports">Can Access Reports?</label>
                            <select name="see_reports" id="see_reports" onchange="submitseeReportsForm()">
                                <option value="NO" {{ isset($businessallow) && $businessallow->see_reports === 'NO' ? 'selected' : '' }}>NO</option>
                                <option value="YES" {{ isset($businessallow) && $businessallow->see_reports === 'YES' ? 'selected' : '' }}>YES</option>

                            </select>

                        </form>
                        <form id="allowBudgetingForm" action="{{ route('admin.business.allowbudgeting.update', $org->id) }}" method="post">
                            @csrf

                            <label for="allow_budgeting">Can Access Budgeting?</label>
                            <select name="allow_budgeting" id="see_reports" onchange="submitallowBudgetingForm()">
                                <option value="NO" {{ isset($businessallow) && $businessallow->allow_budgeting === 'NO' ? 'selected' : '' }}>NO</option>
                                <option value="YES" {{ isset($businessallow) && $businessallow->allow_budgeting === 'YES' ? 'selected' : '' }}>YES</option>

                            </select>

                        </form>

                    </div>
                </div>

                @if (\Auth::user()->hasPermissionTo(get_b(), 'update_shops'))
                <div class="modal fade" id="modalsTemp{{ $org->id }}" role="dialog">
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

                                <form action="{{ url('pos/softDelete/' . $org->id) }}" method="POST">
                                    @csrf
                                    <button class="button btn-primary btn-md" type="submit">@lang('general.Delete')</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            @if (\Auth::user()->hasPermissionTo(get_b(), 'update_shops'))
                <div class="modal fade" id="modalsTempA{{ $org->id }}" role="dialog">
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

                                <form action="{{ url('pos/softRestore/' . $org->id) }}" method="POST">
                                    @csrf
                                    <button class="button btn-primary btn-md" type="submit">@lang('general.Restore')</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            @if (\Auth::user()->hasPermissionTo(get_b(), 'update_shops'))
                <div class="modal fade" id="modalsTempB{{ $org->id }}" role="dialog">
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

                                <form action="{{ url('pos/unitRestore/' . $org->id) }}" method="POST">
                                    @csrf
                                    <button class="button btn-primary btn-md" type="submit">@lang('general.Restore')</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

                <h5 class="mb-3 mt-4 text-uppercase bg-light p-2"><i class="mdi mdi-home mr-1"></i>@lang('general.Business Info')</h5>
                <div class="">
                    <h4 class="font-13 text-muted text-uppercase">@lang('general.About Organisation') :</h4>
                    <p class="mb-3">
                        {{ $org->about }}
                    </p>

                    <h4 class="font-13 text-muted text-uppercase mb-1">@lang('general.Organisation Type') :</h4>
                    {{--                <p class="mb-3">{{$org->type->name}}</p> --}}

                    <h4 class="font-13 text-muted text-uppercase mb-1">@lang('general.Address') :</h4>
                    <p class="mb-3">{{ $org->address }}</p>

                    <h4 class="font-13 text-muted text-uppercase mb-1">@lang('general.Phone') :</h4>
                    <p class="mb-3">{{ $org->phone }}</p>

                    <h4 class="font-13 text-muted text-uppercase mb-1">@lang('general.Date Added') :</h4>
                    <p class="mb-3"> {{ $org->created_at->format('l d, Y') }}</p>

                    <h4 class="font-13 text-muted text-uppercase mb-1">@lang('general.Date Updated') :</h4>
                    <p class="mb-3"> {{ $org->updated_at->format('l d, Y') }}</p>

                </div>
            </div> <!-- end card-box-->
        </div>
        <div class="col-xl-6">
            <div class="card-box">
                <div class="media mb-3">
                    <img class="d-flex mr-3 rounded-circle avatar-lg" src="{{ route('image.render', $org->owner->photo) }}"
                        alt="Generic placeholder image">
                    <div class="media-body">
                        <h4 class="mt-0 mb-1">{{ $org->owner->first_name }} {{ $org->owner->last_name }}</h4>
                        <p class="text-muted">@lang('general.Business Admin')</p>
                    </div>
                </div>

                <h5 class="mb-3 mt-4 text-uppercase bg-light p-2"><i class="mdi mdi-account-circle mr-1"></i>@lang('general.Business Admin
                    Info')</h5>
                <div class="">

                    <h4 class="font-13 text-muted text-uppercase mb-1">@lang('general.Gender') :</h4>
                    <p class="mb-3"> {{ $org->owner->gender }}</p>

                    <h4 class="font-13 text-muted text-uppercase mb-1">@lang('general.Email') :</h4>
                    <p class="mb-3"> {{ $org->owner->email }}</p>

                    <h4 class="font-13 text-muted text-uppercase mb-1">@lang('general.Phone') :</h4>
                    <p class="mb-3"> {{ $org->owner->phone }}</p>

                    <h4 class="font-13 text-muted text-uppercase mb-1">@lang('general.Address') :</h4>
                    <p class="mb-3"> {{ $org->owner->address }}</p>

                </div>
            </div> <!-- end card-box-->
        </div> <!-- end col -->
        <div class="col-xl-6">
            <div class="card-box">
                <h5 class="mb-3 mt-4 text-uppercase bg-light p-2"><i class="mdi mdi-account-circle mr-1"></i>@lang('general.Update User Per
                    Business')</h5>
                <div class="">
                    <form method="post" action="{{ route('admin.business.update_member') }}"
                        enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="business_id" value="{{ $org->id }}">
                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <label for="phone-number-1" class="col-form-label">@lang('general.User Per Business')</label>
                                <input type="number" name="members" value="{{ old('members', $org->members_limit) }}"
                                    class="form-control" id="members" placeholder="">
                            </div>

                            <div class="col-lg-12 col-md-12 text-center">
                                <button type="submit"
                                    class="btn btn-primary waves-effect waves-light">@lang('general.Update')</button>
                            </div>
                        </div>
                    </form>

                </div>
            </div> <!-- end card-box-->
        </div> <!-- end col -->
        <div class="col-xl-6">
            <div class="card-box">
                <h5 class="mb-3 mt-4 text-uppercase bg-light p-2"><i
                        class="mdi mdi-account-circle mr-1"></i>@lang('code.Update Max Product Per Business')</h5>
                <div class="">
                    <form method="post" action="{{ route('admin.business.update_products') }}"
                        enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="business_id" value="{{ $org->id }}">
                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <label for="phone-number-1" class="col-form-label">@lang('code.Product Per Business')</label>
                                <input type="number" name="max_product"
                                    value="{{ old('max_product', $org->max_product) }}" class="form-control"
                                    id="members" placeholder="">
                            </div>

                            <div class="col-lg-12 col-md-12 text-center">
                                <button type="submit"
                                    class="btn btn-primary waves-effect waves-light">@lang('general.Update')</button>
                            </div>
                        </div>
                    </form>

                </div>
            </div> <!-- end card-box-->
        </div> <!-- end col -->
    </div>
    <!-- end row -->

    <script>
        function submitRateChangeForm() {
            document.getElementById('rateChangeForm').submit();
        }
        function submitSplitSalesForm() {
            document.getElementById('splitSalesForm').submit();
        }
        function submitAllowCompaniesDebtsForm() {
            document.getElementById('allowCompaniesDebtsForm').submit();
        }
        function submitStockBorrowForm() {
            document.getElementById('stockBorrowForm').submit();
        }
        function submitAccountingForm() {
            document.getElementById('accountingForm').submit();
        }

        function submitseeReportsForm() {
            document.getElementById('seeReportsForm').submit();
        }
        function submitUseProductUnitForm() {
            document.getElementById('useProductUnitForm').submit();
        }
        function submitallowBudgetingForm() {
            document.getElementById('allowBudgetingForm').submit();
        }
    </script>
@endsection
