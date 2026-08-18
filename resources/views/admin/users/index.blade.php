@extends('layouts.admin.main')
@section('title', 'User Management')
@section('styles')
    <style>
        /* Subtle hover effect for rows */
        .table-hover tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.5) !important;
            transform: scale(1.002);
        }

        /* Clean text rendering */
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
@endsection
@section('content')
    <div class="p-4">
        <div class="d-flex  justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-0">Users & Vehicles</h3>
                <p class="text-muted small">Manage your drivers and their assigned vehicles</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary fw-bold px-4 shadow-sm"
                style="border-radius: 10px;">
                <i class="fa fa-plus-circle me-2"></i> Add New User
            </a>
        </div>

        <div class="glass-card shadow-sm border-0 p-0 overflow-hidden"
            style="background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); border-radius: 20px; border: 1px solid rgba(255, 255, 255, 0.4);">

            <div class="table-responsive overflow-hidden">
                <table class="table table-hover align-middle mb-0" style="border-collapse: separate; border-spacing: 0;">
                    <thead style="background: rgba(241, 245, 249, 0.8);">
                        <tr>
                            <th class="ps-4 py-3 border-0 text-uppercase small fw-bold text-muted">Owner Name</th>
                            <th class="py-3 border-0 text-uppercase small fw-bold text-muted">Vehicle Details</th>
                            <th class="py-3 border-0 text-uppercase small fw-bold text-muted">Plate Number</th>
                            <th class="py-3 border-0 text-uppercase small fw-bold text-muted text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            @foreach ($user->vehicles as $vehicle)
                                <tr style="transition: all 0.2s;">
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm me-3 bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                                style="width: 35px; height: 35px;">
                                                {{ substr($vehicle->owner_name, 0, 1) }}
                                            </div>
                                            <span class="fw-semibold text-dark">{{ $vehicle->owner_name }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-bold mb-0">{{ $vehicle->brand }}</div>
                                        <div class="text-muted small">{{ $vehicle->model }}</div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border px-3 py-2 fw-mono"
                                            style="letter-spacing: 1px; border-radius: 6px;">
                                            <i class="fa fa-car me-1 text-primary"></i> {{ $vehicle->registration_number }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group gap-2">
                                            <a href="{{ route('admin.vehicles.vehicleinfo', $vehicle->id) }}"
                                                class="btn btn-sm btn-outline-warning fw-bold p-2 px-3  "
                                                style="border-radius: 8px;">
                                                <i class="fa fa-eye"></i> View
                                            </a>
                                            
                                            <form action="{{ route('admin.users.delete', $user->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">
                                                    <i class="fa fa-trash-alt"></i>
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-center mt-4">
            {!! $users->links('admin.pagination.custom') !!}
        </div>
    </div>


@endsection
