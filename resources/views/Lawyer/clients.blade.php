@extends('Lawyer.layout')

@section('content')
    <div class="container-fluid pt-4 px-4">
        <!-- Header -->
        <div class="bg-secondary text-center rounded p-4 mb-4">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h4 class="mb-0 text-white" style="font-family: 'Playfair Display', serif;">Client Directory</h4>
                    <p class="text-muted mb-0 text-start">Manage your client relationships and cases</p>
                </div>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addClientModal">
                    <i class="fa fa-user-plus me-2"></i>Add New Client
                </button>
            </div>
        </div>

        <!-- Clients Table -->
        <div class="bg-secondary text-center rounded p-4">
            <div class="table-responsive">
                <table class="table text-start align-middle table-hover mb-0">
                    <thead>
                        <tr class="text-primary border-bottom border-dark">
                            <th scope="col">Client</th>
                            <th scope="col">Contact Info</th>
                            <th scope="col">Associated Case</th>
                            <th scope="col">Status</th>
                            <th scope="col">Joined Date</th>
                            <th scope="col" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-bottom border-dark">
                            <td>
                                <div class="d-flex align-items-center">
                                    <img class="rounded-circle me-3" src="{{ asset('asset/img/user.jpg') }}" alt=""
                                        style="width: 40px; height: 40px;">
                                    <div>
                                        <h6 class="mb-0 text-white">Johnathan Wick</h6>
                                        <small class="text-muted">ID: #CL-001</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <p class="mb-0 text-white-50"><i
                                        class="fa fa-envelope me-2 text-primary"></i>j.wick@example.com</p>
                                <small class="text-muted"><i class="fa fa-phone me-2 text-primary"></i>+1 555-0123</small>
                            </td>
                            <td class="text-white">Property Dispute</td>
                            <td><span class="badge bg-success text-white">Active</span></td>
                            <td class="text-white-50">12 Jan 2026</td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary" href="#"><i class="fa fa-eye"></i></a>
                                <a class="btn btn-sm btn-outline-light ms-1" href="#"><i class="fa fa-edit"></i></a>
                            </td>
                        </tr>
                        <tr class="border-bottom border-dark">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-dark d-flex align-items-center justify-content-center me-3"
                                        style="width: 40px; height: 40px;">
                                        <span class="text-primary fw-bold">MS</span>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 text-white">Michael Scofield</h6>
                                        <small class="text-muted">ID: #CL-002</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <p class="mb-0 text-white-50"><i
                                        class="fa fa-envelope me-2 text-primary"></i>m.scofield@fox.com</p>
                                <small class="text-muted"><i class="fa fa-phone me-2 text-primary"></i>+1 555-8900</small>
                            </td>
                            <td class="text-white">Civil Litigation</td>
                            <td><span class="badge bg-warning text-dark">Pending</span></td>
                            <td class="text-white-50">15 Feb 2026</td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary" href="#"><i class="fa fa-eye"></i></a>
                                <a class="btn btn-sm btn-outline-light ms-1" href="#"><i class="fa fa-edit"></i></a>
                            </td>
                        </tr>
                        <tr class="border-bottom border-dark">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-dark d-flex align-items-center justify-content-center me-3"
                                        style="width: 40px; height: 40px;">
                                        <span class="text-primary fw-bold">WW</span>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 text-white">Walter White</h6>
                                        <small class="text-muted">ID: #CL-003</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <p class="mb-0 text-white-50"><i
                                        class="fa fa-envelope me-2 text-primary"></i>heisenberg@cook.com</p>
                                <small class="text-muted"><i class="fa fa-phone me-2 text-primary"></i>+1
                                    505-555-0199</small>
                            </td>
                            <td class="text-white">Corporate Law</td>
                            <td><span class="badge bg-danger text-white">Closed</span></td>
                            <td class="text-white-50">20 Mar 2026</td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary" href="#"><i class="fa fa-eye"></i></a>
                                <a class="btn btn-sm btn-outline-light ms-1" href="#"><i class="fa fa-edit"></i></a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination (Static for UI) -->
            <div class="d-flex align-items-center justify-content-between mt-4">
                <span class="text-muted small">Showing 1 to 3 of 24 entries</span>
                <nav aria-label="Page navigation example">
                    <ul class="pagination pagination-sm mb-0 justify-content-end">
                        <li class="page-item disabled">
                            <a class="page-link bg-dark border-secondary text-muted" href="#" tabindex="-1">Previous</a>
                        </li>
                        <li class="page-item"><a class="page-link bg-primary text-dark border-primary" href="#">1</a></li>
                        <li class="page-item"><a class="page-link bg-dark border-secondary text-primary" href="#">2</a></li>
                        <li class="page-item"><a class="page-link bg-dark border-secondary text-primary" href="#">3</a></li>
                        <li class="page-item">
                            <a class="page-link bg-dark border-secondary text-primary" href="#">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>

        </div>
    </div>

    <!-- Add Client Modal -->
    <div class="modal fade" id="addClientModal" tabindex="-1" aria-labelledby="addClientModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-secondary text-white border-dark">
                <div class="modal-header border-bottom border-dark">
                    <h5 class="modal-title text-primary" id="addClientModalLabel" style="font-family: 'Playfair Display', serif;">
                        <i class="fa fa-user-plus me-2"></i>Register New Client
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addClientForm">
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="clientName" class="form-label small text-muted">Full Name</label>
                                <input type="text" class="form-control bg-dark border-0 text-white" id="clientName" placeholder="e.g. Thomas Shelby" required>
                            </div>
                            <div class="col-12">
                                <label for="clientEmail" class="form-label small text-muted">Email Address</label>
                                <input type="email" class="form-control bg-dark border-0 text-white" id="clientEmail" placeholder="e.g. t.shelby@peaky.com" required>
                            </div>
                            <div class="col-12">
                                <label for="clientPhone" class="form-label small text-muted">Phone Number</label>
                                <input type="tel" class="form-control bg-dark border-0 text-white" id="clientPhone" placeholder="+1 (555) 000-0000" required>
                            </div>
                            <div class="col-12">
                                <label for="associatedCase" class="form-label small text-muted">Associated Case Type</label>
                                <select class="form-select bg-dark border-0 text-white" id="associatedCase">
                                    <option selected>Select case type...</option>
                                    <option value="Criminal">Criminal Defense</option>
                                    <option value="Civil">Civil Litigation</option>
                                    <option value="Corporate">Corporate Law</option>
                                    <option value="Property">Property Dispute</option>
                                    <option value="Family">Family Law</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="clientStatus" class="form-label small text-muted">Initial Status</label>
                                <div class="d-flex gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status" id="statusActive" value="Active" checked>
                                        <label class="form-check-label" for="statusActive">Active</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status" id="statusPending" value="Pending">
                                        <label class="form-check-label" for="statusPending">Pending</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top border-dark">
                        <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary px-4">Create Client Profile</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Success Feedback (Optional Toast or Alert) -->
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1100">
        <div id="successToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fa fa-check-circle me-2"></i> Client registered successfully!
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('addClientForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Collect data
            const formData = {
                name: document.getElementById('clientName').value,
                email: document.getElementById('clientEmail').value,
                phone: document.getElementById('clientPhone').value,
                case: document.getElementById('associatedCase').value,
                status: document.querySelector('input[name="status"]:checked').value
            };
            
            console.log('Registering client:', formData);
            
            // Close modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('addClientModal'));
            modal.hide();
            
            // Show toast
            const toastEl = document.getElementById('successToast');
            const toast = new bootstrap.Toast(toastEl);
            toast.show();
            
            // Reset form
            this.reset();
        });
    </script>
@endsection