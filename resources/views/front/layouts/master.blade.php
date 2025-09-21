<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>@yield('title') </title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&family=Roboto:wght@400;500;700&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    {{-- <link href="{{ asset('front') }}/lib/animate/animate.min.css" rel="stylesheet"> --}}
    <link href="{{ asset('front') }}/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">


    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('front') }}/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('front/') }}/css/style.css" rel="stylesheet">
</head>

<body>

    <!-- Spinner Start -->
  
    <!-- Spinner End -->



<!-- Navbar Start -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
    <div class="container-fluid px-4">
        <!-- Logo -->
        <a href="{{ url('/') }}" class="navbar-brand fw-bold fs-3 text-warning ms-3">
            <i class="fas fa-shopping-bag me-2"></i>Atom
        </a>

        <!-- Toggle Button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="fa fa-bars"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto  me-3 mb-2 mb-lg-0 align-items-lg-center">

                <!-- Home -->
                <li class="nav-item">
                    <a href="{{ url('/') }}"
                       class="nav-link {{ request()->is('/') ? 'active text-warning fw-bold' : '' }}">
                       <i class="fas fa-home me-1"></i> Home
                    </a>
                </li>

                <!-- Products -->
                <li class="nav-item">
                    <a href="{{ route('product') }}"
                       class="nav-link {{ request()->is('product') ? 'active text-warning fw-bold' : '' }}">
                       <i class="fas fa-box-open me-1"></i> Products
                    </a>
                </li>

                <!-- Dashboard -->
                @if(auth()->check())
                    <li class="nav-item">
                        <a href="{{ route('dashbord.index') }}"
                           {{-- class="nav-link {{ request()->is('dashbord*') ? 'active text-warning fw-bold' : '' }}">
                           <i class="fas fa-tachometer-alt me-1"></i> Dashboard --}}
                        </a>
                    </li>
                @endif

        

                <!-- Contact -->
                <li class="nav-item">
                    <a href="{{ url('/contact') }}"
                       class="nav-link {{ request()->is('contact') ? 'active text-warning fw-bold' : '' }}">
                       <i class="fas fa-envelope me-1"></i> Contact
                    </a>
                </li>

                        
                <li class="nav-item">
                    <a href="{{ route('product.cart') }}"
                       class="nav-link {{ request()->is('cart') ? 'active text-warning fw-bold' : '' }}">
                       <i class="fas fa-shopping-cart me-1"></i> Cart
                    </a>
                </li>
                <!-- Account Dropdown -->
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle me-1"></i> Account
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        @guest
                            @if(Route::has('login'))
                                <li><a class="dropdown-item" href="{{ route('login') }}"><i class="fas fa-sign-in-alt me-2"></i> Login</a></li>
                            @endif
                            @if(Route::has('register'))
                                <li><a class="dropdown-item" href="{{ route('register') }}"><i class="fas fa-user-plus me-2"></i> Register</a></li>
                            @endif
                        @else
                            <li class="dropdown-item-text fw-bold"><i class="fas fa-user me-2"></i> {{ Auth::user()->name }}</li>
                            <li>
                                <a class="dropdown-item text-warning " href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </a>
                            </li>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        @endguest
                    </ul>
                </li>

            </ul>
        </div>
    </div>
</nav>
<!-- Navbar End -->




    @yield('front_content')



    <!-- Footer Start -->

