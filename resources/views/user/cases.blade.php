@extends('user.layout')

@section('content')

<!-- Hero Section -->
    <section class="py-5 text-center bg-black">
        <div class="container">
            <h1 class="display-4 fw-bold text-gold">Notable Case Results</h1>
            <p class="lead text-white">Proven excellence in high-stakes legal advocacy.</p>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-5" style="background-color: #080808; border-bottom: 1px solid #111;">
        <div class="container">
            <div class="row text-center g-4">
                <div class="col-6 col-md-3 stat-box">
                    <h2 class="display-5 fw-bold text-gold mb-1">$500M+</h2>
                    <p class="text-white-50 small text-uppercase fw-bold">Recovered for Clients</p>
                </div>
                <div class="col-6 col-md-3 stat-box">
                    <h2 class="display-5 fw-bold text-gold mb-1">98%</h2>
                    <p class="text-white-50 small text-uppercase fw-bold">Trial Success Rate</p>
                </div>
                <div class="col-6 col-md-3 stat-box">
                    <h2 class="display-5 fw-bold text-gold mb-1">20+</h2>
                    <p class="text-white-50 small text-uppercase fw-bold">Years of Excellence</p>
                </div>
                <div class="col-6 col-md-3 stat-box">
                    <h2 class="display-5 fw-bold text-gold mb-1">5000+</h2>
                    <p class="text-white-50 small text-uppercase fw-bold">Cases Resolved</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Results Grid -->
    <section class="py-5" style="background-color: #050505;">
        <div class="container">
            <div class="row g-4">
                <!-- Case 1 -->
                <div class="col-md-6 col-lg-4">
                    <div class="result-card p-4 rounded">
                        <div class="category-tag mb-2">Corporate Litigation</div>
                        <div class="case-icon"><i class="fas fa-building text-gold fa-2x"></i></div>
                        <h4 class="text-white mb-3">Tech Industry Landmark Merger</h4>
                        <div class="result-amount mb-3">$12,000,000</div>
                        <p class="text-muted small">Successfully negotiated a historic settlement in an anti-trust
                            dispute between global technology leaders.</p>
                    </div>
                </div>
                <!-- Case 2 -->
                <div class="col-md-6 col-lg-4">
                    <div class="result-card p-4 rounded">
                        <div class="category-tag mb-2">Class Action</div>
                        <div class="case-icon"><i class="fas fa-users text-gold fa-2x"></i></div>
                        <h4 class="text-white mb-3">Consumer Protection Victory</h4>
                        <div class="result-amount mb-3">$45,500,000</div>
                        <p class="text-muted small">Verdict for thousands of consumers affected by faulty automotive
                            engineering and corporate negligence.</p>
                    </div>
                </div>
                <!-- Case 3 -->
                <div class="col-md-6 col-lg-4">
                    <div class="result-card p-4 rounded">
                        <div class="category-tag mb-2">Personal Injury</div>
                        <div class="case-icon"><i class="fas fa-truck-medical text-gold fa-2x"></i></div>
                        <h4 class="text-white mb-3">Medical Malpractice Recovery</h4>
                        <div class="result-amount mb-3">$12,800,000</div>
                        <p class="text-muted small">Secured a multi-million dollar recovery for a client suffering from
                            life-altering surgical errors.</p>
                    </div>
                </div>
                <!-- Case 4 -->
                <div class="col-md-6 col-lg-4">
                    <div class="result-card p-4 rounded">
                        <div class="category-tag mb-2">Intellectual Property</div>
                        <div class="case-icon"><i class="fas fa-lightbulb text-gold fa-2x"></i></div>
                        <h4 class="text-white mb-3">Copyright Infringement Win</h4>
                        <div class="result-amount mb-3">$8,200,000</div>
                        <p class="text-muted small">Protected the creative assets of a major media company against
                            widespread digital piracy.</p>
                    </div>
                </div>
                <!-- Case 5 -->
                <div class="col-md-6 col-lg-4">
                    <div class="result-card p-4 rounded">
                        <div class="category-tag mb-2">Real Estate</div>
                        <div class="case-icon"><i class="fas fa-landmark text-gold fa-2x"></i></div>
                        <h4 class="text-white mb-3">Commercial Lease Dispute</h4>
                        <div class="result-amount mb-3">$5,400,000</div>
                        <p class="text-muted small">Won a complex real estate litigation regarding improper tenant
                            evictions and breach of contract.</p>
                    </div>
                </div>
                <!-- Case 6 -->
                <div class="col-md-6 col-lg-4">
                    <div class="result-card p-4 rounded">
                        <div class="category-tag mb-2">Criminal Defense</div>
                        <div class="case-icon"><i class="fas fa-handcuffs text-gold fa-2x"></i></div>
                        <h4 class="text-white mb-3">White Collar Acquittal</h4>
                        <div class="result-amount mb-3">Dismissed</div>
                        <p class="text-muted small">Achieved full dismissal of all charges for a high-profile executive
                            accused of financial fraud.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


@endsection