<head><link rel="stylesheet" href="{{ asset('css/admin.css') }}"></head>
<h1>Edit Category</h1>
<form method="POST" action="{{ route('admin.categories.update', $category) }}">
    @csrf @method('PUT')
    <label>Name:</label>
    <input type="text" name="name" value="{{ $category->name }}" required>

    <label>Parent Category (optional):</label>
    <select name="parent_id">
        <option value="">-- None --</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}" @if($cat->id == $category->parent_id) selected @endif>
                {{ $cat->name }}
            </option>
        @endforeach
    </select>

    <button type="submit">Update</button>
</form>
