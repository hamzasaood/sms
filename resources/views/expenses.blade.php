@extends('layout.default')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="card mt-4">
    <div class="card-header">
        <h3 class="text-center">Expenses</h3>
    </div>

    <div class="container mt-3">
       
        <form id="expensesForm" action="{{ route('accounts.save') }}" method="POST">
            @csrf
            <div class="mb-3">
            <label for="month" class="form-label">Month</label>
            <input type="month" class="form-control" id="month" name="month" value="{{ $selectedMonth }}" onchange="fetchData()">
        </div>
            <!-- First Row -->
            <div class="row mb-3">
                <div class="col">
                    <label for="salary" class="form-label">Teacher Salary</label>
                    <input type="text" class="form-control" id="salary" name="salary" placeholder="Enter Teacher Salary" value="{{ $totalSalary }}" readonly>
                </div>
                <div class="col">
                    <label for="building_rent" class="form-label">Building Rent</label>
                    <input type="number" class="form-control" id="building_rent" name="building_rent" placeholder="Enter Building Rent">
                </div>
            </div>
            
            <!-- Second Row -->
            <div class="row mb-3">
                <div class="col">
                    <label for="electricity_bill" class="form-label">Electricity Bill</label>
                    <input type="number" class="form-control" id="electricity_bill" name="electricity_bill" placeholder="Enter Electricity Bill">
                </div>
                <div class="col">
                    <label for="other_expenses" class="form-label">Other Expenses</label>
                    <input type="number" class="form-control" id="other_expenses" name="other_expenses" placeholder="Enter Other Expenses">
                </div>
            </div>

            <!-- Total Row -->
            <div class="row mb-3">
                <div class="col">
                    <label for="paid" class="form-label">Paid Vouchers</label>
                    <input type="text" class="form-control" id="paid" name="paid" placeholder="Paid Vouchers" value="{{ $totalVoucher }}" readonly>
                </div>
                <div class="col">
                    <label for="total" class="form-label">Total Expenses</label>
                    <input type="text" class="form-control" id="total" name="total" placeholder="Total Expenses" readonly>
                </div> 
            </div>

            <button type="button" class="btn btn-primary" onclick="calculateTotal()">Calculate Total</button>

            <div class="row mb-3">
                <div class="col">
                    <label for="profit" class="form-label">Profit Rs</label>
                    <input type="text" class="form-control" id="profit" name="profit" placeholder="Total Profit" readonly>
                </div> 
                <div class="col">
                    <label for="profit_percentage" class="form-label">Profit %</label>
                    <input type="text" class="form-control" id="profit_percentage" name="profit_percentage" placeholder="Profit Percentage" readonly>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Save</button>
        </form>
    </div>
</div>

<!-- Bootstrap JS (optional) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom JS -->
<script>
function fetchData() {
    var selectedMonth = document.getElementById('month').value;

    fetch("{{ route('expenses.fetchData') }}", {
        method: 'POST', // Ensure the method is POST
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}' // Include CSRF token for security
        },
        body: JSON.stringify({ month: selectedMonth })
    })
    .then(response => response.json())
    .then(data => {
        document.getElementById('salary').value = data.totalSalary;
        document.getElementById('paid').value = data.totalVoucher;
        calculateTotal();
    })
    .catch(error => console.error('Error:', error));
}


function calculateTotal() {
    var salary = parseFloat(document.getElementById('salary').value) || 0;
    var buildingRent = parseFloat(document.getElementById('building_rent').value) || 0;
    var electricityBill = parseFloat(document.getElementById('electricity_bill').value) || 0;
    var otherExpenses = parseFloat(document.getElementById('other_expenses').value) || 0;

    var total = salary + buildingRent + electricityBill + otherExpenses;
    document.getElementById('total').value = total.toFixed(2);

    var paid = parseFloat(document.getElementById('paid').value) || 0;

    // Calculate profit
    var profit = paid - total;
    document.getElementById('profit').value = profit.toFixed(2);

    // Calculate profit percentage
    var profitPercentage = total > 0 ? (profit / total) * 100 : 0;
    document.getElementById('profit_percentage').value = profitPercentage.toFixed(2);
}

</script>

@endsection









{{--@extends('layout.default')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="card mt-4">
    <div class="card-header">
        <h3 class="text-center">Expenses</h3>
    </div>

    <div class="container mt-3">

    <div class="">
                    <label for="salary" class="form-label">Month</label>
                    <input type="month" class="form-control" id="month" name="month" >
                </div>
        <form id="expensesForm" action="{{ route('accounts.save') }}" method="POST">
        @csrf


            <!-- First Row -->
            <div class="row mb-3">
                <div class="col">
                    <label for="salary" class="form-label">Teacher Salary</label>
                    <input type="text" class="form-control" id="salary" name="salary" placeholder="Enter Teacher Salary" value="{{ $totalSalary }}" readonly>
                </div>
                <div class="col">
                    <label for="building_rent" class="form-label">Building Rent</label>
                    <input type="number" class="form-control" id="building_rent" name="building_rent" placeholder="Enter Building Rent">
                </div>
            </div>
            
            <!-- Second Row -->
            <div class="row mb-3">
                <div class="col">
                    <label for="electricity_bill" class="form-label">Electricity Bill</label>
                    <input type="number" class="form-control" id="electricity_bill" name="electricity_bill" placeholder="Enter Electricity Bill">
                </div>
                <div class="col">
                    <label for="other_expenses" class="form-label">Other Expenses</label>
                    <input type="number" class="form-control" id="other_expenses" name="other_expenses" placeholder="Enter Other Expenses">
                </div>
            </div>

            <!-- Total Row -->
            <div class="row mb-3">
                <div class="col">
                    <label for="paid" class="form-label">Paid Vouchers</label>
                    <input type="text" class="form-control" id="paid" name="paid" placeholder="Paid Vouchers" value="{{ $totalvoucher }}" readonly>
                </div>
                <div class="col">
                    <label for="total" class="form-label">Total Expenses</label>
                    <input type="text" class="form-control" id="total" name="total" placeholder="Total Expenses" readonly>
                </div> 
            </div>
            <button type="button" class="btn btn-primary" onclick="calculateTotal()">Calculate Total</button>

            <div class="row mb-3">
                <div class="col">
                    <label for="profit" class="form-label">Profit Rs</label>
                    <input type="text" class="form-control" id="profit" name="profit" placeholder="Total Profit" readonly>
                </div> 
                <div class="col">
                    <label for="profit_percentage" class="form-label">Profit %</label>
                    <input type="text" class="form-control" id="profit_percentage" name="profit_percentage" placeholder="Profit Percentage" readonly>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Save</button>
        </form>
    </div>
</div>

<!-- Bootstrap JS (optional) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom JS -->
<script>
    function calculateTotal() {
        var salary = parseFloat(document.getElementById('salary').value) || 0;
        var buildingRent = parseFloat(document.getElementById('building_rent').value) || 0;
        var electricityBill = parseFloat(document.getElementById('electricity_bill').value) || 0;
        var otherExpenses = parseFloat(document.getElementById('other_expenses').value) || 0;

        var total = salary + buildingRent + electricityBill + otherExpenses;
        document.getElementById('total').value = total.toFixed(2);

        var paid = parseFloat(document.getElementById('paid').value) || 0;

        // Calculate profit
        var profit = paid - total;
        document.getElementById('profit').value = profit.toFixed(2);

        // Calculate profit percentage
        var profitPercentage = total > 0 ? (profit / total) * 100 : 0;
        document.getElementById('profit_percentage').value = profitPercentage.toFixed(2);
    }
</script>

@endsection--}}
