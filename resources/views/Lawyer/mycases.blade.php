@extends('Lawyer.layout')

@section('content')
    <div class="container-fluid pt-4 px-4">

        <!-- Victory Stats Section -->
        <div class="row g-4 mb-4">
            <div class="col-sm-6 col-xl-4">
                <div
                    class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark position-relative overflow-hidden victory-card">
                    <div class="ms-3 z-1">
                        <p class="mb-2 text-white-50 fw-bold text-uppercase"
                            style="font-size: 0.8rem; letter-spacing: 1px;">Total Wins</p>
                        <h6 class="mb-0 text-white display-6 fw-bold" style="font-family: 'Playfair Display', serif;">142
                        </h6>
                    </div>
                    <div class="icon-box bg-dark rounded-circle d-flex align-items-center justify-content-center border border-2 border-secondary"
                        style="width: 60px; height: 60px;">
                        <i class="fa fa-trophy fa-2x text-primary"></i>
                    </div>
                    <div class="position-absolute bg-primary rounded-circle"
                        style="width: 150px; height: 150px; top: -50px; right: -50px; opacity: 0.05;"></div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-4">
                <div
                    class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark position-relative overflow-hidden victory-card">
                    <div class="ms-3 z-1">
                        <p class="mb-2 text-white-50 fw-bold text-uppercase"
                            style="font-size: 0.8rem; letter-spacing: 1px;">Success Rate</p>
                        <h6 class="mb-0 text-white display-6 fw-bold" style="font-family: 'Playfair Display', serif;">98%
                        </h6>
                    </div>
                    <div class="icon-box bg-dark rounded-circle d-flex align-items-center justify-content-center border border-2 border-secondary"
                        style="width: 60px; height: 60px;">
                        <i class="fa fa-chart-line fa-2x text-success"></i>
                    </div>
                    <div class="position-absolute bg-success rounded-circle"
                        style="width: 150px; height: 150px; top: -50px; right: -50px; opacity: 0.05;"></div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-4">
                <div
                    class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark position-relative overflow-hidden victory-card">
                    <div class="ms-3 z-1">
                        <p class="mb-2 text-white-50 fw-bold text-uppercase"
                            style="font-size: 0.8rem; letter-spacing: 1px;">Active Cases</p>
                        <h6 class="mb-0 text-white display-6 fw-bold" style="font-family: 'Playfair Display', serif;">15
                        </h6>
                    </div>
                    <div class="icon-box bg-dark rounded-circle d-flex align-items-center justify-content-center border border-2 border-secondary"
                        style="width: 60px; height: 60px;">
                        <i class="fa fa-gavel fa-2x text-warning"></i>
                    </div>
                    <div class="position-absolute bg-warning rounded-circle"
                        style="width: 150px; height: 150px; top: -50px; right: -50px; opacity: 0.05;"></div>
                </div>
            </div>
        </div>

        <div class="bg-secondary text-center rounded p-4 border border-dark shadow-sm">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h4 class="mb-0 text-white" style="font-family: 'Playfair Display', serif;">Case History</h4>
                <button type="button" class="btn btn-sm btn-outline-primary border-2 fw-bold rounded-pill px-4"
                    data-bs-toggle="modal" data-bs-target="#addCaseModal">
                    Add New Case
                </button>
            </div>
            <div class="table-responsive">
                <table class="table text-start align-middle table-hover mb-0 custom-table">
                    <thead>
                        <tr class="text-white-50 border-bottom border-dark">
                            <th scope="col" class="py-3">CASE ID</th>
                            <th scope="col" class="py-3">CLIENT NAME</th>
                            <th scope="col" class="py-3">CASE TYPE</th>
                            <th scope="col" class="py-3">STATUS</th>
                            <th scope="col" class="py-3">NEXT HEARING</th>
                            <th scope="col" class="py-3">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="case-row">
                            <td class="fw-bold text-white">#C-1001</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img class="rounded-circle me-2" src="{{ asset('asset/img/user.jpg') }}" alt=""
                                        style="width: 30px; height: 30px;">
                                    <span>Jhon Doe</span>
                                </div>
                            </td>
                            <td>Criminal Defense</td>
                            <td><span class="badge bg-warning text-dark rounded-pill px-3">Ongoing</span></td>
                            <td>12 Jan 2026</td>
                            <td><a class="btn btn-sm btn-link text-primary" href="#"><i class="fa fa-eye"></i></a></td>
                        </tr>

                        <!-- WON CASE - Unique Design -->
                        <tr class="case-row won-case position-relative">
                            <td class="fw-bold text-primary">
                                <i class="fa fa-crown me-1 text-primary"></i> #C-1002
                            </td>
                            <td class="fw-bold text-white">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-dark fw-bold me-2"
                                        style="width: 30px; height: 30px;">MS</div>
                                    <span style="text-shadow: 0 0 10px rgba(212, 175, 55, 0.3);">Micheal Scofield</span>
                                </div>
                            </td>
                            <td class="text-white">Civil Litigation</td>
                            <td>
                                <span class="badge bg-primary text-dark rounded-pill px-3 shadow-lg glow-badge"
                                    style="font-size: 0.9rem;">
                                    <i class="fa fa-check-circle me-1"></i> WON
                                </span>
                            </td>
                            <td class="text-white-50">Case Closed</td>
                            <td><a class="btn btn-sm btn-link text-primary" href="#"><i class="fa fa-star"></i></a></td>
                        </tr>

                        <tr class="case-row">
                            <td class="fw-bold text-white">#C-1003</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img class="rounded-circle me-2" src="{{ asset('asset/img/user.jpg') }}" alt=""
                                        style="width: 30px; height: 30px;">
                                    <span>Walter White</span>
                                </div>
                            </td>
                            <td>Family Law</td>
                            <td><span class="badge bg-danger rounded-pill px-3">Pending</span></td>
                            <td>15 Feb 2026</td>
                            <td><a class="btn btn-sm btn-link text-primary" href="#"><i class="fa fa-eye"></i></a></td>
                        </tr>
                        <tr class="case-row">
                            <td class="fw-bold text-white">#C-1004</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-secondary border border-secondary d-flex align-items-center justify-content-center text-white fw-bold me-2"
                                        style="width: 30px; height: 30px;">JP</div>
                                    <span>Jesse Pinkman</span>
                                </div>
                            </td>
                            <td>Corporate Law</td>
                            <td><span class="badge bg-info text-dark rounded-pill px-3">Review</span></td>
                            <td>20 Feb 2026</td>
                            <td><a class="btn btn-sm btn-link text-primary" href="#"><i class="fa fa-eye"></i></a></td>
                        </tr>
                        <tr class="case-row">
                            <td class="fw-bold text-white">#C-1005</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img class="rounded-circle me-2" src="{{ asset('asset/img/user.jpg') }}" alt=""
                                        style="width: 30px; height: 30px;">
                                    <span>Saul Goodman</span>
                                </div>
                            </td>
                            <td>Real Estate</td>
                            <td><span class="badge bg-warning text-dark rounded-pill px-3">Ongoing</span></td>
                            <td>25 Feb 2026</td>
                            <td><a class="btn btn-sm btn-link text-primary" href="#"><i class="fa fa-eye"></i></a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add New Case Modal -->
    <div class="modal fade" id="addCaseModal" tabindex="-1" aria-labelledby="addCaseModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-secondary border border-primary glow-border">
                <div class="modal-header border-bottom border-dark">
                    <h5 class="modal-title text-primary" id="addCaseModalLabel"
                        style="font-family: 'Playfair Display', serif;">Add New Case Profile</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="#" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="client_name" class="form-label text-white-50 small fw-bold text-uppercase">Client
                                Name</label>
                            <input type="text" class="form-control bg-dark border-dark text-white p-2" id="client_name"
                                placeholder="Enter client's full name" required>
                        </div>
                        <div class="mb-3">
                            <label for="case_type" class="form-label text-white-50 small fw-bold text-uppercase">Case
                                Category</label>
                            <select class="form-select bg-dark border-dark text-white p-2" id="case_type" required>
                                <option value="" selected disabled>Select Case Type</option>
                                <option value="Criminal Defense">Criminal Defense</option>
                                <option value="Civil Litigation">Civil Litigation</option>
                                <option value="Family Law">Family Law</option>
                                <option value="Corporate Law">Corporate Law</option>
                                <option value="Real Estate">Real Estate</option>
                            </select>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="case_status"
                                    class="form-label text-white-50 small fw-bold text-uppercase">Current Status</label>
                                <select class="form-select bg-dark border-dark text-white p-2" id="case_status" required>
                                    <option value="Ongoing">Ongoing</option>
                                    <option value="Pending">Pending</option>
                                    <option value="Review">Review</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="next_hearing" class="form-label text-white-50 small fw-bold text-uppercase">Next
                                    Hearing Date</label>
                                <input type="date" class="form-control bg-dark border-dark text-white p-2" id="next_hearing"
                                    required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="case_desc" class="form-label text-white-50 small fw-bold text-uppercase">Case
                                Summary (Optional)</label>
                            <textarea class="form-control bg-dark border-dark text-white p-2" id="case_desc" rows="3"
                                placeholder="Brief overview of the case..."></textarea>
                        </div>
                        <div class="d-grid mt-4">
                            <button type="submit"
                                class="btn btn-primary fw-bold text-uppercase letter-spacing-1 p-2">Register New
                                Case</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        .victory-card {
            transition: all 0.3s ease;
        }

        .victory-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
            border-color: #d4af37 !important;
        }

        .custom-table tbody tr {
            border-color: #2c2f38;
            transition: all 0.2s;
        }

        .custom-table tbody tr:hover {
            background: rgba(255, 255, 255, 0.02);
        }

        /* Unique Won Case Styling */
        .won-case {
            background: linear-gradient(90deg, rgba(212, 175, 55, 0.1) 0%, rgba(25, 28, 36, 0) 100%) !important;
            border-left: 4px solid #d4af37 !important;
        }

        .won-case:hover {
            background: linear-gradient(90deg, rgba(212, 175, 55, 0.2) 0%, rgba(25, 28, 36, 0.1) 100%) !important;
            transform: scale(1.01);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            z-index: 10;
        }

        .glow-badge {
            box-shadow: 0 0 10px #d4af37, 0 0 20px rgba(212, 175, 55, 0.5);
            animation: pulse-gold 2s infinite;
        }

        @keyframes pulse-gold {
            0% {
                box-shadow: 0 0 0 0 rgba(212, 175, 55, 0.4);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(212, 175, 55, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(212, 175, 55, 0);
            }
        }

        /* Modal Specific Styles */
        .glow-border {
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.2);
        }

        .modal-content {
            border-radius: 8px;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #1a1d24 !important;
            border-color: #d4af37 !important;
            box-shadow: 0 0 0 0.25rem rgba(212, 175, 55, 0.25);
            color: white;
        }

        .letter-spacing-1 {
            letter-spacing: 1px;
        }
    </style>
@endsection