<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <h1>Welcome, Admin!</h1>

    {{-- Success message after login/logout --}}
    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <nav>
        <ul>
            <li>
                <a href="{{ route('admin.categories.index') }}">
                    Manage Categories
                </a>
                 <a href="{{ route('admin.products.index') }}">
                    Manage product
                </a>
            </li>
            <li>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </li>
        </ul>
    </nav>
</body>
</html>
