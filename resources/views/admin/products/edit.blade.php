<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f4f4f4; padding:20px;">

    <h1 style="text-align:center; margin-bottom:20px;">Edit Product</h1>

    @if ($errors->any())
        <div style="background:#f8d7da; color:#721c24; padding:10px; border-radius:5px; margin-bottom:15px;">
            <ul style="margin:0; padding-left:20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" 
          style="max-width:600px; margin:0 auto; background:#fff; padding:20px; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.1);">
        @csrf
        @method('PUT')

        <label style="display:block; margin-top:10px; font-weight:bold;">Name</label>
        <input type="text" name="name" value="{{ old('name', $product->name) }}" required
               style="width:100%; padding:8px; margin-top:5px; border:1px solid #ccc; border-radius:4px;">

        <label style="display:block; margin-top:10px; font-weight:bold;">Description</label>
        <textarea name="description" 
                  style="width:100%; padding:8px; margin-top:5px; border:1px solid #ccc; border-radius:4px;">{{ old('description', $product->description) }}</textarea>

        <label style="display:block; margin-top:10px; font-weight:bold;">Price</label>
        <input type="number" name="price" step="0.01" value="{{ old('price', $product->price) }}" required
               style="width:100%; padding:8px; margin-top:5px; border:1px solid #ccc; border-radius:4px;">

        <label style="display:block; margin-top:10px; font-weight:bold;">Category</label>
        <select name="category_id" id="category" required
                style="width:100%; padding:8px; margin-top:5px; border:1px solid #ccc; border-radius:4px;">
            <option value="">-- Select Category --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" 
                    @if(old('category_id', $product->category_id) == $category->id) selected @endif>
                    {{ $category->name }}
                </option>
                @foreach($category->children as $child)
                    <option value="{{ $child->id }}" 
                        @if(old('category_id', $product->category_id) == $child->id) selected @endif>
                        -- {{ $child->name }}
                    </option>
                @endforeach
            @endforeach
        </select>

        <label style="display:block; margin-top:10px; font-weight:bold;">Subcategory</label>
        <select name="subcategory_id" id="subcategory"
                style="width:100%; padding:8px; margin-top:5px; border:1px solid #ccc; border-radius:4px;">
            <option value="">-- Select Subcategory --</option>
            @foreach($categories as $category)
                @foreach($category->children as $child)
                    <option value="{{ $child->id }}" 
                        @if(old('subcategory_id', $product->subcategory_id) == $child->id) selected @endif>
                        {{ $child->name }}
                    </option>
                    @foreach($child->children as $subchild)
                        <option value="{{ $subchild->id }}" 
                            @if(old('subcategory_id', $product->subcategory_id) == $subchild->id) selected @endif>
                            -- {{ $subchild->name }}
                        </option>
                    @endforeach
                @endforeach
            @endforeach
        </select>

        <label style="display:block; margin-top:10px; font-weight:bold;">Current Image</label>
        <div style="margin-top:5px;">
            @if($product->image)
                <img src="{{ asset('storage/'.$product->image) }}" width="100" style="border-radius:5px;" alt="Product Image">
            @else
                <p>No image uploaded</p>
            @endif
        </div>

        <label style="display:block; margin-top:10px; font-weight:bold;">Change Image</label>
        <input type="file" name="image" style="margin-top:5px;">

        <button type="submit" 
                style="margin-top:20px; padding:10px 20px; background:#28a745; color:#fff; border:none; border-radius:5px; cursor:pointer;">
            Update Product
        </button>
    </form>

</body>
</html>
