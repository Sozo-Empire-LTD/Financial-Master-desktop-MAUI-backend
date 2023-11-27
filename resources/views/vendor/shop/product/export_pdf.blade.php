<!DOCTYPE html>
<html>

<head>
    <title>Product Export</title>
    <style>
        /* Add any necessary styles for your PDF export */
    </style>
</head>

<body>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>QR Code</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $counter => $product)
                <tr>
                    <td>{{ $counter + 1 }}</td>
                    <td>{{ $product->name }}</td>
                    <td><img src="data:image/png;base64,{{ base64_encode(QrCode::format('png')->size(100)->generate($product->name)) }}"
                            alt="QR Code"></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
