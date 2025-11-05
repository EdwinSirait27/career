{{-- <!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Asian Bay Development Career')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png" href="{{ asset('img/abd.ico') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <style>
        :root {
            --primary-color: #BE7A14;
            --secondary-color: #000000;
            --text-dark: #ffffff;
            --text-light: #6b7280;
            --bg-light: #000000;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--text-dark);
            line-height: 1.6;
        }

        .navbar {
            background: #242830;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            padding: 1rem 0;
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml;charset=utf8,%3Csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke='white' stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E");
        }

        .navbar-brand {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color) !important;
        }

        .nav-link {
            color: var(--text-dark) !important;
            font-weight: 500;
            margin: 0 0.5rem;
            transition: color 0.3s;
        }

        .nav-link:hover {
            color: var(--primary-color) !important;
        }

        .btn-primary-custom {
            background: var(--primary-color);
            color: rgb(0, 0, 0);
            padding: 0.5rem 1.5rem;
            border-radius: 8px;
            border: none;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-primary-custom:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
        }

        /* Footer Styles */
        footer {
            background: #1f2937;
            color: #fff;
            padding: 3rem 0 1rem;
            margin-top: 4rem;
        }

        footer h5 {
            font-weight: 600;
            margin-bottom: 1.5rem;
        }

        footer a {
            color: #d1d5db;
            text-decoration: none;
            transition: color 0.3s;
        }

        footer p {
            color: #d1d5db;

        }

        footer a:hover {
            color: #fff;
        }

        .footer-bottom {
            border-top: 1px solid #374151;
            margin-top: 2rem;
            padding-top: 1.5rem;
        }

        .social-links a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background: #374151;
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            margin-right: 0.5rem;
            transition: all 0.3s;
        }

        .social-links a:hover {
            background: var(--primary-color);
            transform: translateY(-3px);
        }

        @media (max-width: 768px) {
            footer {
                text-align: center;
            }

            .social-links {
                justify-content: center;
                margin-top: 1rem;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    <!-- Header -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ url('https://mjm-bali.co.id/') }}">
                <img src="{{ asset('img/abd.jpg') }}" alt="Asian Bay Development" height="80">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/Career') }}">Home Page</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/About-us') }}">About Us</a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a href="{{ url('/login') }}" class="btn btn-primary-custom">
                            <i class="fas fa-book"></i> Requirements
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <img src="{{ asset('img/abd.jpg') }}" alt="PT. Mahendradata Jaya Mandiri"
                        height="125"style="margin-bottom:15px;">
                    <p>PT. Asian Bay Development was founded on November 23, 2012. We are a retail company operating in
                        Bali with two well-known supermarket brands, namely SE Supermarket and Uncle Jo Supermarket.</p>
                    <div class="social-links">
                        <a href="https://www.facebook.com/p/PT-Mahendradata-Jaya-Mandiri-61579008674856/"><i
                                class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a
                            href="https://glints.com/id/companies/pt-mahendradata-jaya-mandiri/55743ab7-b370-4e8a-acaf-598134009924"><i
                                class="fas fa-user-tie"></i></a>


                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5>Companies</h5>
                    <ul class="list-unstyled">
                        <li><a href="#">Asian Bay Developmemnt</a></li>
                        <li><a href="https://mjm-bali.co.id/">Mahendradata Jaya Mandiri</a></li>
                        <li><a href="https://tenjigroup.com/">Tenji Sushi</a></li>
                        <li><a href="https://superekonomi.co.id/">Super Ekonomi Supermarket</a></li>
                        <li><a href="https://unclejo.co.id/">Uncle Jo</a></li>
                        <li><a href="https://unclejo.co.id/">Bali in Bali</a></li>
                    </ul>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <h5>Contact Us</h5>
                    <ul class="list-unstyled">
                        <li>
                            <a href="https://maps.app.goo.gl/SEdEwn4wFaYVnzg56" target="_blank"
                                rel="noopener noreferrer">
                                <i class="fas fa-map"></i> Jl. Mahendradatta Selatan, Pemecutan Klod, Kec. Denpasar
                                Bar., Kota Denpasar, Bali 80119
                            </a>
                        </li>
                        <li>
                            <a href="https://wa.me/6281138310552" target="_blank" rel="noopener noreferrer">
                                <i class="fab fa-whatsapp"></i> HR Department
                            </a>
                        </li>
                        <li>
                            <a href="mailto:info@mjm-bali.co.id" target="_blank" rel="noopener noreferrer">
                                <i class="fas fa-envelope"></i> info@mjm-bali.co.id
                            </a>
                        </li>

                    </ul>
                </div>
            </div>
            <div class="footer-bottom text-center">
                <p class="mb-0">&copy; {{ date('Y') }} PT. Asian Bay Development. Developed By Edwin Sirait.</a>
                </p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>

