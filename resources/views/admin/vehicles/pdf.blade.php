

<style>
    table { border-collapse: collapse; width: 100%; }
    th, td { font-size: 12px; }
</style>
<h2>Vehicle Details</h2>

<table border="1" cellpadding="8" width="100%">
    <tr>
        <th>Field</th>
        <th>Value</th>
    </tr>

    <tr>
        <td>Owner Name</td>
        <td>{{ $vehicle->owner_name }}</td>
    </tr>

    <tr>
        <td>Vehicle Type</td>
        <td>{{ $vehicle->vehicle_type }}</td>
    </tr>

    <tr>
        <td>Brand</td>
        <td>{{ $vehicle->brand }}</td>
    </tr>

    <tr>
        <td>Model</td>
        <td>{{ $vehicle->model }}</td>
    </tr>
    <tr>
        <td>Rc Issue Date</td>
        <td>{{ $vehicle->rc_issue_date }}</td>
    </tr>
    <tr>
        <td>Rc Expiry Date</td>
        <td>{{ $vehicle->rc_expiry_date }}</td>
    </tr>
    <tr>
        <td>Fuel Type</td>
        <td>{{ $vehicle->fuel_type }}</td>
    </tr>
    <tr>
        <td>Transmission</td>
        <td>{{ $vehicle->transmission }}</td>
    </tr>

    <tr>
        <td>Mileage</td>
        <td>{{ $vehicle->mileage ?? '-' }}</td>
    </tr>

    <tr>
        <td>Odometer Reading</td>
        <td>{{ $vehicle->odometer_reading ?? '-' }}</td>
    </tr>

    <tr>
        <td>Registration Number</td>
        <td>{{ $vehicle->registration_number }}</td>
    </tr>

    <tr>
        <td>Purchase Date</td>
        <td>{{ $vehicle->vehicle_purchase_date ? \Carbon\Carbon::parse($vehicle->vehicle_purchase_date)->format('d-m-Y') : '-' }}</td>
    </tr>
</table>



<h3>Expenses</h3>

<table border="1" cellpadding="8" width="100%">
    <thead>
        <tr>
            <th>Category</th>
            <th>Date</th>
            <th>Amount</th>
        </tr>
    </thead>

    <tbody>
        @forelse($vehicle->expenses as $expense)
            <tr>
                <td>{{ $expense->category->name ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($expense->date)->format('d-m-Y') }}</td>
                <td>{{ $expense->amount }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="3">No expenses found</td>
            </tr>
        @endforelse
    </tbody>
</table>
<h3>Services</h3>

<table border="1" cellpadding="8" width="100%">
    <thead>
        <tr>
            <th>Service Type</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Description</th>
            <th>Service Center</th>
            <th>Status</th>
            <th>Cost</th>
        </tr>
    </thead>

    <tbody>
        @forelse($vehicle->services as $service)
            <tr>
                <td>{{ $service->category->name ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($service->start_service_date)->format('d-m-Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($service->end_service_date)->format('d-m-Y') }}</td>
                <td>{{ $service->description }}</td>
                <td>{{ $service->service_center }}</td>
                <td>{{ $service->status }}</td>
                <td>{{ $service->cost }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="7">No services found</td>
            </tr>
        @endforelse
    </tbody>
</table>
<h3>Summary</h3>

<p><strong>Total Expense:</strong> {{ $totalExpenseAmount }}</p>
<p><strong>Total Service Cost:</strong> {{ $totalServiceCost }}</p>