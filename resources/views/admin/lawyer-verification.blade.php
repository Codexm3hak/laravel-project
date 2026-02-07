@extends('admin.layout')

@section('content')
    <!-- Lawyer Verification Header Start -->
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4 mb-4">
            <div class="col-12">
                <h3 class="text-white" style="font-family: 'Playfair Display', serif;">Lawyer Verification & Credentials
                </h3>
                <p class="text-muted small">Securely review and manage legal bar registrations and practice licenses.</p>
            </div>
        </div>

        <!-- Top Summary Section -->
        <div class="row g-4 mb-4">
            <div class="col-sm-6 col-xl-4">
                <div
                    class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark status-card">
                    <div class="ms-3">
                        <p class="mb-2 text-muted small fw-bold text-uppercase">Pending Requests</p>
                        <h4 class="mb-0 text-white">24</h4>
                    </div>
                    <i class="fa fa-file-signature fa-3x text-primary"></i>
                </div>
            </div>
            <div class="col-sm-6 col-xl-4">
                <div
                    class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark status-card">
                    <div class="ms-3">
                        <p class="mb-2 text-muted small fw-bold text-uppercase">Verified Lawyers</p>
                        <h4 class="mb-0 text-white">458</h4>
                    </div>
                    <i class="fa fa-user-check fa-3x text-success"></i>
                </div>
            </div>
            <div class="col-sm-6 col-xl-4">
                <div
                    class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark status-card">
                    <div class="ms-3">
                        <p class="mb-2 text-muted small fw-bold text-uppercase">Rejected Requests</p>
                        <h4 class="mb-0 text-white">12</h4>
                    </div>
                    <i class="fa fa-user-times fa-3x text-danger"></i>
                </div>
            </div>
        </div>

        <!-- Search & Filter Area -->
        <div class="bg-secondary rounded p-4 mb-4 border border-dark">
            <div class="row g-3">
                <div class="col-md-8">
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-0 text-primary"><i class="fa fa-search"></i></span>
                        <input type="text" class="form-control bg-dark border-0 text-white"
                            placeholder="Search by lawyer name or license ID...">
                    </div>
                </div>
                <div class="col-md-4">
                    <select class="form-select bg-dark border-0 text-muted">
                        <option selected disabled>All Specializations</option>
                        <option>Corporate Law</option>
                        <option>Criminal Law</option>
                        <option>Cyber Law</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Section 1: Pending Lawyer Requests - Card Grid Layout -->
        <div class="bg-secondary rounded p-4 mb-4 border border-dark">
            <div class="d-flex align-items-center justify-content-between mb-4 border-bottom border-dark pb-3">
                <h5 class="text-white mb-0" style="font-family: 'Playfair Display', serif;">Pending Verification Queue</h5>
                <span class="badge bg-primary text-dark">ACTION REQUIRED</span>
            </div>

            <!-- Lawyer Profile Cards Grid -->
            <div class="row g-4">
                @php
                    $pendingLawyers = [
                        [
                            'name' => 'Adrian Chase',
                            'title' => 'Senior Criminal Defense Attorney',
                            'image' => 'asset/img/lawyer-1.png',
                            'wins' => 142,
                            'success' => 98,
                            'linkedin' => '#',
                            'twitter' => '#',
                            'website' => '#'
                        ],
                        [
                            'name' => 'Rachel Zane',
                            'title' => 'Corporate Counsel Specialist',
                            'image' => 'asset/img/lawyer-2.png',
                            'wins' => 89,
                            'success' => 95,
                            'linkedin' => '#',
                            'twitter' => '#',
                            'website' => '#'
                        ],
                        [
                            'name' => 'Saul Goodman',
                            'title' => 'Civil Litigation Expert',
                            'image' => 'asset/img/lawyer-3.png',
                            'wins' => 203,
                            'success' => 92,
                            'linkedin' => '#',
                            'twitter' => '#',
                            'website' => '#'
                        ],
                        [
                            'name' => 'Diane Lockhart',
                            'title' => 'Constitutional Law Specialist',
                            'image' => 'asset/img/testimonial-1.jpg',
                            'wins' => 176,
                            'success' => 96,
                            'linkedin' => '#',
                            'twitter' => '#',
                            'website' => '#'
                        ],
                        [
                            'name' => 'Mike Ross',
                            'title' => 'Corporate Mergers & Acquisitions',
                            'image' => 'asset/img/user.jpg',
                            'wins' => 124,
                            'success' => 94,
                            'linkedin' => '#',
                            'twitter' => '#',
                            'website' => '#'
                        ],
                        [
                            'name' => 'Jessica Pearson',
                            'title' => 'Managing Partner & Senior Counsel',
                            'image' => 'asset/img/testimonial-2.jpg',
                            'wins' => 287,
                            'success' => 99,
                            'linkedin' => '#',
                            'twitter' => '#',
                            'website' => '#'
                        ],
                    ];
                @endphp

                @foreach($pendingLawyers as $lawyer)
                    <div class="col-lg-4 col-md-6">
                        <div class="lawyer-profile-card bg-dark rounded p-4 text-center border border-secondary h-100">
                            <!-- Profile Image with Online Status -->
                            <div class="position-relative d-inline-block mb-3">
                                <img src="{{ asset($lawyer['image']) }}" alt="{{ $lawyer['name'] }}"
                                    class="rounded-circle lawyer-avatar"
                                    style="width: 150px; height: 150px; object-fit: cover; border: 3px solid #d4af37;">
                                <div class="online-status bg-success rounded-circle position-absolute"
                                    style="width: 20px; height: 20px; bottom: 10px; right: 10px; border: 3px solid #000;"></div>
                            </div>

                            <!-- Lawyer Name -->
                            <h3 class="text-white mb-1" style="font-family: 'Playfair Display', serif; font-size: 1.8rem;">
                                {{ $lawyer['name'] }}
                            </h3>

                            <!-- Title/Specialization -->
                            <p class="text-primary mb-3" style="font-size: 1rem; font-weight: 600;">
                                {{ $lawyer['title'] }}
                            </p>

                            <!-- Social Links -->
                            <div class="d-flex justify-content-center gap-2 mb-4">
                                <a href="{{ $lawyer['linkedin'] }}" class="social-icon-link">
                                    <div class="social-icon bg-transparent border border-secondary rounded-circle d-flex align-items-center justify-content-center"
                                        style="width: 45px; height: 45px;">
                                        <i class="fab fa-linkedin-in text-muted"></i>
                                    </div>
                                </a>
                                <a href="{{ $lawyer['twitter'] }}" class="social-icon-link">
                                    <div class="social-icon bg-transparent border border-secondary rounded-circle d-flex align-items-center justify-content-center"
                                        style="width: 45px; height: 45px;">
                                        <i class="fab fa-twitter text-muted"></i>
                                    </div>
                                </a>
                                <a href="{{ $lawyer['website'] }}" class="social-icon-link">
                                    <div class="social-icon bg-transparent border border-secondary rounded-circle d-flex align-items-center justify-content-center"
                                        style="width: 45px; height: 45px;">
                                        <i class="fas fa-globe text-muted"></i>
                                    </div>
                                </a>
                            </div>

                            <!-- Statistics -->
                            <div class="row g-3 mb-4">
                                <div class="col-6">
                                    <div class="stat-box bg-black rounded p-3 border border-secondary">
                                        <h2 class="text-white mb-1"
                                            style="font-family: 'Playfair Display', serif; font-size: 2rem;">
                                            {{ $lawyer['wins'] }}
                                        </h2>
                                        <p class="text-muted mb-0 small text-uppercase" style="letter-spacing: 1px;">WINS</p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="stat-box bg-black rounded p-3 border border-secondary">
                                        <h2 class="text-white mb-1"
                                            style="font-family: 'Playfair Display', serif; font-size: 2rem;">
                                            {{ $lawyer['success'] }}%
                                        </h2>
                                        <p class="text-muted mb-0 small text-uppercase" style="letter-spacing: 1px;">SUCCESS</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-grid gap-2">
                                <button class="btn btn-primary btn-lg text-dark fw-bold"
                                    style="font-family: 'Open Sans', sans-serif; letter-spacing: 1px;">
                                    <i class="fa fa-check me-2"></i>ADD LAWYER
                                </button>
                                <button class="btn btn-outline-secondary text-white"
                                    style="font-family: 'Open Sans', sans-serif;">
                                    <i class="fa fa-times me-2"></i>Reject Application
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>


        <!-- Section 2: Verified Lawyers -->
        <div class="bg-secondary rounded p-4 mb-4 border border-dark">
            <h5 class="text-white mb-4" style="font-family: 'Playfair Display', serif;">Verified Legal Professionals</h5>
            <div class="table-responsive">
                <table class="table text-start align-middle table-dark table-hover mb-0 luxury-table">
                    <thead>
                        <tr class="text-muted small text-uppercase">
                            <th>Lawyer Name</th>
                            <th>Specialization</th>
                            <th class="text-center">Active Cases</th>
                            <th>Verified On</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $verified = [
                                ['name' => 'Harvey Specter', 'spec' => 'Corporate Law', 'cases' => 15, 'date' => '2025-12-01'],
                                ['name' => 'Diane Lockhart', 'spec' => 'Constitutional Law', 'cases' => 8, 'date' => '2025-11-15'],
                            ];
                        @endphp
                        @foreach($verified as $v)
                            <tr>
                                <td class="small fw-bold text-white">{{ $v['name'] }}</td>
                                <td class="small">{{ $v['spec'] }}</td>
                                <td class="text-center small">{{ $v['cases'] }}</td>
                                <td class="small text-muted">{{ $v['date'] }}</td>
                                <td><span
                                        class="badge bg-success-subtle text-success border border-success px-3">Verified</span>
                                </td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-primary me-1"><i
                                            class="fa fa-user me-1"></i>Profile</button>
                                    <button class="btn btn-sm btn-outline-warning"><i
                                            class="fa fa-pause me-1"></i>Suspend</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Section 3: Rejected Lawyers -->
        <div class="bg-secondary rounded p-4 border border-dark">
            <h5 class="text-white mb-4" style="font-family: 'Playfair Display', serif;">Historical Rejections</h5>
            <div class="table-responsive">
                <table class="table text-start align-middle table-dark table-hover mb-0 luxury-table">
                    <thead>
                        <tr class="text-muted small text-uppercase">
                            <th>Name</th>
                            <th>Specialization</th>
                            <th>Reason for Rejection</th>
                            <th>Rejected On</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $rejected = [
                                ['name' => 'James McGill', 'spec' => 'Elder Law', 'reason' => 'Invalid License Format', 'date' => '2026-01-10'],
                                ['name' => 'Todd Alquist', 'spec' => 'Contract Law', 'reason' => 'Failed Background Check', 'date' => '2026-01-05'],
                            ];
                        @endphp
                        @foreach($rejected as $r)
                            <tr>
                                <td class="small fw-bold text-white">{{ $r['name'] }}</td>
                                <td class="small">{{ $r['spec'] }}</td>
                                <td class="small text-danger">{{ $r['reason'] }}</td>
                                <td class="small text-muted">{{ $r['date'] }}</td>
                                <td><span class="badge bg-danger-subtle text-danger border border-danger px-3">Rejected</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        .status-card {
            transition: all 0.3s ease;
        }

        .status-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary) !important;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.5);
        }

        .luxury-table tbody tr:hover {
            background-color: rgba(212, 175, 55, 0.05) !important;
        }

        .bg-success-subtle {
            background: rgba(25, 135, 84, 0.1);
        }

        .bg-danger-subtle {
            background: rgba(220, 53, 69, 0.1);
        }

        .btn-xs {
            padding: 2px 5px;
            font-size: 0.75rem;
        }

        /* Lawyer Profile Card Styling - Simplified */
        .lawyer-profile-card {
            transition: all 0.2s ease;
            background: #0a0a0a !important;
        }

        .lawyer-profile-card:hover {
            transform: translateY(-3px);
            border-color: rgba(212, 175, 55, 0.5) !important;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .lawyer-avatar {
            transition: all 0.2s ease;
        }

        .lawyer-profile-card:hover .lawyer-avatar {
            box-shadow: 0 5px 15px rgba(212, 175, 55, 0.2);
        }

        .online-status {
            box-shadow: 0 0 5px rgba(25, 135, 84, 0.5);
        }

        /* Social Icons - Simplified */
        .social-icon {
            transition: all 0.2s ease;
        }

        .social-icon-link:hover .social-icon {
            background-color: #d4af37 !important;
            border-color: #d4af37 !important;
        }

        .social-icon-link:hover .social-icon i {
            color: #000 !important;
        }

        /* Stat Boxes - Simplified */
        .stat-box {
            transition: all 0.2s ease;
        }

        .lawyer-profile-card:hover .stat-box {
            border-color: rgba(212, 175, 55, 0.2) !important;
        }

        /* Button - Simplified */
        .lawyer-profile-card .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(212, 175, 55, 0.3);
        }

        .lawyer-profile-card .btn-outline-secondary:hover {
            background-color: rgba(220, 53, 69, 0.1) !important;
            border-color: #dc3545 !important;
            color: #dc3545 !important;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .lawyer-avatar {
                width: 120px !important;
                height: 120px !important;
            }

            .lawyer-profile-card h3 {
                font-size: 1.5rem !important;
            }

            .stat-box h2 {
                font-size: 1.5rem !important;
            }
        }
    </style>
@endsection