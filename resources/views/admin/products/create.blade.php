<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f4f4f4; padding:20px;">

    <h1 style="text-align:center; margin-bottom:20px;">Add Product</h1>

    @if ($errors->any())
        <div style="background:#f8d7da; color:#721c24; padding:10px; border-radius:5px; margin-bottom:15px;">
            <ul style="margin:0; padding-left:20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data"
          style="max-width:600px; margin:0 auto; background:#fff; padding:20px; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.1);">
        @csrf

        <label style="display:block; margin-top:10px; font-weight:bold;">Name</label>
        <input type="text" name="name" required
               style="width:100%; padding:8px; margin-top:5px; border:1px solid #ccc; border-radius:4px;">

        <label style="display:block; margin-top:10px; font-weight:bold;">Description</label>
        <textarea name="description"
                  style="width:100%; padding:8px; margin-top:5px; border:1px solid #ccc; border-radius:4px;"></textarea>

        <label style="display:block; margin-top:10px; font-weight:bold;">Price</label>
        <input type="number" name="price" step="0.01" required
               style="width:100%; padding:8px; margin-top:5px; border:1px solid #ccc; border-radius:4px;">

        <label style="display:block; margin-top:10px; font-weight:bold;">Category</label>
        <select name="category_id" required
                style="width:100%; padding:8px; margin-top:5px; border:1px solid #ccc; border-radius:4px;">
            <option value="">-- Select Category --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
                @foreach($category->children as $child)
                    <option value="{{ $child->id }}">-- {{ $child->name }}</option>
                @endforeach
            @endforeach
        </select>

        <label style="display:block; margin-top:10px; font-weight:bold;">Subcategory</label>
        <select name="subcategory_id"
                style="width:100%; padding:8px; margin-top:5px; border:1px solid #ccc; border-radius:4px;">
            <option value="">-- Select Subcategory --</option>
            @foreach($categories as $category)
                @foreach($category->children as $child)
                    <option value="{{ $child->id }}">{{ $child->name }}</option>
                    @foreach($child->children as $subchild)
                        <option value="{{ $subchild->id }}">-- {{ $subchild->name }}</option>
                    @endforeach
                @endforeach
            @endforeach
        </select>

        <label style="display:block; margin-top:10px; font-weight:bold;">Image</label>
        <input type="file" name="image" style="margin-top:5px;">

        <button type="submit" 
                style="margin-top:20px; padding:10px 20px; background:#007bff; color:#fff; border:none; border-radius:5px; cursor:pointer;">
            Save
        </button>
    </form>

</body>
</html>
