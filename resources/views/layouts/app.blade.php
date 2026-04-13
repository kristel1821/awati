<!DOCTYPE html>
<html lang="en">
<head>
    <title>AWATI MART</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #FAFAFA 0%, #EFEBE9 100%);
            color: #6D4C41;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* ========== NAVBAR ========== */
        .navbar {
            background: linear-gradient(135deg, #6D4C41 0%, #4a3227 100%);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 12px 0;
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: 1.5px;
            font-size: 1.2rem;
            color: #EFEBE9 !important;
            transition: all 0.3s ease;
            position: relative;
        }

        .navbar-brand:hover {
            color: #C8925A !important;
            transform: scale(1.02);
        }

        .navbar-brand::before {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: #C8925A;
            transition: width 0.3s ease;
        }

        .navbar-brand:hover::before {
            width: 100%;
        }

        /* ========== SEARCH BAR ========== */
        .search-bar {
            width: 350px;
            border-radius: 50px;
            border: none;
            padding: 10px 20px;
            background: rgba(255, 255, 255, 0.95);
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .search-bar:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(200, 146, 90, 0.3);
            background: white;
            transform: scale(1.02);
        }

        .search-bar::placeholder {
            color: #A1887F;
            font-style: italic;
        }

        /* ========== NAV BUTTONS ========== */
        .nav-buttons {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .btn-nav {
            border-radius: 50px;
            padding: 8px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .btn-login {
            background: transparent;
            border: 2px solid #C8925A;
            color: #C8925A;
        }

        .btn-login:hover {
            background: #C8925A;
            color: white;
            transform: translateY(-2px);
        }

        .btn-register {
            background: #B85042;
            color: white;
            border: none;
        }

        .btn-register:hover {
            background: #8B3A2E;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(184, 80, 66, 0.3);
        }

        .btn-cart {
            background: rgba(255, 255, 255, 0.15);
            border: none;
            color: #EFEBE9;
            padding: 8px 12px;
            font-size: 1.2rem;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .btn-cart:hover {
            background: #C8925A;
            color: #6D4C41;
            transform: translateY(-2px);
        }

        /* ========== CARDS ========== */
        .card {
            border-radius: 12px;
            padding: 16px;
            max-width: 600px;
            margin: 0 auto;
            border: none;
            transition: all 0.3s ease;
            background: white;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        /* ========== PRICE ========== */
        .price {
            color: #B85042;
            font-weight: 700;
            font-size: 1.2rem;
        }

        /* ========== MAIN CONTAINER ========== */
        .main-container {
            min-height: calc(100vh - 80px);
            padding: 30px 0;
        }

        /* ========== FOOTER ========== */
        .footer {
            background: linear-gradient(135deg, #6D4C41 0%, #4a3227 100%);
            color: #EFEBE9;
            padding: 30px 0 20px;
            margin-top: 50px;
        }

        .footer a {
            color: #C8925A;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer a:hover {
            color: #EFEBE9;
            padding-left: 5px;
        }

        .footer .social-icons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-bottom: 20px;
        }

        .footer .social-icons a {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .footer .social-icons a:hover {
            background: #C8925A;
            transform: translateY(-3px);
        }

        .footer .social-icons a i {
            color: white;
            font-size: 1.2rem;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 20px;
            margin-top: 20px;
            font-size: 0.8rem;
            color: #D7CCC8;
        }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 992px) {
            .search-bar {
                width: 200px;
            }
        }

        @media (max-width: 768px) {
            .navbar .container {
                flex-direction: column;
                gap: 12px;
            }
            
            .search-bar {
                width: 100%;
                max-width: 300px;
            }
            
            .nav-buttons {
                justify-content: center;
            }
            
            .navbar-brand {
                font-size: 1.3rem;
            }
        }

        /* ========== ANIMATIONS ========== */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .main-container {
            animation: fadeIn 0.5s ease-out;
        }

        /* ========== CUSTOM SCROLLBAR ========== */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #EFEBE9;
        }

        ::-webkit-scrollbar-thumb {
            background: #C8925A;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #6D4C41;
        }

        /* ========== BADGES ========== */
        .badge-mangyan {
            background: #EFEBE9;
            color: #6D4C41;
            padding: 5px 12px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }
    </style>
</head>
<body>

@if(Auth::check() && Auth::user()->role === 'admin')
    @include('layouts.partials.navbar-admin')
@elseif(Auth::check())
    @include('layouts.partials.navbar-user')
@else
    <nav class="navbar navbar-dark">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center w-100 flex-wrap gap-2">
                <!-- Logo -->
                <a class="navbar-brand" href="/">
                    <i class="bi bi-basket-fill me-2" style="color: #C8925A;"></i>
                    AWATI MART
                </a>

                <!-- Search Bar -->
                <div class="position-relative">
                    <i class="bi bi-search position-absolute start-0 top-50 translate-middle-y ms-3" style="color: #A1887F; z-index: 1;"></i>
                    <input type="text" class="form-control search-bar ps-5" placeholder="Search authentic Mangyan crafts...">
                </div>

                <!-- Navigation Buttons -->
                <div class="nav-buttons">
                    <a href="{{ route('login') }}" class="btn btn-nav btn-login">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login
                    </a>
                    <a href="/register" class="btn btn-nav btn-register">
                        <i class="bi bi-person-plus me-1"></i> Register
                    </a>
                    <a href="/cart" class="btn btn-nav btn-cart position-relative">
                        <i class="bi bi-cart-fill"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill" 
                              style="background: #B85042; font-size: 10px;">0</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>
@endif

<!-- Main Content -->
<div class="main-container">
    @yield('content')
</div>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4 text-center text-md-start mb-4 mb-md-0">
                <h5 style="color: #C892A5;">
                    <i class="bi bi-basket-fill me-2"></i>AWATI MART
                </h5>
                <p class="small" style="color: #D7CCC8;">Authentic Mangyan crafts from Mansalay, Oriental Mindoro. Each piece tells a story of heritage and tradition.</p>
            </div>
            <div class="col-md-4 text-center mb-4 mb-md-0">
                <h6 style="color: #C892A5;">Quick Links</h6>
                <ul class="list-unstyled small">
                    <li><a href="/">Home</a></li>
                    <li><a href="/products">All Products</a></li>
                    <li><a href="/about">About Us</a></li>
                    <li><a href="/contact">Contact</a></li>
                </ul>
            </div>
            <div class="col-md-4 text-center text-md-end">
                <h6 style="color: #C892A5;">Connect With Us</h6>
                <div class="social-icons">
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-twitter-x"></i></a>
                    <a href="#"><i class="bi bi-envelope"></i></a>
                </div>
                <p class="small mt-2" style="color: #D7CCC8;">
                    <i class="bi bi-geo-alt-fill me-1"></i> Mansalay, Oriental Mindoro
                </p>
            </div>
        </div>
        <div class="footer-bottom text-center">
            <p class="mb-0">© 2024 AWATI MART. Proudly supporting Mangyan artisans.</p>
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>