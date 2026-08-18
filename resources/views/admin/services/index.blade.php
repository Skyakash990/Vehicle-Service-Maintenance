@extends('layouts.admin.main')

@section('title', 'Services')

@section('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <style>

    </style>
@endsection



@section('content')
    @if (session('error'))
        <div class="alert alert-danger message">
            {{ session('error') }}
        </div>
    @endif
    <div class="d-flex justify-content-between">
        <h3>Service Records</h3>
        <a href="{{ route('admin.services.create') }}" class="btn fw-semibold btn-success">
            + Add Service
        </a>
    </div>

    <div class="mt-3">
        {{ $dataTable->table(['class' => 'table table-bordered mt-3'], true) }}
    </div>
@endsection



@section('scripts')
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">

    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    {{ $dataTable->scripts() }}
    <script>
        $(document).ready(function() {
            $(document).on('click', '.deleteBtn', function(e) {
                let url = $(this).data('url');
                console.log(url);

                Swal.fire({
                    title: 'Delete this service?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, remove it!',
                }).then((result) => {
                    if (result.isConfirmed) {

                        $.ajax({
                            url: url,
                            type: 'DELETE',
                            data: {
                                _token: $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function() {

                                Swal.fire({
                                    icon: 'success',
                                    title: 'Service deleted successfully',
                                    timer: 1500,
                                    showConfirmButton: false
                                });
                                $('#services-table').DataTable().ajax.reload(null,
                                    false);
                            }
                        });
                    }
                });
            })
        });
        // You can add JavaScript here for handling actions like delete, edit, etc.
    </script>
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: "{{ session('success') }}",
                timer: 2000,
                showConfirmButton: false
            });
        </script>
    @endif
@endsection
