<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Categories</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f4f4f4; padding:20px;">

    <h1 style="text-align:center; margin-bottom:20px;">Categories</h1>

    <a href="{{ route('admin.categories.create') }}" 
       style="display:inline-block; padding:8px 16px; background:#007bff; color:#fff; border-radius:5px; text-decoration:none; margin-bottom:15px;">
       Add Category
    </a>

    <ul style="list-style:none; padding-left:0; max-width:600px; margin:0 auto; background:#fff; padding:20px; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.1);">
        @forelse($categories as $category)
            <li style="margin-bottom:10px; padding:8px; border-bottom:1px solid #ddd;">
                <strong>{{ $category->name }}</strong>
                <a href="{{ route('admin.categories.edit', $category) }}" 
                   style="margin-left:10px; color:#28a745; text-decoration:none;">Edit</a>
                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit" 
                            style="margin-left:5px; padding:3px 8px; background:#dc3545; color:#fff; border:none; border-radius:4px; cursor:pointer;">
                        Delete
                    </button>
                </form>

                @if($category->children->count())
                    <ul style="list-style:none; padding-left:20px; margin-top:5px;">
                        @foreach($category->children as $child)
                            <li style="margin-bottom:5px;">
                                {{ $child->name }}
                                <a href="{{ route('admin.categories.edit', $child) }}" 
                                   style="margin-left:10px; color:#28a745; text-decoration:none;">Edit</a>
                                <form action="{{ route('admin.categories.destroy', $child) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" 
                                            style="margin-left:5px; padding:3px 8px; background:#dc3545; color:#fff; border:none; border-radius:4px; cursor:pointer;">
                                        Delete
                                    </button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </li>
        @empty
            <li style="text-align:center; color:#555;">No categories found.</li>
        @endforelse
    </ul>

</body>
</html>
