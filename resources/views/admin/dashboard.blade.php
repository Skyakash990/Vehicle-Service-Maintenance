@extends('layouts.admin.main')

@section('title', 'Dashboard')

@section('styles')
    <style>
        :root {
            --glass-bg: rgba(255, 255, 255, 0.7);
            --glass-border: rgba(255, 255, 255, 0.4);
        }

        body {
            background: #f0f2f5;
            /* Light gray background to make glass pop */
        }

        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid var(--glass-border);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.07);
            transition: transform 0.3s ease;
            position: relative;
            z-index: 1;
        }

        .glass-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 55px;
            height: 55px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        /* Icon Colors */
        .icon-blue {
            background: rgba(59, 130, 246, 0.15);
            color: #3b82f6;
        }

        .icon-green {
            background: rgba(34, 197, 94, 0.15);
            color: #22c55e;
        }

        .icon-orange {
            background: rgba(245, 158, 11, 0.15);
            color: #f59e0b;
        }

        .icon-red {
            background: rgba(239, 68, 68, 0.15);
            color: #ef4444;
        }

        .progress-mini {
            height: 6px;
            background: #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
        }

        .bg-blue {
            background: #3b82f6;
        }

        .bg-green {
            background: #22c55e;
        }

        .status-item {
            border: 1px solid rgba(0, 0, 0, 0.03);
            transition: background 0.2s;
        }

        .status-item:hover {
            background: #fff !important;
            cursor: default;
        }
    </style>
@endsection

@section('content')
    <div class="dashboard-wrapper p-4">
        <div class="header-section mb-4">
            <h2 class="fw-bold text-dark">Fleet Overview</h2>
            <p class="text-muted">Welcome back, Admin. Here is what's happening today.</p>
        </div>

        <div class="row g-4">
            <div class="col-xl-3 col-md-6">
                <div class="glass-card p-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-uppercase small fw-bold text-muted mb-1">Vehicles</p>
                            <h2 class="mb-0 fw-bold">{{ $totalVehicles }}</h2>
                        </div>
                        <div class="stat-icon icon-blue">
                            <i class="fa fa-car-side"></i>
                        </div>
                    </div>
                    <div class="mt-3 progress-mini">
                        <div class="progress-bar bg-blue" style="width: 70%"></div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="glass-card p-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-uppercase small fw-bold text-muted mb-1">Services</p>
                            <h2 class="mb-0 fw-bold">{{ $totalServices }}</h2>
                        </div>
                        <div class="stat-icon icon-green">
                            <i class="fa fa-tools"></i>
                        </div>
                    </div>
                    <div class="mt-3 progress-mini">
                        <div class="progress-bar bg-green" style="width: 45%"></div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="glass-card p-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-uppercase small fw-bold text-muted mb-1">Total Expense</p>
                            <h2 class="mb-0 fw-bold">₹{{ number_format($totalExpenses) }}</h2>
                        </div>
                        <div class="stat-icon icon-orange">
                            <i class="fa fa-gas-pump"></i>
                        </div>
                    </div>
                    <div class="mt-3 small text-danger fw-semibold">
                        <i class="fa fa-arrow-up"></i> 12% from last month
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="glass-card p-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-uppercase small fw-bold text-muted mb-1">Alerts</p>
                            <h2 class="mb-0 fw-bold">{{ $pendingReminders }}</h2>
                        </div>
                        <div class="stat-icon icon-red">
                            <i class="fa fa-bell-exclamation"></i>
                        </div>
                    </div>
                    <div class="mt-3 small text-muted italic">Action required</div>
                </div>
            </div>
        </div>

        <div class="row mt-5 g-4">
            <div class="col-lg-8">
                <div class="glass-card p-4 h-100">
                    <h5 class="fw-bold mb-4">Expense Analytics</h5>
                    <canvas id="expenseChart" style="max-height: 350px;"></canvas>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="glass-card p-4 h-100">
                    <h5 class="fw-bold mb-4">Vehicle Health Status</h5>
                    <div class="d-flex flex-column gap-3">
                        <div class="status-item d-flex align-items-center gap-3 p-3 rounded-3 bg-light">
                            <i class="fa fa-circle text-success small"></i>
                            <span>Active Fleet</span>
                            <span class="ms-auto fw-bold">85%</span>
                        </div>
                        <div class="status-item d-flex align-items-center gap-3 p-3 rounded-3 bg-light">
                            <i class="fa fa-circle text-warning small"></i>
                            <span>In Workshop</span>
                            <span class="ms-auto fw-bold">10%</span>
                        </div>
                        <div class="status-item d-flex align-items-center gap-3 p-3 rounded-3 bg-light">
                            <i class="fa fa-circle text-danger small"></i>
                            <span>Decommissioned</span>
                            <span class="ms-auto fw-bold">5%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const labels = @json($labels);
        const data = @json($data);

        const ctx = document.getElementById('expenseChart').getContext('2d');

        // Create Gradient
        let gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(59, 130, 246, 0.5)');
        gradient.addColorStop(1, 'rgba(59, 130, 246, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Monthly Expenses',
                    data: data,
                    fill: true,
                    backgroundColor: gradient,
                    borderColor: '#3b82f6',
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#3b82f6',
                    pointHoverRadius: 6,
                    tension: 0.4, // Smooth curves
                    borderWidth: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        grid: {
                            color: 'rgba(0,0,0,0.05)'
                        },
                        beginAtZero: true,
                        ticks: {
                            callback: (val) => '₹' + val.toLocaleString()
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>
@endsection
