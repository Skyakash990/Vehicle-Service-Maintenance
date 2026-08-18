@extends('layouts.admin.main')
@section('title', 'Vehicle Details')

@section('content')
<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">{{ $vehicle->brand }} {{ $vehicle->model }}</h3>
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                <i class="fa fa-fingerprint me-1"></i> {{ $vehicle->registration_number }}
            </span>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.users.index') }}" class="btn btn-dark fw-bold rounded-pill px-4">
                <i class="fa fa-arrow-left me-2"></i> Back To Users 
            </a>
            <a href="{{ route('admin.vehicles.excel', $vehicle->id) }}" class="btn btn-outline-warning fw-bold rounded-pill px-4">
                <i class="fa fa-file-excel me-2"></i> Export Excel
            </a>
            <a href="{{ route('admin.vehicles.pdf', $vehicle->id) }}" target="_blank" class="btn btn-outline-success fw-bold rounded-pill px-4">
                <i class="fa fa-file-pdf me-2"></i> View PDF
            </a>
            
            <a href="{{ route('admin.vehicles.index') }}" class="btn btn-dark fw-bold rounded-pill px-4">
                <i class="fa fa-arrow-left me-2"></i> Back
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden" style="background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px);">
                <div class="card-header bg-primary py-3 border-0">
                    <h5 class="mb-0 text-white fw-bold"><i class="fa fa-car me-2"></i>Vehicle Specifications</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="text-muted small text-uppercase fw-bold">Owner</label>
                            <p class="fw-semibold mb-0">{{ $vehicle->owner_name }}</p>
                        </div>
                        <div class="col-6">
                            <label class="text-muted small text-uppercase fw-bold">Vehicle Type</label>
                            <p class="fw-semibold mb-0">{{ $vehicle->vehicle_type }}</p>
                        </div>
                        <div class="col-6 border-top pt-2">
                            <label class="text-muted small text-uppercase fw-bold">Purchase Date</label>
                            <p class="fw-semibold mb-0">{{ $vehicle->vehicle_purchase_date }}</p>
                        </div>
                        <div class="col-6 border-top pt-2">
                            <label class="text-muted small text-uppercase fw-bold">Odometer</label>
                            <p class="fw-semibold mb-0 text-primary">{{ $vehicle->odometer_reading }} KM</p>
                        </div>
                        <div class="col-6 border-top pt-2">
                            <label class="text-muted small text-uppercase fw-bold">RC Issue</label>
                            <p class="fw-semibold mb-0">{{ optional($vehicle->rc_issue_date)->format('d M, Y') }}</p>
                        </div>
                        <div class="col-6 border-top pt-2">
                            <label class="text-muted small text-uppercase fw-bold">RC Expiry</label>
                            <p class="fw-semibold mb-0 text-danger">{{ optional($vehicle->rc_expiry_date)->format('d M, Y') }}</p>
                        </div>
                        <div class="col-12 border-top pt-3 text-center">
                            <label class="text-muted small text-uppercase fw-bold d-block mb-2">RC Proof Document</label>
                            <a href="{{ asset('storage/' . $vehicle->rc_proof) }}" target="_blank">
                                <img src="{{ asset('storage/' . $vehicle->rc_proof) }}" alt="RC Proof" 
                                     class="rounded-3 border shadow-sm img-fluid" style="max-height: 120px;">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden" style="background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px);">
                <div class="card-header bg-danger py-3 border-0">
                    <h5 class="mb-0 text-white fw-bold"><i class="fa fa-wallet me-2"></i>Recent Expenses</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-0 small fw-bold ps-4">Category</th>
                                <th class="border-0 small fw-bold">Date</th>
                                <th class="border-0 small fw-bold text-end pe-4">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($vehicle->expenses as $expense)
                                <tr>
                                    <td class="ps-4 fw-semibold">{{ $expense->category->name ?? '-' }}</td>
                                    <td class="text-muted">{{ $expense->date->format('d-m-Y') }}</td>
                                    <td class="text-end pe-4 fw-bold">₹{{ number_format($expense->amount) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center py-4 text-muted">No records found</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white border-0 p-3 text-end pe-4">
                    <span class="text-muted small fw-bold text-uppercase me-2">Total Expenses:</span>
                    <span class="h4 fw-black text-danger">₹{{ number_format($totalExpenseAmount) }}</span>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px);">
                <div class="card-header bg-warning py-3 border-0">
                    <h5 class="mb-0 fw-bold"><i class="fa fa-tools me-2"></i>Service History</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 border-0 small fw-bold">Type</th>
                                <th class="border-0 small fw-bold">Duration</th>
                                <th class="border-0 small fw-bold text-center">Service Center</th>
                                <th class="border-0 small fw-bold text-center">Status</th>
                                <th class="border-0 small fw-bold text-end pe-4">Cost</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($vehicle->services as $service)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold">{{ $service->category->name ?? '-' }}</div>
                                        <div class="small text-muted text-truncate" style="max-width: 150px;">{{ $service->description }}</div>
                                    </td>
                                    <td>
                                        <div class="small fw-semibold text-dark">{{ $service->start_service_date->format('d  M') }} - {{ $service->end_service_date->format('d M, Y') }}</div>
                                    </td>
                                    <td class="text-center text-muted small">{{ $service->service_center }}</td>
                                    <td class="text-center">
                                        <span class="badge rounded-pill {{ $service->status == 'Completed' ? 'bg-success' : 'bg-info' }} bg-opacity-10 {{ $service->status == 'Completed' ? 'text-success' : 'text-info' }} px-3">
                                            {{ $service->status }}
                                        </span>
                                    </td>
                                    <td class="text-end pe-4 fw-bold">₹{{ number_format($service->cost) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center py-4">No services recorded</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 mb-5">
            <div class="card border-0 shadow rounded-pill overflow-hidden bg-white border-start border-primary border-5">
                <div class="card-body py-3 d-flex justify-content-between align-items-center px-5">
                    <h4 class="mb-0 fw-bold text-dark">LIFETIME INVESTMENT</h4>
                    <div class="d-flex align-items-center">
                        <span class="text-muted me-3 fw-bold">TOTAL SPENT:</span>
                        <h2 class="mb-0 text-primary fw-black">₹{{ number_format($totalSpent) }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection