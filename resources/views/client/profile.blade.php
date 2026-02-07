@extends('Client.layout')
 
@section('content')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-4">
                <div
                    class="bg-secondary rounded h-100 p-4 border border-dark text-center position-relative overflow-hidden profile-card">
                    <div class="position-absolute top-0 start-0 w-100 h-100 bg-pattern" style="opacity: 0.1; z-index: 0;">
                    </div>
 
                    <div class="position-relative z-1">
                        <div class="position-relative d-inline-block mb-3">
                            <img class="rounded-circle border shadow-lg"
                                src="{{ asset('asset/img/client.jpg') }}" alt=""
                                style="width: 150px; height: 150px; object-fit: cover; object-position: top;">
                            <div class="bg-success rounded-circle border border-4 border-secondary position-absolute bottom-0 end-0 p-2"
                                style="width: 25px; height: 25px;"></div>
                        </div>
 
                        <h3 class="mb-1 text-white" style="font-family: 'Playfair Display', serif;">
                            @auth {{ Auth::user()->name }} @else Lawyer Name @endauth
                        </h3>
                        <p class="text-primary mb-3 fw-bold">Senior Corporate Counsel</p>
 
                        <div class="d-flex justify-content-center gap-2 mb-4">
                            <a href="#" class="btn btn-sm btn-outline-light rounded-circle icon-hover"><i
                                    class="fab fa-linkedin-in"></i></a>
                            <a href="#" class="btn btn-sm btn-outline-light rounded-circle icon-hover"><i
                                    class="fab fa-twitter"></i></a>
                            <a href="#" class="btn btn-sm btn-outline-light rounded-circle icon-hover"><i
                                    class="fa fa-globe"></i></a>
                        </div>
 
                        <div class="border-top border-dark pt-4">
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="bg-dark rounded p-3 text-center border border-secondary stat-hover">
                                        <h5 class="text-white mb-0" style="font-family: 'Playfair Display', serif;">142</h5>
                                        <small class="text-muted text-uppercase" style="font-size: 0.7rem;">Wins</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="bg-dark rounded p-3 text-center border border-secondary stat-hover">
                                        <h5 class="text-white mb-0" style="font-family: 'Playfair Display', serif;">98%</h5>
                                        <small class="text-muted text-uppercase" style="font-size: 0.7rem;">Success</small>
                                    </div>
                                </div>
                            </div>
                        </div>
 
                        <button class="btn btn-primary w-100 mt-4 fw-bold py-2 shadow-sm">Edit Profile</button>
                        <button class="btn btn-outline-light w-100 mt-2 py-2">Change Password</button>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-xl-8">
                <div class="bg-secondary rounded h-100 p-4 border border-dark position-relative">
                    <nav>
                        <div class="nav nav-tabs border-bottom border-dark mb-4" id="nav-tab" role="tablist">
                            <button class="nav-link text-uppercase active" id="nav-about-tab" data-bs-toggle="tab"
                                data-bs-target="#nav-about" type="button" role="tab" aria-selected="true"
                                style="letter-spacing: 1px;">About Me</button>
                            <button class="nav-link text-uppercase" id="nav-info-tab" data-bs-toggle="tab"
                                data-bs-target="#nav-info" type="button" role="tab" aria-selected="false"
                                style="letter-spacing: 1px;">Professional Info</button>
                            <button class="nav-link text-uppercase" id="nav-settings-tab" data-bs-toggle="tab"
                                data-bs-target="#nav-settings" type="button" role="tab" aria-selected="false"
                                style="letter-spacing: 1px;">Settings</button>
                        </div>
                    </nav>
                    <div class="tab-content" id="nav-tabContent">
 
                        <div class="tab-pane fade show active" id="nav-about" role="tabpanel">
                            <h4 class="mb-4 text-white" style="font-family: 'Playfair Display', serif;">Biography</h4>
                            <p class="text-muted" style="line-height: 1.8;">
                                Dedicated and result-oriented Senior Counsel with over 15 years of experience in corporate
                                law, mergers, and acquisitions. Proven track record of successfully managing complex
                                high-stakes litigation and negotiating multi-million dollar contracts.
                            </p>
                            <p class="text-muted mb-4" style="line-height: 1.8;">
                                Committed to providing strategic legal advice that drives business growth while minimizing
                                risk. Recognized for exceptional analytical skills, attention to detail, and the ability to
                                communicate complex legal concepts to non-legal stakeholders.
                            </p>
 
                            <h5 class="mb-3 text-white mt-5" style="font-family: 'Playfair Display', serif;">Contact
                                Information</h5>
                            <ul class="list-unstyled text-muted">
                                <li class="mb-2"><i class="fa fa-envelope text-primary me-3" style="width: 20px;"></i>
                                    lawyer@example.com</li>
                                <li class="mb-2"><i class="fa fa-phone text-primary me-3" style="width: 20px;"></i> +1 (555)
                                    123-4567</li>
                                <li class="mb-2"><i class="fa fa-map-marker-alt text-primary me-3" style="width: 20px;"></i>
                                    123 Legal Avenue, New York, NY</li>
                            </ul>
                        </div>
 
                        <div class="tab-pane fade" id="nav-info" role="tabpanel">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-white-50 small text-uppercase">Practice Areas</label>
                                        <div class="d-flex flex-wrap gap-2">
                                            <span class="badge bg-dark border border-secondary text-white p-2">Corporate
                                                Law</span>
                                            <span class="badge bg-dark border border-secondary text-white p-2">Mergers &
                                                Acquisitions</span>
                                            <span class="badge bg-dark border border-secondary text-white p-2">Intellectual
                                                Property</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-white-50 small text-uppercase">Bar Admission</label>
                                        <input type="text" class="form-control bg-dark border-0 text-white"
                                            value="New York State Bar (2008)" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-white-50 small text-uppercase">Education</label>
                                        <input type="text" class="form-control bg-dark border-0 text-white mb-2"
                                            value="J.D., Harvard Law School" readonly>
                                        <input type="text" class="form-control bg-dark border-0 text-white"
                                            value="B.A., Political Science, Yale" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-white-50 small text-uppercase">Languages</label>
                                        <div class="d-flex flex-wrap gap-2">
                                            <span class="badge bg-primary text-dark fw-bold">English (Native)</span>
                                            <span class="badge bg-secondary border border-primary text-primary">Spanish
                                                (Professional)</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
 
                        <!-- Settings Tab -->
                        <div class="tab-pane fade" id="nav-settings" role="tabpanel">
                            <form>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label text-white-50">Full Name</label>
                                        <input type="text" class="form-control bg-dark border-0 text-white">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-white-50">Email</label>
                                        <input type="email" class="form-control bg-dark border-0 text-white">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label text-white-50">Bio</label>
                                        <textarea class="form-control bg-dark border-0 text-white" rows="4"></textarea>
                                    </div>
                                    <div class="col-12 text-end">
                                        <button class="btn btn-primary fw-bold px-4">Save Changes</button>
                                    </div>
                                </div>
                            </form>
                        </div>
 
                    </div>
                </div>
            </div>
        </div>
    </div>
 
    <style>
        .profile-card::before {
            content: '';
            position: absolute;
            width: 150px;
            height: 150px;
            background: radial-gradient(circle, rgba(212, 175, 55, 0.2) 0%, rgba(0, 0, 0, 0) 70%);
            top: -50px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 50%;
            filter: blur(20px);
        }
 
        .icon-hover:hover {
            background-color: var(--primary);
            color: #000;
            border-color: var(--primary);
        }
 
        .stat-hover:hover {
            border-color: var(--primary) !important;
            background: rgba(212, 175, 55, 0.05) !important;
        }
 
        .nav-tabs .nav-link {
            color: #6C7293;
            border: none;
            border-bottom: 2px solid transparent;
            transition: all 0.3s;
        }
 
        .nav-tabs .nav-link:hover {
            color: var(--primary);
        }
 
        .nav-tabs .nav-link.active {
            background: transparent;
            color: var(--primary);
            border-bottom: 2px solid var(--primary);
            font-weight: bold;
        }
    </style>
@endsection
 