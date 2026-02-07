@extends('admin.layout')

@section('content')
<!-- Case Management Header Start -->
<div class="container-fluid pt-4 px-4">
    <div class="row g-4 mb-4">
        <div class="col-12">
            <h3 class="text-white" style="font-family: 'Playfair Display', serif;">Case Management Dashboard</h3>
            <p class="text-muted small">Comprehensive legal docket tracking and portfolio management.</p>
        </div>
    </div>

    <!-- Top Summary Cards -->
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark case-stat-card">
                <i class="fa fa-briefcase fa-3x text-primary shadow-sm"></i>
                <div class="ms-3 text-end">
                    <p class="mb-2 text-muted small fw-bold text-uppercase">All Cases</p>
                    <h4 class="mb-0 text-white">1,542</h4>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark case-stat-card">
                <i class="fa fa-handshake fa-3x text-success shadow-sm"></i>
                <div class="ms-3 text-end">
                    <p class="mb-2 text-muted small fw-bold text-uppercase">Assigned</p>
                    <h4 class="mb-0 text-white">845</h4>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark case-stat-card">
                <i class="fa fa-hourglass-half fa-3x text-warning shadow-sm"></i>
                <div class="ms-3 text-end">
                    <p class="mb-2 text-muted small fw-bold text-uppercase">Pending</p>
                    <h4 class="mb-0 text-white">124</h4>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark case-stat-card">
                <i class="fa fa-check-double fa-3x text-info shadow-sm"></i>
                <div class="ms-3 text-end">
                    <p class="mb-2 text-muted small fw-bold text-uppercase">Closed</p>
                    <h4 class="mb-0 text-white">573</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Search & Data Controls -->
    <div class="bg-secondary rounded p-4 mb-4 border border-dark">
        <div class="row g-3">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-dark border-0 text-primary"><i class="fa fa-search"></i></span>
                    <input type="text" class="form-control bg-dark border-0 text-white" placeholder="Search by Case ID, Client or Lawyer...">
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select bg-dark border-0 text-muted">
                    <option selected disabled>Case Type</option>
                    <option>Criminal</option>
                    <option>Corporate</option>
                    <option>Property</option>
                    <option>Family</option>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select bg-dark border-0 text-muted">
                    <option selected disabled>Status</option>
                    <option>Assigned</option>
                    <option>Pending</option>
                    <option>Closed</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100"><i class="fa fa-filter me-2"></i>Filter</button>
            </div>
        </div>
    </div>

    <!-- Section 1: All Cases Master Table -->
    <div class="bg-secondary rounded p-4 mb-4 border border-dark">
        <h5 class="text-white mb-4" style="font-family: 'Playfair Display', serif;">Master Case Docket</h5>
        <div class="table-responsive">
            <table class="table text-start align-middle table-dark table-hover mb-0 luxury-table">
                <thead>
                    <tr class="text-muted small text-uppercase">
                        <th>Case ID</th>
                        <th>Client</th>
                        <th>Type</th>
                        <th>Assigned Lawyer</th>
                        <th>Status</th>
                        <th>Created Date</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $allCases = [
                            ['id' => '#LEX-4491', 'client' => 'John Wick', 'type' => 'Criminal Law', 'lawyer' => 'Harvey Specter', 'status' => 'Assigned', 'date' => '2026-01-15'],
                            ['id' => '#LEX-2283', 'client' => 'Wayne Enterprises', 'type' => 'Corporate Law', 'lawyer' => 'Kim Wexler', 'status' => 'Pending', 'date' => '2026-01-18'],
                            ['id' => '#LEX-9901', 'client' => 'Tony Stark', 'type' => 'Intellectual Property', 'lawyer' => 'Louis Litt', 'status' => 'Closed', 'date' => '2025-12-20'],
                        ];
                    @endphp
                    @foreach($allCases as $case)
                    <tr>
                        <td class="text-primary fw-bold small">{{ $case['id'] }}</td>
                        <td class="small text-white">{{ $case['client'] }}</td>
                        <td class="small">{{ $case['type'] }}</td>
                        <td class="small">{{ $case['lawyer'] }}</td>
                        <td>
                            @if($case['status'] == 'Assigned')
                                <span class="badge bg-success-subtle text-success border border-success px-3">Assigned</span>
                            @elseif($case['status'] == 'Pending')
                                <span class="badge bg-warning-subtle text-warning border border-warning px-3">Pending</span>
                            @else
                                <span class="badge bg-secondary-subtle text-muted border border-secondary px-3">Closed</span>
                            @endif
                        </td>
                        <td class="small text-muted">{{ $case['date'] }}</td>
                        <td class="text-end text-nowrap">
                            <button class="btn btn-sm btn-outline-primary"><i class="fa fa-eye me-1"></i>View Details</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Section 2: Assigned Cases -->
    <div class="bg-secondary rounded p-4 mb-4 border border-dark">
        <h5 class="text-white mb-4" style="font-family: 'Playfair Display', serif;">Assigned Portfolio Tracking</h5>
        <div class="table-responsive">
            <table class="table text-start align-middle table-dark table-hover mb-0 luxury-table">
                <thead>
                    <tr class="text-muted small text-uppercase">
                        <th>Case ID</th>
                        <th>Client</th>
                        <th>Lawyer Name</th>
                        <th>Progress</th>
                        <th>Start Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-primary fw-bold small">#LEX-4491</td>
                        <td class="small text-white">John Wick</td>
                        <td class="small">Harvey Specter</td>
                        <td style="min-width: 150px;">
                            <div class="d-flex align-items-center">
                                <div class="progress w-100 bg-dark" style="height: 5px;">
                                    <div class="progress-bar bg-primary" role="progressbar" style="width: 75%;"></div>
                                </div>
                                <span class="ms-2 small">75%</span>
                            </div>
                        </td>
                        <td class="small text-muted">2026-01-15</td>
                        <td><span class="badge bg-success-subtle text-success border border-success p-1">Active Assigned</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Section 3: Pending Cases -->
    <div class="bg-secondary rounded p-4 mb-4 border border-dark">
        <h5 class="text-white mb-4" style="font-family: 'Playfair Display', serif;">Pending Assignment Queue</h5>
        <div class="table-responsive">
            <table class="table text-start align-middle table-dark table-hover mb-0 luxury-table">
                <thead>
                    <tr class="text-muted small text-uppercase">
                        <th>Case ID</th>
                        <th>Client Name</th>
                        <th>Case Type</th>
                        <th>Submission Date</th>
                        <th>Pending Reason</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-primary fw-bold small">#LEX-2283</td>
                        <td class="small text-white">Wayne Enterprises</td>
                        <td class="small">Corporate Law</td>
                        <td class="small text-muted">2026-01-18</td>
                        <td class="small text-danger italic">Awaiting Lawyer Response</td>
                        <td><span class="badge bg-warning-subtle text-warning border border-warning p-1">Pending</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Section 4: Closed Cases Archive -->
    <div class="bg-secondary rounded p-4 border border-dark">
        <h5 class="text-white mb-4" style="font-family: 'Playfair Display', serif;">Closed Case Archives</h5>
        <div class="table-responsive">
            <table class="table text-start align-middle table-dark table-hover mb-0 luxury-table">
                <thead>
                    <tr class="text-muted small text-uppercase">
                        <th>Case ID</th>
                        <th>Client</th>
                        <th>Lawyer Name</th>
                        <th>Outcome</th>
                        <th>Closed Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-primary fw-bold small">#LEX-9901</td>
                        <td class="small text-white">Tony Stark</td>
                        <td class="small">Louis Litt</td>
                        <td><span class="text-success small fw-bold"><i class="fa fa-award me-1"></i>Settled</span></td>
                        <td class="small text-muted">2025-12-20</td>
                        <td><span class="badge bg-secondary-subtle text-muted border border-secondary p-1">Closed Archive</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .case-stat-card {
        transition: all 0.3s cubic-bezier(0.19, 1, 0.22, 1);
        cursor: default;
    }
    .case-stat-card:hover {
        transform: scale(1.03);
        border-color: var(--primary) !important;
        box-shadow: 0 10px 30px rgba(0,0,0,0.6);
    }
    .luxury-table tbody tr:hover {
        background-color: rgba(212, 175, 55, 0.05) !important;
    }
    .bg-success-subtle { background: rgba(25, 135, 84, 0.1); }
    .bg-warning-subtle { background: rgba(255, 193, 7, 0.1); }
    .bg-secondary-subtle { background: rgba(108, 117, 125, 0.1); }
    .progress-bar {
        box-shadow: 0 0 10px rgba(212, 175, 55, 0.5);
    }
</style>
@endsection
