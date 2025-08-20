<!DOCTYPE html>
<html>
<head>
    <title>{{ $product->name }}</title>
    <link rel="stylesheet" href="{{ asset('css/frontend.css') }}">
</head>
<body>
    <h1>{{ $product->name }}</h1>

    @if($product->image)
        <img src="{{ asset('storage/'.$product->image) }}" width="300">
    @endif

    <p>
        <strong>Category:</strong> {{ $product->category->name ?? '-' }}<br>
        <strong>Subcategory:</strong> {{ $product->subcategory->name ?? '-' }}
    </p>

    <p><strong>Price:</strong> ₹{{ number_format($product->price,2) }}</p>
    <p><strong>Description:</strong> {{ $product->description }}</p>

    <a href="{{ route('products.index') }}" class="btn">Back to Products</a>
</body>
</html>
