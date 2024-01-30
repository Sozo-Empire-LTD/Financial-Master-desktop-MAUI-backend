@extends('layout.vendor')
@section('section')
    <x-bread stitle="Businesses" route="user.dashboard" :title="$title" />
    <div class="row justify-content-between">
        <div class="col-xl-4">
            <div class="card-box">
                <div class="media mb-3">
                    <img class="d-flex mr-3 rounded-circle avatar-lg" src="{{ route('image.render', $user->photo) }}"
                        alt="Generic placeholder image">
                    <div class="media-body">
                        <h4 class="mt-0 mb-1">{{ $user->first_name }} {{ $user->last_name }}</h4>
                        <x-status :status="$user->b(get_b())->status" />
                        <form method="post" action="">
                            @csrf
                            @if ($user->b(get_b())->status == 'pending' || $user->b(get_b())->status == 'suspended')
                                <input type="hidden" name="action" value="activate">
                                <button class="btn btn-md btn-success border-radius-fix mt-2">@lang('general.Activate')</button>
                            @else
                                <input type="hidden" name="action" value="suspend">
                                <button class="btn btn-md btn-danger border-radius-fix mt-2">@lang('general.Suspend')</button>
                            @endif

                            <a href="{{ route('user.roles.assign', $user->slug) }}"
                                class="btn btn-md btn-primary border-radius-fix mt-2">@lang('general.Change Role')</a>
                        </form>
                    </div>
                </div>
                <div class="">
                    <h4 class="font-13 text-muted text-uppercase mb-1">@lang('general.Gender') :</h4>
                    <p class="mb-3"> {{ $user->gender }}</p>
                    <h4 class="font-13 text-muted text-uppercase mb-1">@lang('general.Email'):</h4>
                    <p class="mb-3"> {{ $user->email }}</p>
                    <h4 class="font-13 text-muted text-uppercase mb-1">@lang('general.Phone') :</h4>
                    <p class="mb-3"> {{ $user->phone }}</p>
                    <h4 class="font-13 text-muted text-uppercase mb-1">@lang('general.Address') :</h4>
                    <p class="mb-3"> {{ $user->address }}</p>
                    <h4 class="font-13 text-muted text-uppercase mb-1">@lang('general.Role') :</h4>
                    <p class="mb-3">{{ $user->bRole(get_b())->role->name }}</p>
                </div>
            </div> <!-- end card-box-->
        </div> <!-- end col -->

        <div class="col-xl-8">
            <div class="card-box">
                <h4 class="header-title mb-3">@lang('general.Transactions')</h4>
                <form class="row justify-content-between flex-lg-nowrap">
                    <div class="col-sm-3 mb-2 m-2">
                        <label for="inputPassword2" class="sr-only">@lang('general.Search')</label>
                        <select class="custom-select w-75" name="type" id="status-select">
                            <option value="0">@lang('general.All Transactions')</option>
                            @foreach (\App\TransactionType::get() as $type)
                                <option {{ $search['type'] == $type->id ? 'selected' : '' }} value="{{ $type->id }}">
                                    {{ $type->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-5 mb-2">
                        <div class="input-group" data-date="01/01/2014" data-date-format="dd/mm/yyyy">
                            <input type="date" placeholder="From..." value="{{ $search['from'] }}"
                                class="form-control m-2 w-25" name="from">
                            <span
                                class="input-group-addon
                                d-flex m-2 align-items-center
                                        justify-content-center">To</span>
                            <input type="date" placeholder="To..." value="{{ $search['to'] }}"
                                class="form-control m-2 w-25" name="to">
                        </div>
                    </div>

                    <div class="col-sm-4 mb-2 d-flex justify-content-between flex-nowrap">
                        <div class="dropdown m-2">
                            <button class="btn btn-outline-danger px-2 btn-md" id="resultCount" data-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false"> {{ $search['limit'] ?: 20 }} <i
                                    class=" ml-2 fa fa-angle-down"></i></button>
                            <div class="dropdown-menu w-25" aria-labelledby="resultCount">
                                <a class="dropdown-item"
                                    href="{{ route('user.view', ['slug' => $user->slug, 'type' => $search['type'], 'from' => $search['from'], 'to' => $search['to'], 'limit' => 10]) }}">10</a>
                                <a class="dropdown-item"
                                    href="{{ route('user.view', ['slug' => $user->slug, 'type' => $search['type'], 'from' => $search['from'], 'to' => $search['to'], 'limit' => 20]) }}">20</a>
                                <a class="dropdown-item"
                                    href="{{ route('user.view', ['slug' => $user->slug, 'type' => $search['type'], 'from' => $search['from'], 'to' => $search['to'], 'limit' => 50]) }}">50</a>
                                <a class="dropdown-item"
                                    href="{{ route('user.view', ['slug' => $user->slug, 'type' => $search['type'], 'from' => $search['from'], 'to' => $search['to'], 'limit' => 100]) }}">100</a>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success waves-effect m-2 mr-5">@lang('general.Get')</button>
                    </div>
                </form>
                <div class="table-responsive">
                    <table class="table table-centered table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="border-top-0">@lang('general.Type')</th>
                                <th class="border-top-0">@lang('general.Date')</th>
                                <th class="border-top-0">@lang('general.Amount')</th>
                                <th class="border-top-0"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $allTransAmount = 0;
                            @endphp
                            @forelse($transactions as $transaction)
                                <tr>
                                    <td>{{ $transaction->type->name }}</td>
                                    <td>{{ $transaction->created_at->format('d/m/Y') }}</td>
                                    <td>{{App\Helpers\CurrencyConverter::convert($transaction->amount)}} {{App\Helpers\CurrencyConverter::getCurrencyCode()}}</td>
                                    <td>
                                        <x-transaction-detail :type="$transaction->type_id" :slug="$transaction->slug" />
                                    </td>
                                </tr>
                                @php
                                    $allTransAmount += $transaction->amount;
                                @endphp

                            @empty
                                <tr>
                                    <td colspan="6" align="center">No Recent Transactions </td>
                                </tr>
                            @endforelse
                            <tr>
                                <th>@lang('general.Total')</th>
                                <th></th>
                                <th>{{App\Helpers\CurrencyConverter::getCurrencyCode()}} <strong>{{App\Helpers\CurrencyConverter::convert($allTransAmount)}}</strong></th>
                                <th style="width: 125px;"></th>
                            </tr>
                        </tbody>

                    </table>
                </div> <!-- end table-responsive -->

                {{ $transactions->withPath(url()->full())->links('vendor.pagination.default') }}
            </div> <!-- end card-box-->
        </div>

    </div>
    <!-- end row -->
@endsection
