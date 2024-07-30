@extends('layout.vendor')
@section('style')
    <link href="{{ url('/assets') }}/libs/dropzone/dropzone.min.css" rel="stylesheet" type="text/css" />
    <link href="{{ url('/assets') }}/libs/dropify/dropify.min.css" rel="stylesheet" type="text/css" />
@endsection
@section('section')
    <x-bread stitle="Promotions" route="user.shop.promotions.index" :title="$title"/>

    <form action="{{route('user.shop.promotions.update', $promotion->id)}}" method="post">
        @csrf
        <input type="hidden" name="_method" value="put">
        <div class="row">
            <div class="col-lg-6">
                <div class="card-box">
                    <h5 class="text-uppercase bg-light p-2 mt-0 mb-3">@lang("general.General")</h5>

                    <div class="form-group mb-3">
                        <label for="product-name">@lang("vendor/shop/purchase.index.Promotion Name")</label>
                        <input type="text" id="product-name" value="{{ old('name') ? old('name') : $promotion->name }}" name="name" class="form-control" placeholder="e.g : Apple iMac">
                    </div>

                    <div class="form-group mb-3">
                        <label for="product-description">@lang("general.Please enter description")</label>
                        <textarea class="form-control" name="description" id="product-description" rows="5" placeholder="@lang('general.Please enter description')">{{ old('description') ? old('description') : $promotion->description }}</textarea>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card-box">
                    <h5 class="text-uppercase mt-0 mb-3 bg-light p-2">@lang("general.Pricing")</h5>
                    <div id="pricing"></div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="text-center mb-3">
                    <a href="{{ route('user.shop.promotions.index') }}" type="button" class="btn w-sm btn-light waves-effect">@lang("general.Cancel")</a>
                    <button type="submit" class="btn w-sm btn-success waves-effect waves-light">@lang("general.Update")</button>
                </div>
            </div>
        </div>
    </form>
@endsection

@section('script')
<script src="{{ url('/assets') }}/libs/dropzone/dropzone.min.js"></script>
<script src="{{ url('/assets') }}/libs/dropify/dropify.min.js"></script>
<script src="{{ url('/assets') }}/js/pages/form-fileuploads.init.js"></script>
<script>
   $(document).ready(function() {
            
            generateSubmissionToken();
    });

    function generateSubmissionToken() {
        const token = '_' + Math.random().toString(36).substr(2, 9);
        document.getElementById('submission_token').value = token;
    }

    function disableSubmitButton() {
        if (!isFormSubmitted) {
            isFormSubmitted = true;
            const submitButton = document.getElementById('submit');
            submitButton.disabled = true;
            submitButton.innerHTML = 'Processing...';
            submitButton.closest('form').submit();
        }
    }
        let promo = @json($promotion);
        let promotion = {
            promotion: promo.percentage,
            amount: promo.amount
        };
        sessionStorage.setItem('promotion', JSON.stringify(promotion));
        refresh()
        function refresh() {
        
        let promotion = JSON.parse(sessionStorage.getItem('promotion'));
        

        let startDate = '{{ old('start_date') ?? \Carbon\Carbon::parse($promotion->start_date)->format("Y-m-d") }}';
        let endDate = '{{ old('end_date') ?? \Carbon\Carbon::parse($promotion->end_date)->format("Y-m-d") }}';

        let html = '<div class="form-group mb-3">'+
                        '<label for="product-description">Promotion Percentage</label>'+
                        '<input onchange="promotionChange(this.value)" class="form-control" value="'+promotion.promotion+'" min="1" max="100" type="number" name="percentage" id="min-product" placeholder="% to reduce from Product">'+
                    '</div>'+
                    '<div class="form-group mb-3">'+
                        '<label for="product-description">Promotion Amount</label>'+
                        '<input onchange="amountChange(this.value)" class="form-control" value="'+promotion.amount+'" min="1" type="number" name="amount" id="amount" placeholder="Amount to reduce from Product">'+
                    '</div>'+
                    '<div class="form-group mb-3">'+
                        '<label for="product-description">@lang("general.Start Date")</label>'+
                        '<input type="date" name="start_date" value="'+startDate+'" id="basic-datepicker" class="form-control" placeholder="yyyy-mm-dd">'+
                    '</div>'+
                    '<div class="form-group mb-3">'+
                        '<label for="product-description">@lang("general.End Date")</label>'+
                        '<input type="date" name="end_date" value="'+endDate+'" id="basic-datepicker" class="form-control" placeholder="yyyy-mm-dd">'+
                    '</div>';

        $('#pricing').html(html);
    }

    function promotionChange(value) {
        let promotion = JSON.parse(sessionStorage.getItem('promotion'));
        promotion.promotion = value;
        promotion.amount = "";
        sessionStorage.setItem('promotion', JSON.stringify(promotion));
        refresh();
    }

    function amountChange(value) {
        let promotion = JSON.parse(sessionStorage.getItem('promotion'));
        promotion.amount = value;
        promotion.promotion = "";
        sessionStorage.setItem('promotion', JSON.stringify(promotion));
        refresh();
    }
</script>
@endsection