<div class="container-fluid bg-dark text-white pt-5 wow fadeIn" >
    <div class="container py-5">
        <div class="row g-5">

            <!-- Get In Touch -->
            <div class="col-12 col-md-6 col-lg-3">
                <h5 class="text-primary mb-4">Get In Touch</h5>
                <p>No dolore ipsum accusam no lorem. Invidunt sed clita kasd clita et et dolor sed dolor.</p>
                
                <p class="d-flex align-items-center mb-2">
                    <i class="fas fa-phone-alt me-2 text-primary"></i>
                    <strong class="me-1">Phone:</strong>
                    <span class="text-warning">01225399159</span>
                </p>

                <p class="d-flex align-items-center mb-2">
                    <i class="fas fa-envelope me-2 text-primary"></i>
                    <strong class="me-1">Email:</strong>
                    <a href="mailto:samiralsaied07@gmail.com" class="text-warning">
                        samiralsaied07@gmail.com
                    </a>
                </p>

                <p class="d-flex align-items-center mb-0">
                    <i class="fas fa-map-marker-alt me-2 text-primary"></i>
                    <strong class="me-1">Address:</strong>
                    <span class="text-warning">tanta</span>
                </p>
            </div>

            <!-- Customer Service -->
            <div class="col-12 col-md-6 col-lg-3">
                <h5 class="text-primary mb-4">Customer Service</h5>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <a href="#" class="text-white text-decoration-none d-flex align-items-center">
                            <i class="fas fa-angle-right me-2 text-primary"></i>Home
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="#" class="text-white text-decoration-none d-flex align-items-center">
                            <i class="fas fa-angle-right me-2 text-primary"></i>Products
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="#" class="text-white text-decoration-none d-flex align-items-center">
                            <i class="fas fa-angle-right me-2 text-primary"></i>Cart
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-white text-decoration-none d-flex align-items-center">
                            <i class="fas fa-angle-right me-2 text-primary"></i>Contact Us
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Follow Us -->
            <div class="col-12 col-md-6 col-lg-3">
                <h5 class="text-primary mb-4">Follow Us</h5>
                <div class="d-flex gap-2">
                    <a class="btn btn-outline-primary btn-square rounded-circle p-3 d-flex align-items-center justify-content-center" href="#"><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-outline-primary btn-square rounded-circle p-3 d-flex align-items-center justify-content-center" href="#"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-outline-primary btn-square rounded-circle p-3 d-flex align-items-center justify-content-center" href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a class="btn btn-outline-primary btn-square rounded-circle p-3 d-flex align-items-center justify-content-center" href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-12 col-md-6 col-lg-3">
                <h5 class="text-primary mb-4">Quick Links</h5>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <a href="#" class="text-white text-decoration-none d-flex align-items-center">
                            <i class="fas fa-angle-right me-2 text-primary"></i>About Us
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="#" class="text-white text-decoration-none d-flex align-items-center">
                            <i class="fas fa-angle-right me-2 text-primary"></i>FAQ
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="#" class="text-white text-decoration-none d-flex align-items-center">
                            <i class="fas fa-angle-right me-2 text-primary"></i>Privacy Policy
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-white text-decoration-none d-flex align-items-center">
                            <i class="fas fa-angle-right me-2 text-primary"></i>Terms & Conditions
                        </a>
                    </li>
                </ul>
            </div>

        </div>

        <hr class="bg-secondary my-4">

        <div class="text-center small">
            &copy; 2025 <strong>Your Company</strong>. All Rights Reserved | Developed by <span class="text-warning">Samir Alsaied</span>
        </div>
    </div>
</div>




    {{-- <div class="container-fluid footer py-5 wow fadeIn" data-wow-delay="0.2s">
        <div class="container py-5">

            <div class="row g-5">
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item d-flex flex-column">
                        <div class="footer-item">
                            <h4 class="text-primary mb-4">Get In Touch</h4>
                            <p class="mb-3">No dolore ipsum accusam no lorem. Invidunt sed clita kasd clita et et
                                dolor sed dolor. Rebum tempor no vero est magna amet no
                            </p>

                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item d-flex flex-column">
                        <h4 class="text-primary mb-4">Customer Service</h4>
                        <a href="#" class=""><i class="fas fa-angle-right me-2"></i> Home</a>
                        <a href="#" class=""><i class="fas fa-angle-right me-2"></i> products</a>
                        <a href="#" class=""><i class="fas fa-angle-right me-2"></i> cart</a>
                        <a href="#" class=""><i class="fas fa-angle-right me-2"></i> contact us</a>








                    </div>
                </div>

                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item d-flex flex-column">
                        <h4 class="text-primary mb-4">Follow Us</h4>
                        <div class="d-flex gap-3 text-center">
                            <a class="btn btn-primary btn-square mr-2" href="#"><i
                                    class="fab fa-twitter"></i></a>
                            <a class="btn btn-primary btn-square mr-2" href="#"><i
                                    class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-primary btn-square mr-2" href="#"><i
                                    class="fab fa-linkedin-in"></i></a>
                            <a class="btn btn-primary btn-square" href="#"><i class="fab fa-instagram"></i></a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div> --}}
    <!-- Footer End -->


    <!-- Copyright Start -->

    <!-- Copyright End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-primary btn-lg-square back-to-top"><i class="fa fa-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('front') }}/lib/wow/wow.min.js"></script>
    <script src="{{ asset('front') }}/lib/owlcarousel/owl.carousel.min.js"></script>


    <!-- Template Javascript -->
    <script src="{{ asset('front') }}/js/main.js"></script>
</body>

</html>
