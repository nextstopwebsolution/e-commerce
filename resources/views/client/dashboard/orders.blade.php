@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
<div class="container py-5">
    <h1 class="fw-bold mb-4">My Orders</h1>

    @if($orders->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-bag display-1 text-muted"></i>
            <h3 class="mt-3">No orders yet</h3>
            <p class="text-muted mb-4">You haven't placed any orders yet.</p>
            <a href="{{ route('products.index') }}" class="btn btn-gradient">Browse Products</a>
        </div>
    @else
        <div class="row g-4">
            @foreach($orders as $order)
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="text-muted">Order #{{ $order->id }}</span>
                                    <span class="mx-2">|</span>
                                    <span class="text-muted">{{ $order->created_at->format('M d, Y') }}</span>
                                </div>
                                <span class="badge bg-{{ $order->status === 'paid' ? 'success' : ($order->status === 'pending' ? 'warning' : ($order->status === 'cancelled' ? 'danger' : 'info')) }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                @foreach($order->items as $item)
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center">
                                            @if($item->product)
                                                <img src="{{ $item->product->image }}" class="rounded me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                            @endif
                                            <div>
                                                <h6 class="mb-0">{{ $item->product_name }}</h6>
                                                <p class="text-muted mb-0">Qty: {{ $item->quantity }} × ${{ number_format($item->price, 2) }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            
                            <hr>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="text-muted">Total:</span>
                                    <span class="h5 fw-bold text-primary ms-2">${{ number_format($order->total, 2) }}</span>
                                </div>
                                <span class="text-muted small">{{ $order->items->count() }} item(s)</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
