@extends('Lawyer.layout')

@section('content')


    <!-- Form Start -->
    <div class="container-fluid pt-4 px-4">
        <!-- Main row for Form and Calendar -->
        <div class="row g-4 mb-4">
            <!-- Appointment Form -->
            <div class="col-sm-12 col-lg-7 col-xl-8">
                <div class="bg-secondary rounded h-100 p-4 shadow border border-dark">
                    <h5 class="mb-4 text-primary"><i class="fa fa-calendar-plus me-2"></i>Book New Appointment</h5>
                    <form action="{{ route('Lawyer.appointment.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="client_name" class="form-label">Client Name</label>
                                <input type="text" class="form-control" id="client_name" name="client_name" required
                                    placeholder="Enter client's full name">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="client_email" class="form-label">Client Email</label>
                                <input type="email" class="form-control" id="client_email" name="client_email" required
                                    placeholder="email@example.com">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="appointment_date" class="form-label">Preferred Date</label>
                                <input type="date" class="form-control" id="appointment_date" name="appointment_date"
                                    required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="appointment_time" class="form-label">Preferred Time</label>
                                <input type="time" class="form-control" id="appointment_time" name="appointment_time"
                                    required>
                            </div>
                        </div>

                        <div class="mb-4 form-check">
                            <input type="checkbox" class="form-check-input" id="confirmation">
                            <label class="form-check-label text-white-50 small" for="confirmation">Send automatic email
                                notification to client</label>
                        </div>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fa fa-check me-2"></i>Booking Appointment
                        </button>
                    </form>
                </div>
            </div>

            <!-- Calendar Widget -->
            <div class="col-sm-12 col-lg-5 col-xl-4">
                <div class="h-100 bg-secondary rounded p-4 shadow border border-dark">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h6 class="mb-0 text-primary">Calender View</h6>
                        <a href="#" class="btn btn-sm btn-link text-primary p-0">Show All</a>
                    </div>
                    <div id="calender" class="premium-calendar"></div>
                </div>
            </div>
        </div>

        <!-- Row for Schedule Overview -->
        <div class="row g-4">
            <div class="col-12">
                <div class="bg-secondary rounded p-4 shadow border border-dark">
                    <div class="d-flex align-items-center justify-content-between mb-4 border-bottom border-dark pb-3">
                        <h5 class="mb-0 text-white"><i class="fa fa-list-alt text-primary me-2"></i>Schedule Overview</h5>
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-outline-primary active">Today</button>
                            <button class="btn btn-sm btn-outline-primary">Weekly</button>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table text-start align-middle table-hover mb-0">
                            <thead>
                                <tr class="text-primary">
                                    <th scope="col">Time</th>
                                    <th scope="col">Client</th>
                                    <th scope="col">Purpose</th>
                                    <th scope="col">Status</th>
                                    <th scope="col" class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-white">10:00 AM</td>
                                    <td class="text-white-50">John Doe</td>
                                    <td class="text-white">Initial Consultation</td>
                                    <td><span class="badge bg-primary">Confirmed</span></td>
                                    <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="">Manage</a></td>
                                </tr>
                                <tr>
                                    <td class="text-white">02:00 PM</td>
                                    <td class="text-white-50">Sarah Jenkins</td>
                                    <td class="text-white">Contract Review</td>
                                    <td><span class="badge bg-dark border border-primary text-primary">Pending</span></td>
                                    <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="">Manage</a></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-secondary border border-primary text-center p-4">
                <div class="modal-body">
                    <div class="rounded-circle bg-dark d-inline-flex align-items-center justify-content-center mb-3"
                        style="width: 80px; height: 80px;">
                        <i class="fa fa-check fa-3x text-primary"></i>
                    </div>
                    <h4 class="text-white mb-3">Booking Confirmed!</h4>
                    <p class="text-white-50 mb-4">{{ session('success') }}</p>
                    <button type="button" class="btn btn-primary px-4 py-2 fw-bold" data-bs-dismiss="modal">OK, Got
                        it!</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Script to trigger modal -->
    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var myModal = new bootstrap.Modal(document.getElementById('successModal'));
                myModal.show();
            });
        </script>
    @endif
@endsection