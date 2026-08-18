@extends('layouts.admin.main')
@section('title', 'Vehicles')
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
        <h3>Vehicle Records</h3>
        <div class="d-flex gap-3">

            <a href="{{ route('admin.vehicles.vehiclePdf') }}" id="exportVehicleBtn" class="btn fw-semibold btn-danger">Export
                Pdf</a>
            <a href="{{ route('admin.vehicles.vehicleExcel') }}" id="exportExcelBtn"
                class="btn fw-semibold btn-success">Export
                Excel</a>
            <a href="{{ route('admin.vehicles.create') }}" class="btn fw-semibold btn-warning">
                + Add Vehicle
            </a>
            <a href="{{ route('admin.vehicles.massdelete') }}" id="massdelete" class="btn btn-danger">
                Delete Selected
            </a>
        </div>
    </div>
    <div class="mt-3 shadow-sm">
        <table class="table table-bordered table-striped" id="vehicleTable">
            <thead>
                <tr>
                    <th>
                        <input type="checkbox" id="select-all" />
                    </th>
                    <th>Sr.No </th>
                    <th>Owner</th>
                    <th>Vehicle Type</th>
                    <th>Brand</th>
                    <th>Model</th>
                    <th>Purchase Date</th>
                    <th>RC Proof</th>
                    <th>Registration Number</th>
                    <th>Actions</th>
                </tr>
            </thead>
        </table>
    </div>
@endsection
@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">

    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script>
        $(document).ready(function() {
            let table = $('#vehicleTable').DataTable({
                processing: true,
                serverSide: true,
                pageLength: 10,
                stateSave: true,
                ajax: "{{ route('admin.vehicles.data') }}",
                cache: false,
                dom: 'Bfrtip',
                buttons: [{
                        extend: 'csv',
                        text: 'csv'
                    },
                    {
                        extend: 'excel',
                        text: ' Excel'
                    }
                ],
                columns: [{
                        data: 'id',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            return `<input type="checkbox" class="row-checkbox" value=${data}>`;
                        }
                    },
                    {
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'owner',
                        name: 'owner_name',
                        width: '10%'
                    },
                    {
                        data: 'vehicle_type',
                        name: 'vehicle_type',
                        orderable: false,
                    },
                    {
                        data: 'brand',
                        name: 'brand',
                        width: '15%',
                        orderable: false,

                    },
                    {
                        data: 'model',
                        name: 'model',
                        orderable: false

                    },
                    {
                        data: 'vehicle_purchase_date',
                        name: 'vehicle_purchase_date',
                        orderable: false,
                    },
                    {
                        data: 'rc_proof',
                        name: 'rc_proof',
                        render: function(data) {
                            if (data) {
                                return `<a href="/storage/${data}" target="_blank">
                                                <img src="/storage/${data}" width="50" height="50" 
                                                style="border-radius:6px; object-fit:cover;" />
                                            </a>`;
                            }
                            return 'No Image';
                        },
                        orderable: false,
                    },
                    {
                        data: 'registration_number',
                        name: 'registration_number',
                        orderable: false,
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        width: '15%'
                    }
                ]
            });

            let selectedIds = new Set();
            let selectAllGlobal = false;

            //  SELECT ALL (only current page, but synced properly)
            $('#select-all').on('click', function() {
                const isChecked = this.checked;

                selectAllGlobal = isChecked;

                if (!isChecked) {
                    selectedIds.clear(); // reset if unchecked
                }
                // update UI only
                $('.row-checkbox').prop('checked', isChecked);
            });

            // INDIVIDUAL CHECKBOX
            $(document).on('change', '.row-checkbox', function() {
                const id = $(this).val();

                if (this.checked) {
                    selectedIds.add(id);
                } else {
                    selectedIds.delete(id);
                }

                // update select-all state
                const total = $('.row-checkbox').length;
                const checked = $('.row-checkbox:checked').length;
                $('#select-all').prop('checked', total > 0 && total === checked);
            });

            // RESTORE STATE AFTER PAGINATION / SEARCH / SORT
            $('#vehicleTable').on('draw.dt', function() {
                console.log('Table redrawn!');
                $('.row-checkbox').each(function() {
                    const id = $(this).val();

                    if (selectedIds.has(id)) {
                        $(this).prop('checked', true);
                    }
                });

                // update select-all checkbox
                const total = $('.row-checkbox').length;
                const checked = $('.row-checkbox:checked').length;

                $('#select-all').prop('checked', total > 0 && total === checked);
            });

            // EXPORT COMMON FUNCTION
            function exportSelected(button) {
                const baseUrl = $(button).attr('href');
                if (!selectAllGlobal && selectedIds.size === 0) {
                    alert('Please select at least one row');
                    return;
                }

                if (selectAllGlobal) {
                    window.location.href = baseUrl + '?select_all=true';
                    return;
                }

                const ids = Array.from(selectedIds).join(',');
                window.location.href = baseUrl + '?ids=' + ids;
            }
            //Delete bulk
            $('#massdelete').on('click', function(e) {
                e.preventDefault();

                //  ALERT CHECK FIRST
                if (!selectAllGlobal && selectedIds.size === 0) {
                    alert('Please select at least one row');
                    return;
                }

                let url = "{{ route('admin.vehicles.massdelete') }}";

                let data = {
                    _token: "{{ csrf_token() }}",
                    _method: "DELETE"
                };

                if (selectAllGlobal) {
                    data.select_all = true;
                } else {
                    data.ids = Array.from(selectedIds);
                }

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: data,
                    success: function(response) {
                        location.reload();
                        Swal.fire({
                            icon: 'success',
                            title: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        });
                    }
                });
            });


            // EXPORT EXCEL
            $('#exportExcelBtn').on('click', function(e) {
                e.preventDefault();
                exportSelected(this);
            });


            //   EXPORT PDF
            $('#exportVehicleBtn').on('click', function(e) {
                e.preventDefault();
                exportSelected(this);
            });

            //delete vehicle with sweetalert confirmation and ajax request
            $(document).on('click', '.deleteBtn', function() {

                let url = $(this).data('url');
                console.log("DELETE URL:", url);

                Swal.fire({
                    title: 'Remove this vehicle?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, remove it!',
                }).then((result) => {

                    if (result.isConfirmed) {

                        $.ajax({
                            url: url,
                            type: 'POST',
                            data: {
                                _token: $('meta[name="csrf-token"]').attr('content'),
                                _method: 'DELETE'
                            },
                            success: function() {
                                table.ajax.reload(null, false);
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Vehicle removed successfully',
                                    timer: 1500,
                                    showConfirmButton: false
                                });
                            }
                        });

                    }
                });

            });
        });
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
