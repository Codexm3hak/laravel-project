@extends('client.layout')

@section('content')
    <!-- Console Logging for Appointment Data -->
    <script>
        // Get current user's appointments (for dashboard display)
        const appointmentsData = @json($appointments);
        
        // Get ALL appointments from database (like the MySQL table in the image)
        const allAppointmentsData = @json($allAppointments);
        
        // Get current user info
        const currentUserId = {{ Auth::id() }};
        const currentUserName = "{{ Auth::user()->name }}";
        
        console.log('%c====================================', 'color: #00d4ff; font-weight: bold; font-size: 12px;');
        console.log('%c👤 CURRENT USER INFO', 'color: #00d4ff; font-weight: bold; font-size: 12px;');
        console.log('%c====================================', 'color: #00d4ff; font-weight: bold; font-size: 12px;');
        console.log('User ID:', currentUserId);
        console.log('User Name:', currentUserName);
        console.log('%c====================================', 'color: #00d4ff; font-weight: bold; font-size: 12px;');
        
        console.log('%c📋 CURRENT USER APPOINTMENTS (Dashboard Display)', 'color: #1e90ff; font-weight: bold; font-size: 12px;');
        console.log('%c====================================', 'color: #1e90ff; font-weight: bold; font-size: 12px;');
        console.log('Total for Current User:', appointmentsData.length);
        console.log('%cTable View:', 'color: #1e90ff; font-weight: bold;');
        console.table(appointmentsData);
        
        console.log('%c\n🗄️ ALL APPOINTMENTS FROM MYSQL DATABASE (Complete Table)', 'color: #00ff00; font-weight: bold; font-size: 12px;');
        console.log('%c====================================', 'color: #00ff00; font-weight: bold; font-size: 12px;');
        console.log('Total Appointments in Database:', allAppointmentsData.length);
        console.log('%cComplete Database Table View:', 'color: #00ff00; font-weight: bold;');
        console.table(allAppointmentsData);
        
        console.log('%c\n📊 DETAILED DATABASE BREAKDOWN', 'color: #ffff00; font-weight: bold; font-size: 12px;');
        console.log('%c====================================', 'color: #ffff00; font-weight: bold; font-size: 12px;');
        allAppointmentsData.forEach((apt, index) => {
            console.log(`%c━━━ Record ${index + 1} ━━━`, 'color: #ff6b6b; font-weight: bold;');
            console.log(`ID: ${apt.id} | User ID: ${apt.user_id} | Name: ${apt.client_name} | Email: ${apt.client_email} | Date: ${apt.appointment_date} | Time: ${apt.appointment_time} | Status: ${apt.status}`);
        });
        console.log('%c====================================', 'color: #ffff00; font-weight: bold; font-size: 12px;');
    </script>

    <!-- Core Legal Metrics Start -->
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-6 col-xl-3">
                <div
                    class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark dashboard-stat-card">
                    <i class="fa fa-balance-scale fa-3x text-primary"></i>
                    <div class="ms-3 text-end">
                        <p class="mb-2 text-muted small fw-bold text-uppercase">Active Matters</p>
                        <h4 class="mb-0 text-white">08</h4>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div
                    class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark dashboard-stat-card">
                    <i class="fa fa-university fa-3x text-primary"></i>
                    <div class="ms-3 text-end">
                        <p class="mb-2 text-muted small fw-bold text-uppercase">Trust Balance</p>
                        <h4 class="mb-0 text-white">$14,250</h4>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div
                    class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark dashboard-stat-card">
                    <i class="fa fa-calendar-alt fa-3x text-primary"></i>
                    <div class="ms-3 text-end">
                        <p class="mb-2 text-muted small fw-bold text-uppercase">Next Hearing</p>
                        <h4 class="mb-0 text-white">
                            @if($appointments->count() > 0)
                                {{ \Carbon\Carbon::parse($appointments->first()->appointment_date)->format('d M') }}
                            @else
                                No Date
                            @endif
                        </h4>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div
                    class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark dashboard-stat-card">
                    <i class="fa fa-file-contract fa-3x text-primary"></i>
                    <div class="ms-3 text-end">
                        <p class="mb-2 text-muted small fw-bold text-uppercase">Pending Doc</p>
                        <h4 class="mb-0 text-white">03</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Core Legal Metrics End -->


    <!-- Case Milestones & Financials Start -->
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <!-- Primary Case Progress -->
            <div class="col-sm-12 col-xl-8">
                <div class="bg-secondary p-4 rounded border border-dark h-100">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h5 class="text-white mb-0" style="font-family: 'Playfair Display', serif;">Primary Matter Progress
                        </h5>
                        <span class="badge bg-primary text-dark px-3 py-2">ESTATE PLANNING #EP-2024</span>
                    </div>

                    <div class="milestone-container mt-5">
                        <div class="milestone-track"></div>
                        <div class="row text-center position-relative">
                            <div class="col-3">
                                <div class="milestone-step active done"><i class="fa fa-check"></i></div>
                                <p class="small text-white mt-2 mb-0 fw-bold">Intake</p>
                                <small class="text-muted">Completed</small>
                            </div>
                            <div class="col-3">
                                <div class="milestone-step active done"><i class="fa fa-check"></i></div>
                                <p class="small text-white mt-2 mb-0 fw-bold">Analysis</p>
                                <small class="text-muted">Completed</small>
                            </div>
                            <div class="col-3">
                                <div class="milestone-step active pulse">3</div>
                                <p class="small text-white mt-2 mb-0 fw-bold">Discovery</p>
                                <small class="text-primary">In Progress</small>
                            </div>
                            <div class="col-3">
                                <div class="milestone-step">4</div>
                                <p class="small text-muted mt-2 mb-0 fw-bold">Resolution</p>
                                <small class="text-muted">Pending</small>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 p-3 bg-dark rounded border border-secondary">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 bg-primary-subtle p-3 rounded me-3 text-primary">
                                <i class="fa fa-info-circle fa-2x"></i>
                            </div>
                            <div>
                                <h6 class="text-white mb-1 small">Current Action Required</h6>
                                <p class="text-muted mb-0 small">Please review and sign the **Evidence Affidavit** uploaded
                                    by Harvey Specter earlier today.</p>
                            </div>
                            <button class="btn btn-sm btn-primary ms-auto rounded-pill px-4">Sign Now</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Trust Account Summary -->
            <div class="col-sm-12 col-xl-4">
                <div class="bg-secondary p-4 rounded border border-dark h-100">
                    <h5 class="text-white mb-4" style="font-family: 'Playfair Display', serif;">Financial Standing</h5>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <small class="text-muted">Retainer Status</small>
                            <small class="text-success fw-bold">Healthy</small>
                        </div>
                        <div class="progress bg-dark" style="height: 10px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: 82%;"></div>
                        </div>
                    </div>

                    <div class="bg-dark rounded p-3 mb-3 border border-secondary">
                        <small class="text-muted d-block text-uppercase mb-1">Upcoming Billing</small>
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="text-white mb-0">$1,840.00</h4>
                            <span class="badge bg-danger">DUE FEB 10</span>
                        </div>
                    </div>

                    <button class="btn btn-outline-primary w-100 mt-2 mb-2"><i class="fa fa-history me-2"></i>Full Billing
                        History</button>
                    <button class="btn btn-primary w-100 shadow-sm"><i class="fa fa-credit-card me-2"></i>Add Funds to
                        Trust</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Case Milestones & Financials End -->


    <!-- Upcoming Appointments Section Start -->
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-12">
                <div class="bg-secondary rounded p-4 shadow border border-dark">
                    <div class="d-flex align-items-center justify-content-between mb-4 border-bottom border-dark pb-3">
                        <h5 class="mb-0 text-white"><i class="fa fa-calendar-check text-primary me-2"></i>Your Upcoming Appointments</h5>
                        <span class="badge bg-primary text-dark px-3 py-2">{{ $appointments->count() }} Total</span>
                    </div>

                    @if($appointments->count() > 0)
                        <div class="table-responsive">
                            <table class="table text-start align-middle table-hover mb-0">
                                <thead>
                                    <tr class="text-primary">
                                        <th scope="col">Date</th>
                                        <th scope="col">Time</th>
                                        <th scope="col">Client Name</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($appointments as $apt)
                                        <tr>
                                            <td class="text-white">
                                                <i class="fa fa-calendar me-2 text-primary"></i>
                                                {{ \Carbon\Carbon::parse($apt->appointment_date)->format('d M Y') }}
                                            </td>
                                            <td class="text-white-50">{{ \Carbon\Carbon::parse($apt->appointment_time)->format('h:i A') }}</td>
                                            <td class="text-white">{{ $apt->client_name }}</td>
                                            <td class="text-white-50 small">{{ $apt->client_email }}</td>
                                            <td>
                                                @if($apt->status == 'confirmed')
                                                    <span class="badge bg-success">Confirmed</span>
                                                @elseif($apt->status == 'pending')
                                                    <span class="badge bg-warning">Pending</span>
                                                @else
                                                    <span class="badge bg-primary">{{ ucfirst($apt->status) }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info mb-0">
                            <i class="fa fa-info-circle me-2"></i>
                            No appointments scheduled yet. Book your first appointment today!
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!-- Upcoming Appointments Section End -->


    <!-- All Database Appointments Section Start -->
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-12">
                <div class="bg-secondary rounded p-4 shadow border border-dark">
                    <div class="d-flex align-items-center justify-content-between mb-4 border-bottom border-dark pb-3">
                        <h5 class="mb-0 text-white"><i class="fa fa-database text-success me-2"></i>Complete Appointment Database</h5>
                        <span class="badge bg-success text-dark px-3 py-2">{{ $allAppointments->count() }} Total Records</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table text-start align-middle table-hover mb-0 table-sm">
                            <thead>
                                <tr class="text-success">
                                    <th scope="col" style="width: 5%;">ID</th>
                                    <th scope="col" style="width: 8%;">User ID</th>
                                    <th scope="col" style="width: 15%;">Client Name</th>
                                    <th scope="col" style="width: 15%;">Email</th>
                                    <th scope="col" style="width: 12%;">Date</th>
                                    <th scope="col" style="width: 10%;">Time</th>
                                    <th scope="col" style="width: 12%;">Status</th>
                                    <th scope="col" style="width: 13%;">Created</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($allAppointments as $apt)
                                    <tr class="@if($apt->user_id == Auth::id()) table-active @endif">
                                        <td class="text-primary fw-bold">{{ $apt->id }}</td>
                                        <td class="text-white-50">{{ $apt->user_id }}</td>
                                        <td class="text-white">
                                            @if($apt->user_id == Auth::id())
                                                <i class="fa fa-star text-warning me-1"></i>
                                            @endif
                                            {{ $apt->client_name }}
                                        </td>
                                        <td class="text-white-50 small">{{ $apt->client_email }}</td>
                                        <td class="text-white">{{ \Carbon\Carbon::parse($apt->appointment_date)->format('d M Y') }}</td>
                                        <td class="text-white">{{ \Carbon\Carbon::parse($apt->appointment_time)->format('h:i A') }}</td>
                                        <td>
                                            @if($apt->status == 'confirmed')
                                                <span class="badge bg-success">Confirmed</span>
                                            @elseif($apt->status == 'pending')
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            @elseif($apt->status == 'approved')
                                                <span class="badge bg-info">Approved</span>
                                            @else
                                                <span class="badge bg-secondary">{{ ucfirst($apt->status) }}</span>
                                            @endif
                                        </td>
                                        <td class="text-muted small">{{ \Carbon\Carbon::parse($apt->created_at)->format('M d, h:i A') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3 text-muted small">
                        <p class="mb-0">
                            <i class="fa fa-info-circle me-1"></i>
                            <strong>Note:</strong> Highlighted rows are appointments for your account. All {{ $allAppointments->count() }} records from the database are displayed above.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- All Database Appointments Section End -->


    <!-- Recent Activity & Files Start -->
    <div class="container-fluid pt-4 px-4 mb-4">
        <div class="row g-4">
            <!-- Activity Feed -->
            <div class="col-sm-12 col-md-6 col-xl-4">
                <div class="bg-secondary rounded p-4 border border-dark h-100">
                    <div class="d-flex align-items-center justify-content-between mb-4 border-bottom border-dark pb-3">
                        <h6 class="mb-0 text-white">Recent Case Activity</h6>
                        <a href="" class="small text-primary">View All</a>
                    </div>
                    <div class="activity-feed">
                        <div class="activity-item d-flex pb-3 mb-3 border-bottom border-dark">
                            <div class="activity-icon bg-success-subtle text-success me-3">
                                <i class="fa fa-file-signature"></i>
                            </div>
                            <div>
                                <h6 class="text-white mb-1 small">Document Signed</h6>
                                <p class="text-muted small mb-0">Engagement Letter signed by client.</p>
                                <small class="text-muted" style="font-size: 0.7rem;">Today, 9:20 AM</small>
                            </div>
                        </div>
                        <div class="activity-item d-flex pb-3 mb-3 border-bottom border-dark">
                            <div class="activity-icon bg-primary-subtle text-primary me-3">
                                <i class="fa fa-gavel"></i>
                            </div>
                            <div>
                                <h6 class="text-white mb-1 small">Hearing Scheduled</h6>
                                <p class="text-muted small mb-0">Preliminary motion hearing set for Room 402.</p>
                                <small class="text-muted" style="font-size: 0.7rem;">Yesterday, 3:45 PM</small>
                            </div>
                        </div>
                        <div class="activity-item d-flex">
                            <div class="activity-icon bg-warning-subtle text-warning me-3">
                                <i class="fa fa-envelope-open-text"></i>
                            </div>
                            <div>
                                <h6 class="text-white mb-1 small">Counsel Message</h6>
                                <p class="text-muted small mb-0">New private note from Mike Ross regarding discovery.</p>
                                <small class="text-muted" style="font-size: 0.7rem;">2 days ago</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Secure Document Vault Preview -->
            <div class="col-sm-12 col-md-6 col-xl-8">
                <div class="bg-secondary rounded p-4 border border-dark h-100">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h6 class="mb-0 text-white">Secure Document Vault</h6>
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-outline-primary"><i class="fa fa-upload me-2"></i>Upload
                                File</button>
                            <a href="" class="small text-primary align-self-center ms-2">Open Vault</a>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table text-start align-middle table-dark table-hover mb-0 border-0">
                            <thead>
                                <tr class="text-muted small text-uppercase">
                                    <th class="border-0">Document Name</th>
                                    <th class="border-0">Case</th>
                                    <th class="border-0 text-center">Security</th>
                                    <th class="border-0 text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="small fw-bold"><i
                                            class="fa fa-file-pdf text-danger me-2"></i>Discovery_Log_2025.pdf</td>
                                    <td class="small">#EP-2024</td>
                                    <td class="text-center"><span
                                            class="badge bg-secondary border border-primary text-primary"
                                            style="font-size: 0.6rem;">ENCRYPTED</span></td>
                                    <td class="text-end"><button class="btn btn-sm text-primary p-0"><i
                                                class="fa fa-download"></i></button></td>
                                </tr>
                                <tr>
                                    <td class="small fw-bold"><i
                                            class="fa fa-file-word text-primary me-2"></i>Draft_Agreement_v2.docx</td>
                                    <td class="small">#EL-2025</td>
                                    <td class="text-center"><span
                                            class="badge bg-secondary border border-primary text-primary"
                                            style="font-size: 0.6rem;">ENCRYPTED</span></td>
                                    <td class="text-end"><button class="btn btn-sm text-primary p-0"><i
                                                class="fa fa-download"></i></button></td>
                                </tr>
                                <tr>
                                    <td class="small fw-bold"><i
                                            class="fa fa-file-image text-warning me-2"></i>Exhibit_A_Property.jpg</td>
                                    <td class="small">#PA-2026</td>
                                    <td class="text-center"><span
                                            class="badge bg-secondary border border-primary text-primary"
                                            style="font-size: 0.6rem;">ENCRYPTED</span></td>
                                    <td class="text-end"><button class="btn btn-sm text-primary p-0"><i
                                                class="fa fa-download"></i></button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Widgets Start -->
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-md-12 col-xl-8">
                <div class="h-100 bg-secondary rounded p-4 border border-dark">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h6 class="mb-0">Upcoming Court Dates</h6>
                        <a href="" class="small text-primary">Full Calendar</a>
                    </div>
                    <div id="calender"></div>
                </div>
            </div>
            <div class="col-sm-12 col-md-6 col-xl-4">
                <div class="h-100 bg-secondary rounded p-4 border border-dark">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h6 class="mb-0">Legal Compliance Checklist</h6>
                        <a href="" class="small text-primary">All Tasks</a>
                    </div>
                    <div class="d-flex mb-2">
                        <input class="form-control bg-dark border-0" type="text" placeholder="Add compliance task...">
                        <button type="button" class="btn btn-primary ms-2">Add</button>
                    </div>
                    <div class="d-flex align-items-center border-bottom py-2">
                        <input class="form-check-input m-0" type="checkbox">
                        <div class="w-100 ms-3">
                            <div class="d-flex w-100 align-items-center justify-content-between">
                                <span class="small">Sign the discovery documents</span>
                                <button class="btn btn-sm"><i class="fa fa-times text-muted"></i></button>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center border-bottom py-2">
                        <input class="form-check-input m-0" type="checkbox" checked>
                        <div class="w-100 ms-3">
                            <div class="d-flex w-100 align-items-center justify-content-between">
                                <span class="small text-muted"><del>Review preliminary injunction</del></span>
                                <button class="btn btn-sm"><i class="fa fa-times text-primary"></i></button>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center border-bottom py-2">
                        <input class="form-check-input m-0" type="checkbox">
                        <div class="w-100 ms-3">
                            <div class="d-flex w-100 align-items-center justify-content-between">
                                <span class="small">Upload 2025 tax returns</span>
                                <button class="btn btn-sm"><i class="fa fa-times text-muted"></i></button>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center pt-2">
                        <input class="form-check-input m-0" type="checkbox">
                        <div class="w-100 ms-3">
                            <div class="d-flex w-100 align-items-center justify-content-between">
                                <span class="small">Schedule witness prep session</span>
                                <button class="btn btn-sm"><i class="fa fa-times text-muted"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Widgets End -->

    <style>
        .dashboard-stat-card {
            transition: all 0.3s ease;
            cursor: default;
        }

        .dashboard-stat-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary) !important;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.4);
        }

        /* Milestone Tracker Styling */
        .milestone-container {
            position: relative;
            padding: 20px 0;
        }

        .milestone-track {
            position: absolute;
            top: 35px;
            left: 12.5%;
            width: 75%;
            height: 4px;
            background: #2d323e;
            z-index: 0;
        }

        .milestone-step {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: #2d323e;
            color: #6c7293;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            position: relative;
            z-index: 1;
            font-weight: bold;
            border: 2px solid #2d323e;
            transition: all 0.3s ease;
        }

        .milestone-step.active {
            background: var(--primary);
            color: #000;
            border-color: var(--primary);
        }

        .milestone-step.done {
            background: #198754;
            color: #fff;
            border-color: #198754;
        }

        .pulse {
            box-shadow: 0 0 0 0 rgba(212, 175, 55, 0.7);
            animation: milestone-pulse 1.5s infinite;
        }

        @keyframes milestone-pulse {
            70% {
                box-shadow: 0 0 0 10px rgba(212, 175, 55, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(212, 175, 55, 0);
            }
        }

        /* Activity Feed Icons */
        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .bg-primary-subtle {
            background: rgba(212, 175, 55, 0.1);
        }

        .bg-success-subtle {
            background: rgba(25, 135, 84, 0.1);
        }

        .bg-warning-subtle {
            background: rgba(255, 193, 7, 0.1);
        }

        .badge {
            font-size: 0.7rem;
            padding: 0.5em 1.2em;
            border-radius: 50px;
            letter-spacing: 0.5px;
        }
    </style>
@endsection