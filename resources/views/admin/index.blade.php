@extends('admin.layout')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <!-- Stat Cards -->
        <div class="col-sm-6 col-xl-3">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark dashboard-stat-card">
                <i class="fa fa-users fa-3x text-primary"></i>
                <div class="ms-3 text-end">
                    <p class="mb-2 text-muted small fw-bold text-uppercase">Total Clients</p>
                    <h4 class="mb-0 text-white">1,234</h4>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark dashboard-stat-card">
                <i class="fa fa-user-tie fa-3x text-primary"></i>
                <div class="ms-3 text-end">
                    <p class="mb-2 text-muted small fw-bold text-uppercase">Total Lawyers</p>
                    <h4 class="mb-0 text-white">150</h4>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark dashboard-stat-card">
                <i class="fa fa-balance-scale fa-3x text-primary"></i>
                <div class="ms-3 text-end">
                    <p class="mb-2 text-muted small fw-bold text-uppercase">Active Cases</p>
                    <h4 class="mb-0 text-white">85</h4>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark dashboard-stat-card">
                <i class="fa fa-clock fa-3x text-primary"></i>
                <div class="ms-3 text-end">
                    <p class="mb-2 text-muted small fw-bold text-uppercase">Pending Requests</p>
                    <h4 class="mb-0 text-white">12</h4>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Visualization Section -->
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-12 col-xl-8">
            <div class="bg-secondary text-center rounded p-4 border border-dark">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h6 class="mb-0 text-white" style="font-family: 'Playfair Display', serif;">Monthly Case Activity</h6>
                </div>
                <canvas id="case-activity"></canvas>
            </div>
        </div>
        <div class="col-sm-12 col-xl-4">
            <div class="bg-secondary text-center rounded p-4 border border-dark">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h6 class="mb-0 text-white" style="font-family: 'Playfair Display', serif;">Case Distribution</h6>
                </div>
                <canvas id="case-status"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Data Tables -->
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-12 col-xl-6">
            <div class="bg-secondary rounded p-4 border border-dark h-100">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h6 class="mb-0 text-white" style="font-family: 'Playfair Display', serif;">Recent Clients List</h6>
                    <a href="" class="text-primary small">Show All</a>
                </div>
                <div class="table-responsive">
                    <table class="table text-start align-middle table-dark table-hover mb-0">
                        <thead>
                            <tr class="text-muted small text-uppercase">
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="small">John Doe</td>
                                <td class="small">john@example.com</td>
                                <td><span class="badge bg-success">Active</span></td>
                            </tr>
                            <tr>
                                <td class="small">Jane Smith</td>
                                <td class="small">jane@example.com</td>
                                <td><span class="badge bg-warning">Pending</span></td>
                            </tr>
                            <tr>
                                <td class="small">Mike Johnson</td>
                                <td class="small">mike@example.com</td>
                                <td><span class="badge bg-danger">Closed</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-xl-6">
            <div class="bg-secondary rounded p-4 border border-dark h-100">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h6 class="mb-0 text-white" style="font-family: 'Playfair Display', serif;">Recent Lawyers List</h6>
                    <a href="" class="text-primary small">Show All</a>
                </div>
                <div class="table-responsive">
                    <table class="table text-start align-middle table-dark table-hover mb-0">
                        <thead>
                            <tr class="text-muted small text-uppercase">
                                <th scope="col">Name</th>
                                <th scope="col">Specialty</th>
                                <th scope="col">Verification</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="small text-white fw-bold">Harvey Specter</td>
                                <td class="small">Corporate Law</td>
                                <td><span class="badge bg-success">Verified</span></td>
                            </tr>
                            <tr>
                                <td class="small text-white fw-bold">Mike Ross</td>
                                <td class="small">Criminal Defense</td>
                                <td><span class="badge bg-info">Processing</span></td>
                            </tr>
                            <tr>
                                <td class="small text-white fw-bold">Louis Litt</td>
                                <td class="small">Financial Law</td>
                                <td><span class="badge bg-success">Verified</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Case Activity Chart
        var ctx1 = document.getElementById("case-activity").getContext("2d");
        var myChart1 = new Chart(ctx1, {
            type: "bar",
            data: {
                labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul"],
                datasets: [{
                    label: "Cases Opened",
                    data: [15, 30, 55, 45, 70, 65, 85],
                    backgroundColor: "rgba(212, 175, 55, .7)"
                }, {
                    label: "Cases Resolved",
                    data: [8, 22, 40, 35, 55, 50, 70],
                    backgroundColor: "rgba(212, 175, 55, .3)"
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { color: '#6C7293' },
                        grid: { color: 'rgba(255, 255, 255, .05)' }
                    },
                    x: {
                        ticks: { color: '#6C7293' },
                        grid: { display: false }
                    }
                },
                plugins: {
                    legend: {
                        labels: { color: '#adb5bd' }
                    }
                }
            }
        });

        // Case Distribution Chart
        var ctx2 = document.getElementById("case-status").getContext("2d");
        var myChart2 = new Chart(ctx2, {
            type: "pie",
            data: {
                labels: ["Active", "Pending", "Closed"],
                datasets: [{
                    backgroundColor: [
                        "rgba(212, 175, 55, .9)",
                        "rgba(212, 175, 55, .6)",
                        "rgba(212, 175, 55, .3)"
                    ],
                    borderColor: "#191C24",
                    data: [45, 25, 30]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: '#adb5bd' }
                    }
                }
            }
        });
    });
</script>

<style>
    .dashboard-stat-card {
        transition: all 0.3s ease;
        cursor: default;
    }
    .dashboard-stat-card:hover {
        transform: translateY(-5px);
        border-color: var(--primary) !important;
        box-shadow: 0 10px 20px rgba(0,0,0,0.4);
    }
    .table-dark {
        background-color: transparent;
    }
    .badge {
        font-size: 0.65rem;
        padding: 0.5em 1em;
        border-radius: 50px;
        font-weight: 500;
    }
    .table-hover tbody tr:hover {
        background-color: rgba(212, 175, 55, 0.05);
    }
</style>
@endsection