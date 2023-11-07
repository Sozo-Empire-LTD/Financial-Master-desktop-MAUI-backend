@extends('layout.vendor')
@section('style')
    <link href="{{ url('/assets') }}/libs/dropzone/dropzone.min.css" rel="stylesheet" type="text/css" />
    <link href="{{ url('/assets') }}/libs/dropify/dropify.min.css" rel="stylesheet" type="text/css" />
@endsection
@section('section')
    <x-bread stitle="403 Forbidden" route="custom_403_error" :title="$title ?? ''" />

    <div class="container">
        <div class="align-itmes-center justify-content-center">
            <h1 class="text-center ">You Don't Have Permission to Access this Page. Please Contact Admin.</h1>
        </div>
    </div>
@endsection
