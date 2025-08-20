<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Products</title>
</head>
<body style="font-family:Arial, sans-serif; background:#f4f4f4; padding:20px;">

    <h1 style="text-align:center; margin-bottom:20px;">Products</h1>

    <a href="{{ route('admin.products.create') }}" 
       style="display:inline-block; padding:8px 16px; background:#007bff; color:#fff; border-radius:5px; text-decoration:none; margin-bottom:15px;">
       Add Product
    </a>

    <table style="width:100%; border-collapse:collapse; background:#fff; box-shadow:0 2px 6px rgba(0,0,0,0.1);">
        <thead>
            <tr style="background:#007bff; color:#fff; text-align:left;">
                <th style="padding:10px; border:1px solid #ddd;">Name</th>
                <th style="padding:10px; border:1px solid #ddd;">Category</th>
                <th style="padding:10px; border:1px solid #ddd;">Subcategory</th>
                <th style="padding:10px; border:1px solid #ddd;">Price</th>
                <th style="padding:10px; border:1px solid #ddd;">Image</th>
                <th style="padding:10px; border:1px solid #ddd;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr style="border-bottom:1px solid #ddd;">
                <td style="padding:10px;">{{ $product->name }}</td>
                <td style="padding:10px;">{{ $product->category->name ?? '-' }}</td>
                <td style="padding:10px;">{{ $product->subcategory->name ?? '-' }}</td>
                <td style="padding:10px;">₹{{ number_format($product->price,2) }}</td>
                <td style="padding:10px;">
                    @if($product->image)
                        <img src="{{ asset('storage/'.$product->image) }}" width="50" style="border-radius:5px;">
                    @endif
                </td>
                <td style="padding:10px;">
                    <a href="{{ route('admin.products.edit',$product) }}" 
                       style="padding:5px 10px; background:#28a745; color:#fff; border-radius:4px; text-decoration:none; margin-right:5px;">
                       Edit
                    </a>
                    <form action="{{ route('admin.products.destroy',$product) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" 
                                style="padding:5px 10px; background:#dc3545; color:#fff; border:none; border-radius:4px; cursor:pointer;">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
