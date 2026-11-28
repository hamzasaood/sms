@extends('layout.default')



@section('content')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Include DataTables CSS and JavaScript -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<style>
    @media print {
        body * {
            visibility: hidden;
        }
        .print-container, .print-container * {
            visibility: visible;
        }
        .print-container {
            position: center;
            left: 0;
            top: 0;
        }
    }
</style>

<style>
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
<div class="box_header m-0">
<div class="main-title">


</div>
</div>
</div>
<div class="white_card_body">
<div class="QA_section">
<div class="white_box_tittle list_header">
<h4>Student Details </h4>
<div class="box_right d-flex lms_block">
<div class="serach_field_2">
<div class="search_inner">

</div>
</div>
<div class="add_button ms-2">


</div>
</div>
</div>
<div class="table-container">
<div class="print-container">
<table class="table table-bordered" width="100">
    <tbody>
        @foreach($student as $c)
        <tr>
            <td><strong>Registration ID</strong></td>
            <td>{{ $c->reg_id }}</td>
        </tr>
        <tr>
            <td><strong>Photo</strong></td>
            <td><img src="{{asset('students/'.$c->photo)}}" height="40" width="50" alt=""></td>
        </tr>
        <tr>
            <td><strong>Name</strong></td>
            <td>{{ $c->name }}</td>
        </tr>
        <tr>
            <td><strong>Class</strong></td>
            <td>{{ $c->class->name }}</td>
        </tr>
        <tr>
            <td><strong>Father/Guardian</strong></td>
            <td>{{ $c->fname }}</td>
        </tr>
        <tr>
            <td><strong>Father/Guard Cell No</strong></td>
            <td>{{ $c->f_cellno }}</td>
        </tr>
        <tr>
            <td><strong>Gender</strong></td>
            <td>{{ $c->gender }}</td>
        </tr>
        <tr>
            <td><strong>Student B-Form</strong></td>
            <td>{{ $c->student_bform }}</td>
        </tr>
        <tr>
            <td><strong>Father/Guardian Cnic</strong></td>
            <td>{{ $c->father_cnic }}</td>
        </tr>
        <tr>
            <td><strong>Address</strong></td>
            <td>{{ $c->address }}</td>
        </tr>
        <tr>
            <td><strong>Phone Number</strong></td>
            <td>{{ $c->phone }}</td>
        </tr>
        <tr>
            <td><strong>City</strong></td>
            <td>{{ $c->city }}</td>
        </tr>
        <tr>
            <td><strong>State/Province</strong></td>
            <td>{{ $c->state }}</td>
        </tr>
        <tr>
            <td><strong>Country</strong></td>
            <td>{{ $c->country }}</td>
        </tr>
        
        <tr>
            <td><strong>Session</strong></td>
            <td>
            @if(isset($c->sessiont->name))    
            {{ $c->sessiont->name }}
        
        @else
        No Session Selected
        @endif
        </td>

        </tr>

        <tr>
            <td><strong>Admission Date</strong></td>
            <td>{{ date('d/m/y',$c->created_at->timestamp) }}</td>
        </tr>
      
        @endforeach
    </tbody>
</table>





<table search="true" class="table table-bordered table-info" id="" role="grid" aria-describedby="DataTables_Table_0_info" style="width: 100%">
<thead>
<tr role="row" class="table-dark">
    <th >Fee Name </th>
    <th >Fee Type </th>
    <th>Total Amount</th>

    <th >Discount </th>
    <th >Fee After Discount</th>
    

    
    
   
    </tr>
</thead>
<tbody>
@php
$sumtotal=0;
$distotal=0;
$gtotal=0;
@endphp


@foreach($student as $students)
@foreach($students->feePlans as $f)
<tr role="row" class="odd">
<td>{{$f->fee->name}} </td>
<td>{{$f->fee->type}} </td>
<td>{{$f->total}} </td>

@php
$sumtotal=$sumtotal+$f->total;
$distotal=$distotal+$f->discount;
$gtotal=$gtotal+$f->grand_total;
@endphp

<td>{{$f->discount}} </td>

<td>{{$f->grand_total}} </td>


@endforeach
@endforeach



</tr>
<tr class="table-danger">
<th colspan="2" style="text-align:center">Total</th>
<th>{{$sumtotal}} </th>

<th>{{$distotal}} </th>

<th>{{$gtotal}} </th>


</tr>

</tbody>
</table>

</div>

    </div>
    </div>
</div>


</div>
<!-- Include jQuery -->

<script>
    
    document.addEventListener('DOMContentLoaded', function () {
        var deleteButtons = document.querySelectorAll('.delete-button');

        deleteButtons.forEach(function (button) {
            button.addEventListener('click', function (event) {
                var confirmed = confirm(this.getAttribute('data-confirm'));

                if (!confirmed) {
                    event.preventDefault();
                }
            });
        });
    });

  
    function printTable() {
        // Open the print dialog
        window.print();
    }




    $(document).ready(function() {
            $('#myDataTable').DataTable({
                // DataTables options and customization can be added here
                "paging": true,
                "searching": true,
                "scrollX": false,
                "scrollY": true,
                "order": [], // Disable initial sorting
                "language": {
                    "search": "Search records:" // Customize the search box placeholder text
                }
                // Add more options as needed
            });
        });

</script>





</div>
</div>
</div>





@endsection