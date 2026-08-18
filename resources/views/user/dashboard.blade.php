@extends('layouts.user.main')

@section('title', 'User Dashboard')

@section('styles')

@endsection

@section('content')

    <!-- Welcome -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-0 fw-bold">Welcome, {{ auth()->user()->name }}</h3>
            <p class="text-muted mb-0">Here’s your vehicle activity overview</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">

        <div class="col-md-3">
            <div class="card shadow-sm p-3 text-center">
                <i class="fa fa-tools fa-2x text-success mb-2"></i>
                <h5>Total Services</h5>
                <h3>{{ $totalServices }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm p-3 text-center">
                <i class="fa fa-money-bill fa-2x text-warning mb-2"></i>
                <h5>Total Expenses</h5>
                <h3>₹{{ $totalExpenses }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm p-3 text-center">
                <i class="fa fa-bell fa-2x text-danger mb-2"></i>
                <h5>Pending Reminders</h5>
                <h3>{{ $pendingReminders->count() }}</h3>
            </div>
        </div>

    </div>

    <!-- Reminders Section -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-0">
            <h5 class="mb-0 fw-bold">Pending Reminders</h5>
        </div>

        <div class="card-body p-0">

            @if ($pendingReminders->count())
                <div class="list-group list-group-flush">

                    @foreach ($pendingReminders as $item)
                        <div class="list-group-item d-flex justify-content-between align-items-center py-3">

                            <div>
                                <div class="fw-semibold">
                                    {{ $item->message ?? 'No message' }}
                                </div>
                            </div>
                            <small class="text-muted">
                                Due: {{ \Carbon\Carbon::parse($item->reminder_date)->format('d M Y') }}
                            </small>
                        </div>
                    @endforeach

                </div>
            @else
                <div class="p-4 text-center text-muted">
                    <i class="fa fa-bell-slash fa-2x mb-2"></i>
                    <div>No pending reminders</div>
                </div>
            @endif
        </div>
    </div>
    <div style="padding:20px; font-family:Arial;">

        <h2 style="margin-bottom:20px;">User Dashboard</h2>

        <div style="display:flex; gap:20px; flex-wrap:wrap;">

            <!-- SERVICE HISTORY -->
            <div
                style="flex:1; min-width:300px; background:#f8fafc; padding:20px; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1);">
                <h3>Service History</h3>
                <p style="font-size:13px; color:gray;">View all vehicle service records</p>

                <table style="width:100%; margin-top:10px; font-size:14px;">
                    <thead>
                        <tr style="text-align:left; background:#e2e8f0;">
                            <th>Date</th>
                            <th>Service</th>
                            <th>Cost</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($services as $service)
                            <tr>
                                <td>{{ $service->date }}</td>
                                <td>{{ $service->category->name ?? 'N/A' }}</td>
                                <td>₹{{ $service->cost }}</td>
                            </tr>
                    </tbody>
                    @endforeach
                </table>
            </div>

            <!-- EXPENSE OVERVIEW -->
            <div
                style="flex:1; min-width:300px; background:#f8fafc; padding:20px; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1);">
                <h3>Expense Overview</h3>
                <p style="font-size:13px; color:gray;">Service cost summary</p>

                <div style="margin-top:15px;">
                    <h2 style="color:#16a34a;">₹{{ $totalExpense }}</h2>
                    <p>Total Service Cost</p>
                </div>

                <hr style="margin:15px 0;">

                <ul style="list-style:none; padding:0;">
                    @foreach ($expenseBreakdown as $item)
                        <li style="margin-bottom:8px;">
                            {{ $item->vehicle->model }} :
                            <b>₹{{ $item->total }}</b>
                        </li>
                    @endforeach
                </ul>

            </div>

        </div>
    </div>
@endsection
