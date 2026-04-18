@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="container py-5">
    <h1 class="fw-bold mb-4">My Profile</h1>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                        <i class="bi bi-person display-4 text-primary"></i>
                    </div>
                    <h4 class="fw-bold">{{ Auth::user()->name }}</h4>
                    <p class="text-muted">{{ Auth::user()->email }}</p>
                    <p class="text-muted small">Member since {{ Auth::user()->created_at->format('M Y') }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <h5 class="fw-bold mb-4">Account Information</h5>
                    
                    <form>
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" value="{{ Auth::user()->name }}" readonly>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" value="{{ Auth::user()->email }}" readonly>
                        </div>
                        
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>Profile editing coming soon!
                        </div>
                    </form>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-4">Quick Links</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <a href="{{ route('dashboard.orders') }}" class="card text-decoration-none text-dark h-100">
                                <div class="card-body">
                                    <i class="bi bi-bag fs-3 text-primary mb-2"></i>
                                    <h6 class="fw-bold">My Orders</h6>
                                    <p class="text-muted small mb-0">View your order history</p>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('cart.index') }}" class="card text-decoration-none text-dark h-100">
                                <div class="card-body">
                                    <i class="bi bi-cart fs-3 text-success mb-2"></i>
                                    <h6 class="fw-bold">Shopping Cart</h6>
                                    <p class="text-muted small mb-0">View your cart items</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
