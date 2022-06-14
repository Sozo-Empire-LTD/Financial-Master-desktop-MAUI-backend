
@extends('layout.vendor')
@section('style')
    <link href="{{ url('/assets') }}/libs/custombox/custombox.min.css" rel="stylesheet">
@endsection
@section('section')
    <x-bread stitle="Income" route="user.income.index" :title="$title"/>

    <div class="row">
        <div class="col-xl-12 order-xl-2 order-1x">
            <div class="card-box">
                <div class="d-flex align-items-center mb-2 justify-content-between">
                    <h4 class="header-title mb-3">Recent Income</h4>
                    <a href="#custom-modal" class="btn btn-danger waves-effect waves-light" data-animation="fadein" data-plugin="custommodal" data-overlaycolor="#38414a"><i class="mdi mdi-plus-circle mr-1"></i> Record Income </a>
                </div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead class="thead-dark">
                        <tr>
                            <th>SN</th>
                            <th>@lang("general.Category")</th>
                            <th>Title</th>
                            <th>Amount</th>
                            <th>@lang("general.Actual Date")</th>
                            <th>@lang("general.Inserted Date")</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @php
                            $total = 0;
                        @endphp
                        @foreach($incomes as $k=>$income)
                            <tr>
                                <td>
                                    {{$k+1}}
                                </td>
                                <td>{{$income->category->name}}</td>
                                <td>{{$income->title}}</td>
                                @php
                                    $total += $income->amount;
                                @endphp
                                <td>{{$income->amount}}</td>
                                <td>
                                    {{$income->created_at->format('d/m/Y')}}
                                </td>
                                <td>
                                    {{$income->updated_at->format('d/m/Y')}}
                                </td>
                                <td> <a href="{{route('user.income.show',$income->slug)}}" class="action-icon"> <span>View</span>  <i class="mdi mdi-arrow-right-bold-circle"></i></a>
                                </td>
                            </tr>
                        @endforeach
                        <tr>
                            <th></th>
                            <th>@lang("general.Total")</th>
                            <th></th>
                            <th></th>
                            <th></th>
                            {{--                                <th>Payment Status</th>--}}
                            <th>XAF {{$total}}</th>
                            <th style="width: 125px;"></th>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div> <!-- end card-box-->
    </div> <!-- end col -->


    <div id="custom-modal" class="modal-demo">
        <button type="button" class="close" onclick="Custombox.modal.close();">
            <span>&times;</span><span class="sr-only">@lang("general.Close")</span>
        </button>
        <div class="order-xl-1 order-2x">
            <div class="card-box mb-2">
                <form method="post" action="{{route('user.income.store')}}">
                    @csrf
                    <div class="row">

                        <div class="col-lg-12">

                            <div class="form-group">
                                <label for="example-select">@lang("general.Income Category")</label>
                                <select class="form-control" name="income_category" id="example-select">
                                    <option selected disabled>--Select category--</option>
                                    @foreach(\App\Business::find(get_b())->i_categories as $expenseCat)
                                        <option value="{{$expenseCat->id}}">{{$expenseCat->name}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-12">
                                    <label  class="col-form-label">Title</label>
                                    <input type="text" name="title" class="form-control" placeholder="">
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="phone-number-1" class="col-form-label">Amount</label>
                                    <input type="number" name="amount" class="form-control" id="phone-number-1" placeholder="">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="phoneNumber2" class="col-form-label">@lang("general.Date")</label>
                                    <input type="date"  name="date" id="basic-datepicker" class="form-control" placeholder="yyyy-mm-dd">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="example-textarea">Note/Comment</label>
                                <textarea name="comment" class="form-control" id="example-textarea" rows="5"></textarea>
                            </div>
                        </div>

                        <div class="col-lg-12 col-md-12 text-center">
                            <button type="submit" class="btn btn-primary waves-effect waves-light">@lang("general.Save")</button>
                        </div>
                    </div> <!-- end row-->
                </form>
            </div> <!-- end card-box-->
        </div>
    </div>
@endsection


@section('script')
    <script src="{{ url('/assets') }}/libs/custombox/custombox.min.js"></script>
    <script>

    </script>
@endsection

