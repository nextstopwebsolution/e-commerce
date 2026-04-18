@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="container py-5">
    <h1 class="fw-bold mb-4">Shopping Cart</h1>

    @if(empty($cartItems))
        <div class="text-center py-5">
            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 120px; height: 120px;">
                <i class="bi bi-bag display-1 text-muted"></i>
            </div>
            <h3 class="fw-bold">Your cart is empty</h3>
            <p class="text-muted mb-4">Add products from the catalog.</p>
            <a href="{{ route('products.index') }}" class="btn btn-gradient">
                Browse Products
            </a>
        </div>
    @else
        <div class="row g-4">
            <!-- Cart Items -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        @foreach($cartItems as $item)
                            <div class="row align-items-center mb-4 pb-4 border-bottom">
                                <div class="col-md-2">
                                    <img src="{{ $item['product']->image }}" class="img-fluid rounded" alt="{{ $item['product']->name }}" style="max-height: 80px; object-fit: cover;">
                                </div>
                                <div class="col-md-4">
                                    <h5 class="mb-1">
                                        <a href="{{ route('products.show', $item['product']->id) }}" class="text-decoration-none text-dark">
                                            {{ $item['product']->name }}
                                        </a>
                                    </h5>
                                    <p class="text-muted mb-0">{{ $item['product']->category->name }}</p>
                                </div>
                                <div class="col-md-3">
                                    <form action="{{ route('cart.update', $item['product']->id) }}" method="POST" class="d-flex align-items-center">
                                        @csrf
                                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="this.parentNode.querySelector('input').stepDown(); this.parentNode.submit();">
                                            <i class="bi bi-dash"></i>
                                        </button>
                                        <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="form-control form-control-sm mx-2 text-center" style="width: 50px;" readonly>
                                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="this.parentNode.querySelector('input').stepUp(); this.parentNode.submit();">
                                            <i class="bi bi-plus"></i>
                                        </button>
                                    </form>
                                </div>
                                <div class="col-md-2 text-end">
                                    <h5 class="mb-0">${{ number_format($item['product']->price * $item['quantity'], 2) }}</h5>
                                </div>
                                <div class="col-md-1 text-end">
                                    <form action="{{ route('cart.remove', $item['product']->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link text-danger p-0">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-lg-4">
                <div class="card sticky-top" style="top: 80px;">
                    <div class="card-body">
                        <h5 class="fw-bold mb-4">Order Summary</h5>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span>${{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tax (10%)</span>
                            <span>${{ number_format($tax, 2) }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="fw-bold">Total</span>
                            <span class="fw-bold h5">${{ number_format($total, 2) }}</span>
                        </div>

                        <a href="{{ route('checkout.index') }}" class="btn btn-gradient w-100 mb-2">
                            Proceed to Checkout <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary w-100">
                            Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
