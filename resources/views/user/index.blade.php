<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lex & Justitia | Luxury Legal Services</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Open+Sans:wght@400;600&display=swap"
        rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('asset/css/welcomestyle.css') }}">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>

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
            <a class="navbar-brand" href="{{route('home')}}">
                <i class="fas fa-scale-balanced me-2"></i>LEX & JUSTITIA
            </a>
            <button class="navbar-toggler gold-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto align-items-center">
                    <li class="nav-item"><a class="nav-link active" href="{{route('home')}}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{route('about')}}">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{route('services')}}">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{route('cases')}}">Case Results</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{route('contact')}}">Contact</a></li>
                </ul>
                <div class="d-flex align-items-center">
                    <a href="{{route('login')}}" class="btn btn-gold fw-bold  px-4 me-2">LOGIN</a>
                    <a href="{{route('register')}}" class="btn btn-gold fw-bold px-4">REGISTER</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero-section">
        <div class="container hero-content">
            <div class="row">
                <div class="col-lg-8">
                    <h1 class="display-3 fw-bold">Fighting for the<br><span class="text-gold">Justice
                            You Deserve.</span></h1>
                    <p class="lead text-light mb-4" style="max-width: 600px;">Protecting your rights, your future, and
                        your legacy with unwavering dedication and proven results.</p>
                    <a href="{{route('register')}}" class="btn btn-gold btn-lg">Book an Appointment</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Feature Overlay -->
    <div class="container hero-overlay-container">
        <div class="row g-4">
            <!-- Card 1 -->
            <div class="col-md-6 col-lg-3">
                <a href="{{route('expert-lawyers')}}" class="text-decoration-none text-white">
                    <div class="hero-card text-center">
                        <i class="fas fa-gavel fa-2x text-gold"></i>
                        <h3 class="text-white">Expert Lawyers</h3>
                        <p class="small text-white mb-0">Decades of combined experience in high-stakes litigation.</p>
                    </div>
                </a>
            </div>
            <!-- Card 2 -->
            <div class="col-md-6 col-lg-3">
                <a href="{{route('ethical-practices')}}" class="text-decoration-none text-white">
                    <div class="hero-card text-center">
                        <i class="fas fa-balance-scale fa-2x text-gold"></i>
                        <h3 class="text-white">Ethical Practices</h3>
                        <p class="small text-white mb-0">Upholding the highest standards of integrity and transparency.
                        </p>
                    </div>
                </a>
            </div>
            <!-- Card 3 -->
            <div class="col-md-6 col-lg-3">
                <a href="{{route('strategic-advocacy')}}" class="text-decoration-none text-white">
                    <div class="hero-card text-center">
                        <i class="fas fa-chess-knight fa-2x text-gold"></i>
                        <h3 class="text-white">Strategic Advocacy</h3>
                        <p class="small text-white mb-0">Innovative legal strategies tailored to your unique objectives.
                        </p>
                    </div>
                </a>
            </div>
            <!-- Card 4 -->
            <div class="col-md-6 col-lg-3">
                <a href="{{route('goal-driven')}}" class="text-decoration-none text-white">
                    <div class="hero-card text-center">
                        <i class="fas fa-bullseye fa-2x text-gold"></i>
                        <h3 class="text-white">Goal Driven</h3>
                        <p class="small text-white mb-0">Relentlessly focused on achieving the best possible outcome.
                        </p>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Divider/Spacer after overlay -->
    <div class="py-5 bg-black">
        <div class="container text-center pt-5">
            <div class="divider mx-auto bg-gold" style="width: 100px; height: 2px;"></div>
        </div>
    </div>

    <!-- Work Process Section -->
    <section class="process-section">
        <div class="container">
            <div class="row align-items-center">
                <!-- Left Column: Content -->
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="process-label">Work Process</div>
                    <h2 class="display-4 fw-bold text-white mb-5">Navigating the Law: <br>Your Assurance of Peace</h2>

                    <div class="process-list">
                        <!-- Step 1 -->
                        <div class="process-item">
                            <div class="process-icon">
                                <i class="fas fa-comments"></i>
                            </div>
                            <div class="process-content">
                                <h4>Initial Consultation</h4>
                                <p>We begin with a confidential discussion to understand your unique situation and
                                    objectives.</p>
                            </div>
                        </div>
                        <!-- Step 2 -->
                        <div class="process-item">
                            <div class="process-icon">
                                <i class="fas fa-file-contract"></i>
                            </div>
                            <div class="process-content">
                                <h4>Case Evaluation</h4>
                                <p>Our team conducts a rigorous analysis of the facts, evidence, and applicable laws.
                                </p>
                            </div>
                        </div>
                        <!-- Step 3 -->
                        <div class="process-item">
                            <div class="process-icon">
                                <i class="fas fa-chess-queen"></i>
                            </div>
                            <div class="process-content">
                                <h4>Legal Strategy</h4>
                                <p>We design a bespoke roadmap to navigate the complexities and secure a favorable
                                    outcome.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Image with Frame -->
                <div class="col-lg-6 ps-lg-5">
                    <div class="process-image-wrapper">
                        <div class="process-image-inner">
                            <img src="{{ asset('asset/images/work2.jpg') }}" alt="Legal Meeting">
                        </div>
                        <div class="custom-border-frame"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats & Video Section -->
    <section class="stats-section mt-5">
        <div class="container">
            <!-- Top Row: Counters -->
            <div class="row g-4">
                <div class="col-6 col-md-3">
                    <div class="stat-box h-100">
                        <span class="stat-number">1K+</span>
                        <span class="stat-label">Completed Projects</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-box h-100">
                        <span class="stat-number">358+</span>
                        <span class="stat-label">Happy Clients</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-box h-100">
                        <span class="stat-number">25+</span>
                        <span class="stat-label">Winning Awards</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-box h-100">
                        <span class="stat-number">10+</span>
                        <span class="stat-label">Worldwide Offices</span>
                    </div>
                </div>
            </div>

            <!-- Bottom Row: CTA -->
            <div class="row video-cta-row align-items-center">
                <div class="col-lg-7 mb-4 mb-lg-0">
                    <h2 class="h1 fw-bold text-white">We ensure clear communication and accountability at every stage.
                    </h2>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="container">
            <div class="text-center mb-5">
                <p class="faq-subheader">You May Want To Know</p>
                <h2 class="display-4 fw-bold text-white">FREQUENTLY ASKED QUESTIONS</h2>
                <div class="divider mx-auto mt-3 bg-gold" style="width: 60px; height: 3px;"></div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="accordion accordion-custom" id="faqAccordion">
                        <!-- FAQ 1 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseOne">
                                    MY WIFE IS NOT ALLOWING ME TO SEE MY CHILDREN, WHAT CAN I DO?
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show"
                                data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Parental rights are fundamental. Our family law experts can help you file an
                                    emergency motion for visitation rights or modify an existing custody order. We
                                    prioritize the best interests of the child while aggressively defending your
                                    parental rights in court.
                                </div>
                            </div>
                        </div>
                        <!-- FAQ 2 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseTwo">
                                    WHAT PAPERWORK DO I NEED TO COMPLETE TO FILE FOR DIVORCE?
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    The specific forms vary by jurisdiction but typically include a Complaint for
                                    Divorce, a Summons, and Financial Disclosures. Our team handles all documentation to
                                    ensure accuracy and compliance with local court rules, preventing costly delays.
                                </div>
                            </div>
                        </div>
                        <!-- FAQ 3 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseThree">
                                    HOW TO MAKE A GENERAL DIARY AND HOW MUCH MONEY IS SPENT?
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Filing a General Diary (GD) entry is often the first step in documenting a legal
                                    concern. It is filed at the local police station. While the filing fee itself is
                                    nominal, costs arise if further legal action is required based on the GD. We can
                                    guide you through this process.
                                </div>
                            </div>
                        </div>
                        <!-- FAQ 4 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseFour">
                                    WHY, HOW, WHERE DO WE NEED TO KEEP CORPORATE RECORDS?
                                </button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Corporate records must be maintained at your registered office to comply with
                                    statutory regulations. These include minutes, bylaws, and stock ledgers. Proper
                                    record-keeping protects the "corporate veil," shielding personal assets from
                                    business liabilities.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
                        &copy; 2024 Lex & Justitia. All Rights Reserved.
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <a href="#" class="text-secondary text-decoration-none me-3 hover-white">Privacy Policy</a>
                        <a href="#" class="text-secondary text-decoration-none hover-white">Terms of Service</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>