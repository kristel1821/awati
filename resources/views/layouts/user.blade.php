<!DOCTYPE html>
<html lang="en">
<head>
    <title>AWATI MART - User Dashboard</title>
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

        .nav-link {
            color: #EFEBE9 !important;
            transition: all 0.3s ease;
            margin: 0 5px;
        }

        .nav-link:hover {
            color: #C8925A !important;
            padding-left: 5px;
        }

        /* ========== MAIN CONTAINER ========== */
        .main-container {
            min-height: calc(100vh - 80px);
            padding: 30px 0;
        }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1.1rem;
            }
        }
    </style>
</head>
<body>

<!-- User Navbar -->
@include('layouts.partials.navbar-user')

<!-- Main Content -->
<div class="main-container">
    @yield('content')
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
