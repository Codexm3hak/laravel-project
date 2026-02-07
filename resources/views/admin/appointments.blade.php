@extends('admin.layout')

@section('content')
    <!-- Appointment Management Header Start -->
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4 mb-4">
            <div class="col-12">
                <h3 class="text-white" style="font-family: 'Playfair Display', serif;">Appointment Management Dashboard</h3>
                <p class="text-muted small">Coordinate and monitor client-lawyer legal consultations.</p>
            </div>
        </div>

        <!-- Top Summary Cards -->
        <div class="row g-4 mb-4">
            <div class="col-sm-6 col-xl-4">
                <div
                    class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark appointment-card">
                    <i class="fa fa-calendar-alt fa-3x text-primary"></i>
                    <div class="ms-3 text-end">
                        <p class="mb-2 text-muted small fw-bold text-uppercase">All Appointments</p>
                        <h4 class="mb-0 text-white">854</h4>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-4">
                <div
                    class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark appointment-card">
                    <i class="fa fa-calendar-check fa-3x text-success"></i>
                    <div class="ms-3 text-end">
                        <p class="mb-2 text-muted small fw-bold text-uppercase">Approved</p>
                        <h4 class="mb-0 text-white">612</h4>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-4">
                <div
                    class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark appointment-card">
                    <i class="fa fa-calendar-times fa-3x text-danger"></i>
                    <div class="ms-3 text-end">
                        <p class="mb-2 text-muted small fw-bold text-uppercase">Cancelled</p>
                        <h4 class="mb-0 text-white">42</h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search & Filter Area -->
        <div class="bg-secondary rounded p-4 mb-4 border border-dark">
            <div class="row g-3">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-0 text-primary"><i class="fa fa-search"></i></span>
                        <input type="text" class="form-control bg-dark border-0 text-white"
                            placeholder="Search by ID, Client or Lawyer...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select bg-dark border-0 text-muted">
                        <option selected disabled>Filter by Lawyer</option>
                        <option>Harvey Specter</option>
                        <option>Kim Wexler</option>
                        <option>Saul Goodman</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select class="form-select bg-dark border-0 text-muted">
                        <option selected disabled>Status</option>
                        <option>Approved</option>
                        <option>Pending</option>
                        <option>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100"><i class="fa fa-sync-alt me-2"></i>Update</button>
                </div>
            </div>
        </div>

        <!-- Section 1: All Appointments -->
        <div class="bg-secondary rounded p-4 mb-4 border border-dark">
            <h5 class="text-white mb-4" style="font-family: 'Playfair Display', serif;">Appointments Master List</h5>
            <div class="table-responsive">
                <table class="table text-start align-middle table-dark table-hover mb-0 luxury-table">
                    <thead>
                        <tr class="text-muted small text-uppercase">
                            <th>ID</th>
                            <th>Client Name</th>
                            <th>Lawyer Name</th>
                            <th>Case Type</th>
                            <th>Date & Time</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $appointments = [
                                ['id' => '#APT-901', 'client' => 'John Doe', 'lawyer' => 'Harvey Specter', 'type' => 'Corporate', 'time' => 'Feb 05, 10:30 AM', 'status' => 'Approved'],
                                ['id' => '#APT-902', 'client' => 'Jane Smith', 'lawyer' => 'Kim Wexler', 'type' => 'Family', 'time' => 'Feb 06, 02:15 PM', 'status' => 'Pending'],
                                ['id' => '#APT-903', 'client' => 'Robert Paulson', 'lawyer' => 'Saul Goodman', 'type' => 'Criminal', 'time' => 'Feb 07, 11:00 AM', 'status' => 'Cancelled'],
                            ];
                        @endphp
                        @foreach($appointments as $apt)
                            <tr>
                                <td class="text-primary fw-bold small">{{ $apt['id'] }}</td>
                                <td class="small text-white">{{ $apt['client'] }}</td>
                                <td class="small">{{ $apt['lawyer'] }}</td>
                                <td class="small">{{ $apt['type'] }}</td>
                                <td class="small text-muted">{{ $apt['time'] }}</td>
                                <td>
                                    @if($apt['status'] == 'Approved')
                                        <span
                                            class="badge bg-success-subtle text-success border border-success px-3">Approved</span>
                                    @elseif($apt['status'] == 'Pending')
                                        <span class="badge bg-warning-subtle text-warning border border-warning px-3">Pending</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger px-3">Cancelled</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-primary"><i class="fa fa-eye"></i></button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Section 2: Approved Appointments -->
        <div class="bg-secondary rounded p-4 mb-4 border border-dark">
            <h5 class="text-white mb-4" style="font-family: 'Playfair Display', serif;">Upcoming Confirmed Consultations
            </h5>
            <div class="table-responsive">
                <table class="table text-start align-middle table-dark table-hover mb-0 luxury-table">
                    <thead>
                        <tr class="text-muted small text-uppercase">
                            <th>ID</th>
                            <th>Client Name</th>
                            <th>Lawyer Name</th>
                            <th>Scheduled Date & Time</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-primary fw-bold small">#APT-901</td>
                            <td class="small text-white">John Doe</td>
                            <td class="small">Harvey Specter</td>
                            <td class="small text-muted">Feb 05, 10:30 AM</td>
                            <td><span
                                    class="badge bg-success-subtle text-success border border-success px-4 p-2">SCHEDULED</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Section 3: Cancelled Appointments -->
        <div class="bg-secondary rounded p-4 border border-dark">
            <h5 class="text-white mb-4" style="font-family: 'Playfair Display', serif;">Consultation Cancellation Logs</h5>
            <div class="table-responsive">
                <table class="table text-start align-middle table-dark table-hover mb-0 luxury-table">
                    <thead>
                        <tr class="text-muted small text-uppercase">
                            <th>ID</th>
                            <th>Client Name</th>
                            <th>Lawyer Name</th>
                            <th>Reason for Cancellation</th>
                            <th>Date of Cancellation</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-primary fw-bold small">#APT-903</td>
                            <td class="small text-white">Robert Paulson</td>
                            <td class="small">Saul Goodman</td>
                            <td class="small text-danger italic">"Client did not appear in preliminary meeting"</td>
                            <td class="small text-muted">Jan 31, 2026</td>
                            <td><span class="badge bg-danger-subtle text-danger border border-danger p-1">CANCELLED</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        .appointment-card {
            transition: all 0.3s ease-in-out;
        }

        .appointment-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary) !important;
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.4);
        }

        .luxury-table tbody tr:hover {
            background-color: rgba(212, 175, 55, 0.05) !important;
        }

        .bg-success-subtle {
            background: rgba(25, 135, 84, 0.1);
        }

        .bg-warning-subtle {
            background: rgba(255, 193, 7, 0.1);
        }

        .bg-danger-subtle {
            background: rgba(220, 53, 69, 0.1);
        }
    </style>
@endsection