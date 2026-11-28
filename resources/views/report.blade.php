@extends('layout.default')

@section('content')
<style>
    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled, 
    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover, 
    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:active {
        cursor: pointer;
        color: blue!important;
        background-color: #f6f7fb!important;
        border: 0;
    }

    .dataTables_paginate {
        float: right;
    }

    .dataTables_filter {
        float: right;
    }

    @media print {
        body * {
            visibility: hidden;
        }

        table .action-column {
            display: none;
        }

        table {
            width: 100%;
        }

        .print-container, .print-container * {
            visibility: visible;
        }

        .print-container {
            position: center;
            left: 0;
            top: 0;
        }

        .dataTables_filter, .dataTables_length, .dataTables_info, .dataTables_paginate {
            display: none !important;
        }
    }

    .table-container {
        position: relative;
        overflow: visible;
    }

    .dropdown-menu {
        position: absolute;
        top: 100%;
        left: 0;
        z-index: 1000;
        display: none;
        float: left;
        min-width: 10rem;
        padding: 0.5rem 0;
        margin: 0.125rem 0 0;
        font-size: 1rem;
        color: #212529;
        text-align: left;
        list-style: none;
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid rgba(0, 0, 0, 0.125);
        border-radius: 0.25rem;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.175);
    }

    #example_filter {
        float: right !important;
    }

    #example_paginate {
        float: right !important;
    }

    #chead {
        float: right;
    }

   
</style>

