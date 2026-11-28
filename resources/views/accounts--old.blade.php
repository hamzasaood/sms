@extends('layout.default')

@section('content')
<div class="container mt-4">
    <h3 class="text-center">Accounts</h3>
    <table class="table table-bordered mt-3">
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
                <th>Created At</th>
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
                <td>{{ $account->created_at }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
