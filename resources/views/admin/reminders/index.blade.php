@extends('layouts.admin.main')
@section('title', 'Reminders')
@section('styles')
@endsection

@section('content')
    <div class="container">

        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('admin.reminders.create') }}" class="btn fw-semibold btn-success">
                + Add Reminder
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-bordered table-hover">

                        <thead class="table-dark text-center">
                            <tr>
                                <th>Sr.No</th>
                                <th>Owner Name</th>
                                <th>Vehicle</th>
                                <th>Type</th>
                                <th>Title</th>
                                <th>Status</th>
                                <th>Message</th>
                                <th>Reminder Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody class="text-center">
                            @forelse($reminders as $key => $reminder)
                                <tr>
                                    <td>{{ $key + 1 }}</td>


                                    <!-- Owner -->
                                    <td>
                                        {{ $reminder->vehicle->owner_name ?? ($reminder->user->name ?? '-') }}
                                    </td>
                                    <!-- Vehicle -->
                                    <td>
                                        {{ $reminder->vehicle->registration_number ?? '-' }}
                                    </td>

                                    <!-- Type -->
                                    <td>
                                        <span class="badge bg-warning text-dark">
                                            {{ ucfirst($reminder->type) }}
                                        </span>
                                    </td>

                                    <!-- Title -->
                                    <td>{{ $reminder->title }}</td>

                                    <!-- status -->
                                    <td>{{ $reminder->status }}</td>

                                    <!-- Message -->
                                    <td>{{ Str::limit($reminder->message, 30) }}</td>

                                    <!-- Date -->
                                    <td>
                                        {{ $reminder->reminder_date->format('d-m-Y') }}
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.reminders.edit', $reminder->id) }}">
                                            <Button class="btn fw-semibold btn-sm btn-primary">Edit</Button>
                                        </a>
                                        <Button data-url="{{ route('admin.reminders.delete', $reminder->id) }}"
                                            class="btn btn-sm fw-semibold btn-danger deleteBtn">Delete</Button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted">
                                        No reminders found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
         <div class="d-flex justify-content-center mt-4">
            {!! $reminders->links('admin.pagination.custom') !!}
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).on('click', '.deleteBtn', function() {

            let url = $(this).data('url');

            Swal.fire({
                title: 'Remove this vehicle?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, remove it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {

                if (result.isConfirmed) {

                    $.ajax({
                        type: "DELETE", // or DELETE if your route supports it
                        url: url,
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        dataType: "json",

                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted successfully',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                // optional: remove row without refresh
                                location.reload();
                            });
                        },

                        error: function(xhr) {
                            console.log(xhr.responseText);

                            Swal.fire({
                                icon: 'error',
                                title: 'Delete failed',
                                text: xhr.responseJSON?.message ||
                                    'Something went wrong'
                            });
                        }
                    });
                }
            });
        });
    </script>

@endsection
