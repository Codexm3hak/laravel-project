<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Lex & Justitia</title>
    <!-- Google Fonts: Playfair Display & Open Sans -->
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Open+Sans:wght@400;600&family=Dancing+Script:wght@700&display=swap"
        rel="stylesheet">
    <link href="{{ asset('asset/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('asset/css/welcomestyle.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="cinema-body">
    <!-- Top Bar -->
    <div class="top-bar d-none d-lg-block">
        <div class="container d-flex justify-content-between">
            <div class="d-flex">
                <span class="me-4"><i class="fas fa-phone-alt"></i> +1 (555) 123-4567</span>
                <span><i class="fas fa-envelope"></i> contact@lexjustitia.com</span>
            </div>
            <div>
                <span><i class="fas fa-map-marker-alt"></i> New York, NY</span>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{route('home')}}"><i class="fas fa-scale-balanced me-2"></i>LEX &
                JUSTITIA</a>
            <button class="navbar-toggler gold-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="{{route('home')}}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{route('about')}}">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{route('services')}}">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{route('cases')}}">Case Results</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{route('contact')}}">Contact</a></li>
                    <li class="nav-item ms-lg-3"><a href="{{route('login')}}" class="btn btn-gold px-4">Client Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    @yield('content')

    <!-- Footer -->

     <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <!-- Col 1: Brand info -->
                <div class="col-lg-4 mb-5 mb-lg-0 pe-lg-5">
                    <a class="navbar-brand d-block mb-4" href="{{route('home')}}">
                        <i class="fas fa-scale-balanced me-2 text-gold"></i><span class="text-white">LEX &
                            JUSTITIA</span>
                    </a>
                    <p>Defending your legacy with uncompromising excellence. We provide sophisticated legal
                        representation for high-net-worth individuals and corporations worldwide.</p>
                    <div class="social-icons mt-4">
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>

                <!-- Col 2: Quick Links -->
                <div class="col-md-6 col-lg-2 mb-4 mb-md-0">
                    <h5>Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="{{route('home')}}">Home</a></li>
                        <li><a href="{{route('about')}}">About Us</a></li>
                        <li><a href="{{route('services')}}">Practice Areas</a></li>
                        <li><a href="{{route('cases')}}">Case Results</a></li>
                        <li><a href="{{route('contact')}}">Contact</a></li>
                    </ul>
                </div>

                <!-- Col 3: Practice Areas -->
                <div class="col-md-6 col-lg-3 mb-4 mb-md-0">
                    <h5>Legal Services</h5>
                    <ul class="footer-links">
                        <li><a href="#">Corporate Law</a></li>
                        <li><a href="#">Family Law</a></li>
                        <li><a href="#">Criminal Defense</a></li>
                        <li><a href="#">Intellectual Property</a></li>
                        <li><a href="#">Real Estate</a></li>
                    </ul>
                </div>

                <!-- Col 4: Contact -->
                <div class="col-lg-3">
                    <h5>Get In Touch</h5>
                    <div class="footer-contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>123 Legal Avenue, Suite 100<br>New York, NY 10001</span>
                    </div>
                    <div class="footer-contact-item">
                        <i class="fas fa-phone-alt"></i>
                        <span>+1 (555) 123-4567<br>+1 (555) 987-6543</span>
                    </div>
                    <div class="footer-contact-item">
                        <i class="fas fa-envelope"></i>
                        <span>contact@lexjustitia.com<br>info@lexjustitia.com</span>
                    </div>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="footer-bottom">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        &copy; 2026 Lex & Justitia. All Rights Reserved.
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <a href="#" class="text-white-50 text-decoration-none me-3 hover-white">Privacy Policy</a>
                        <a href="#" class="text-white-50 text-decoration-none hover-white">Terms of Service</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>


    <!-- <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <p>&copy; 2023 Lex & Justitia. All rights reserved.</p>
                </div>
                <div class="col-lg-6 text-lg-end">
                    <a href="#" class="me-2"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="me-2"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="me-2"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="me-2"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
    </footer> -->

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('asset/js/main.js') }}"></script>
</body>

</html>