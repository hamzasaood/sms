@extends('layout.default')



@section('content')
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Bootstrap CSS -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<!-- Bootstrap Select -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.14.0/css/bootstrap-select.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.14.0/js/bootstrap-select.min.js"></script>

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
<form method="POST" action="{{url('/student/fee/update')}}">
    @csrf

    
    <div class="form-group">
                    <label for="feeSelect">Select Fees:</label>
                    <select id="feeSelect" class="form-control "  data-live-search="true" >
                        @foreach($fee as $f)
                            <option value="{{$f->id}}">{{$f->name}}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">

                <button type="button" id="addFeeBtn" class="btn_1 full_width text-center">Add Fee to Table</button>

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
                        @php
                       // dd($st_fee);
@endphp
                    @foreach($st_fee as $existingFee)
                                <tr class="primary">
                                    <td>
                                        <input type="hidden" name="fee_id[]" value="{{$existingFee->fee_id}}">
                                        {{$existingFee->fee->name}}
                                    </td>
                                    <td>
                                        <input type="number" class="amount" name="total_fixed[]" id="am{{$existingFee->fee_id}}" readonly value="{{$existingFee->total}}">
                                    </td>
                                    <td>
                                        <input type="number" class="discount" name="total_discount[]" id="dis{{$existingFee->fee_id}}" oninput="calc({{$existingFee->fee_id}})" value="{{$existingFee->discount}}">
                                    </td>
                                    <td>
                                        <input type="number" name="total[]" class="gtotal" readonly id="total{{$existingFee->fee_id}}" value="{{$existingFee->grand_total}}">
                                    </td>
                                    <!-- Add a remove button -->
                                    <td>
                                        <button type="button" class="btn btn-danger" onclick="removeFeeRow(this)">Remove</button>
                                    </td>
                                </tr>
                            @endforeach
                        <!-- Selected fees will be added here -->


                        
                    </tbody>

                    <tfoot>

                    <tr class="table-danger total-row">
    <th>Total</th>
    <th><input type="number" readonly id="total_fixed" name="total_fixeds"></th>
    <th><input type="number" readonly id="discount_total" name="total_discounts"></th>
    <th><input type="number" readonly id="total" name="totals"></th>
</tr>

</tfoot>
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
    $(document).ready(function() {
        // Listen for changes in the fee selection dropdown
        $('#feeSelect').change(function() {
            updateTable();
        });

        // Call the updateTable function on page load
        updateTable();

        // Add click event for the "Add Fee" button
        $('#addFeeBtn').click(function() {
            addOrUpdateFee();
        });
    });

    function updateTable() {
        // Clear the previous fee table rows, except for the totals row
        $('#feeTable tbody tr:not(.total-row , .primary)').remove();

        // Get the selected fee IDs from the dropdown
        var selectedFeeId = $('#feeSelect').val();

        // Initialize variables for totals
        var totalAmount = 0;
        var totalDiscount = 0;

        // Loop through the selected fees and add rows to the table
        if (selectedFeeId) {
            $.ajax({
                url: '/get-fee-details/' + selectedFeeId, // Replace with your route
                type: 'GET',
                success: function(data) {
                    // Check if the fee is already in the table
                    if (!isFeeInTable(selectedFeeId)) {
                        // Add a new row to the fee table
                        $('#feeTable tbody').append(
                            '<tr>' +
                            '<td><input type="hidden" name="fee_id[]" value="' + data.id + '">' + data.name + '</td>' +
                            '<td><input type="number" name="total_fixed[]" id="am' + data.id + '" readonly class="amount" value="' + data.amount + '"></td>' +
                            '<td><input type="number" name="total_discount[]" id="dis' + data.id + '" oninput="calc(' + data.id + ')" class="discount" value="0"></td>' +
                            '<td><input type="number" name="total[]" readonly id="total' + data.id + '" class="total" value="' + data.amount + '"></td>' +
                            '<td><button type="button" class="btn btn-danger" onclick="removeFeeRow(this)">Remove</button></td>' +
                            '</tr>'
                        );
                    }

                    // Update totals
                    updateTotals();
                }
            });
        }
    }

    function addOrUpdateFee() {
        updateTable();
    }

    function isFeeInTable(feeId) {
        // Check if the fee with the given ID is already in the table
        return $('#feeTable input[name="fee_id[]"][value="' + feeId + '"]').length > 0;
    }

    function calc(id) {
    var discount = document.getElementById("dis" + id);
    var amount = document.getElementById("am" + id);
    var total = document.getElementById("total" + id);

    // Check if the elements exist before accessing their values
    if (discount && amount && total) {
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
        updateTotals();
    } else {
        console.error("One or more elements not found.");
    }
}


    function updateTotals() {
        // Existing updateTotals function remains unchanged
        var totalAmount = 0;
        var totalDiscount = 0;

        // Loop through the rows and update totals
        $('#feeTable tbody tr:not(.total-row)').each(function() {
            var feeAmount = parseFloat($(this).find('.amount').val());
            var discountValue = parseFloat($(this).find('.discount').val());

            totalAmount += feeAmount;
            totalDiscount += discountValue;
        });

        // Update the input fields for total, discount total, and fee after discount
        document.getElementById("total_fixed").value = totalAmount.toFixed(2);
        document.getElementById("discount_total").value = totalDiscount.toFixed(2);
        document.getElementById("total").value = (totalAmount - totalDiscount).toFixed(2);
    }

    function removeFeeRow(button) {
        // Existing removeFeeRow function remains unchanged
        $(button).closest('tr').remove();

        // Recalculate totals after removing a row
        updateTotals();
    }
</script>





 @endsection