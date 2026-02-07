@extends('user.layout')

@section('content')

    <!-- Hero Section -->
    <section class="py-5 text-center bg-black">
        <div class="container">
            <h1 class="display-4 fw-bold text-gold">About Us</h1>
            <p class="lead text-white">Comprehensive legal solutions for complex challenges.</p>
        </div>
    </section>

    <!-- Welcome Section -->
    <section class="welcome-section py-5">
        <div class="container">
            <div class="row align-items-center">
                <!-- Left: Image with offset and vertical text -->
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="welcome-image-wrapper">
                        <div class="vertical-text">Alexander Vance</div>
                        <img src="{{ asset('asset/images/lawyer-hero.png') }}" alt="Alexander Vance" class="img-fluid welcome-img">
                    </div>
                </div>
                <!-- Right: Content -->
                <div class="col-lg-6 ps-lg-5">
                    <span class="story-sub mb-2 d-block">About Us</span>
                    <h2 class="display-4 cinema-title mb-4" style="line-height: 1.2;">Welcome to Lex & Justitia Lawfirm
                    </h2>
                    <p class="lead text-white mb-4">We denounce with righteous indignation and dislike men who are so
                        beguiled and demoralized by the charms of pleasure of the moment, so blinded by desire, that
                        they cannot foresee the pain and trouble that are bound to ensue; and equal blame belongs to
                        those who fail in their duty through weakness of will.</p>
                    <p class="text-grey mb-5">These cases are perfectly simple and easy to distinguish. In a free hour,
                        when our power of choice when nothing prevents our being able to do what we like best, every
                        pleasure is to be welcomed and every pain avoided. Ut enim ad minim veniam, quis nostrud
                        exercitation.</p>

                    <div class="signature-area">
                        <div class="signature-text">Alexander Vance</div>
                        <div class="signature-title text-gold small fw-bold">CEO & FOUNDER OF LEX & JUSTITIA</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- All the Perks Section -->
    <section class="perks-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-5 mb-lg-0">
                    <h2 class="display-4 cinema-title mb-4">All the Perks</h2>
                    <p class="lead text-grey">Experience premium legal representation with our exclusive client benefits
                        and strategic advocacy designed for your peace of mind.</p>
                </div>
                <div class="col-lg-7">
                    <div class="perks-grid-box">
                        <div class="row">
                            <div class="col-md-6 perk-item"><i class="fas fa-check text-gold me-2"></i> Expert
                                Litigation</div>
                            <div class="col-md-6 perk-item"><i class="fas fa-check text-gold me-2"></i> 24/7 Support
                            </div>
                            <div class="col-md-6 perk-item"><i class="fas fa-check text-gold me-2"></i> Private Consults
                            </div>
                            <div class="col-md-6 perk-item"><i class="fas fa-check text-gold me-2"></i> Strategic Prep
                            </div>
                            <div class="col-md-6 perk-item"><i class="fas fa-check text-gold me-2"></i> Global Advocacy
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Story Section -->
    <section class="story-section text-center">
        <div class="container">
            <span class="story-sub mb-3 d-block">Our Story</span>
            <h2 class="cinema-title mb-5">A Passion for Justice</h2>
            <div class="story-text">
                <p class="mb-4">Founded on the principles of integrity and excellence, Lex & Justitia has grown from a
                    boutique practice into a global powerhouse. Behind every case file is a human story—a family seeking
                    stability, an entrepreneur protecting a dream, or an individual fighting for their reputation.</p>
                <p class="mb-4">We don’t just practice law; we partner with people during some of the most challenging
                    chapters of their lives. Our attorneys combine deep legal knowledge with a compassionate approach,
                    ensuring that you never feel like just another case number.</p>
                <p>Today, Lex & Justitia stands as a beacon of legal excellence, serving high-net-worth individuals and
                    corporations worldwide. Our commitment to justice remains unchanged as we continue to push the
                    boundaries of what sophisticated legal representation can be.</p>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-5" style="background: rgba(255,255,255,0.01);">
        <div class="container">
            <h2 class="cinema-title text-center mb-5">Why Choose Us</h2>
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="testimonial-card border border-gold p-3">
                        <i class="fas fa-quote-left quote-icon text-gold"></i>
                        <p class="mt-4">"Defending your legacy with uncompromising excellence. The tactical acumen here
                            is matched by none."</p>
                        <div class="mt-auto">
                            <strong>- James Wilson</strong>
                            <p class="small text-white-50 mb-0">Corporate Client</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="testimonial-card border border-gold p-3">
                        <i class="fas fa-quote-left quote-icon text-gold"></i>
                        <p class="mt-4">"They leverage the law to open new pathways. A shared commitment to achieving
                            the justice you deserve."</p>
                        <div class="mt-auto">
                            <strong>- Sarah Jenkins</strong>
                            <p class="small text-white-50 mb-0">Entrepreneur</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="testimonial-card border border-gold p-3">
                        <i class="fas fa-quote-left quote-icon text-gold"></i>
                        <p class="mt-4">"Personalized touch of a small firm, global powerhouse results. They prioritize
                            the best interests of their clients."</p>
                        <div class="mt-auto">
                            <strong>- Michael Chen</strong>
                            <p class="small text-white-50 mb-0">Long-term Client</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    

@endsection