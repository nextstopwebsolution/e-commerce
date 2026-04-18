@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="container py-5">
    <!-- Back Button -->
    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary mb-4">
        <i class="bi bi-arrow-left me-2"></i>Back to Products
    </a>

    <div class="row g-5">
        <!-- Product Image -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <img src="{{ $product->image }}" class="card-img-top" alt="{{ $product->name }}" style="max-height: 400px; object-fit: cover;">
            </div>
        </div>

        <!-- Product Info -->
        <div class="col-lg-6">
            <!-- Badges -->
            <div class="mb-3">
                @if($product->featured)
                    <span class="badge badge-featured me-2">Featured</span>
                @endif
                @if($product->bestseller)
                    <span class="badge badge-bestseller me-2">Bestseller</span>
                @endif
                <span class="badge bg-secondary">{{ $product->category->name }}</span>
            </div>

            <h1 class="fw-bold mb-3">{{ $product->name }}</h1>

            <!-- Rating -->
            <div class="d-flex align-items-center mb-3">
                <div class="text-warning me-2">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= $product->rating)
                            <i class="bi bi-star-fill"></i>
                        @else
                            <i class="bi bi-star"></i>
                        @endif
                    @endfor
                </div>
                <span class="text-muted">{{ $product->rating }} ({{ $product->reviews }} reviews)</span>
            </div>

            <!-- Price -->
            <h2 class="text-primary fw-bold mb-4">${{ number_format($product->price, 2) }}</h2>

            <!-- Description -->
            <p class="text-muted mb-4">{{ $product->description }}</p>

            <!-- What's Included -->
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">What's Included</h5>
                    <div class="row g-3">
                        @if($product->file_size)
                            <div class="col-md-4">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 rounded p-2 me-3">
                                        <i class="bi bi-hdd text-primary"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">File Size</small>
                                        <span class="fw-medium">{{ $product->file_size }}</span>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if($product->file_type)
                            <div class="col-md-4">
                                <div class="d-flex align-items-center">
                                    <div class="bg-info bg-opacity-10 rounded p-2 me-3">
                                        <i class="bi bi-file-earmark text-info"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">File Type</small>
                                        <span class="fw-medium">{{ $product->file_type }}</span>
                                    </div>
                                </div>
                            </div>
                        @endif
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-success bg-opacity-10 rounded p-2 me-3">
                                    <i class="bi bi-download text-success"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Downloads</small>
                                    <span class="fw-medium">{{ number_format($product->downloads) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Features -->
            <div class="mb-4">
                @foreach(['Instant download access', 'Commercial license included', 'Free updates for life', '24/7 customer support', 'Money-back guarantee'] as $feature)
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                        <span>{{ $feature }}</span>
                    </div>
                @endforeach
            </div>

            <!-- Action Buttons -->
            <div class="d-flex gap-3">
                @if($product->zip_url)
                    <a href="{{ $product->zip_url }}" target="_blank" class="btn btn-gradient btn-lg flex-fill">
                        <i class="bi bi-download me-2"></i>Download File
                    </a>
                @else
                    <button class="btn btn-gradient btn-lg flex-fill">
                        <i class="bi bi-download me-2"></i>Buy Now
                    </button>
                @endif
                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex-fill">
                    @csrf
                    <button type="submit" class="btn btn-outline-primary btn-lg w-100">
                        <i class="bi bi-cart-plus me-2"></i>Add to Cart
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Product Details -->
    <div class="card mt-5">
        <div class="card-body">
            <h3 class="fw-bold mb-4">Product Details</h3>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h6 class="text-muted text-uppercase small">License</h6>
                    <p class="mb-0">Commercial & Personal Use</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h6 class="text-muted text-uppercase small">Compatibility</h6>
                    <p class="mb-0">Universal</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h6 class="text-muted text-uppercase small">Last Updated</h6>
                    <p class="mb-0">{{ $product->updated_at->format('F Y') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
