@extends('client.layout')

@section('content')
    <div class="container-fluid pt-4 px-4">
        <!-- Stats Row -->
        <div class="row g-4 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark stat-card">
                    <i class="fa fa-briefcase fa-3x text-primary"></i>
                    <div class="ms-3 text-end">
                        <p class="mb-2 text-muted small text-uppercase fw-bold">Total Cases</p>
                        <h4 class="mb-0 text-white">24</h4>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark stat-card">
                    <i class="fa fa-spinner fa-3x text-warning"></i>
                    <div class="ms-3 text-end">
                        <p class="mb-2 text-muted small text-uppercase fw-bold">In Progress</p>
                        <h4 class="mb-0 text-white">10</h4>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark stat-card">
                    <i class="fa fa-check-circle fa-3x text-success"></i>
                    <div class="ms-3 text-end">
                        <p class="mb-2 text-muted small text-uppercase fw-bold">Resolved</p>
                        <h4 class="mb-0 text-white">12</h4>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark stat-card">
                    <i class="fa fa-balance-scale fa-3x text-info"></i>
                    <div class="ms-3 text-end">
                        <p class="mb-2 text-muted small text-uppercase fw-bold">Win Rate</p>
                        <h4 class="mb-0 text-white">92%</h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cases Table -->
        <div class="row g-4">
            <div class="col-12">
                <div class="bg-secondary rounded h-100 p-4 border border-dark">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h4 class="mb-0 text-white" style="font-family: 'Playfair Display', serif;">Comprehensive Case Portfolio</h4>
                        <div class="d-flex gap-2">
                            <input type="text" class="form-control bg-dark border-0 text-white form-control-sm" placeholder="Search case ID or title..." style="width: 200px;">
                            <button class="btn btn-primary btn-sm rounded-pill px-3">Filter</button>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table text-start align-middle table-bordered table-hover mb-0 custom-table">
                            <thead>
                                <tr class="text-white">
                                    <th scope="col">Case ID</th>
                                    <th scope="col">Date Filed</th>
                                    <th scope="col">Legal Category</th>
                                    <th scope="col">Title</th>
                                    <th scope="col">Legal Counsel</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-primary fw-bold">#EP-2024-01</td>
                                    <td>01 Jan 2026</td>
                                    <td>Estate Planning</td>
                                    <td class="text-white">Family Trust Dispute</td>
                                    <td>Harvey Specter</td>
                                    <td><span class="badge bg-primary text-dark">Active</span></td>
                                    <td><a class="btn btn-sm btn-outline-primary" href="">Detail</a></td>
                                </tr>
                                <tr>
                                    <td class="text-primary fw-bold">#CL-2024-12</td>
                                    <td>12 Jan 2026</td>
                                    <td>Criminal Law</td>
                                    <td class="text-white">Corporate Fraud Defense</td>
                                    <td>Jessica Pearson</td>
                                    <td><span class="badge bg-warning text-dark">Pending</span></td>
                                    <td><a class="btn btn-sm btn-outline-primary" href="">Detail</a></td>
                                </tr>
                                <tr>
                                    <td class="text-primary fw-bold">#IP-2025-05</td>
                                    <td>05 Jan 2026</td>
                                    <td>Intellectual Property</td>
                                    <td class="text-white">Patent Infringement</td>
                                    <td>Saul Goodman</td>
                                    <td><span class="badge bg-success">Settled</span></td>
                                    <td><a class="btn btn-sm btn-outline-primary" href="">Detail</a></td>
                                </tr>
                                <tr>
                                    <td class="text-primary fw-bold">#EL-2025-22</td>
                                    <td>22 Jan 2026</td>
                                    <td>Employment Law</td>
                                    <td class="text-white">Wrongful Termination</td>
                                    <td>Alicia Florrick</td>
                                    <td><span class="badge bg-danger">Dismissed</span></td>
                                    <td><a class="btn btn-sm btn-outline-primary" href="">Detail</a></td>
                                </tr>
                                <tr>
                                    <td class="text-primary fw-bold">#PA-2026-10</td>
                                    <td>10 Jan 2026</td>
                                    <td>Property Law</td>
                                    <td class="text-white">Beachfront Acquisition</td>
                                    <td>Kim Wexler</td>
                                    <td><span class="badge bg-primary text-dark">Active</span></td>
                                    <td><a class="btn btn-sm btn-outline-primary" href="">Detail</a></td>
                                </tr>
                                <tr>
                                    <td class="text-primary fw-bold">#ML-2026-03</td>
                                    <td>03 Jan 2026</td>
                                    <td>Maritime Law</td>
                                    <td class="text-white">Vessel Liability Claim</td>
                                    <td>Alan Shore</td>
                                    <td><span class="badge bg-warning text-dark">Pending</span></td>
                                    <td><a class="btn btn-sm btn-outline-primary" href="">Detail</a></td>
                                </tr>
                                <tr>
                                    <td class="text-primary fw-bold">#TX-2025-09</td>
                                    <td>09 Dec 2025</td>
                                    <td>Tax Law</td>
                                    <td class="text-white">IRS Audit Defense</td>
                                    <td>Louis Litt</td>
                                    <td><span class="badge bg-info">Reviewing</span></td>
                                    <td><a class="btn btn-sm btn-outline-primary" href="">Detail</a></td>
                                </tr>
                                <tr>
                                    <td class="text-primary fw-bold">#CY-2025-15</td>
                                    <td>15 Nov 2025</td>
                                    <td>Cyber Law</td>
                                    <td class="text-white">Data Privacy Breach</td>
                                    <td>Saul Goodman</td>
                                    <td><span class="badge bg-success">Settled</span></td>
                                    <td><a class="btn btn-sm btn-outline-primary" href="">Detail</a></td>
                                </tr>
                                <tr>
                                    <td class="text-primary fw-bold">#EN-2026-07</td>
                                    <td>07 Jan 2026</td>
                                    <td>Environmental</td>
                                    <td class="text-white">Zoning Permit Appeal</td>
                                    <td>Robert Zane</td>
                                    <td><span class="badge bg-primary text-dark">Active</span></td>
                                    <td><a class="btn btn-sm btn-outline-primary" href="">Detail</a></td>
                                </tr>
                                <tr>
                                    <td class="text-primary fw-bold">#BN-2025-11</td>
                                    <td>11 Nov 2025</td>
                                    <td>Bankruptcy</td>
                                    <td class="text-white">Chapter 11 Filing</td>
                                    <td>Diane Lockhart</td>
                                    <td><span class="badge bg-dark border border-secondary text-muted">Closed</span></td>
                                    <td><a class="btn btn-sm btn-outline-primary" href="">Detail</a></td>
                                </tr>
                                <tr>
                                    <td class="text-primary fw-bold">#MM-2025-19</td>
                                    <td>19 Jan 2026</td>
                                    <td>Medical Malpractice</td>
                                    <td class="text-white">Surgical Negligence</td>
                                    <td>Mike Ross</td>
                                    <td><span class="badge bg-secondary">Archived</span></td>
                                    <td><a class="btn btn-sm btn-outline-primary" href="">Detail</a></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Content Sections -->
        <div class="row g-4 mt-2">
            <!-- Recent Activity -->
            <div class="col-sm-12 col-md-6">
                <div class="bg-secondary rounded h-100 p-4 border border-dark">
                    <h5 class="text-white mb-4 border-bottom border-dark pb-3">Recent Portal Activity</h5>
                    <div class="d-flex align-items-center border-bottom border-dark py-3">
                        <div class="w-100 ms-3">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-0 text-white">Evidence Uploaded</h6>
                                <small class="text-muted">15 mins ago</small>
                            </div>
                            <span class="small text-muted">Case #EP-2024-01: Document "Will_Draft_v2.pdf" uploaded by Counsel.</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center border-bottom border-dark py-3">
                        <div class="w-100 ms-3">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-0 text-white">Hearing Rescheduled</h6>
                                <small class="text-muted">2 hours ago</small>
                            </div>
                            <span class="small text-muted">Case #CL-2024-12 shifted to Feb 25, 2026.</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center py-3">
                        <div class="w-100 ms-3">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-0 text-white">Payment Received</h6>
                                <small class="text-muted">Yesterday</small>
                            </div>
                            <span class="small text-muted">Invoice #INV-992 paid successfully for Case #IP-2025-05.</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upcoming Deadlines -->
            <div class="col-sm-12 col-md-6">
                <div class="bg-secondary rounded h-100 p-4 border border-dark">
                    <h5 class="text-white mb-4 border-bottom border-dark pb-3">Critical Deadlines</h5>
                    <div class="list-group list-group-flush bg-transparent">
                        <div class="list-group-item bg-transparent border-dark px-0 py-3">
                            <div class="d-flex w-100 justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-white mb-1">Sign Witness Affidavit</h6>
                                    <small class="text-danger fw-bold">DUE IN 2 DAYS</small>
                                </div>
                                <button class="btn btn-sm btn-primary">Sign Now</button>
                            </div>
                        </div>
                        <div class="list-group-item bg-transparent border-dark px-0 py-3">
                            <div class="d-flex w-100 justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-white mb-1">Court Appearance: Civil Bench</h6>
                                    <small class="text-warning fw-bold">DUE IN 5 DAYS</small>
                                </div>
                                <button class="btn btn-sm btn-outline-light"><i class="fa fa-calendar-plus"></i></button>
                            </div>
                        </div>
                        <div class="list-group-item bg-transparent border-0 px-0 py-3">
                            <div class="d-flex w-100 justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-white mb-1">Tax Audit Document Submission</h6>
                                    <small class="text-info fw-bold">DUE IN 1 WEEK</small>
                                </div>
                                <button class="btn btn-sm btn-outline-light"><i class="fa fa-upload"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .stat-card {
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary) !important;
            box-shadow: 0 10px 20px rgba(0,0,0,0.4);
        }
        .custom-table th {
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
            background-color: #1e222b;
            border-color: #2d323e !important;
        }
        .custom-table td {
            background-color: rgba(255, 255, 255, 0.02);
            border-color: #2d323e !important;
        }
        .custom-table tr:hover td {
            background-color: rgba(212, 175, 55, 0.05) !important;
        }
        .badge {
            font-size: 0.7rem;
            padding: 0.5em 1em;
            border-radius: 50px;
        }
    </style>
@endsection
