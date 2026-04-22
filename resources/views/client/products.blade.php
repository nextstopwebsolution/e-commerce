@extends('layouts.app')

@section('title', 'Products')

@section('content')
<div class="container py-5">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold">All Products</h1>
            <p class="text-muted">{{ $products->count() }} products found</p>
        </div>
        <button class="btn btn-outline-primary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#filterSidebar">
            <i class="bi bi-funnel me-2"></i>Filters
        </button>
    </div>

    <div class="row">
        <!-- Filters Sidebar -->
        <div class="col-lg-3">
            <div class="offcanvas-lg offcanvas-start" tabindex="-1" id="filterSidebar">
                <div class="offcanvas-header d-lg-none">
                    <h5 class="offcanvas-title ">Filters</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#filterSidebar"></button>
                </div>
                <div class="offcanvas-body">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title text-white mb-3">Filters</h5>
                            
                            <form id="filterForm" method="GET" action="{{ route('products.index') }}">
                                <!-- Categories -->
                                <div class="mb-4">
                                    <h6 class="fw-bold mb-2 text-white">Categories</h6>
                                    @foreach($categories as $category)
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="category[]" 
                                                value="{{ $category->name }}" id="cat{{ $category->id }}"
                                                {{ in_array($category->name, request('category', [])) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="cat{{ $category->id }}">
                                                {{ $category->name }} ({{ $category->products_count }})
                                            </label>
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Price Range -->
                                <div class="mb-4">
                                    <h6 class="fw-bold mb-2 text-white">Price Range</h6>
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <input type="number" name="min_price" class="form-control" 
                                                placeholder="Min" value="{{ request('min_price') }}">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" name="max_price" class="form-control" 
                                                placeholder="Max" value="{{ request('max_price', $maxPrice) }}">
                                        </div>
                                    </div>
                                </div>

                                <!-- Rating -->
                                <div class="mb-4 text-white">
                                    <h6 class="fw-bold mb-2 text-white">Minimum Rating</h6>
                                    @foreach([4.5, 4.0, 3.5, 3.0] as $rating)
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="min_rating" 
                                                value="{{ $rating }}" id="rating{{ $rating }}"
                                                {{ request('min_rating') == $rating ? 'checked' : '' }}>
                                            <label class="form-check-label" for="rating{{ $rating }}">
                                                {{ $rating }}+ <i class="bi bi-star-fill text-warning small"></i>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>

                                <button type="submit" class="btn btn-gradient w-100">Apply Filters</button>
                                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary w-100 mt-2 text-white">Clear All</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="col-lg-9">
            @if($products->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-search display-1 text-muted"></i>
                    <h3 class="mt-3">No products found</h3>
                    <p class="text-muted">Try adjusting your filters.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-gradient">Clear Filters</a>
                </div>
            @else
                <div class="row g-4">
                    @foreach($products as $product)
                        <div class="col-md-6 col-lg-4">
                            <div class="card product-card h-100">
                                <div class="position-relative">
                                    <img src="{{ $product->image }}" class="card-img-top" alt="{{ $product->name }}">
                                    @if($product->featured)
                                        <span class="badge badge-featured position-absolute top-0 start-0 m-2">Featured</span>
                                    @endif
                                    @if($product->bestseller)
                                        <span class="badge badge-bestseller position-absolute top-0 end-0 m-2">Bestseller</span>
                                    @endif
                                </div>
                                <div class="card-body">
                                    <span class="badge bg-light text-dark mb-2">{{ $product->category->name }}</span>
                                    <h5 class="card-title">{{ $product->name }}</h5>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="h5 mb-0 text-primary">${{ number_format($product->price, 2) }}</span>
                                        <div class="text-warning">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $product->rating)
                                                    <i class="bi bi-star-fill small"></i>
                                                @else
                                                    <i class="bi bi-star small"></i>
                                                @endif
                                            @endfor
                                        </div>
                                    </div>
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                        @csrf
                                        <div class="d-grid gap-2">
                                            <a href="{{ route('products.show', $product->id) }}" class="btn btn-outline-primary">View Details</a>
                                            <button type="submit" class="btn btn-gradient">
                                                <i class="bi bi-cart-plus me-2"></i>Add to Cart
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
