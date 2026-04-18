<footer class="footer py-5 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-shop me-2"></i>Ecommerce</h5>
                <p class="text-white-50">Premium digital products for traders. Instant downloads, quality guaranteed, and regular updates.</p>
            </div>
            <div class="col-md-2 mb-4">
                <h6 class="fw-bold mb-3">Quick Links</h6>
                <ul class="list-unstyled">
                    <li><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Home</a></li>
                    <li><a href="{{ route('products.index') }}" class="text-white-50 text-decoration-none">Products</a></li>
                    <li><a href="{{ route('cart.index') }}" class="text-white-50 text-decoration-none">Cart</a></li>
                </ul>
            </div>
            <div class="col-md-2 mb-4">
                <h6 class="fw-bold mb-3">Account</h6>
                <ul class="list-unstyled">
                    @auth
                        <li><a href="{{ route('dashboard.orders') }}" class="text-white-50 text-decoration-none">My Orders</a></li>
                        <li><a href="{{ route('dashboard.profile') }}" class="text-white-50 text-decoration-none">Profile</a></li>
                    @else
                        <li><a href="{{ route('login') }}" class="text-white-50 text-decoration-none">Login</a></li>
                        <li><a href="{{ route('register') }}" class="text-white-50 text-decoration-none">Register</a></li>
                    @endauth
                </ul>
            </div>
            <div class="col-md-4 mb-4">
                <h6 class="fw-bold mb-3">Contact</h6>
                <p class="text-white-50 mb-1"><i class="bi bi-envelope me-2"></i>support@ecommerce.com</p>
                <p class="text-white-50"><i class="bi bi-telephone me-2"></i>+1 234 567 890</p>
            </div>
        </div>
        <hr class="border-secondary">
        <div class="text-center text-white-50">
            <small>&copy; {{ date('Y') }} Ecommerce. All rights reserved.</small>
        </div>
    </div>
</footer>
