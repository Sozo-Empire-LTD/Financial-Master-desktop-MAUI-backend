@extends('layout.vendor')
@section('section')
    <x-bread stitle="Business" route="user.select" title=""/>

   @if(isset($business))
       @if($business->status != 'active')
           <div class="row">
               <div class="col-12">
                   <div class="card card-body">
                       <h5 class="card-title">Business {{$business->status == 'pending'?'is still under review by admin ': "Suspended"}}</h5>
                       <p class="card-text">
                           Be patient our team will review your business as soon as possible and activate. you can work with other businesses you belong to
                       </p>
                       <a href="{{route('user.select')}}" class="btn btn-primary waves-effect waves-light">Other Businesses</a>
                   </div>
               </div> <!-- end col -->
           </div>
       @else
           <div class="row">
               <div class="col-12">
                   <div class="card card-body">
                       <h5 class="card-title">Account Suspended</h5>
                       <p class="card-text">
                           You have being suspended from {{$business->name}} , You can no longer perform any action.<br>
                           Contact Business administrator to revoke this suspension
                       </p>
                       <a href="{{route('user.select')}}" class="btn btn-danger waves-effect waves-light">Other Businesses</a>
                   </div>
               </div> <!-- end col -->
           </div>
       @endif

   @else
   <div class="row">
       <div class="col-12">
           <div class="card card-body">

               <p class="card-text">
                   Be patient our team will review your business as soon as possible and activate. you can work with other businesses you belong to
               </p>
               <a href="{{route('user.select')}}" class="btn btn-primary waves-effect waves-light">Other Businesses</a>
           </div>
       </div> <!-- end col -->
   </div>
   @endif
@endsection
