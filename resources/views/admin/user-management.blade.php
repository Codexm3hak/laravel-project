@extends('admin.layout')

@section('content')
<!-- User Management Header Start -->
<div class="container-fluid pt-4 px-4">
    <div class="row g-4 mb-4">
        <div class="col-12">
            <h3 class="text-white" style="font-family: 'Playfair Display', serif;">User Management</h3>
            <p class="text-muted small">Monitor and manage professional legal profiles and client relations.</p>
        </div>
    </div>

    <!-- Summary Stats -->
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-4">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark stat-card-luxury">
                <div class="ms-3">
                    <p class="mb-2 text-muted small fw-bold text-uppercase">Total Clients</p>
                    <h4 class="mb-0 text-white">1,245</h4>
                </div>
                <i class="fa fa-users fa-3x text-primary shadow-sm"></i>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark stat-card-luxury">
                <div class="ms-3">
                    <p class="mb-2 text-muted small fw-bold text-uppercase">Total Lawyers</p>
                    <h4 class="mb-0 text-white">482</h4>
                </div>
                <i class="fa fa-user-tie fa-3x text-primary shadow-sm"></i>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark stat-card-luxury">
                <div class="ms-3">
                    <p class="mb-2 text-muted small fw-bold text-uppercase">Active Lawyers</p>
                    <h4 class="mb-0 text-white">315</h4>
                </div>
                <i class="fa fa-bolt fa-3x text-primary shadow-sm"></i>
            </div>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="bg-secondary rounded p-4 mb-4 border border-dark">
        <div class="row g-3">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-dark border-0 text-primary"><i class="fa fa-search"></i></span>
                    <input type="text" class="form-control bg-dark border-0 text-white" placeholder="Search by name, email or case ID...">
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select bg-dark border-0 text-muted">
                    <option selected disabled>Filter by Case Type</option>
                    <option>Criminal Defense</option>
                    <option>Family Law</option>
                    <option>Corporate Law</option>
                    <option>Intellectual Property</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select bg-dark border-0 text-muted">
                    <option selected disabled>Status</option>
                    <option>Active</option>
                    <option>Pending</option>
                    <option>Closed</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Section 1: Clients List -->
    <div class="bg-secondary rounded p-4 mb-4 border border-dark">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h5 class="text-white mb-0" style="font-family: 'Playfair Display', serif;">Clients Management List</h5>
            <button class="btn btn-sm btn-outline-primary px-3">Export Data</button>
        </div>
        <div class="table-responsive">
            <table class="table text-start align-middle table-dark table-hover mb-0 luxury-table">
                <thead>
                    <tr class="text-muted small text-uppercase">
                        <th>Client Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Case Type</th>
                        <th>Assigned Lawyer</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $clients = [
                            ['name' => 'John Doe', 'email' => 'john@example.com', 'phone' => '+1 234 567 890', 'type' => 'Criminal Defense', 'lawyer' => 'Harvey Specter', 'status' => 'Active'],
                            ['name' => 'Jane Smith', 'email' => 'jane.s@gmail.com', 'phone' => '+1 987 654 321', 'type' => 'Family Law', 'lawyer' => 'Kim Wexler', 'status' => 'Pending'],
                            ['name' => 'Robert Johnson', 'email' => 'robert.j@outlook.com', 'phone' => '+1 456 789 012', 'type' => 'Corporate Law', 'lawyer' => 'Louis Litt', 'status' => 'Active'],
                            ['name' => 'Emily Brown', 'email' => 'emily.b@test.com', 'phone' => '+1 321 654 098', 'type' => 'Property Dispute', 'lawyer' => 'Mike Ross', 'status' => 'Closed'],
                            ['name' => 'Michael Wilson', 'email' => 'm.wilson@web.com', 'phone' => '+1 654 321 789', 'type' => 'Intellectual Property', 'lawyer' => 'Jessica Pearson', 'status' => 'Active'],
                            ['name' => 'Sarah Miller', 'email' => 'sarah.m@live.com', 'phone' => '+1 789 012 345', 'type' => 'Divorce Case', 'lawyer' => 'Kim Wexler', 'status' => 'Active'],
                            ['name' => 'David Garcia', 'email' => 'david.g@host.com', 'phone' => '+1 012 345 678', 'type' => 'Civil Litigation', 'lawyer' => 'Saul Goodman', 'status' => 'Pending'],
                            ['name' => 'Linda Davis', 'email' => 'linda.d@mail.com', 'phone' => '+1 345 678 901', 'type' => 'Tax Law', 'lawyer' => 'Diane Lockhart', 'status' => 'Active'],
                            ['name' => 'James Rodriguez', 'email' => 'james.r@site.com', 'phone' => '+1 678 901 234', 'type' => 'Cyber Law', 'lawyer' => 'Eliot Alderson', 'status' => 'Closed'],
                            ['name' => 'Patricia Moore', 'email' => 'p.moore@top.com', 'phone' => '+1 901 234 567', 'type' => 'Real Estate', 'lawyer' => 'Mike Ross', 'status' => 'Active'],
                            ['name' => 'Christopher Lee', 'email' => 'c.lee@best.com', 'phone' => '+1 234 567 890', 'type' => 'Labor Law', 'lawyer' => 'Harvey Specter', 'status' => 'Active'],
                            ['name' => 'Mary Taylor', 'email' => 'mary.t@pro.com', 'phone' => '+1 567 890 123', 'type' => 'Insurance Claim', 'lawyer' => 'Louis Litt', 'status' => 'Pending'],
                        ];
                    @endphp
                    @foreach($clients as $client)
                    <tr class="align-middle">
                        <td class="fw-bold text-white small">{{ $client['name'] }}</td>
                        <td class="small">{{ $client['email'] }}</td>
                        <td class="small">{{ $client['phone'] }}</td>
                        <td class="small"><span class="badge bg-dark border border-secondary text-light">{{ $client['type'] }}</span></td>
                        <td class="small">{{ $client['lawyer'] }}</td>
                        <td>
                            @if($client['status'] == 'Active')
                                <span class="badge bg-success rounded-pill px-3">Active</span>
                            @elseif($client['status'] == 'Pending')
                                <span class="badge bg-warning text-dark rounded-pill px-3">Pending</span>
                            @else
                                <span class="badge bg-secondary rounded-pill px-3">Closed</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-primary me-2"><i class="fa fa-eye"></i></button>
                            <button class="btn btn-sm btn-outline-danger"><i class="fa fa-ban"></i></button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Section 2: Lawyers List -->
    <div class="bg-secondary rounded p-4 mb-4 border border-dark">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h5 class="text-white mb-0" style="font-family: 'Playfair Display', serif;">Expert Lawyers Directory</h5>
            <div class="btn-group">
                <button class="btn btn-sm btn-outline-primary active">All</button>
                <button class="btn btn-sm btn-outline-primary">Verified</button>
                <button class="btn btn-sm btn-outline-primary">Pending</button>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table text-start align-middle table-dark table-hover mb-0 luxury-table">
                <thead>
                    <tr class="text-muted small text-uppercase">
                        <th>Lawyer Name</th>
                        <th>Specialization</th>
                        <th>Current Case Type</th>
                        <th class="text-center">Active Cases</th>
                        <th>Verification</th>
                        <th>Availability</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $lawyers = [
                            ['name' => 'Harvey Specter', 'spec' => 'Corporate Law', 'case' => 'Pearson Merger', 'active' => 5, 'verify' => 'Verified', 'avail' => 'Busy'],
                            ['name' => 'Kim Wexler', 'spec' => 'Family Law', 'case' => 'Miller Divorce', 'active' => 3, 'verify' => 'Verified', 'avail' => 'Available'],
                            ['name' => 'Mike Ross', 'spec' => 'Criminal Defense', 'case' => 'The People vs. Logan', 'active' => 7, 'verify' => 'Pending', 'avail' => 'Busy'],
                            ['name' => 'Louis Litt', 'spec' => 'Financial Law', 'case' => 'IRS Audit #445', 'active' => 4, 'verify' => 'Verified', 'avail' => 'Available'],
                            ['name' => 'Saul Goodman', 'spec' => 'Civil Law', 'case' => 'Sandpiper Crossing', 'active' => 12, 'verify' => 'Verified', 'avail' => 'Busy'],
                            ['name' => 'Diane Lockhart', 'spec' => 'Civil Rights', 'case' => 'Pro Bono Defense', 'active' => 2, 'verify' => 'Verified', 'avail' => 'Available'],
                            ['name' => 'Eliot Alderson', 'spec' => 'Cyber Law', 'case' => 'Data Breach #991', 'active' => 1, 'verify' => 'Pending', 'avail' => 'Available'],
                            ['name' => 'Alicia Florrick', 'spec' => 'Family Law', 'case' => 'Custody Battle', 'active' => 6, 'verify' => 'Verified', 'avail' => 'Busy'],
                            ['name' => 'Matt Murdock', 'spec' => 'Criminal Law', 'case' => 'Hell\'s Kitchen Defense', 'active' => 4, 'verify' => 'Verified', 'avail' => 'Available'],
                            ['name' => 'Jessica Pearson', 'spec' => 'Corporate Law', 'case' => 'Executive Suite Dispute', 'active' => 3, 'verify' => 'Verified', 'avail' => 'Available'],
                        ];
                    @endphp
                    @foreach($lawyers as $lawyer)
                    <tr class="align-middle">
                        <td class="fw-bold text-white small">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-dark border border-primary text-primary d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px; font-size: 10px;">
                                    {{ substr($lawyer['name'], 0, 1) }}{{ substr(strrchr($lawyer['name'], " "), 1, 1) }}
                                </div>
                                {{ $lawyer['name'] }}
                            </div>
                        </td>
                        <td class="small">{{ $lawyer['spec'] }}</td>
                        <td class="small italic text-muted">"{{ $lawyer['case'] }}"</td>
                        <td class="text-center small">
                            <span class="badge bg-dark border border-secondary">{{ $lawyer['active'] }}</span>
                        </td>
                        <td>
                            @if($lawyer['verify'] == 'Verified')
                                <span class="badge bg-success-subtle text-success border border-success px-3"><i class="fa fa-check-circle me-1"></i>Verified</span>
                            @else
                                <span class="badge bg-warning-subtle text-warning border border-warning px-3"><i class="fa fa-clock me-1"></i>Pending</span>
                            @endif
                        </td>
                        <td>
                            @if($lawyer['avail'] == 'Available')
                                <div class="d-flex align-items-center text-success small">
                                    <div class="bg-success rounded-circle me-2" style="width: 8px; height: 8px;"></div> Available
                                </div>
                            @else
                                <div class="d-flex align-items-center text-danger small">
                                    <div class="bg-danger rounded-circle me-2" style="width: 8px; height: 8px;"></div> Busy
                                </div>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="dropdown"><i class="fa fa-ellipsis-v"></i></button>
                                <div class="dropdown-menu dropdown-menu-end bg-secondary border-dark shadow">
                                    <a class="dropdown-item text-white small" href="#"><i class="fa fa-user me-2"></i>View Profile</a>
                                    <a class="dropdown-item text-success small" href="#"><i class="fa fa-check me-2"></i>Approve</a>
                                    <a class="dropdown-item text-danger small" href="#"><i class="fa fa-times-circle me-2"></i>Suspend</a>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .stat-card-luxury {
        transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
    }
    .stat-card-luxury:hover {
        transform: translateY(-8px);
        border-color: var(--primary) !important;
        box-shadow: 0 15px 35px rgba(0,0,0,0.6);
    }
    .luxury-table thead th {
        border-top: none;
        border-bottom: 2px solid #2d323e;
        color: #6C7293;
        font-weight: 700;
        letter-spacing: 0.5px;
    }
    .luxury-table tbody tr {
        border-bottom: 1px solid #2d323e;
        transition: background 0.2s ease;
    }
    .luxury-table tbody tr:hover {
        background-color: rgba(212, 175, 55, 0.05) !important;
    }
    .luxury-table tbody tr:last-child {
        border-bottom: none;
    }
    .bg-success-subtle { background: rgba(25, 135, 84, 0.1); }
    .bg-warning-subtle { background: rgba(255, 193, 7, 0.1); }
    .form-control:focus, .form-select:focus {
        box-shadow: 0 0 0 0.25rem rgba(212, 175, 55, 0.1);
        border-color: var(--primary);
    }
    .dropdown-item:hover {
        background-color: rgba(212, 175, 55, 0.1);
    }
</style>
@endsection
