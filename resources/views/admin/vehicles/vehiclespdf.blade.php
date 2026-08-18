<!DOCTYPE html>
<html>

<head>
    <title>Vehicles PDF</title>
    <style>
        @page {
            /* size: A4 landscape; */
            margin-top: 200px;
            /* Optional: clear margins */
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }

        th,
        td {
            padding: 8px;
            text-align: left;
        }
    </style>
</head>

<body>

    <h2>Vehicle List</h2>

    <table>
        <thead>
            <tr>
                <th>Owner Name</th>
                <th>Vehicle Type</th>
                <th>Brand</th>
                <th>Model</th>
                <th>Purchase Date</th>
                <th>Registration Number</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($vehicles as $v)
                <tr>
                    <td>{{ $v->owner_name }}</td>
                    <td>{{ $v->vehicle_type }}</td>
                    <td>{{ $v->brand }}</td>
                    <td>{{ $v->model }}</td>
                    <td>{{ $v->vehicle_purchase_date->format('d-m-Y') }}</td>
                    <td>{{ $v->registration_number }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>