<div class="container-fluid p-0">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="white_card card_height_100 mb_30">
                <div class="white_card_header">
                    @if (session()->has('message'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>{{ session('message') }}</strong>.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session()->has('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>{{ session('error') }}</strong>.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h3 style="text-align:center">School Fee Report</h3>
                    </div>
                    <div class="card-body">
 <form id="dateFilterForm" class="form-row align-items-center" method="post">
    @csrf
    <div class="row">
    <div class="form-group col-md-5">
        <label for="start_date">Start Date:</label>
        <input type="date" class="form-control" id="start_date" name="start_date" required>
    </div>
    <div class="form-group col-md-5">
        <label for="end_date">End Date:</label>
        <input type="date" class="form-control" id="end_date" name="end_date" required>
    </div>
    <div class="form-group col-md-2">
        <button type="submit" class="btn btn-primary w-100" style="margin-top: 31px;">Submit</button>
    </div>
</div>
</form>

<div class="table-responsive">
<table id="myDataTable" class="table table-striped table-bordered  dtr-inline">
    <thead>
        <tr>
            <th>Challan Number</th>
            <th>Name</th>
            <th>Class</th>
            <th>Start Date/Month</th>
            <th>End Date/Month</th>
            <th>Due Date</th>
            <th>Total</th>
            <th>Discounted Amount</th>
            <th>Due Amount</th>
            <th>Challan Status</th>
        </tr>
    </thead>
    <tfoot>
        <tr>
            <th colspan="6">Total</th>
            <th id="totalSumTotal"></th>
            <th id="totalSumDiscountedAmount"></th>
            <th id="totalSumDueAmount"></th>
        </tr>
    </tfoot>
    <tbody>
        <!-- Data will be populated by DataTables -->
    </tbody>
</table>


   </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal section remains unchanged -->
<div class="modal fade" id="customerDetailsModal" tabindex="-1" role="dialog" aria-labelledby="customerDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="justify-content: center;">
            
                

               
            </div>




<div class="modal-body" id="customerDetailsContent">
<table class="invoice-table table table-bordered ">

                            <thead class=""> 
                            <tr>                               
<th style="justify-content:center;">
<h5 class="modal-title" id="customerDetailsModalLabel"  >     
<img src="{{ asset('assets/logo.png') }}" width="100" height="100" alt="Kids Castle">
</h5></th>
<th style="text-align:center; vertical-align: middle;"><h5 class="session"> </h5></th>

<th style="text-align:center; vertical-align: middle;"><h5 class="d8"> </h5></th>

</tr>
</thead>
</table>
<!-- Customer details will be inserted here -->
                <div class="table-container print-container">
                            <table class="invoice-table table table-bordered">
                            <thead class="table-dark">
                                    <tr>
                                        <th>Student Name</th>
                                        
                                        <th>Fathers Name </th>
                                       
                                       


                                        <th>Registration ID</th>
                                        
                                        <th>Gender </th>
                                  
                                        <th>Class</th>
                                        
                                    </tr>
                                </thead>

                                <tbody>
                                    
                                        <tr>
                                            
                                            <td ><h5 class="student"> </h5></td>

                                            <td ><h5 class="father"> </h5></td>

                                            <td ><h5 class="reg_id"> </h5></td>

                                            
                                     
                                            <td ><h5 class="gender"> </h5></td>
                                

                                            <td class="class"><h5> </h5></td>

                                        </tr>
                                   
                                </tbody>

                

</table>
</div>

                <div class="table-container print-container">
                            <table class="invoice-table table table-bordered ">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Fee Name</th>
                                        
                                        
                                       
                                        <th>Fee Type</th>

                                        <th>Total Amount</th>

                                        <th>Discount</th>

                                        <th>Fee After Discount</th>

                                    </tr>
                                </thead>
                                <tbody class="old">
                                    
                                        <tr>
                                            <td class="fee"></td>
                                           
                                               

    

                                            
                                            
                                            
                                            <td class="ftype"></td>

                                            <td class="total"></td>

                                           <td class="discount "></td>

                                           <td class="feetotal "></td>
                                        </tr>


                                        <tfoot class="table-info">

                                

                                    <tr>
                                    <td colspan="2">Total</td>
                                    <td class="tamount" ></td>
                                    <td class="tdiscount" ></td>
                                    <td class="gtotal" ></td>
                                    
                                    </tr>

                                    
                               </tfoot>
                                   
                                </tbody>

                                
                            </table>
                        </div>


            </div>

            <div class="modal-footer">
    <button type="button" class="btn btn-danger" onclick="closeModal()" >Close</button>


    
      
   
</div>
        </div>
    </div>
</div>
@endsection

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    var dataTable = $('#myDataTable').DataTable({
        processing: true,
        serverSide: true,
        searching: false,
        paging : false,
        scrollX: true,
         scrollY: true,
        
        ajax: {
            url: "{{ url('get/report') }}",
            dataSrc: 'data'
        },
        columns: [
            { data: 'id', name: 'id' },
            { data: 'student_records.name', name: 'student_records.name' },
            { data: 'student_records.class.name', name: 'student_records.class.name' },
            { data: 'date_start', name: 'date_start' },
            { data: 'date_month', name: 'date_month' },
            { data: 'due_date', name: 'due_date' },
            { data: 'total', name: 'total' },
            { data: 'discount', name: 'discount' },
            { data: 'due_amount', name: 'due_amount' },
            { data: 'status', name: 'status' }
        ],
        footerCallback: function (row, data, start, end, display) {
            var api = this.api();
            
            // Calculate totals for each column
            var totalTotal = api.column(6).data().reduce(function (a, b) {
                return parseFloat(a) + parseFloat(b);
            }, 0);
            
            var totalDiscountedAmount = api.column(7).data().reduce(function (a, b) {
                return parseFloat(a) + parseFloat(b);
            }, 0);

            var totalDueAmount = api.column(8).data().reduce(function (a, b) {
                return parseFloat(a) + parseFloat(b);
            }, 0);

            // Update footer
            $(api.column(6).footer()).html(totalTotal.toFixed(2));
            $(api.column(7).footer()).html(totalDiscountedAmount.toFixed(2));
            $(api.column(8).footer()).html(totalDueAmount.toFixed(2));
        }
    });

    $('#dateFilterForm').on('submit', function(e) {
        e.preventDefault();
        var startDate = $('#start_date').val();
        var endDate = $('#end_date').val();
        dataTable.ajax.url("{{ url('date/report') }}?start_date=" + startDate + "&end_date=" + endDate).load();
    });

    $('#myDataTable tbody').on('click', 'tr', function() {
        var data = dataTable.row(this).data();
        if (data) {
            var studentid=data.id;
             //var student=data.student_records;
            //console.log(student);
      $.ajax({
    url: "{{ url('/fee/vouchers/') }}/" + studentid,
    method: 'GET',
    success: function (response) {
        // Display customer details in the modal body
        $('.old').empty();
        var sumt = 0;
        var sumd = 0;
        var sumg = 0;

        // Check if response contains data
        if (response.data && response.data.length > 0) {
            var voucher = response.data[0];
            var student = voucher.student_records;
            
            console.log(response);

            // Check if response.data.fee_voucher is defined and is an array
            if (voucher.fee_voucher && Array.isArray(voucher.fee_voucher)) {
                // Loop through each item in the array
                var feeVouchers = voucher.fee_voucher;
                console.log(feeVouchers);
                for (var i = 0; i < feeVouchers.length; i++) {
                    var feeVoucher = feeVouchers[i];
                    // Append the row to the table inside the outer loop
                    $('.old').append(`
                        <tr>
                            <td>${feeVoucher.student_fee.name}</td>
                            <td>${feeVoucher.student_fee.type}</td>
                            <td>${feeVoucher.total}</td>
                            <td>${feeVoucher.discount}</td>
                            <td>${feeVoucher.grand_total}</td>
                        </tr>
                    `);

                    sumt += parseFloat(feeVoucher.total);
                    sumd += parseFloat(feeVoucher.discount);
                    sumg += parseFloat(feeVoucher.grand_total);
                }
            }

            // Calculate sum for all items in the array
            $('.tamount').text(sumt);
            $('.gtotal').text(sumg);
            $('.tdiscount').text(sumd);

            // Display student details
            $('.student').text(student.name);
            
            // Format the created_at date
            const date = new Date(voucher.created_at);
            const formattedDate = date.toLocaleDateString('en-US', { year: 'numeric', month: 'numeric', day: 'numeric' });
            $('.d8').text('Admission Date : ' + formattedDate);

            $('.gender').text(student.gender);
            $('.reg_id').text(student.reg_id);
            $('.class').text(student.class.name);
            $('.session').text('Session : ' + student.sessiont.name);
            $('.father').text(student.fname);

            // Open the modal
            $('#customerDetailsModal').modal('show');
        } else {
            console.error("No voucher data found.");
        }
    },
    error: function (error) {
        console.log(error);
    }
});
        }
    });

    $('#myDataTable').on('change', 'input[name="sid[]"]', function() {
        selectedStudents = [];
        $('input[name="sid[]"]:checked').each(function() {
            selectedStudents.push($(this).val());
        });
        $('#selectedStudentsInput').val(selectedStudents.join(','));
    });
});


 function closeModal(){
        console.log('oakksdad');

        $('#customerDetailsModal').modal('hide');



    }
</script>
