@extends('layout.vendor')

@section('section')
    <x-bread stitle="Report" route="user.shop.categories.index" :title="$title" />

 
@endsection

@section('script')
    <script>
        let business_ids = {!! json_encode($business) !!};
        $("#business").val(business_ids);

        function print() {
            var printContents = $('#layout').html();
            var w = window.open();
            w.document.write('<html><head>');
            w.document.write('<link rel="stylesheet" href="{{ url("/assets/css/bootstrap.min.css") }}" />');
            w.document.write('<link rel="stylesheet" href="{{ url("/assets/css/app.min.css") }}" />');
            w.document.write('</head><body>');
            w.document.write(printContents);
            w.document.write('</body></html>');
            w.document.close();
            w.focus();
            w.onload = function() {
                w.print();
                w.close();
            };
        }
    </script>
@endsection
