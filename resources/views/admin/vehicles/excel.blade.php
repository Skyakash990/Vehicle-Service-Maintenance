<table border="1">
    <tr>
        <th colspan="3">Vehicle Details</th>
    </tr>
    <tr>
        <td style="font-weight: bold;background-color: #f2f2f2">Owner Name</td>
        <td colspan="2">{{ $vehicle->owner_name }}</td>
    </tr>
    <tr>
        <th>Expenses</th>
        <th>Category</th>
        <th>Amount</th>
    </tr>
    @foreach ($vehicle->expenses as $expense)
        <tr>
            <td>{{ $expense->name }}</td>
            <td>{{ $expense->category->name ?? '' }}</td>
            <td>{{ $expense->amount }}</td>
        </tr>
    @endforeach

    <tr>
        <td colspan="2"style="font-weight: bold;background-color: #f2f2f2"><strong>Total Expense</strong></td>
        <td>{{ $totalExpenseAmount }}</td>
    </tr>

    <tr>
        <th>Services</th>
        <th>Category</th>
        <th>Cost</th>
    </tr>
    @foreach ($vehicle->services as $service)
        <tr>
            <td>{{ $service->name }}</td>
            <td>{{ $service->category->name ?? '' }}</td>
            <td>{{ $service->cost }}</td>
        </tr>
    @endforeach

    <tr>
        <td colspan="2" style="font-weight: bold;background-color: #f2f2f2"><strong>Total Service Cost</strong></td>
        <td>{{ $totalServiceCost }}</td>
    </tr>
</table>
