@extends('layout.default')



@section('content')


<!-- Include DataTables CSS and JavaScript -->


<style>
    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled, .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover, .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:active {
    cursor: pointer;
    color: blue!important;
    background-color:#f6f7fb!important;
    border: 0;
}

.dataTables_paginate {
float:right;
}
.dataTables_filter{

    float:right;
}

    @media print {
        body * {
            visibility: hidden;
        }
        table .action-column {
    display: none;
}


table{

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
        .dataTables_filter,.dataTables_length,.dataTables_info,
    .dataTables_paginate {
        display: none !important;
    }
    }

   /* CSS to position the dropdown outside the table container */
.table-container {
    position: relative; /* Ensure the container is a positioning context */
    overflow: visible; /* Allow content to overflow the container */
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






                            </style>
<div class="container-fluid p-0">
<div class="row justify-content-center">

<div class="col-lg-12">


<div class="white_card card_height_100 mb_30">
<div class="white_card_header">
@if (session()->has('message'))

<div class="alert alert-success alert-dismissible fade show" role="alert">
<strong>{{ session('message') }}</strong> .
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
    
@endif


@if (session()->has('error'))

<div class="alert alert-danger alert-dismissible fade show" role="alert">
<strong>{{ session('error') }}</strong> .
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
    
@endif
<div class="box_header m-0">
<div class="main-title">
<h4>Vouchers</h4>

</div>
</div>
</div>
<div class="white_card_body">
<div class="QA_section">
<div class="white_box_tittle list_header">

<div class="box_right d-flex lms_block">
<div class="serach_field_2">

</div>


</div>
</div>
<form method="GET" action="{{url('/student/vouchers/print')}}">
    @csrf


    <div class="form-group">
<button id="printButton" type="submit"  target="_blank" class="btn_1">Generate Vouchers</button>
</div>
    
   



                <input type="hidden" id="student_id"  name="std_id[]" value="" >

        


</div>



<div class="table-container print-container">
<table id="myDataTable" class="table  no-footer dtr-inline " width="100">
    <thead>
        <tr>
            <th><input type="checkbox" id="performActionButton" name="id[]" />Select ALL</th>
            
            <th>Challan Number</th>
            <th>Name</th>
            <th>Class</th>
            <th>Start Date/Month</th>

            <th>End Date/Month</th>
            <th>Due Date</th>
            
            <th>Total</th>
            <th>Discounted Amount</th>
            <th>Due Amount</th>
            <th class="action-column">Action</th>
        </tr>
    </thead>
    <tbody>
        
    </tbody>
    
</table>


</form>

</div>

    </div>
    
    </div>
</div>

</div>

<!-- Include jQuery 

<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>



-->



<script>
    
   

   function printTable() {
    // Destroy the existing DataTable instance if it exists
    
    // Trigger the print dialog
    window.print();

    // Destroy the DataTable to revert any changes made for printing
   // dataTable.destroy();
}








        

</script>





</div>
</div>
</div>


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
    <button type="button" class="btn btn-primary" onclick="printCustomerDetails()">Print</button>


    
      
   
</div>
        </div>
    </div>
</div>
<script>
function printCustomerDetails() {
        // Clone the modal content
        var printableContent = $('#customerDetailsContent').clone();

        // Remove any buttons or interactive elements from the cloned content
        printableContent.find('.btn').remove();

        // Create a new window and append the printable content
        var printWindow = window.open('', '_blank');
        printWindow.document.write('<html><head><title>Student Fee Voucher </title>');
        printWindow.document.write('<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">');
        printWindow.document.write('<style>body { margin: 0; }</style>'); // Remove default margin
        printWindow.document.write('</head><body>');
        printWindow.document.write('<div class="modal-content">' + printableContent.html() + '</div>');
        printWindow.document.write('</body></html>');
        printWindow.document.close();

        // Ensure the styles are applied by waiting for the new window to load
        printWindow.onload = function () {
            // Trigger the print function in the new window
            printWindow.print();
            // Close the window after printing
            printWindow.close();
        };
    }

    function closeModal(){
        console.log('oakksdad');

        $('#customerDetailsModal').modal('hide');



    }
</script>


@endsection
<script src="https://code.jquery.com/jquery-3.6.0.min.js" ></script>

<script>

$(document).ready(function() {
  

    var selectedStudents = [];

    var dataTable = $('#myDataTable').DataTable({
        processing: true,
        serverSide: true,
        paging: false,
        searching: true,
        scrollX: true,
         scrollY: true,
        ajax: "{{ url('students/vouchers/new/ajax') }}",
        columns: [
            
            { data: 'checkboxstudents', name: 'checkboxstudents', render: function (data, type, full, meta) {
                  return '<input type="checkbox" name="sid[]" value="' + data + '" />';
              },
              orderable : false, searchable:false
               },
            
            // Add checkbox column
            { data: 'id', name:'id' ,class:'name' , orderable: true, searchable: true },

            { data: 'student_records.name', name:'student_records.name' ,class:'name' , orderable: true, searchable: true },
            { data: 'student_records.class.name', class:'name', name: 'student_records.class.name', orderable: true, searchable: true },
            { data: 'date_start', name: 'start_date' , class:'name' },

            { data: 'date_month', class:'name', name: 'date_month', orderable: true, searchable: true },

            { data: 'due_date', class:'name', name: 'due_date' },
            { data: 'total', class:'name', name: 'grand_total' ,orderable: true, searchable: true },

            { data: 'discount', class:'name', name: 'discount' ,orderable: true, searchable: true },
            { data: 'due_amount', class:'name', name: 'due_amount' ,orderable: true, searchable: true },

            { data: 'action', name: 'Action', orderable: false, searchable: false },
        ]

    });

    $('#myDataTable tbody').on('change', 'input[type="checkbox"]', function () {
    var rowData = dataTable.row($(this).closest('tr')).data();
    var studentId = rowData.id.toString();  // Ensure studentId is a string

    console.log(studentId);

    if ($(this).prop('checked')) {
        // Check if the student is already in the array
        if (!selectedStudents.includes(studentId)) {
            // Add the selected student to the array
            selectedStudents.push(studentId);
            console.log(selectedStudents);
        }
    } else {
        // Remove the unselected student from the array
        selectedStudents = selectedStudents.filter(id => id !== studentId);
    }

    // Update the hidden input with the JSON string
    $('#student_id').val(selectedStudents.join(','));
});

$('#performActionButton').on('change', function (e) {
    e.preventDefault();

    var selectedStudents = [];

    if ($(this).prop('checked')) {
        // Iterate over all checkboxes in the table body
        $('#myDataTable tbody input[type="checkbox"]').each(function () {
            // Check if the student is already in the array
            var exists = selectedStudents.some(student => student.student_id === $(this).val());

            if (!exists) {
                $('#myDataTable tbody input[type="checkbox"]').prop('checked', true);
                // If the checkbox is checked and the student is not in the array, add it
                selectedStudents.push(
                     $(this).val()
                );
            }
        });
    } else {
        // Uncheck all checkboxes and clear the array
        $('#myDataTable tbody input[type="checkbox"]').prop('checked', false);
        $('#student_id').val('');
    }

    // Update the value of the hidden input field
    //var productsJson = JSON.stringify(selectedStudents);
    $('#student_id').val(selectedStudents);
    console.log(selectedStudents);
});


          


          $('#myDataTable tbody').on('click', '.name', function () {
    var rowData = dataTable.row($(this).closest('tr')).data();
    var customerId = rowData.id;

   // $('#edi').attr('href', '{{url('invoice/edit-status')}}/' + customerId);
   
    // Open the modal using the customer ID
    $.ajax({
    url: "{{ url('/fee/vouchers/') }}/" + customerId,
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

});









         




});
</script>