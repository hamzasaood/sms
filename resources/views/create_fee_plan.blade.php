@extends('layout.default')



@section('content')
<!-- jQuery -->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>




<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<div class="main_content_iner ">
<div class="container-fluid p-0">
<div class="row justify-content-center">
<div class="col-12">
<div class="dashboard_header mb_50">

<div class="row">

<div class="col-lg-12">
<div class="card justify-content-center">





<table search="true" class="table table-bordered table-info" id="" role="grid" aria-describedby="DataTables_Table_0_info" style="width: 100%">
<thead>
<tr role="row" class="table-dark">
    <th >Student Name </th>
    <th>Father Name</th>

    <th >Class Name </th>
    <th >Session</th>

    <th>Admission Date</th>
    
   
    </tr>
</thead>
<tbody>


<tr role="row" class="odd">

<td>{{$student->name}} </td>
<td>{{$student->fname}} </td>

<td>{{$student->class->name}} </td>

<td>{{$student->sessiont->name}} </td>

<td>{{ date('Y/m/d', $student->created_at->timestamp) }} </td>





</tr>


</tbody>
</table>




</div>


</div>


</div>
</div>
<div class="col-lg-12">
<div class="white_box mb_30">
<div class="row justify-content-center">
<div class="col-lg-12">
@if (session()->has('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif
<div class="modal-content cs_modal">
<div class="modal-header justify-content-center theme_bg_1">
<h5 class="modal-title text_white">Create Fee For Student</h5>
</div>
<div class="modal-body">
<form method="POST" action="{{url('/student/fee/save')}}">
    @csrf

    
    <div class="form-group">
                    <label for="feeSelect">Select Fees:</label>
                    <select id="feeSelect" class="form-control selectpicker" multiple  >
                        @foreach($fee as $f)
                            <option value="{{$f->id}}">{{$f->name}}</option>
                        @endforeach
                    </select>
                </div>




<table class="table table-bordered" id="feeTable">
                    <thead>
                        <tr>
                            <th>Fee Name</th>
                            <th>Amount</th>
                            <th>Discount</th>
                            <th>Fee After Discount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Selected fees will be added here -->


                        <tr class="table-danger total-row">
    <th>Total</th>
    <th><input type="number" readonly id="total_fixed" name="total_fixeds"></th>
    <th><input type="number" readonly id="discount_total" name="total_discounts"></th>
    <th><input type="number" readonly id="total" name="totals"></th>
</tr>
                    </tbody>
                </table>



                <input type="hidden" name="std_id" value="{{$student->id}}" >

        

<button type="submit" class="btn_1 full_width text-center">Save</button>

</div>
</form>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>


<script>

    var J=$;
J(document).ready(function () {
//J('#productSelect').selectpicker();


J('#feeSelect').select2({
            placeholder: 'Select a product',
            allowClear: true, // Add this line if you want a clear button
        });
        
        J('#feeSelect').change(function() {
            updateTable();
        });
});

    $(document).ready(function() {
      //  $('.selectpicker').selectpicker();
    
        // Listen for changes in the fee selection dropdown
        $('#feeSelect').change(function() {
            updateTable();
        });

        // Call the updateTable function on page load
        updateTable();
    });

    function updateTable() {
    // Clear the previous fee table rows, except for the totals row
    $('#feeTable tbody tr:not(.total-row)').remove();

    // Get the selected fee IDs from the dropdown
    var selectedFees = $('#feeSelect').val();

    // Initialize variables for totals
    var totalAmount = 0;
    var totalDiscount = 0;

    // Loop through the selected fees and add rows to the table
    if (selectedFees) {
        selectedFees.forEach(function(feeId) {
            // Use feeId to fetch fee details from your data (e.g., using AJAX)
            // Append rows to the table with the fee details
            $.ajax({
                url: '/get-fee-details/' + feeId, // Replace with your route
                type: 'GET',
                success: function(data) {
                    // Add a new row to the fee table
                    $('#feeTable tbody').append(
                        '<tr>' +
                        '<td><input type="hidden" name="fee_id[]" value="'+data.id+'">' + data.name + '</td>' +
                        '<td><input type="number" name="total_fixed[]" readonly id="am' + data.id + '" value="' + data.amount + '"></td>' +
                        '<td><input type="number" name="total_discount[]" oninput="calc(' + data.id + ')" id="dis' + data.id + '" value="0"></td>' +
                        '<td><input type="number" name="total[]" readonly id="total' + data.id + '" value="' + data.amount + '"></td>' +
                        '</tr>'
                    );

                    // Update totals
                    totalAmount += parseFloat(data.amount);
                }
            });
        });
    }

    // Update the input fields for total, discount total, and fee after discount
    document.getElementById("total_fixed").value = totalAmount.toFixed(2);
    document.getElementById("discount_total").value = totalDiscount.toFixed(2);
    document.getElementById("total").value = (totalAmount - totalDiscount).toFixed(2);
   // calc();
}

function calc(id) {
    var discount = document.getElementById("dis" + id);
    var amount = document.getElementById("am" + id);
    var total = document.getElementById("total" + id);

    var discountValue = parseFloat(discount.value);
    var amountValue = parseFloat(amount.value);

    // Check if the discount is greater than the amount
    if (discountValue > amountValue) {
        alert("Discount cannot be greater than the amount.");
        discount.value = 0; // Reset the discount value to the amount
    }

    var gtotal = parseFloat(amountValue) - parseFloat(discountValue);
    total.value = gtotal.toFixed(2);

    // Recalculate total discount and fee after discount
    var totalAmount = 0;
    var totalDiscount = 0;

    $('#feeTable tbody tr:not(.total-row)').each(function () {
        var feeAmount = parseFloat($(this).find('td:eq(1) input').val()); // Get fee amount from the input field in the second column
        var discountValue = parseFloat($(this).find('td:eq(2) input').val()); // Get discount value from the input field in the third column

        totalAmount += feeAmount;
        totalDiscount += discountValue;
    });

    // Update the input fields for total, discount total, and fee after discount
    document.getElementById("total_fixed").value = totalAmount.toFixed(2);
    document.getElementById("discount_total").value = totalDiscount.toFixed(2);
    document.getElementById("total").value = (totalAmount - totalDiscount).toFixed(2);
}

</script>






 @endsection