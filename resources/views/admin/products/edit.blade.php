@extends('layouts.admin')

@section('title', 'Edit Product')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Edit Product</h2>
        <p class="text-muted">Update product details</p>
    </div>
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Back
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.products.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">Price ($)</label>
                    <input type="number" name="price" step="0.01" min="0" class="form-control" value="{{ $product->price }}" required>
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">Image URL</label>
                    <input type="url" name="image" class="form-control" value="{{ $product->image }}" required>
                </div>
                
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ $product->description }}</textarea>
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">File Size</label>
                    <input type="text" name="file_size" class="form-control" value="{{ $product->file_size }}">
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">File Type</label>
                    <input type="text" name="file_type" class="form-control" value="{{ $product->file_type }}">
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">ZIP Download URL</label>
                    <input type="url" name="zip_url" class="form-control" value="{{ $product->zip_url }}">
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">Rating (0-5)</label>
                    <input type="number" name="rating" step="0.1" min="0" max="5" class="form-control" value="{{ $product->rating }}">
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">Reviews Count</label>
                    <input type="number" name="reviews" min="0" class="form-control" value="{{ $product->reviews }}">
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">Downloads</label>
                    <input type="number" name="downloads" min="0" class="form-control" value="{{ $product->downloads }}">
                </div>
                
                <div class="col-12">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="featured" id="featured" value="1" {{ $product->featured ? 'checked' : '' }}>
                        <label class="form-check-label" for="featured">Featured Product</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="bestseller" id="bestseller" value="1" {{ $product->bestseller ? 'checked' : '' }}>
                        <label class="form-check-label" for="bestseller">Bestseller</label>
                    </div>
                </div>
                
                <div class="col-12">
                    <button type="submit" class="btn btn-gradient">
                        <i class="bi bi-check-lg me-2"></i>Update Product
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
