@extends('client.layout')

@section('content')
    <div class="container-fluid pt-4 px-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h3 class="text-white mb-0" style="font-family: 'Playfair Display', serif;">Your Active Cases</h3>
            <a href="#" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm">
                <i class="fa fa-plus me-2"></i>New Case Inquiry
            </a>
        </div>

        <div class="row g-4">
            <!-- Case Card 1: Estate Planning -->
            <div class="col-sm-12 col-md-6 col-xl-4">
                <div class="bg-secondary rounded h-100 p-4 border border-dark case-card position-relative overflow-hidden">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge bg-primary text-dark fw-bold px-3 py-2 rounded-pill">IN PROGRESS</span>
                        <div class="dropdown">
                            <a class="text-muted" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fa fa-ellipsis-v"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end bg-dark border-secondary">
                                <li><a class="dropdown-item text-white" href="#">View Details</a></li>
                                <li><a class="dropdown-item text-white" href="#">Case History</a></li>
                                <li><a class="dropdown-item text-white" href="#">Contact Lawyer</a></li>
                            </ul>
                        </div>
                    </div>
                    
                    <h5 class="text-white mb-2" style="font-family: 'Playfair Display', serif;">Estate Planning Dispute</h5>
                    <p class="text-muted small mb-4">Case #EP-2024-0892 • Civil Court</p>
                    
                    <div class="d-flex align-items-center mb-4">
                        <div class="position-relative me-3">
                            <img class="rounded-circle border border-2 border-primary" src="{{ asset('asset/img/user.jpg') }}" alt="" style="width: 45px; height: 45px; object-fit: cover;">
                            <div class="bg-success rounded-circle border border-2 border-secondary position-absolute bottom-0 end-0 p-1"></div>
                        </div>
                        <div>
                            <h6 class="text-white mb-0">Harvey Specter</h6>
                            <small class="text-primary fw-bold">Lead Counsel</small>
                        </div>
                    </div>

                    <div class="border-top border-dark pt-3 mt-auto">
                        <div class="d-flex justify-content-between mb-2">
                            <small class="text-muted"><i class="fa fa-calendar-alt me-2 text-primary"></i>Next Hearing</small>
                            <small class="text-white fw-bold">Feb 15, 2026</small>
                        </div>
                        <div class="d-flex justify-content-between">
                            <small class="text-muted"><i class="fa fa-file-alt me-2 text-primary"></i>Last Update</small>
                            <small class="text-white-50 small">Evidence filed</small>
                        </div>
                    </div>
                    
                    <div class="progress mt-4 bg-dark" style="height: 6px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" style="width: 65%;"></div>
                    </div>
                </div>
            </div>

            <!-- Case Card 2: Property Law -->
            <div class="col-sm-12 col-md-6 col-xl-4">
                <div class="bg-secondary rounded h-100 p-4 border border-dark case-card position-relative">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge bg-warning text-dark fw-bold px-3 py-2 rounded-pill">PENDING REVIEW</span>
                        <div class="dropdown">
                            <a class="text-muted" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fa fa-ellipsis-v"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end bg-dark border-secondary">
                                <li><a class="dropdown-item text-white" href="#">View Details</a></li>
                                <li><a class="dropdown-item text-white" href="#">Contact Lawyer</a></li>
                            </ul>
                        </div>
                    </div>
                    
                    <h5 class="text-white mb-2" style="font-family: 'Playfair Display', serif;">Property Acquisition</h5>
                    <p class="text-muted small mb-4">Case #PA-2025-0124 • Commercial</p>
                    
                    <div class="d-flex align-items-center mb-4">
                        <div class="position-relative me-3">
                            <div class="rounded-circle bg-dark d-flex align-items-center justify-content-center border border-2 border-primary shadow-sm" style="width: 45px; height: 45px;">
                                <span class="text-primary fw-bold">KW</span>
                            </div>
                        </div>
                        <div>
                            <h6 class="text-white mb-0">Kim Wexler</h6>
                            <small class="text-primary fw-bold">Associate Counsel</small>
                        </div>
                    </div>

                    <div class="border-top border-dark pt-3 mt-auto">
                        <div class="d-flex justify-content-between mb-2">
                            <small class="text-muted"><i class="fa fa-calendar-alt me-2 text-primary"></i>Filing Date</small>
                            <small class="text-white fw-bold">Jan 10, 2026</small>
                        </div>
                        <div class="d-flex justify-content-between">
                            <small class="text-muted"><i class="fa fa-clock me-2 text-primary"></i>Est. Completion</small>
                            <small class="text-white-50 small">Mar 2026</small>
                        </div>
                    </div>
                    
                    <div class="progress mt-4 bg-dark" style="height: 6px;">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: 20%;"></div>
                    </div>
                </div>
            </div>

            <!-- Case Card 3: Family Law -->
            <div class="col-sm-12 col-md-6 col-xl-4">
                <div class="bg-secondary rounded h-100 p-4 border border-dark case-card position-relative">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge bg-danger text-white fw-bold px-3 py-2 rounded-pill">HEARING SCHEDULED</span>
                        <div class="dropdown">
                            <a class="text-muted" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fa fa-ellipsis-v"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end bg-dark border-secondary">
                                <li><a class="dropdown-item text-white" href="#">View Details</a></li>
                                <li><a class="dropdown-item text-white" href="#">Join Virtual Court</a></li>
                                <li><a class="dropdown-item text-white" href="#">Contact Lawyer</a></li>
                            </ul>
                        </div>
                    </div>
                    
                    <h5 class="text-white mb-2" style="font-family: 'Playfair Display', serif;">Family Trust Settlement</h5>
                    <p class="text-muted small mb-4">Case #FT-2023-1102 • Family Court</p>
                    
                    <div class="d-flex align-items-center mb-4">
                        <div class="position-relative me-3">
                            <img class="rounded-circle border border-2 border-primary" src="{{ asset('asset/img/user.jpg') }}" alt="" style="width: 45px; height: 45px; object-fit: cover;">
                            <div class="bg-success rounded-circle border border-2 border-secondary position-absolute bottom-0 end-0 p-1"></div>
                        </div>
                        <div>
                            <h6 class="text-white mb-0">Alan Shore</h6>
                            <small class="text-primary fw-bold">Partner</small>
                        </div>
                    </div>

                    <div class="border-top border-dark pt-3 mt-auto">
                        <div class="d-flex justify-content-between mb-2">
                            <small class="text-muted"><i class="fa fa-gavel me-2 text-primary"></i>Hearing Date</small>
                            <small class="text-danger fw-bold">Jan 28, 2026</small>
                        </div>
                        <div class="d-flex justify-content-between">
                            <small class="text-muted"><i class="fa fa-map-marker-alt me-2 text-primary"></i>Location</small>
                            <small class="text-white-50 small">Room 402, High Court</small>
                        </div>
                    </div>
                    
                    <div class="progress mt-4 bg-dark" style="height: 6px;">
                        <div class="progress-bar progress-bar-striped bg-danger" role="progressbar" style="width: 85%;"></div>
                    </div>
                </div>
            </div>

            <!-- Case Card 4: Intellectual Property -->
            <div class="col-sm-12 col-md-6 col-xl-4">
                <div class="bg-secondary rounded h-100 p-4 border border-dark case-card position-relative overflow-hidden">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge bg-info text-dark fw-bold px-3 py-2 rounded-pill">DISCOVERY PHASE</span>
                        <div class="dropdown">
                            <a class="text-muted" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fa fa-ellipsis-v"></i>
                            </a>
                        </div>
                    </div>
                    
                    <h5 class="text-white mb-2" style="font-family: 'Playfair Display', serif;">IP Infringement Claim</h5>
                    <p class="text-muted small mb-4">Case #IP-2025-0441 • Federal Court</p>
                    
                    <div class="d-flex align-items-center mb-4">
                        <div class="position-relative me-3">
                            <div class="rounded-circle bg-dark d-flex align-items-center justify-content-center border border-2 border-primary shadow-sm" style="width: 45px; height: 45px;">
                                <span class="text-primary fw-bold">SG</span>
                            </div>
                        </div>
                        <div>
                            <h6 class="text-white mb-0">Saul Goodman</h6>
                            <small class="text-primary fw-bold">Lead Counsel</small>
                        </div>
                    </div>

                    <div class="border-top border-dark pt-3 mt-auto">
                        <div class="d-flex justify-content-between mb-2">
                            <small class="text-muted"><i class="fa fa-calendar-alt me-2 text-primary"></i>Deadline</small>
                            <small class="text-white fw-bold">Mar 05, 2026</small>
                        </div>
                        <div class="d-flex justify-content-between">
                            <small class="text-muted"><i class="fa fa-search me-2 text-primary"></i>Status</small>
                            <small class="text-white-50 small">Document review</small>
                        </div>
                    </div>
                    
                    <div class="progress mt-4 bg-dark" style="height: 6px;">
                        <div class="progress-bar bg-info" role="progressbar" style="width: 40%;"></div>
                    </div>
                </div>
            </div>

            <!-- Case Card 5: Employment Law -->
            <div class="col-sm-12 col-md-6 col-xl-4">
                <div class="bg-secondary rounded h-100 p-4 border border-dark case-card position-relative">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge bg-success text-dark fw-bold px-3 py-2 rounded-pill">MEDIATION</span>
                        <div class="dropdown">
                            <a class="text-muted" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fa fa-ellipsis-v"></i>
                            </a>
                        </div>
                    </div>
                    
                    <h5 class="text-white mb-2" style="font-family: 'Playfair Display', serif;">Unfair Dismissal Suit</h5>
                    <p class="text-muted small mb-4">Case #EL-2025-0922 • Labor Tribunal</p>
                    
                    <div class="d-flex align-items-center mb-4">
                        <div class="position-relative me-3">
                            <img class="rounded-circle border border-2 border-primary" src="{{ asset('asset/img/user.jpg') }}" alt="" style="width: 45px; height: 45px; object-fit: cover;">
                        </div>
                        <div>
                            <h6 class="text-white mb-0">Alicia Florrick</h6>
                            <small class="text-primary fw-bold">Senior Associate</small>
                        </div>
                    </div>

                    <div class="border-top border-dark pt-3 mt-auto">
                        <div class="d-flex justify-content-between mb-2">
                            <small class="text-muted"><i class="fa fa-handshake me-2 text-primary"></i>Session Date</small>
                            <small class="text-white fw-bold">Feb 02, 2026</small>
                        </div>
                        <div class="d-flex justify-content-between">
                            <small class="text-muted"><i class="fa fa-comment-alt me-2 text-primary"></i>Focus</small>
                            <small class="text-white-50 small">Settlement terms</small>
                        </div>
                    </div>
                    
                    <div class="progress mt-4 bg-dark" style="height: 6px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: 75%;"></div>
                    </div>
                </div>
            </div>

            <!-- Case Card 6: Criminal Law -->
            <div class="col-sm-12 col-md-6 col-xl-4">
                <div class="bg-secondary rounded h-100 p-4 border border-dark case-card position-relative">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge bg-secondary text-white fw-bold px-3 py-2 rounded-pill">PRE-TRIAL</span>
                        <div class="dropdown">
                            <a class="text-muted" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fa fa-ellipsis-v"></i>
                            </a>
                        </div>
                    </div>
                    
                    <h5 class="text-white mb-2" style="font-family: 'Playfair Display', serif;">White Collar Defense</h5>
                    <p class="text-muted small mb-4">Case #CL-2024-1502 • Criminal Court</p>
                    
                    <div class="d-flex align-items-center mb-4">
                        <div class="position-relative me-3">
                            <div class="rounded-circle bg-dark d-flex align-items-center justify-content-center border border-2 border-primary shadow-sm" style="width: 45px; height: 45px;">
                                <span class="text-primary fw-bold">JP</span>
                            </div>
                        </div>
                        <div>
                            <h6 class="text-white mb-0">Jessica Pearson</h6>
                            <small class="text-primary fw-bold">Managing Partner</small>
                        </div>
                    </div>

                    <div class="border-top border-dark pt-3 mt-auto">
                        <div class="d-flex justify-content-between mb-2">
                            <small class="text-muted"><i class="fa fa-gavel me-2 text-primary"></i>Motion Date</small>
                            <small class="text-white fw-bold">Mar 12, 2026</small>
                        </div>
                        <div class="d-flex justify-content-between">
                            <small class="text-muted"><i class="fa fa-shield-alt me-2 text-primary"></i>Priority</small>
                            <small class="text-danger small">CRITICAL</small>
                        </div>
                    </div>
                    
                    <div class="progress mt-4 bg-dark" style="height: 6px;">
                        <div class="progress-bar bg-secondary" role="progressbar" style="width: 50%;"></div>
                    </div>
                </div>
            </div>

            <!-- Case Card 7: Medical Malpractice -->
            <div class="col-sm-12 col-md-6 col-xl-4">
                <div class="bg-secondary rounded h-100 p-4 border border-dark case-card position-relative">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge bg-light text-dark fw-bold px-3 py-2 rounded-pill">WITNESS DEPOSITION</span>
                        <div class="dropdown">
                            <a class="text-muted" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fa fa-ellipsis-v"></i>
                            </a>
                        </div>
                    </div>
                    
                    <h5 class="text-white mb-2" style="font-family: 'Playfair Display', serif;">Medical Negligence</h5>
                    <p class="text-muted small mb-4">Case #MM-2025-0219 • Civil Court</p>
                    
                    <div class="d-flex align-items-center mb-4">
                        <div class="position-relative me-3">
                            <img class="rounded-circle border border-2 border-primary" src="{{ asset('asset/img/user.jpg') }}" alt="" style="width: 45px; height: 45px; object-fit: cover;">
                        </div>
                        <div>
                            <h6 class="text-white mb-0">Mike Ross</h6>
                            <small class="text-primary fw-bold">Associate</small>
                        </div>
                    </div>

                    <div class="border-top border-dark pt-3 mt-auto">
                        <div class="d-flex justify-content-between mb-2">
                            <small class="text-muted"><i class="fa fa-calendar-check me-2 text-primary"></i>Next Step</small>
                            <small class="text-white fw-bold">Feb 20, 2026</small>
                        </div>
                        <div class="d-flex justify-content-between">
                            <small class="text-muted"><i class="fa fa-file-medical me-2 text-primary"></i>Records</small>
                            <small class="text-white-50 small">Verified</small>
                        </div>
                    </div>
                    
                    <div class="progress mt-4 bg-dark" style="height: 6px;">
                        <div class="progress-bar bg-light" role="progressbar" style="width: 35%;"></div>
                    </div>
                </div>
            </div>

            <!-- Case Card 8: Cyber Law -->
            <div class="col-sm-12 col-md-6 col-xl-4">
                <div class="bg-secondary rounded h-100 p-4 border border-dark case-card position-relative">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge bg-dark border border-primary text-primary fw-bold px-3 py-2 rounded-pill">INVESTIGATION</span>
                        <div class="dropdown">
                            <a class="text-muted" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fa fa-ellipsis-v"></i>
                            </a>
                        </div>
                    </div>
                    
                    <h5 class="text-white mb-2" style="font-family: 'Playfair Display', serif;">Data Breach Litigation</h5>
                    <p class="text-muted small mb-4">Case #CY-2025-0772 • Tech Court</p>
                    
                    <div class="d-flex align-items-center mb-4">
                        <div class="position-relative me-3">
                            <div class="rounded-circle bg-dark d-flex align-items-center justify-content-center border border-2 border-primary shadow-sm" style="width: 45px; height: 45px;">
                                <span class="text-primary fw-bold">RZ</span>
                            </div>
                        </div>
                        <div>
                            <h6 class="text-white mb-0">Robert Zane</h6>
                            <small class="text-primary fw-bold">Of Counsel</small>
                        </div>
                    </div>

                    <div class="border-top border-dark pt-3 mt-auto">
                        <div class="d-flex justify-content-between mb-2">
                            <small class="text-muted"><i class="fa fa-shield-virus me-2 text-primary"></i>Audit Date</small>
                            <small class="text-white fw-bold">Mar 01, 2026</small>
                        </div>
                        <div class="d-flex justify-content-between">
                            <small class="text-muted"><i class="fa fa-laptop-code me-2 text-primary"></i>Security</small>
                            <small class="text-white-50 small">High Risk</small>
                        </div>
                    </div>
                    
                    <div class="progress mt-4 bg-dark" style="height: 6px;">
                        <div class="progress-bar progress-bar-striped bg-dark border border-primary" role="progressbar" style="width: 15%;"></div>
                    </div>
                </div>
            </div>

            <!-- Case Card 9: Environmental Law -->
            <div class="col-sm-12 col-md-6 col-xl-4">
                <div class="bg-secondary rounded h-100 p-4 border border-dark case-card position-relative">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge bg-primary text-dark fw-bold px-3 py-2 rounded-pill">INITIAL FILING</span>
                        <div class="dropdown">
                            <a class="text-muted" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fa fa-ellipsis-v"></i>
                            </a>
                        </div>
                    </div>
                    
                    <h5 class="text-white mb-2" style="font-family: 'Playfair Display', serif;">Environmental Compliance</h5>
                    <p class="text-muted small mb-4">Case #EN-2026-0012 • EPA Tribunal</p>
                    
                    <div class="d-flex align-items-center mb-4">
                        <div class="position-relative me-3">
                            <div class="rounded-circle bg-dark d-flex align-items-center justify-content-center border border-2 border-primary shadow-sm" style="width: 45px; height: 45px;">
                                <span class="text-primary fw-bold">HB</span>
                            </div>
                        </div>
                        <div>
                            <h6 class="text-white mb-0">Harvey Birdman</h6>
                            <small class="text-primary fw-bold">Special Counsel</small>
                        </div>
                    </div>

                    <div class="border-top border-dark pt-3 mt-auto">
                        <div class="d-flex justify-content-between mb-2">
                            <small class="text-muted"><i class="fa fa-calendar-alt me-2 text-primary"></i>Filing Date</small>
                            <small class="text-white fw-bold">Jan 22, 2026</small>
                        </div>
                        <div class="d-flex justify-content-between">
                            <small class="text-muted"><i class="fa fa-leaf me-2 text-primary"></i>Status</small>
                            <small class="text-white-50 small">Wait for response</small>
                        </div>
                    </div>
                    
                    <div class="progress mt-4 bg-dark" style="height: 6px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: 5%;"></div>
                    </div>
                </div>
            </div>

            <!-- Case Card 10: Corporate Law -->
            <div class="col-sm-12 col-md-6 col-xl-4">
                <div class="bg-secondary rounded h-100 p-4 border border-dark case-card position-relative">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge bg-warning text-dark fw-bold px-3 py-2 rounded-pill">NEGOTIATION</span>
                        <div class="dropdown">
                            <a class="text-muted" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fa fa-ellipsis-v"></i>
                            </a>
                        </div>
                    </div>
                    
                    <h5 class="text-white mb-2" style="font-family: 'Playfair Display', serif;">Venture Capital Funding</h5>
                    <p class="text-muted small mb-4">Case #VC-2025-0633 • Corporate</p>
                    
                    <div class="d-flex align-items-center mb-4">
                        <div class="position-relative me-3">
                            <img class="rounded-circle border border-2 border-primary" src="{{ asset('asset/img/user.jpg') }}" alt="" style="width: 45px; height: 45px; object-fit: cover;">
                        </div>
                        <div>
                            <h6 class="text-white mb-0">Diane Lockhart</h6>
                            <small class="text-primary fw-bold">Senior Partner</small>
                        </div>
                    </div>

                    <div class="border-top border-dark pt-3 mt-auto">
                        <div class="d-flex justify-content-between mb-2">
                            <small class="text-muted"><i class="fa fa-handshake me-2 text-primary"></i>Round Closing</small>
                            <small class="text-white fw-bold">Feb 28, 2026</small>
                        </div>
                        <div class="d-flex justify-content-between">
                            <small class="text-muted"><i class="fa fa-dollar-sign me-2 text-primary"></i>Value</small>
                            <small class="text-white-50 small">$12M Series A</small>
                        </div>
                    </div>
                    
                    <div class="progress mt-4 bg-dark" style="height: 6px;">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: 60%;"></div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <style>
        .case-card {
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            cursor: pointer;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3);
            display: flex;
            flex-direction: column;
        }
        
        .case-card:hover {
            transform: translateY(-8px);
            background-color: #1e222b !important;
            border-color: rgba(212, 175, 55, 0.3) !important;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5);
        }
        
        .case-card::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), #b8860b);
            opacity: 0;
            transition: opacity 0.3s;
        }
        
        .case-card:hover::after {
            opacity: 1;
        }

        .case-card:hover h5 {
            color: var(--primary) !important;
        }

        .badge {
            font-size: 0.65rem;
            letter-spacing: 0.5px;
        }

        .dropdown-item:hover {
            background-color: var(--primary);
            color: #000 !important;
        }
    </style>
@endsection