</html> --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Asian Bay Development Career')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png" href="{{ asset('img/abd.ico') }}">

    <style>
        :root {
            /* Primary Colors */
            --primary-50: #fef7ed;
            --primary-100: #fde8cc;
            --primary-500: #BE7A14;
            --primary-600: #a56810;
            --primary-700: #8c580d;
            
            /* Neutral Colors */
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
            --gray-950: #e4e4e4;
            
            /* Semantic Colors */
            --success: #10b981;
            --warning: #f59e0b;
            --error: #ef4444;
            --info: #3b82f6;
            
            /* Shadows */
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            
            /* Transitions */
            --transition-base: all 0.2s ease-in-out;
            --transition-slow: all 0.3s ease-in-out;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--gray-100);
            background: var(--gray-950);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* Skip to Content Link (Accessibility) */
        .skip-to-content {
            position: absolute;
            top: -40px;
            left: 0;
            background: var(--primary-500);
            color: white;
            padding: 8px 16px;
            text-decoration: none;
            z-index: 100;
            border-radius: 0 0 4px 0;
        }

        .skip-to-content:focus {
            top: 0;
        }

        /* Improved Navbar */
        .navbar {
            background: rgba(31, 41, 55, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.2);
            padding: 0.75rem 0;
            transition: var(--transition-base);
            border-bottom: 1px solid rgba(190, 122, 20, 0.1);
        }

        .navbar.scrolled {
            padding: 0.5rem 0;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3);
        }

        .navbar-toggler {
            border: 2px solid var(--primary-500);
            padding: 0.5rem 0.75rem;
            transition: var(--transition-base);
        }

        .navbar-toggler:hover {
            background: rgba(190, 122, 20, 0.1);
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 3px rgba(190, 122, 20, 0.3);
            outline: none;
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml;charset=utf8,%3Csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke='%23BE7A14' stroke-width='2.5' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E");
            width: 24px;
            height: 24px;
        }

        .navbar-brand img {
            height: 60px;
            transition: var(--transition-base);
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
        }

        .navbar-brand img:hover {
            transform: scale(1.05);
        }

        .nav-link {
            color: var(--gray-100) !important;
            font-weight: 500;
            margin: 0 0.75rem;
            padding: 0.5rem 0.75rem !important;
            border-radius: 6px;
            transition: var(--transition-base);
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: var(--primary-500);
            transition: var(--transition-base);
        }

        .nav-link:hover,
        .nav-link:focus {
            color: var(--primary-500) !important;
            background: rgba(190, 122, 20, 0.1);
            outline: none;
        }

        .nav-link:hover::after {
            width: 80%;
        }

        .nav-link.active {
            color: var(--primary-500) !important;
            background: rgba(190, 122, 20, 0.15);
            font-weight: 600;
        }

        /* Search Bar in Navbar */
        .navbar-search {
            position: relative;
            max-width: 300px;
            margin: 0 1rem;
        }

        .navbar-search input {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(190, 122, 20, 0.3);
            color: var(--gray-100);
            padding: 0.5rem 2.5rem 0.5rem 1rem;
            border-radius: 8px;
            width: 100%;
            transition: var(--transition-base);
        }

        .navbar-search input:focus {
            outline: none;
            border-color: var(--primary-500);
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 0 0 3px rgba(190, 122, 20, 0.2);
        }

        .navbar-search input::placeholder {
            color: var(--gray-400);
        }

        .navbar-search .search-icon {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-400);
            pointer-events: none;
        }

        /* Improved Buttons */
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary-500), var(--primary-600));
            color: #ffffff;
            padding: 0.625rem 1.75rem;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            transition: var(--transition-base);
            box-shadow: 0 4px 6px rgba(190, 122, 20, 0.25);
            position: relative;
            overflow: hidden;
        }

        .btn-primary-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-primary-custom:hover::before {
            left: 100%;
        }

        .btn-primary-custom:hover {
            background: linear-gradient(135deg, var(--primary-600), var(--primary-700));
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(190, 122, 20, 0.35);
        }

        .btn-primary-custom:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(190, 122, 20, 0.4);
        }

        .btn-primary-custom:active {
            transform: translateY(0);
        }

        /* Loading Skeleton */
        .skeleton {
            background: linear-gradient(90deg, var(--gray-800) 25%, var(--gray-700) 50%, var(--gray-800) 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
            border-radius: 4px;
        }

        @keyframes loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* Scroll to Top Button */
        .scroll-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: var(--primary-500);
            color: white;
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition-slow);
            box-shadow: var(--shadow-lg);
            z-index: 1000;
        }

        .scroll-to-top.visible {
            opacity: 1;
            visibility: visible;
        }

        .scroll-to-top:hover {
            background: var(--primary-600);
            transform: translateY(-5px);
            box-shadow: var(--shadow-xl);
        }

        .scroll-to-top:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(190, 122, 20, 0.4);
        }

        /* Improved Footer */
        footer {
            /* background: linear-gradient(180deg, var(--gray-900) 0%, var(--gray-950) 100%); */
            background: rgba(31, 41, 55, 0.95);

            color: var(--gray-200);
            padding: 4rem 0 1.5rem;
            margin-top: 5rem;
            border-top: 1px solid rgba(190, 122, 20, 0.2);
        }

        footer h5 {
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: var(--gray-50);
            font-size: 1.125rem;
            position: relative;
            padding-bottom: 0.75rem;
        }

        footer h5::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 3px;
            background: var(--primary-500);
            border-radius: 2px;
        }

        footer a {
            color: var(--gray-300);
            text-decoration: none;
            transition: var(--transition-base);
            display: inline-block;
            padding: 0.25rem 0;
        }

        footer a:hover {
            color: var(--primary-500);
            transform: translateX(5px);
        }

        footer a:focus {
            outline: 2px solid var(--primary-500);
            outline-offset: 2px;
            border-radius: 2px;
        }

        footer p {
            color: var(--gray-300);
            line-height: 1.8;
        }

        footer ul li {
            margin-bottom: 0.75rem;
        }

        footer ul li i {
            margin-right: 0.5rem;
            color: var(--primary-500);
            width: 20px;
        }

        .footer-logo {
            margin-bottom: 1.25rem;
            filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.3));
        }

        .social-links {
            display: flex;
            gap: 0.75rem;
            margin-top: 1.5rem;
        }

        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            background: var(--gray-800);
            border: 2px solid transparent;
            border-radius: 50%;
            transition: var(--transition-base);
            padding: 0;
        }

        .social-links a:hover {
            background: var(--primary-500);
            border-color: var(--primary-500);
            transform: translateY(-5px) scale(1.1);
            box-shadow: 0 8px 16px rgba(190, 122, 20, 0.3);
        }

        .social-links a:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(190, 122, 20, 0.4);
        }

        .footer-bottom {
            border-top: 1px solid var(--gray-800);
            margin-top: 3rem;
            padding-top: 2rem;
        }

        .footer-bottom p {
            color: var(--gray-400);
            font-size: 0.875rem;
        }

        /* Mobile Responsive */
        @media (max-width: 991px) {
            .navbar-search {
                max-width: 100%;
                margin: 1rem 0;
            }

            .nav-link {
                margin: 0.25rem 0;
            }

            .social-links {
                justify-content: center;
            }
        }

        @media (max-width: 768px) {
            footer {
                text-align: center;
            }

            footer h5::after {
                left: 50%;
                transform: translateX(-50%);
            }

            footer a:hover {
                transform: none;
            }

            .navbar-brand img {
                height: 50px;
            }

            .btn-primary-custom {
                padding: 0.5rem 1.25rem;
                font-size: 0.875rem;
            }

            .scroll-to-top {
                bottom: 20px;
                right: 20px;
                width: 45px;
                height: 45px;
            }
        }

        @media (max-width: 576px) {
            .navbar-brand img {
                height: 45px;
            }

            footer {
                padding: 3rem 0 1rem;
            }

            .social-links a {
                width: 40px;
                height: 40px;
            }
        }

        *:focus-visible {
            outline: 2px solid var(--primary-500);
            outline-offset: 2px;
        }

        /* Print Styles */
        @media print {
            .navbar, footer, .scroll-to-top, .navbar-search {
                display: none;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    <a href="#main-content" class="skip-to-content">Skip to content</a>
    <nav class="navbar navbar-expand-lg sticky-top" role="navigation" aria-label="Main navigation">
        <div class="container">
            <a class="navbar-brand" href="{{ url('https://mjm-bali.co.id/') }}" aria-label="Asian Bay Development Home">
                <img src="{{ asset('img/abd.jpg') }}" alt="Asian Bay Development Logo">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ url('/') }}" aria-current="page">
                            <i class="fas fa-home me-1"></i> Home Page
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/about-us') }}">
                            <i class="fas fa-info-circle me-1"></i> About Us
                        </a>
                    </li>
                    <li class="nav-item d-lg-none d-xl-block">
                        <div class="navbar-search">
                            <input type="search" class="form-control" placeholder="Search jobs..." 
                                   aria-label="Search jobs">
                            <i class="fas fa-search search-icon"></i>
                        </div>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a href="{{ url('/login') }}" class="btn btn-primary-custom">
                            <i class="fas fa-clipboard-check me-2"></i> Requirements
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main id="main-content" role="main">
        @yield('content')
    </main>

    <!-- Scroll to Top Button -->
    <button class="scroll-to-top" id="scrollToTop" aria-label="Scroll to top">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- Footer -->
    <footer role="contentinfo">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <img src="{{ asset('img/abd.jpg') }}" alt="PT. Mahendradata Jaya Mandiri"
                        class="footer-logo" height="110">
                    <p>PT. Asian Bay Development was founded on November 23, 2012. We are a retail company operating in
                        Bali with two well-known supermarket brands, namely SE Supermarket and Uncle Jo Supermarket.</p>
                    <div class="social-links">
                        <a href="https://www.facebook.com/p/PT-Mahendradata-Jaya-Mandiri-61579008674856/" 
                           aria-label="Visit our Facebook page" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" aria-label="Visit our Twitter page" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" aria-label="Visit our LinkedIn page" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="https://glints.com/id/companies/pt-mahendradata-jaya-mandiri/55743ab7-b370-4e8a-acaf-598134009924" 
                           aria-label="Visit our Glints page" target="_blank" rel="noopener noreferrer">
                            <i class="fas fa-user-tie"></i>
                        </a>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5>Companies</h5>
                    <ul class="list-unstyled">
                        <li><a href="#">Asian Bay Development</a></li>
                        <li><a href="https://mjm-bali.co.id/" target="_blank" rel="noopener noreferrer">Mahendradata Jaya Mandiri</a></li>
                        <li><a href="https://tenjigroup.com/" target="_blank" rel="noopener noreferrer">Tenji Sushi</a></li>
                        <li><a href="https://superekonomi.co.id/" target="_blank" rel="noopener noreferrer">Super Ekonomi Supermarket</a></li>
                        <li><a href="https://unclejo.co.id/" target="_blank" rel="noopener noreferrer">Uncle Jo</a></li>
                        <li><a href="https://unclejo.co.id/" target="_blank" rel="noopener noreferrer">Bali in Bali</a></li>
                    </ul>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <h5>Contact Us</h5>
                    <ul class="list-unstyled">
                        <li>
                            <a href="https://maps.app.goo.gl/SEdEwn4wFaYVnzg56" target="_blank" rel="noopener noreferrer">
                                <i class="fas fa-map-marker-alt"></i> Jl. Mahendradatta Selatan, Pemecutan Klod, Kec. Denpasar Bar., Kota Denpasar, Bali 80119
                            </a>
                        </li>
                        <li>
                            <a href="https://wa.me/6281138310552" target="_blank" rel="noopener noreferrer">
                                <i class="fab fa-whatsapp"></i> HR Department
                            </a>
                        </li>
                        <li>
                            <a href="mailto:info@mjm-bali.co.id">
                                <i class="fas fa-envelope"></i> info@mjm-bali.co.id
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom text-center">
                <p class="mb-0">&copy; {{ date('Y') }} PT. Asian Bay Development. Developed By Edwin Sirait.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Scroll to Top Functionality
        const scrollToTopBtn = document.getElementById('scrollToTop');
        
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                scrollToTopBtn.classList.add('visible');
            } else {
                scrollToTopBtn.classList.remove('visible');
            }
        });

        scrollToTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Navbar Scroll Effect
        const navbar = document.querySelector('.navbar');
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Active Navigation Link
        const currentLocation = location.href;
        const menuItems = document.querySelectorAll('.nav-link');
        menuItems.forEach(item => {
            if (item.href === currentLocation) {
                item.classList.add('active');
                item.setAttribute('aria-current', 'page');
            }
        });

        // Search Functionality (Example)
        const searchInput = document.querySelector('.navbar-search input');
        if (searchInput) {
            searchInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    const searchTerm = e.target.value;
                    console.log('Searching for:', searchTerm);
                    // Implement actual search functionality here
                }
            });
        }
    </script>

    @stack('scripts')
</body>

</html>