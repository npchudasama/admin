 <head><link rel="stylesheet" href="{{ asset('css/admin.css') }}"></head>
 <h1>Add Category</h1>
<form method="POST" action="{{ route('admin.categories.store') }}">
    @csrf
    <label>Name:</label>
    <input type="text" name="name" required>

    <label>Parent Category (optional):</label>
    <select name="parent_id">
        <option value="">-- None --</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
        @endforeach
    </select>

    <button type="submit">Save</button>
</form>
