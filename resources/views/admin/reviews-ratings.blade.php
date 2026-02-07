@extends('admin.layout')

@section('content')
<!-- Reviews & Ratings Header Start -->
<div class="container-fluid pt-4 px-4">
    <div class="row g-4 mb-4">
        <div class="col-12">
            <h3 class="text-white" style="font-family: 'Playfair Display', serif;">Quality Control: Reviews & Ratings</h3>
            <p class="text-muted small">Monitor reputation metrics and manage professional feedback loops.</p>
        </div>
    </div>

    <!-- Top Summary Cards -->
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-4">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark feedback-card">
                <i class="fa fa-comment-dots fa-3x text-primary shadow-sm"></i>
                <div class="ms-3 text-end">
                    <p class="mb-2 text-muted small fw-bold text-uppercase">Client Reviews</p>
                    <h4 class="mb-0 text-white">1,248</h4>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark feedback-card">
                <i class="fa fa-star fa-3x text-primary shadow-sm"></i>
                <div class="ms-3 text-end">
                    <p class="mb-2 text-muted small fw-bold text-uppercase">Avg Lawyer Rating</p>
                    <h4 class="mb-0 text-white">4.8 / 5.0</h4>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark feedback-card">
                <i class="fa fa-tools fa-3x text-primary shadow-sm"></i>
                <div class="ms-3 text-end">
                    <p class="mb-2 text-muted small fw-bold text-uppercase">Feedback Managed</p>
                    <h4 class="mb-0 text-white">100%</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="bg-secondary rounded p-4 mb-4 border border-dark">
        <div class="row g-3">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-dark border-0 text-primary"><i class="fa fa-search"></i></span>
                    <input type="text" class="form-control bg-dark border-0 text-white" placeholder="Search reviews, lawyers or clients...">
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select bg-dark border-0 text-muted">
                    <option selected disabled>Sort by Rating</option>
                    <option>5 Stars</option>
                    <option>4 Stars & Above</option>
                    <option>Critical (1-2 Stars)</option>
                </select>
            </div>
            <div class="col-md-3">
                <button class="btn btn-primary w-100"><i class="fa fa-filter me-2"></i>Apply Filters</button>
            </div>
        </div>
    </div>

    <!-- Section 1: Client Reviews -->
    <div class="bg-secondary rounded p-4 mb-4 border border-dark">
        <h5 class="text-white mb-4" style="font-family: 'Playfair Display', serif;">Latest Client Feedback</h5>
        <div class="table-responsive">
            <table class="table text-start align-middle table-dark table-hover mb-0 luxury-table">
                <thead>
                    <tr class="text-muted small text-uppercase">
                        <th>Client</th>
                        <th>Lawyer</th>
                        <th>Case Type</th>
                        <th>Review Message</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $reviews = [
                            ['client' => 'John Doe', 'lawyer' => 'Harvey Specter', 'type' => 'Corporate', 'msg' => 'Exceptional service and deep legal insight.', 'date' => '2026-01-30', 'status' => 'Visible'],
                            ['client' => 'Jane Smith', 'lawyer' => 'Kim Wexler', 'type' => 'Family', 'msg' => 'Very empathetic and professional handled.', 'date' => '2026-01-29', 'status' => 'Visible'],
                            ['client' => 'Robert Paul', 'lawyer' => 'Saul Goodman', 'type' => 'Criminal', 'msg' => 'Effective but unconventional approach.', 'date' => '2026-01-28', 'status' => 'Hidden'],
                        ];
                    @endphp
                    @foreach($reviews as $rev)
                    <tr>
                        <td class="small fw-bold text-white">{{ $rev['client'] }}</td>
                        <td class="small">{{ $rev['lawyer'] }}</td>
                        <td class="small">{{ $rev['type'] }}</td>
                        <td class="small text-truncate" style="max-width: 200px;">"{{ $rev['msg'] }}"</td>
                        <td class="small text-muted">{{ $rev['date'] }}</td>
                        <td>
                            @if($rev['status'] == 'Visible')
                                <span class="badge bg-success-subtle text-success border border-success px-3">Visible</span>
                            @else
                                <span class="badge bg-warning-subtle text-warning border border-warning px-3">Hidden</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <button class="btn btn-sm btn-outline-primary"><i class="fa fa-eye-slash"></i></button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Section 2: Lawyer Ratings -->
    <div class="bg-secondary rounded p-4 mb-4 border border-dark">
        <h5 class="text-white mb-4" style="font-family: 'Playfair Display', serif;">Professional Reputation Index</h5>
        <div class="table-responsive">
            <table class="table text-start align-middle table-dark table-hover mb-0 luxury-table">
                <thead>
                    <tr class="text-muted small text-uppercase">
                        <th>Lawyer Name</th>
                        <th>Specialization</th>
                        <th>Average Rating</th>
                        <th>Reviews Count</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $lawyers = [
                            ['name' => 'Harvey Specter', 'spec' => 'Corporate Law', 'rating' => 5.0, 'count' => 124],
                            ['name' => 'Kim Wexler', 'spec' => 'Family Law', 'rating' => 4.9, 'count' => 89],
                            ['name' => 'Louis Litt', 'spec' => 'Financial Law', 'rating' => 4.5, 'count' => 56],
                        ];
                    @endphp
                    @foreach($lawyers as $lawyer)
                    <tr>
                        <td class="small fw-bold text-white">{{ $lawyer['name'] }}</td>
                        <td class="small">{{ $lawyer['spec'] }}</td>
                        <td>
                            <div class="text-primary small">
                                @for($i = 0; $i < 5; $i++)
                                    <i class="fa fa-star {{ $i < floor($lawyer['rating']) ? '' : 'far' }}"></i>
                                @endfor
                                <span class="ms-1 text-white">({{ number_format($lawyer['rating'], 1) }})</span>
                            </div>
                        </td>
                        <td class="small">{{ $lawyer['count'] }} Reviews</td>
                        <td><span class="badge bg-success-subtle text-success border border-success p-1">Active</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Section 3: Manage Feedback -->
    <div class="bg-secondary rounded p-4 border border-dark">
        <h5 class="text-white mb-4" style="font-family: 'Playfair Display', serif;">Quality Control Queue</h5>
        <div class="table-responsive">
            <table class="table text-start align-middle table-dark table-hover mb-0 luxury-table">
                <thead>
                    <tr class="text-muted small text-uppercase">
                        <th>Type</th>
                        <th>Submitted By</th>
                        <th>Related Entity</th>
                        <th>Message</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="badge bg-danger-subtle text-danger border border-danger">Complaint</span></td>
                        <td class="small text-white">Bruce Wayne</td>
                        <td class="small">#LEX-2283 Case</td>
                        <td class="small italic text-muted">"Slow response on documentation review..."</td>
                        <td class="text-end text-nowrap">
                            <button class="btn btn-sm btn-success me-1"><i class="fa fa-check"></i></button>
                            <button class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td><span class="badge bg-info-subtle text-info border border-info">Suggestion</span></td>
                        <td class="small text-white">Clark Kent</td>
                        <td class="small">UI Layout</td>
                        <td class="small italic text-muted">"Add more dark mode color variations..."</td>
                        <td class="text-end text-nowrap">
                            <button class="btn btn-sm btn-success me-1"><i class="fa fa-check"></i></button>
                            <button class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .feedback-card {
        transition: all 0.3s ease;
    }
    .feedback-card:hover {
        transform: translateY(-5px);
        border-color: var(--primary) !important;
        box-shadow: 0 10px 20px rgba(0,0,0,0.5);
    }
    .luxury-table tbody tr:hover {
        background-color: rgba(212, 175, 55, 0.05) !important;
    }
    .bg-success-subtle { background: rgba(25, 135, 84, 0.1); }
    .bg-warning-subtle { background: rgba(255, 193, 7, 0.1); }
    .bg-danger-subtle { background: rgba(220, 53, 69, 0.1); }
    .bg-info-subtle { background: rgba(13, 202, 240, 0.1); }
</style>
@endsection
