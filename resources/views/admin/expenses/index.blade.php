@extends('layouts.admin.main')
@section('title', 'Expenses')

@section('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <style>

    </style>
@endsection
@section('content')


    <div class="d-flex justify-content-between">
        <h3>Expense Records</h3>
        <a href="{{ route('admin.expenses.create') }}" class="btn fw-semibold btn-success">+Add Expense</a>
    </div>
    <div class="mt-3">
        {{ $dataTable->table(['class' => 'table table-bordered mt-3'], true) }}
    </div>
@endsection

@section('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    {{-- <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>

{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script> --}} 

    {{ $dataTable->scripts() }}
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
    <script>
        $(document).on('click', '.deleteBtn', function() {
            let url = $(this).data('url');
            console.log(url);

            swal.fire({
                title: 'Delete this expense',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, remove it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "DELETE",
                        url: url,
                        type: "POST",
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content'),
                            _method: 'DELETE'
                        },
                        success: function(response) {
                            Swal.fire({
                                icon: "success",
                                title: 'Expense deleted successfully',
                                timer: 2000,
                                showConfirmButton: false
                            })
                            $('#expense-table').DataTable().ajax.reload(null, false);
                        },
                        error: function(xhr) {
                            console.log(xhr.responseText);

                            Swal.fire({
                                icon: "error",
                                title: "Something went wrong"
                            });
                        }

                    });
                }
            })
        })
    </script>
@endsection
