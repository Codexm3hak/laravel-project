<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Admin Dashboard</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="{{ asset('asset/img/favicon.ico') }}" rel="icon">

    <!-- Google Web Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('asset/lib/owlcarousel/asset/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('asset/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css') }}" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('asset/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('asset/css/style.css') }}" rel="stylesheet">

    <!-- Antigravity Gold Theme Overrides -->
    <style>
        :root {
            --primary: #d4af37;
            --secondary: #000000;
            --light: #f8f9fa;
            --dark: #000000;
            --card-bg: #111111;
            --text-muted: #adb5bd;
        }

        body {
            background-color: var(--dark);
            color: var(--light);
            font-family: 'Open Sans', sans-serif;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        .navbar-brand {
            font-family: 'Playfair Display', serif !important;
            color: var(--primary) !important;
            letter-spacing: 1px;
        }

        .text-primary {
            color: #d4af37 !important;
        }

        .text-white-50 {
            color: var(--text-muted) !important;
        }

        .bg-primary {
            background-color: #d4af37 !important;
        }

        .btn-primary {
            background-color: #d4af37;
            border-color: #d4af37;
            color: #000;
            font-weight: 600;
            transition: all 0.3s ease;
            font-family: 'Open Sans', sans-serif;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-primary:hover {
            background-color: #fff;
            border-color: #fff;
            color: #000;
            box-shadow: 0 0 15px rgba(212, 175, 55, 0.5);
        }

        .btn-outline-primary {
            color: #d4af37;
            border-color: #d4af37;
            transition: all 0.3s ease;
        }

        .btn-outline-primary:hover {
            background-color: #d4af37;
            color: #000;
            box-shadow: 0 0 10px rgba(212, 175, 55, 0.3);
        }

        .sidebar {
            background: #000000 !important;
            border-right: 1px solid rgba(212, 175, 55, 0.3);
            box-shadow: 5px 0 15px rgba(0, 0, 0, 0.5);
        }

        .sidebar .navbar .navbar-brand h3 {
            color: #d4af37 !important;
            font-weight: 700;
            text-transform: uppercase;
        }

        .sidebar .navbar .nav-link {
            color: #f8f9fa !important;
            border-left: 3px solid transparent;
            margin-bottom: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .sidebar .navbar .nav-link i {
            background: #111 !important;
            color: #d4af37 !important;
            border: 1px solid rgba(212, 175, 55, 0.2);
            transition: all 0.3s ease;
            width: 35px;
            height: 35px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .sidebar .navbar .nav-link:hover,
        .sidebar .navbar .nav-link.active {
            color: #d4af37 !important;
            background: rgba(212, 175, 55, 0.08) !important;
            border-left: 3px solid #d4af37;
        }

        .sidebar .navbar .nav-link:hover i,
        .sidebar .navbar .nav-link.active i {
            background: #d4af37 !important;
            color: #000 !important;
            border-color: #d4af37;
        }

        .content {
            background: #000000 !important;
        }

        .content .navbar {
            background: #000000 !important;
            border-bottom: 1px solid rgba(212, 175, 55, 0.3);
            padding: 15px 25px !important;
        }

        .bg-secondary {
            background-color: #111111 !important;
            border: 1px solid rgba(212, 175, 55, 0.1);
        }

        .card,
        .dropdown-menu {
            background-color: #111111 !important;
            border: 1px solid rgba(212, 175, 55, 0.2) !important;
            color: #f8f9fa !important;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5) !important;
        }

        .dropdown-item {
            color: #f8f9fa !important;
            padding: 10px 20px;
        }

        .dropdown-item:hover {
            background-color: rgba(212, 175, 55, 0.15) !important;
            color: #d4af37 !important;
        }

        .dropdown-divider {
            border-top: 1px solid rgba(212, 175, 55, 0.1);
        }

        .table {
            color: #f8f9fa !important;
        }

        .table thead th {
            border-bottom: 2px solid rgba(212, 175, 55, 0.3) !important;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
        }

        .table td {
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            padding: 15px 10px;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(212, 175, 55, 0.03) !important;
        }

        .footer {
            background-color: #000000 !important;
            border-top: 2px solid #d4af37;
            padding: 20px 0;
        }

        .form-control {
            background-color: #050505 !important;
            border: 1px solid #333 !important;
            color: #fff !important;
            padding: 12px 15px;
        }

        .form-control:focus {
            border-color: #d4af37 !important;
            box-shadow: 0 0 8px rgba(212, 175, 55, 0.2) !important;
        }

        .badge.bg-primary {
            color: #000 !important;
            font-weight: 700;
        }

        .border-dashed {
            border-style: dashed !important;
        }

        /* Scrollbar styling */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #000;
        }

        ::-webkit-scrollbar-thumb {
            background: #222;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #d4af37;
        }
    </style>
</head>

<body>
    <div class="container-fluid position-relative d-flex p-0">
        <!-- Spinner Start -->
        <div id="spinner"
            class="show bg-dark position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->


        <!-- Sidebar Start -->
        <div class="sidebar ">
            <nav class="navbar bg-secondary navbar-dark">
                <a href="{{ route('admin.dashboard') }}" class="navbar-brand mx-4 mb-3">
                    <h3 class="text-primary">Admin Portal</h3>
                </a>
                <div class="d-flex align-items-center ms-4 mb-4">
                    <div class="position-relative">
                        <img class="rounded-circle" src="{{ asset('asset/img/client.jpg') }}" alt=""
                            style="width: 40px; height: 40px;">
                        <div
                            class="bg-success rounded-circle border-2 border-white position-absolute end-0 bottom-0 p-1">
                        </div>
                    </div>
                    <div class="ms-3">
                        <h6 class="mb-0">{{ Auth::user()->name }}</h6>
                        <span>Admin</span>
                    </div>
                </div>
                <div class="navbar-nav w-100">
                    <a href="{{ route('admin.dashboard') }}"
                        class="nav-item nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fa fa-tachometer-alt me-2"></i>Dashboard </a>
                    <a href="{{ route('admin.user-management') }}"
                        class="nav-item nav-link   {{ request()->routeIs('admin.user-management') ? 'active' : '' }}"><i
                            class="fa fa-th me-2"></i>User Management</a>
                    <a href="{{ route('admin.lawyer-verification') }}"
                        class="nav-item nav-link {{ request()->routeIs('admin.lawyer-verification') ? 'active' : '' }}"><i
                            class="fa fa-th me-2"></i>Lawyer Verification</a>
                    <a href="{{ route('admin.case-management') }}"
                        class="nav-item nav-link {{ request()->routeIs('admin.case-management') ? 'active' : '' }}"><i
                            class="fa fa-edit me-2"></i>Case Management</a>
                    <a href="{{ route('admin.appointments') }}"
                        class="nav-item nav-link {{ request()->routeIs('admin.appointments') ? 'active' : '' }}"><i
                            class="fa fa-envelope me-2"></i>Appointments</a>
                    <a href="{{ route('admin.reviews-ratings') }}"
                        class="nav-item nav-link {{ request()->routeIs('admin.reviews-ratings') ? 'active' : '' }}"><i
                            class="fa fa-gavel me-2"></i>Reviews & Ratings</a>
                    <a href="{{ route('admin.profile') }}"
                        class="nav-item nav-link {{ request()->routeIs('admin.profile') ? 'active' : '' }}"><i
                            class="fa fa-chart-bar me-2"></i>Profile</a>
                    <hr class="border-secondary mx-3">

                    <form method="POST" action="{{ route('logout') }}" id="logout-form-sidebar">
                        @csrf
                        <a href="#" onclick="document.getElementById('logout-form-sidebar').submit();"
                            class="nav-item nav-link">
                            <i class="fa fa-sign-out-alt me-2"></i>Logout
                        </a>
                    </form>

                </div>
            </nav>
        </div>
        <!-- Sidebar End -->


        <!-- Content Start -->
        <div class="content">
            <!-- Navbar Start -->
            <nav class="navbar navbar-expand bg-secondary navbar-dark sticky-top px-4 py-0">
                <a href="{{ route('admin.dashboard') }}" class="navbar-brand d-flex d-lg-none me-4">
                    <h2 class="text-primary mb-0"><i class="fas fa-scale-balanced"></i></h2>
                </a>
                <a href="#" class="sidebar-toggler flex-shrink-0">
                    <i class="fa fa-bars"></i>
                </a>
                <form class="d-none d-md-flex ms-4">
                    <input class="form-control bg-dark border-0" type="search" placeholder="Search">
                </form>
                <div class="navbar-nav align-items-center ms-auto">
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fa fa-envelope me-lg-2"></i>
                            <span class="d-none d-lg-inline-flex">Message</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end bg-secondary border-0 rounded-0 rounded-bottom m-0">
                            <a href="#" class="dropdown-item">
                                <div class="d-flex align-items-center">
                                    <img class="rounded-circle" src="{{ asset('asset/img/user.jpg') }}" alt=""
                                        style="width: 40px; height: 40px;">
                                    <div class="ms-2">
                                        <h6 class="fw-normal mb-0">Jhon send you a message</h6>
                                        <small>15 minutes ago</small>
                                    </div>
                                </div>
                            </a>
                            <hr class="dropdown-divider">
                            <a href="#" class="dropdown-item">
                                <div class="d-flex align-items-center">
                                    <img class="rounded-circle" src="{{ asset('asset/img/client.jpg') }}" alt=""
                                        style="width: 40px; height: 40px;">
                                    <div class="ms-2">
                                        <h6 class="fw-normal mb-0">Jhon send you a message</h6>
                                        <small>15 minutes ago</small>
                                    </div>
                                </div>
                            </a>
                            <hr class="dropdown-divider">
                            <a href="#" class="dropdown-item">
                                <div class="d-flex align-items-center">
                                    <img class="rounded-circle" src="{{ asset('asset/img/user.jpg') }}" alt=""
                                        style="width: 40px; height: 40px;">
                                    <div class="ms-2">
                                        <h6 class="fw-normal mb-0">Jhon send you a message</h6>
                                        <small>15 minutes ago</small>
                                    </div>
                                </div>
                            </a>
                            <hr class="dropdown-divider">
                            <a href="{{ route('admin.appointments') }}" class="dropdown-item text-center">See all
                                message</a>
                        </div>
                    </div>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fa fa-bell me-lg-2"></i>
                            <span class="d-none d-lg-inline-flex">Notification</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end bg-secondary border-0 rounded-0 rounded-bottom m-0">
                            <a href="#" class="dropdown-item">
                                <h6 class="fw-normal mb-0">Profile updated</h6>
                                <small>15 minutes ago</small>
                            </a>
                            <hr class="dropdown-divider">
                            <a href="#" class="dropdown-item">
                                <h6 class="fw-normal mb-0">New user added</h6>
                                <small>15 minutes ago</small>
                            </a>
                            <hr class="dropdown-divider">
                            <a href="#" class="dropdown-item">
                                <h6 class="fw-normal mb-0">Password changed</h6>
                                <small>15 minutes ago</small>
                            </a>
                            <hr class="dropdown-divider">
                            <a href="#" class="dropdown-item text-center">See all notifications</a>
                        </div>
                    </div>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <img class="rounded-circle me-lg-2" src="{{ asset('asset/img/client.jpg') }}" alt=""
                                style="width: 40px; height: 40px;">
                            <span class="d-none d-lg-inline-flex">{{ Auth::user()->name }} </span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end bg-secondary border-0 rounded-0 rounded-bottom m-0">
                            <a href="{{ route('admin.profile') }}" class="dropdown-item">My Profile</a>
                            <a href="#" class="dropdown-item">Settings</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">Log Out</button>
                            </form>
                        </div>
                    </div>
                </div>
            </nav>
            <!-- Navbar End -->

            @yield('content')

            <!-- Footer Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="bg-secondary rounded-top p-4">
                    <div class="row">
                        <div class="col-12 col-sm-6 text-center text-sm-start">
                            &copy; <a href="#">Your Site Name</a>, All Right Reserved.
                        </div>
                        <div class="col-12 col-sm-6 text-center text-sm-end">
                            <!--/*** This template is free as long as you keep the footer author’s credit link/attribution link/backlink. If you'd like to use the template without the footer author’s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/-->
                            Designed By <a href="https://htmlcodex.com">HTML Codex</a>
                            <br>Distributed By: <a href="https://themewagon.com" target="_blank">ThemeWagon</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Footer End -->
        </div>
        <!-- Content End -->


        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('asset/lib/chart/chart.min.js') }}"></script>
    <script src="{{ asset('asset/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('asset/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('asset/lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('asset/lib/tempusdominus/js/moment.min.js') }}"></script>
    <script src="{{ asset('asset/lib/tempusdominus/js/moment-timezone.min.js') }}"></script>
    <script src="{{ asset('asset/lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js') }}"></script>

    <!-- Template Javascript -->
    <script src="{{ asset('asset/js/main.js') }}"></script>
</body>

</html>