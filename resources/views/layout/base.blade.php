<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Financial Master</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <link rel="shortcut icon" href="{{ url('public/image/favicon.png') }}">

        <link href="{{ url('public/assets') }}/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="{{ url('public/assets') }}/css/icons.min.css" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" href="{{ url('public/assets')}}/libs/toastr/toastr.min.css">
        <link href="{{ url('public/assets') }}/css/app.min.css" rel="stylesheet" type="text/css" />

        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
        <script type="text/javascript" src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-show-password/1.0.3/bootstrap-show-password.min.js"></script>
    </head>
    @yield('body')
</html>
