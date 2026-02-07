@extends('Lawyer.layout')

@section('content')
  <div class="row g-4">
        <div class="col-sm-6 col-xl-3">
            <div
                class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 shadow-sm border-bottom border-primary border-3">
                <i class="fa fa-balance-scale fa-3x text-primary"></i>
                <div class="ms-3 text-end">
                    <p class="mb-2 text-white-50 small">Active Cases</p>
                    <h4 class="mb-0 text-white">24</h4>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div
                class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 shadow-sm border-bottom border-primary border-3">
                <i class="fa fa-calendar-check fa-3x text-primary"></i>
                <div class="ms-3 text-end">
                    <p class="mb-2 text-white-50 small">Today's Appointments</p>
                    <h4 class="mb-0 text-white">05</h4>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div
                class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 shadow-sm border-bottom border-primary border-3">
                <i class="fa fa-tasks fa-3x text-primary"></i>
                <div class="ms-3 text-end">
                    <p class="mb-2 text-white-50 small">Pending Tasks</p>
                    <h4 class="mb-0 text-white">12</h4>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div
                class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 shadow-sm border-bottom border-primary border-3">
                <i class="fa fa-users fa-3x text-primary"></i>
                <div class="ms-3 text-end">
                    <p class="mb-2 text-white-50 small">Total Clients</p>
                    <h4 class="mb-0 text-white">148</h4>
                </div>
            </div>
        </div>
    </div>
    <!-- Summary Cards End -->

    <!-- My Cases Section Start -->
    <div class="container-fluid pt-4 px-0">
        <div class="bg-secondary text-start rounded p-4 shadow">
            <div class="d-flex align-items-center justify-content-between mb-4 border-bottom border-dark pb-3">
                <h5 class="mb-0 text-white"><i class="fa fa-briefcase text-primary me-2"></i>My Cases</h5>
                <a href="#" class="btn btn-sm btn-outline-primary rounded-pill px-3">View All Cases</a>
            </div>
            <div class="table-responsive">
                <table class="table text-start align-middle table-hover mb-0">
                    <thead>
                        <tr class="text-primary border-bottom border-dark">
                            <th scope="col">Case Title</th>
                            <th scope="col">Client Name</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-bottom border-dark">
                            <td class="text-white fw-bold">Commercial Contract Dispute</td>
                            <td class="text-white-50">Global Tech Solutions</td>
                            <td><span class="badge bg-primary text-dark px-3 mt-1">Open</span></td>
                            <td class="text-end"><a class="btn btn-sm btn-outline-primary py-1 px-3" href="">View Case</a>
                            </td>
                        </tr>
                        <tr class="border-bottom border-dark">
                            <td class="text-white fw-bold">Estate Planning & Will</td>
                            <td class="text-white-50">Mary Harrison</td>
                            <td><span class="badge bg-dark border border-primary text-primary px-3 mt-1">Pending</span></td>
                            <td class="text-end"><a class="btn btn-sm btn-outline-primary py-1 px-3" href="">View Case</a>
                            </td>
                        </tr>
                        <tr class="border-bottom border-dark">
                            <td class="text-white fw-bold">Real Estate Acquisition</td>
                            <td class="text-white-50">Apex Properties Ltd.</td>
                            <td><span class="badge bg-primary text-dark px-3 mt-1">Open</span></td>
                            <td class="text-end"><a class="btn btn-sm btn-outline-primary py-1 px-3" href="">View Case</a>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-white fw-bold">Intellectual Property Theft</td>
                            <td class="text-white-50">Creative Media Group</td>
                            <td><span class="badge bg-secondary border border-light text-light px-3 mt-1">Closed</span></td>
                            <td class="text-end"><a class="btn btn-sm btn-outline-primary py-1 px-3" href="">View Case</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- My Cases Section End -->

    <div class="row g-4 pt-4">
        <!-- Appointments Section Start -->
        <div class="col-sm-12 col-xl-7">
            <div class="bg-secondary rounded p-4 h-100 shadow">
                <div class="d-flex align-items-center justify-content-between mb-4 border-bottom border-dark pb-3">
                    <h5 class="mb-0 text-white"><i class="fa fa-calendar-alt text-primary me-2"></i>Upcoming Appointments
                    </h5>
                    <a href="#" class="btn btn-sm btn-outline-primary rounded-pill px-3">Schedule New</a>
                </div>
                <div class="list-group list-group-flush">
                    <div class="list-group-item bg-transparent border-bottom border-dark px-0 py-3">
                        <div class="d-flex w-100 justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <div class="bg-dark rounded text-center p-2 me-3" style="min-width: 60px;">
                                    <h6 class="text-primary mb-0">21</h6>
                                    <small class="text-white-50 text-uppercase">Jan</small>
                                </div>
                                <div>
                                    <h6 class="text-white mb-0">Initial Client Consultation</h6>
                                    <small class="text-white-50">John Wick • 10:30 AM - 11:30 AM</small>
                                </div>
                            </div>
                            <span class="badge bg-primary text-dark px-3">Confirmed</span>
                        </div>
                    </div>
                    <div class="list-group-item bg-transparent border-bottom border-dark px-0 py-3">
                        <div class="d-flex w-100 justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <div class="bg-dark rounded text-center p-2 me-3" style="min-width: 60px;">
                                    <h6 class="text-primary mb-0">24</h6>
                                    <small class="text-white-50 text-uppercase">Jan</small>
                                </div>
                                <div>
                                    <h6 class="text-white mb-0">Deposition Hearing</h6>
                                    <small class="text-white-50">Superior Court III • 02:00 PM</small>
                                </div>
                            </div>
                            <span class="badge bg-dark border border-primary text-primary px-3">Upcoming</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-xl-5">
            <div class="bg-secondary rounded p-4 h-100 shadow border-start border-primary border-4">
                <h6 class="mb-4 text-white">Simple Calendar View</h6>
                <div id="calender"></div>
            </div>
        </div>
        <!-- Appointments Section End -->
    </div>

    <div class="row g-4 pt-4">
        <!-- Recent Notifications Start -->
        <div class="col-sm-12 col-md-6">
            <div class="bg-secondary rounded p-4 h-100 shadow">
                <div class="d-flex align-items-center justify-content-between mb-4 border-bottom border-dark pb-3">
                    <h5 class="mb-0 text-white"><i class="fa fa-bell text-primary me-2"></i>Legal Notifications</h5>
                    <a href="#" class="small text-primary">Mark all as read</a>
                </div>
                <div class="d-flex align-items-start border-bottom border-dark py-3">
                    <div class="bg-dark p-2 rounded-circle me-3">
                        <i class="fa fa-folder-plus text-primary"></i>
                    </div>
                    <div class="w-100">
                        <div class="d-flex w-100 justify-content-between mb-1">
                            <h6 class="mb-0 text-white small">New Case Assigned: #C-9902</h6>
                            <small class="text-white-50">Just now</small>
                        </div>
                        <span class="text-white-50 small">Case: Workplace Safety Regulation. Client: Heavy Metals
                            Inc.</span>
                    </div>
                </div>
                <div class="d-flex align-items-start border-bottom border-dark py-3">
                    <div class="bg-dark p-2 rounded-circle me-3">
                        <i class="fa fa-comment-dots text-primary"></i>
                    </div>
                    <div class="w-100">
                        <div class="d-flex w-100 justify-content-between mb-1">
                            <h6 class="mb-0 text-white small">New Client Message</h6>
                            <small class="text-white-50">2 hours ago</small>
                        </div>
                        <span class="text-white-50 small">John Doe sent 3 attachments regarding the settlement...</span>
                    </div>
                </div>
                <div class="d-flex align-items-start py-3">
                    <div class="bg-dark p-2 rounded-circle me-3">
                        <i class="fa fa-gavel text-primary"></i>
                    </div>
                    <div class="w-100">
                        <div class="d-flex w-100 justify-content-between mb-1">
                            <h6 class="mb-0 text-white small">Court Date Reminder</h6>
                            <small class="text-white-50">Yesterday</small>
                        </div>
                        <span class="text-white-50 small">Reminder: Hearing for Case #C-881 tomorrow at 09:00 AM.</span>
                    </div>
                </div>
            </div>
        </div>
        <!-- Recent Notifications End -->

        <!-- Documents Section Start -->
        <div class="col-sm-12 col-md-6">
            <div class="bg-secondary rounded p-4 h-100 shadow border border-dark">
                <div class="d-flex align-items-center justify-content-between mb-4 border-bottom border-dark pb-3">
                    <h5 class="mb-0 text-white"><i class="fa fa-file-invoice text-primary me-2"></i>Document Management</h5>
                </div>

                <div class="bg-dark rounded p-4 mb-4 text-center border border-dashed border-secondary">
                    <i class="fa fa-cloud-upload-alt fa-3x text-primary mb-3"></i>
                    <h6 class="text-white">Upload New Document file</h6>
                    <p class="text-white-50 small">Drag and drop files or click to browse</p>
                    <input class="btn btn-sm btn-primary px-4 mt-2 form-control" id="document" type="file"
                        placeholder="Select Files">
                    <button class="btn btn-sm btn-primary px-4 mt-2 form-control" id="document" type="submit"
                        placeholder="Select Files">Upload</button>
                </div>

                <h6 class="text-white mb-3">Recent Case Files</h6>
                <ul class="list-group list-group-flush">
                    <li
                        class="list-group-item bg-transparent px-0 border-bottom border-dark py-2 d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <i class="fa fa-file-pdf text-danger me-3"></i>
                            <div>
                                <h6 class="mb-0 text-white-50 small fw-bold">Evidence_Batch_01.pdf</h6>
                                <small class="text-muted" style="font-size: 10px;">Size: 4.5 MB • Jan 20, 2026</small>
                            </div>
                        </div>
                        <a href="#" class="btn btn-sm btn-link text-primary"><i class="fa fa-download"></i></a>
                    </li>
                    <li
                        class="list-group-item bg-transparent px-0 border-bottom border-dark py-2 d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <i class="fa fa-file-word text-info me-3"></i>
                            <div>
                                <h6 class="mb-0 text-white-50 small fw-bold">Summons_Draft_V2.docx</h6>
                                <small class="text-muted" style="font-size: 10px;">Size: 1.2 MB • Jan 18, 2026</small>
                            </div>
                        </div>
                        <a href="#" class="btn btn-sm btn-link text-primary"><i class="fa fa-download"></i></a>
                    </li>
                </ul>
            </div>
        </div>
        <!-- Documents Section End -->
    </div>

@endsection