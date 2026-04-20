<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Ecommerce') - {{ config('app.name') }}</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        :root {
            --dark-bg: #020617;
            --card-bg: rgb(255, 255, 255);
            --border-color: rgba(255,255,255,0.08);
            --gradient: linear-gradient(135deg,#7c3aed,#2563eb);
        }

        body {
            background: #01030f;
            color: #e5e7eb;
            min-height: 100vh;
            display: flex;
            flex-direction: column;

        }

        /* overlay */

        .hero-overlay{
              position: absolute;
               top: 0;
              left: 0;
              width: 100%;
              height: 100%;
             background: rgba(2, 10, 36, 0.35); /* black transparent layer */
}

        /* Navbar */
        .navbar-dark-custom {
            background: rgba(2,6,23,0.8);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border-color);
            text-shadow: 
        0 0 8px rgb(232, 0, 253),
        0 0 8px rgb(6, 181, 212);
        }

        /* Hero Section */
        .hero-section {
            position: relative;
            padding: 120px 0 80px;
            overflow: hidden;
            /*background: radial-gradient(circle at top left,#6d28d9 0%,transparent 40%),
                        radial-gradient(circle at top right,#2563eb 0%,transparent 40%),
                        #020617;*/
            background: url('/hero/Whisk_0196eb6a7aced9c9acb421ad12fb5007dr.png');
             background-size: cover;
             background-position: center;


    
               
        }  
        
        .badge{
             background : rgba(255, 255, 255, 0.5);
             border-radius: 15px;
             border: 1px solid rgba(255, 255, 255, 0.67);
             
        }


    
     
    .text1 {
    

    text-shadow: 
        0 0 8px rgb(232, 0, 253),
        0 0 8px rgb(6, 181, 212);

}

     .btn{
        box-shadow: 0 4px 12px rgba(204, 0, 255, 0.91);
     }


        /* Glass Cards */
        .glass-card {
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border-color);
            border-radius: 16px;
        }

        /* Product card */
        .product-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            transition: 0.3s;
        }

        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }

        .product-card img {
            height: 220px;
            object-fit: cover;
            border-radius: 12px;
        }

        /* Gradient button */
        .btn-gradient {
            background: var(--gradient);
            border: none;
            color: white;
        }

        .btn-gradient:hover {
            opacity: .9;
            color: white;
        }

        /* Category card */
        .category-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            transition: .3s;
        }

        .category-card:hover {
            transform: scale(1.05);
            border-color: #7c3aed;
        }

        /* Footer */
        .footer {
            background: #020617;
            border-top: 1px solid var(--border-color);
            margin-top: auto;
        }

        .card{
            
            background: rgba(241, 241, 241, 0.18);
            border: 1px solid rgb(10, 1, 1);

            border-radius: 18px;
            box-shadow: 0 4px 12px rgba(204, 0, 255, 0.91);
            
        }

        .card p{
            color:rgb(170, 170, 170);
            
        }

        .text2 p{
            color:rgb(80, 80, 80);

        }

        /* Cart badge */
        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #ef4444;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 12px;
        }

        /* Admin sidebar */
        .admin-sidebar {
            background: #020617;
            border-right: 1px solid var(--border-color);
            min-height: calc(100vh - 56px);
        }

        .admin-sidebar .nav-link {
            color: rgb(255, 255, 255);
        }

        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            background: rgb(255, 255, 255);
            color: white;
        }

        




    </style>
    
    @yield('styles')
</head>
<body>
    @include('layouts.navbar')
    
    <main>
        @yield('content')
    </main>
    
    @include('layouts.footer')
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    @yield('scripts')
</body>
</html>
