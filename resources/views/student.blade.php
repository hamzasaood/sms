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


</div>
</div>
</div>
<div class="white_card_body">
<div class="QA_section">
<div class="white_box_tittle list_header">
<h4>Students</h4>
<div class="box_right d-flex lms_block">
<div class="serach_field_2">

</div>
<div class="add_button ms-2">
<a href="{{url('/addstudent')}}" data-toggle="modal" data-target="#addcategory" class="btn_1">Add New</a>

</div>
<div class="add_button ms-2">
<a href="{{ route('student.cards') }}" class="btn_1">Student Card</a>
</div>
<div class="add_button ms-2">
<button id="printButton" onclick="printTable()" class="btn_1">Print</button>
</div>
</div>
</div>
<div class="table-container print-container">
<table id="myDataTable" class="table  no-footer dtr-inline " width="100">
    <thead>
        <tr>
            <th>Registration ID</th>
            <th>Serial Number</th>
            <th>Name</th>
            <th>Class</th>
            <th>Father/Guardian</th>
            <th>Father/Guard Cell No</th>
            <th>Gender</th>
            <th class="action-column">Action</th>
        </tr>
    </thead>
    <tbody>
        
    </tbody>
    
</table>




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





@endsection
<script src="https://code.jquery.com/jquery-3.6.0.min.js" ></script>

<script>

$(document).ready(function() {
  
    
  



  $('#myDataTable').DataTable({
              processing: true,
              serverSide: true,
              paging: true,
              searching: true,
              ajax: "{{ url('students/view') }}",
              columns: [
              { data: 'reg_id', name: 'reg_id', orderable: false, searchable: true},
              /*{ data: 'photo', name: 'photo', render: function (data, type, full, meta) {
                  return '<img src="{{ asset('students') }}/' + data + '" height="40" width="40" alt="No Image" >';
              } },
              */
              { data: 'serial_number', name: 'serial_number' , orderable: true, searchable: true },
              { data: 'name', name: 'name' , orderable: true, searchable: true },
              { data: 'class.name', name: 'class.name', orderable: true, searchable: true},
              { data: 'fname', name: 'fname' },
              { data: 'f_cellno', name: 'f_cellno' },
              { data: 'gender', name: 'gender' ,orderable: true, searchable: true},
              
              { data: 'action', name: 'Action', orderable: false, searchable: false },
          ]
          });


          




         




});
</script>