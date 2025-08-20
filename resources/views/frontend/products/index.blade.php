<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <link rel="stylesheet" href="{{ asset('css/frontend.css') }}">
</head>
<body>
    <div class="products-page">

        <!-- Filter Sidebar -->
        <aside class="filter-column">
            <h3>Filters</h3>
            <form method="GET" action="{{ route('products.index') }}">
                <!-- Category Filter -->
                <label>Category</label>
                <select name="category" id="category" onchange="this.form.submit()">
                    <option value="">-- All Categories --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @if(request('category')==$category->id) selected @endif>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <!-- Subcategory Filter -->
                <label>Subcategory</label>
                <select name="subcategory" id="subcategory" onchange="this.form.submit()">
                    <option value="">-- All Subcategories --</option>
                    @if(request('category'))
                        @php
                            $selectedCategory = $categories->where('id', request('category'))->first();
                        @endphp
                        @if($selectedCategory && $selectedCategory->children)
                            @foreach($selectedCategory->children as $child)
                                <option value="{{ $child->id }}" @if(request('subcategory')==$child->id) selected @endif>
                                    {{ $child->name }}
                                </option>
                            @endforeach
                        @endif
                    @endif
                </select>

                <!-- Sort Options -->
                <label>Sort By</label>
                <select name="sort" onchange="this.form.submit()">
                    <option value="">-- Sort By --</option>
                    <option value="name_asc" @if(request('sort')=='name_asc') selected @endif>A to Z</option>
                    <option value="price_asc" @if(request('sort')=='price_asc') selected @endif>Price Low to High</option>
                    <option value="price_desc" @if(request('sort')=='price_desc') selected @endif>Price High to Low</option>
                    <option value="latest" @if(request('sort')=='latest') selected @endif>Latest Product</option>
                </select>

                <!-- Price Range -->
                <label>Price Range</label>
                <input type="number" name="min_price" placeholder="Min Price" value="{{ request('min_price') }}">
                <input type="number" name="max_price" placeholder="Max Price" value="{{ request('max_price') }}">

                <button type="submit" class="apply-btn">Apply</button>
            </form>
        </aside>

        <!-- Products Column -->
        <main class="products-column">
            <h1>Top Products</h1>
            <div class="products-grid top-products">
                @forelse($products->take(3) as $product)
                    <div class="product-card">
                        @if($product->image)
                            <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">
                        @endif
                        <h3>{{ $product->name }}</h3>
                       
                        <p>Price: ₹{{ number_format($product->price, 2) }}</p>
                        <a href="{{ route('products.show', $product) }}" class="btn">View Details</a>
                    </div>
                @empty
                    <p>No top products found.</p>
                @endforelse
            </div>

            <h2>All Products</h2>
            <div class="products-grid all-products">
                @forelse($products as $product)
                    <div class="product-card">
                        @if($product->image)
                            <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">
                        @endif
                        <h3>{{ $product->name }}</h3>
                        <p>Category: {{ $product->category->name ?? '-' }}<br>
                        Subcategory: {{ $product->subcategory->name ?? '-' }}</p>
                        <p>Price: ₹{{ number_format($product->price, 2) }}</p>
                        <a href="{{ route('products.show', $product) }}" class="btn">View Details</a>
                    </div>
                @empty
                    <p>No products found.</p>
                @endforelse
            </div>

            
        </main>

    </div>

    <!-- JS for Dynamic Subcategory -->
    <script>
        const categories = @json($categories);
        const categorySelect = document.getElementById('category');
        const subcategorySelect = document.getElementById('subcategory');

        categorySelect.addEventListener('change', function() {
            const selectedId = parseInt(this.value);
            subcategorySelect.innerHTML = '<option value="">-- All Subcategories --</option>';
            const category = categories.find(c => c.id === selectedId);
            if(category && category.children) {
                category.children.forEach(child => {
                    const option = document.createElement('option');
                    option.value = child.id;
                    option.textContent = child.name;
                    subcategorySelect.appendChild(option);
                });
            }
        });
    </script>
</body>
</html>
