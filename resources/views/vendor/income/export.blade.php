@extends('layout.vendor')
@section('section')
    <x-bread stitle="Home" route="user.dashboard" :title="$title" />

    <form method="post" action="">
        @csrf
        <div class="d-flex justify-content-between">
            <h4 class="header-title mb-3">@lang('general.Select income to export')</h4>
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
                        <th>@lang('general.Category')</th>
                        <th>@lang('general.Title')</th>
                        <th>@lang('general.Amount')</th>
                        <th>@lang('general.Comment')</th>
                        <th>@lang('general.Actual Date')</th>
                        <th>@lang('general.Inserted Date')</th>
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
                    @php
                        $total = 0;
                    @endphp
                    @foreach ($incomes as $k => $income)
                        <tr>
                            <td>
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" value="{{ $income->id }}" class="custom-control-input toggle "
                                        id="{{ $income->slug }}" name="income[]" checked>
                                    <label class="custom-control-label"
                                        for="{{ $income->slug }}">{{ $k + 1 }}</label>
                                </div>
                            </td>
                            <td>
                                {{ $income->category->name }}
                            </td>
                            <td>{{ $income->title }}</td>
                            <td>{{App\Helpers\CurrencyConverter::getCurrencyCode()}} {{ App\Helpers\CurrencyConverter::convert($income->amount) }}</td>
                            @php
                                $total += $income->amount;
                            @endphp
                            <td>{{$income->comment}}</td>
                            <td>{{ $income->created_at->format('d/m/Y') }}</td>
                            <td> <b>{{ $income->updated_at->format('d/m/Y') }}</b>
                            </td>
                        </tr>
                    @endforeach

                    <tr>
                        <th></th>
                        <th>@lang('general.Total')</th>
                        <th></th>
                        <th></th>

                        {{--                                <th>Payment Status</th> --}}
                        <th>{{App\Helpers\CurrencyConverter::getCurrencyCode()}} {{ App\Helpers\CurrencyConverter::convert($total) }}</th>
                        <th style="width: 125px;"></th>
                    </tr>


                </tbody>

            </table>
        </div>
    </form>
@endsection
@section('extrascript')
    $('#select-all').click(function(event) {
    var $that = $(this);
    $('.toggle').each(function() {
    this.checked = $that.is(':checked');
    });
    });
@endsection
