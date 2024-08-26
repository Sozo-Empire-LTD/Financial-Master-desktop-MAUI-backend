@extends('layout.vendor')

@section('section')
<div class="container">
    <h4>Similar Product Found</h4>
    <p>A product with a name similar to "{{ $newProductData['name'] }}" already exists in the system.</p>
    <p>Existing Product: {{ $similarProduct->name }}</p>
    <p>Similarity: {{ $similarityPercentage }}%</p>
    <p>Do you still want to create the new product?</p>

    <form method="POST" action="{{ route('product.handleConfirmprod') }}">
        @csrf
        <button type="submit" name="action" value="proceed" class="btn btn-success">Proceed</button>
        <a href="{{ route('user.shop.products.index') }}" class="btn btn-danger">Cancel</a>
    </form>
</div>
@endsection
