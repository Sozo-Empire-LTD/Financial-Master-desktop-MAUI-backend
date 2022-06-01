@extends('layout.vendor')
@section('section')
    <x-bread stitle="Business" route="user.select" title=""/>

   @if(isset($business))
       @if($business->status != 'active')
           <div class="row">
               <div class="col-12">
                   <div class="card card-body">
                       <h5 class="card-title">@lang("vendor/shop/activate.Business") {{$business->status == 'pending'?'is still under review by admin ': "Suspended"}}</h5>
                       <p class="card-text">
                           @lang("vendor/shop/activate.Be patient our team will review your business as soon as possible and activate. you can work with other businesses you belong to")
                       </p>
                       <a href="{{route('user.select')}}" class="btn btn-primary waves-effect waves-light">@lang("vendor/shop/activate.Other Businesses")</a>
                   </div>
               </div> <!-- end col -->
           </div>
       @else
           <div class="row">
               <div class="col-12">
                   <div class="card card-body">
                       <h5 class="card-title">@lang("vendor/shop/activate.Account Suspended")</h5>
                       <p class="card-text">
                           @lang("vendor/shop/activate.You have being suspended from business_name , You can no longer perform any action.", ['name' => $business->name])<br>
                           @lang("vendor/shop/activate.Contact Business administrator to revoke this suspension")
                       </p>
                       <a href="{{route('user.select')}}" class="btn btn-danger waves-effect waves-light">@lang("vendor/shop/activate.Other Businesses")</a>
                   </div>
               </div> <!-- end col -->
           </div>
       @endif

   @else
   <div class="row">
       <div class="col-12">
           <div class="card card-body">

               <p class="card-text">
                   @lang("vendor/shop/activate.Be patient our team will review your business as soon as possible and activate. you can work with other businesses you belong to")
               </p>
               <a href="{{route('user.select')}}" class="btn btn-primary waves-effect waves-light">@lang("vendor/shop/activate.Other Businesses")</a>
           </div>
       </div> <!-- end col -->
   </div>
   @endif
@endsection
