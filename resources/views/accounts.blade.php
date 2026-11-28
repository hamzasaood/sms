@extends('layout.default')

@section('content')

<style>

#accountsTable_previous{

    background-color: #884ffb !important;
}
#accountsTable_next{
    background-color: #884ffb !important;

}
</style>
<div class="container mt-4">
    <h3 class="text-center">Accounts</h3>
    <div class="responsive">
    <table id="accountsTable" class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Salary</th>
                <th>Building Rent</th>
                <th>Electricity Bill</th>
                <th>Other Expenses</th>
                <th>Total</th>
                <th>Paid</th>
                <th>Profit</th>
                <th>Profit %</th>
                <th>Month</th>
            </tr>
        </thead>
        <tbody>
            @foreach($accounts as $account)
            <tr>
                <td>{{ $account->id }}</td>
                <td>{{ $account->salary }}</td>
                <td>{{ $account->building_rent }}</td>
                <td>{{ $account->electricity_bill }}</td>
                <td>{{ $account->other_expenses }}</td>
                <td>{{ $account->total }}</td>
                <td>{{ $account->paid }}</td>
                <td>{{ $account->profit }}</td>
                <td>{{ $account->profit_percentage }}%</td>
                <td>{{ $account->month }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    </div>
</div>
@endsection


<!-- Include jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Include DataTables JS -->
<script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>

<!-- Include DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/jquery.dataTables.min.css">

<script>
$(document).ready(function() {
    $('#accountsTable').DataTable({
        "searching": true,   // Enable search functionality
        "paging": true       // Enable pagination
    });
});
</script>
