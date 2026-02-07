@extends('Lawyer.layout')

@section('content')
    <div class="container-fluid pt-4 px-4">
        <!-- Header & Actions -->
        <div class="row g-4 mb-4 align-items-center">
            <div class="col-12 col-md-6">
                <h3 class="text-white fw-bold mb-0" style="font-family: 'Playfair Display', serif;">Legal Documents</h3>
                <p class="text-muted mb-0">Manage case files, contracts, and evidence.</p>
            </div>
            <div class="col-12 col-md-6 text-md-end">
                <button class="btn btn-outline-light me-2"><i class="fa fa-filter me-2"></i>Filter</button>
                <button class="btn btn-primary fw-bold"><i class="fa fa-cloud-upload-alt me-2"></i>Upload Document</button>
            </div>
        </div>

        <!-- Quick Stats / Categories -->
        <div class="row g-4 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div
                    class="bg-secondary rounded p-4 border border-dark h-100 doc-stat-card position-relative overflow-hidden">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="mb-0 text-white">All Files</h6>
                        <div class="icon-box bg-dark rounded p-2 text-primary">
                            <i class="fa fa-folder-open fa-lg"></i>
                        </div>
                    </div>
                    <h4 class="mb-0 text-white fw-bold">1,245</h4>
                    <small class="text-muted">Total Documents</small>
                    <div class="progress mt-3" style="height: 3px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: 100%" aria-valuenow="100"
                            aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div
                    class="bg-secondary rounded p-4 border border-dark h-100 doc-stat-card position-relative overflow-hidden">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="mb-0 text-white">Contracts</h6>
                        <div class="icon-box bg-dark rounded p-2 text-warning">
                            <i class="fa fa-file-contract fa-lg"></i>
                        </div>
                    </div>
                    <h4 class="mb-0 text-white fw-bold">382</h4>
                    <small class="text-muted">Drafts & Final</small>
                    <div class="progress mt-3" style="height: 3px;">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: 65%" aria-valuenow="65"
                            aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div
                    class="bg-secondary rounded p-4 border border-dark h-100 doc-stat-card position-relative overflow-hidden">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="mb-0 text-white">Evidence</h6>
                        <div class="icon-box bg-dark rounded p-2 text-danger">
                            <i class="fa fa-fingerprint fa-lg"></i>
                        </div>
                    </div>
                    <h4 class="mb-0 text-white fw-bold">145</h4>
                    <small class="text-muted">Multimedia & Docs</small>
                    <div class="progress mt-3" style="height: 3px;">
                        <div class="progress-bar bg-danger" role="progressbar" style="width: 45%" aria-valuenow="45"
                            aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div
                    class="bg-secondary rounded p-4 border border-dark h-100 doc-stat-card position-relative overflow-hidden">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="mb-0 text-white">Court Orders</h6>
                        <div class="icon-box bg-dark rounded p-2 text-info">
                            <i class="fa fa-gavel fa-lg"></i>
                        </div>
                    </div>
                    <h4 class="mb-0 text-white fw-bold">89</h4>
                    <small class="text-muted">Judgements & Motions</small>
                    <div class="progress mt-3" style="height: 3px;">
                        <div class="progress-bar bg-info" role="progressbar" style="width: 25%" aria-valuenow="25"
                            aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Documents List -->
        <div class="bg-secondary text-center rounded p-4 border border-dark">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h5 class="mb-0 text-white font-playfair">Recent Files</h5>
                <form class="d-none d-md-flex ms-4 w-50">
                    <input class="form-control bg-dark border-0 text-white" type="search"
                        placeholder="Search by name, case ID, or client..." aria-label="Search">
                </form>
            </div>
            <div class="table-responsive">
                <table class="table text-start align-middle table-hover mb-0 custom-table">
                    <thead>
                        <tr class="text-white-50 border-bottom border-secondary">
                            <th scope="col" class="py-3 ps-4">Document Name</th>
                            <th scope="col" class="py-3">Type</th>
                            <th scope="col" class="py-3">Related Case</th>
                            <th scope="col" class="py-3">Client</th>
                            <th scope="col" class="py-3">Date</th>
                            <th scope="col" class="py-3">Size</th>
                            <th scope="col" class="py-3 text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="file-icon me-3 text-danger"><i class="fa fa-file-pdf fa-2x"></i></div>
                                    <div>
                                        <h6 class="mb-0 text-white">Merger_Agreement_v2.pdf</h6>
                                        <small class="text-muted">Uploaded by You</small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-dark border border-secondary text-light">Contract</span></td>
                            <td class="text-white-50">#C-1004</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="text-white">Jesse Pinkman</span>
                                </div>
                            </td>
                            <td class="text-white-50">20 Jan 2026</td>
                            <td class="text-white-50">2.4 MB</td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-link text-primary"><i class="fa fa-download"></i></button>
                                <button class="btn btn-sm btn-link text-muted"><i class="fa fa-ellipsis-v"></i></button>
                            </td>
                        </tr>

                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="file-icon me-3 text-primary"><i class="fa fa-file-word fa-2x"></i></div>
                                    <div>
                                        <h6 class="mb-0 text-white">Defense_Statement_Draft.docx</h6>
                                        <small class="text-muted">Uploaded by Paralegal</small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-dark border border-secondary text-light">Pleading</span></td>
                            <td class="text-white-50">#C-1001</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="text-white">John Doe</span>
                                </div>
                            </td>
                            <td class="text-white-50">19 Jan 2026</td>
                            <td class="text-white-50">845 KB</td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-link text-primary"><i class="fa fa-download"></i></button>
                                <button class="btn btn-sm btn-link text-muted"><i class="fa fa-ellipsis-v"></i></button>
                            </td>
                        </tr>

                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="file-icon me-3 text-warning"><i class="fa fa-file-image fa-2x"></i></div>
                                    <div>
                                        <h6 class="mb-0 text-white">Crime_Scene_Photo_04.jpg</h6>
                                        <small class="text-muted">Uploaded by Investigator</small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-dark border border-secondary text-light">Evidence</span></td>
                            <td class="text-white-50">#C-1001</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="text-white">John Doe</span>
                                </div>
                            </td>
                            <td class="text-white-50">18 Jan 2026</td>
                            <td class="text-white-50">4.2 MB</td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-link text-primary"><i class="fa fa-download"></i></button>
                                <button class="btn btn-sm btn-link text-muted"><i class="fa fa-ellipsis-v"></i></button>
                            </td>
                        </tr>

                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="file-icon me-3 text-success"><i class="fa fa-file-excel fa-2x"></i></div>
                                    <div>
                                        <h6 class="mb-0 text-white">Financial_Audit_2025.xlsx</h6>
                                        <small class="text-muted">Uploaded by Accountant</small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-dark border border-secondary text-light">Finance</span></td>
                            <td class="text-white-50">#C-1005</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="text-white">Saul Goodman</span>
                                </div>
                            </td>
                            <td class="text-white-50">15 Jan 2026</td>
                            <td class="text-white-50">1.1 MB</td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-link text-primary"><i class="fa fa-download"></i></button>
                                <button class="btn btn-sm btn-link text-muted"><i class="fa fa-ellipsis-v"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="file-icon me-3 text-danger"><i class="fa fa-file-pdf fa-2x"></i></div>
                                    <div>
                                        <h6 class="mb-0 text-white">Settlement_Offer_Rejected.pdf</h6>
                                        <small class="text-muted">Uploaded by Opposing Counsel</small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-dark border border-secondary text-light">Correspondence</span></td>
                            <td class="text-white-50">#C-1002</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="text-white">Micheal Scofield</span>
                                </div>
                            </td>
                            <td class="text-white-50">12 Jan 2026</td>
                            <td class="text-white-50">156 KB</td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-link text-primary"><i class="fa fa-download"></i></button>
                                <button class="btn btn-sm btn-link text-muted"><i class="fa fa-ellipsis-v"></i></button>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        .font-playfair {
            font-family: 'Playfair Display', serif;
        }

        .doc-stat-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .doc-stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
            border-color: #d4af37 !important;
        }

        .custom-table tbody tr {
            border-color: #2c2f38;
            transition: background-color 0.2s;
        }

        .custom-table tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.02);
        }

        .file-icon {
            width: 40px;
            text-align: center;
        }
    </style>
@endsection