@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="container py-5">
    <h1 class="fw-bold mb-4">Checkout</h1>

    @if(empty($cartItems))
        <div class="text-center py-5">
            <i class="bi bi-bag display-1 text-muted"></i>
            <h3 class="mt-3">No items to checkout</h3>
            <p class="text-muted mb-4">Add products to your cart first.</p>
            <a href="{{ route('products.index') }}" class="btn btn-gradient">Browse Products</a>
        </div>
    @elseif(!Auth::check())
        <div class="text-center py-5">
            <h3 class="mb-3">Sign in to complete your order</h3>
            <p class="text-muted mb-4">Create an account or log in to continue.</p>
            <a href="{{ route('login') }}" class="btn btn-gradient">Sign in / Register</a>
        </div>
    @else
        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf
            <div class="row g-4">
                <!-- Billing Information -->
                <div class="col-lg-8">
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="fw-bold mb-4">Billing Information</h5>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">First Name</label>
                                    <input type="text" name="first_name" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" name="last_name" class="form-control" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Email Address</label>
                                    <input type="email" name="email" class="form-control" value="{{ Auth::user()->email }}" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Street Address</label>
                                    <input type="text" name="address" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">City</label>
                                    <input type="text" name="city" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">ZIP Code</label>
                                    <input type="text" name="zip" class="form-control" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <h5 class="fw-bold mb-4">Payment Method</h5>
                            <p class="text-muted small">Demo only - completing purchase records the order in your account. No real payment is processed.</p>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-check card p-3">
                                        <input class="form-check-input" type="radio" name="payment_method" value="card" id="paymentCard" checked>
                                        <label class="form-check-label w-100" for="paymentCard">
                                            <i class="bi bi-credit-card me-2"></i>Credit Card
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check card p-3">
                                        <input class="form-check-input" type="radio" name="payment_method" value="paypal" id="paymentPaypal">
                                        <label class="form-check-label w-100" for="paymentPaypal">
                                            <i class="bi bi-paypal me-2"></i>PayPal
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div id="cardFields" class="mt-4">
                                <div class="mb-3">
                                    <label class="form-label">Card Number</label>
                                    <input type="text" class="form-control" placeholder="1234 5678 9012 3456">
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label">Expiry Date</label>
                                        <input type="text" class="form-control" placeholder="MM/YY">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">CVV</label>
                                        <input type="text" class="form-control" placeholder="123">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="col-lg-4">
                    <div class="card sticky-top" style="top: 80px;">
                        <div class="card-body">
                            <h5 class="fw-bold mb-4">Order Summary</h5>
                            
                            @foreach($cartItems as $item)
                                <div class="d-flex align-items-center mb-3">
                                    <img src="{{ $item['product']->image }}" class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0 small">{{ $item['product']->name }}</h6>
                                        <p class="text-muted mb-0 small">Qty: {{ $item['quantity'] }}</p>
                                    </div>
                                    <span class="text-primary">${{ number_format($item['product']->price * $item['quantity'], 2) }}</span>
                                </div>
                            @endforeach
                            
                            <hr>
                            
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
                                <span class="fw-bold h5 text-primary">${{ number_format($total, 2) }}</span>
                            </div>

                            <button type="submit" class="btn btn-gradient w-100">
                                <i class="bi bi-check-circle me-2"></i>Complete Purchase
                            </button>
                            
                            <p class="text-muted small text-center mt-3 mb-0">Demo checkout - order is saved to your account only.</p>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    @endif
</div>
@endsection

@section('scripts')
<script>
    document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
        radio.addEventListener('change', function() {
            document.getElementById('cardFields').style.display = this.value === 'card' ? 'block' : 'none';
        });
    });
</script>
@endsection
