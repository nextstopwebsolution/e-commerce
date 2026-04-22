@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- Hero Section -->

<section class="hero-section position-relative d-flex align-items-center py-5">
    <div class="hero-overlay"></div>
    
    <div class="container text-center">
         
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <span class="badge  text-black  mb-3 px-3 py-2">
                    <i class="bi bi-stars  me-1"></i>New products added weekly
                </span>
                <h1 class="text1 display-3 fw-bold text-white mb-4">Premium Digital Products for Traders</h1>
                <p class="lead mb-4 text-white ">While trading, experience plays a crucial role, but it's also essential to have access to tools that help you analyze markets and support your decision-making process.</p>
                <a href="{{ route('products.index') }}" class="btn btn-gradient btn-lg opacity-75 px-4">
                    Explore Products <i class="bi bi-arrow-right ms-2"></i>
                </a>
                
                <div class="row mt-5">
                    <div class="col-4">
                        <h3 class="fw-bold">{{ $productCount }}</h3>
                        <p class="opacity-75">Products</p>
                    </div>
                    <div class="col-4">
                        <h3 class="fw-bold">{{ $categoryCount }}</h3>
                        <p class="opacity-75">Categories</p>
                    </div>
                    <div class="col-4">
                        <h3 class="fw-bold">Live</h3>
                        <p class="opacity-75">Catalog</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="text2">
                <h2 class="fw-bold ">Featured & Best Sellers</h2>
                <p class="text2">From your store catalog</p>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-outline-primary">
                View All <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
        
        @if($featuredProducts->isEmpty())
            <div class="text-center py-5">
                <p class="text-muted">No products yet. Add some in the admin panel.</p>
            </div>
        @else
            <div class="row g-4">
                @foreach($featuredProducts as $product)
                    <div class="col-md-6 col-lg-3">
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
                                <div class="d-flex justify-content-between align-items-center">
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
                            </div>
                            <div class="card-footer bg-white border-0">
                                <a href="{{ route('products.show', $product->id) }}" class="btn btn-outline-primary w-100">View Details</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- Categories -->
<section class="py-5 ">
    <div class="container">
        <div class="text2 text-center mb-5">
            <h2 class="fw-bold">Browse by Category</h2>
            <p>Explore our collection</p>
        </div>
        
        @if($categories->isEmpty())
            <div class="text-center py-5">
                <p class="text-muted">No categories yet. Create them in the admin panel.</p>
            </div>
        @else
            <div class="row g-4">
                @foreach($categories as $category)
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ route('products.index', ['category' => $category->name]) }}" class="text-decoration-none">
                            <div class="card category-card h-100 text-center p-4">
                                <div class="card-body">
                                    <i class="bi bi-folder fs-1 text-primary mb-3"></i>
                                    <h5 class="card-title text-dark">{{ $category->name }}</h5>
                                    <p class="text-muted mb-0">{{ $category->products_count }} items</p>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- Latest Products -->
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="text2">
                <h2 class="fw-bold">Latest Products</h2>
                <p >Recently added to the catalog</p>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-outline-primary">
                View All <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
        
        @if($latestProducts->isEmpty())
            <div class="text-center py-5">
                <p class="text-muted">Nothing to show yet.</p>
            </div>
        @else
            <div class="row g-4">
                @foreach($latestProducts as $product)
                    <div class="col-md-6 col-lg-3">
                        <div class="card product-card h-100">
                            <img src="{{ $product->image }}" class="card-img-top" alt="{{ $product->name }}">
                            <div class="card-body">
                                <span class="badge bg-light text-dark mb-2">{{ $product->category->name }}</span>
                                <h5 class="card-title">{{ $product->name }}</h5>
                                <div class="d-flex justify-content-between align-items-center">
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
                            </div>
                            <div class="card-footer bg-white border-0">
                                <a href="{{ route('products.show', $product->id) }}" class="btn btn-outline-primary w-100">View Details</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- Features -->
<section class="py-5 ">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 ">
                    <div class="card-body text-center p-4">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="bi bi-lightning-charge fs-3 text-primary"></i>
                        </div>
                        <h5 class="fw-bold text-white">Instant Downloads</h5>
                        <p class="  mb-0">Get your tools immediately after purchase. No waiting required.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 ">
                    <div class="card-body text-center p-4">
                        <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="bi bi-shield-check fs-3 text-success"></i>
                        </div>
                        <h5 class="fw-bold text-white">Quality Guaranteed</h5>
                        <p class=" mb-0">All tools are reviewed and verified by our expert team.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 ">
                    <div class="card-body text-center p-4">
                        <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="bi bi-arrow-repeat fs-3 text-info"></i>
                        </div>
                        <h5 class="fw-bold text-white">Regular Updates</h5>
                        <p class=" mb-0">Get free updates and improvements for all your purchases.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
