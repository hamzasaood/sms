@extends('layout.default')



@section('content')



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
<h4>Fees</h4>
<div class="box_right d-flex lms_block">

</div>
<div class="add_button ms-2">
<a href="{{url('/addfee')}}" data-toggle="modal" data-target="#addcategory" class="btn_1">Add New</a>
</div>
</div>
</div>
<div class="QA_table mb_30">

<div id="DataTables_Table_0_wrapper" class="dataTables_wrapper no-footer">
    <table search="true" class="table lms_table_active dataTable no-footer dtr-inline" id="DataTables_Table_0" role="grid" aria-describedby="DataTables_Table_0_info" style="width: 886px;">
<thead>
<tr role="row">
    <th scope="col" class="sorting_asc" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 92.3333px;" aria-sort="ascending" aria-label="title: activate to sort column descending">Name </th>
    <th scope="col" class="sorting_asc" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 92.3333px;" aria-sort="ascending" aria-label="title: activate to sort column descending">Amount </th>
    <th scope="col" class="sorting" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 122px;" aria-label="Category: activate to sort column ascending">Type</th>

    <th scope="col" class="sorting" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 122px;" aria-label="Category: activate to sort column ascending">Status</th>
    
    <th scope="col" class="sorting" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 116px;" aria-label="Teacher: activate to sort column ascending">Action</th>
   
    </tr>
</thead>
<tbody>

@foreach($class as $c)
<tr role="row" class="odd">

<td>{{$c->name}} </td>

<td>{{$c->amount}} </td>

<td>{{$c->type}} </td>
@if($c->status==1)

    


<td><a href="#" class="btn btn-success">Active</a></td>
@else
<td><a href="#" class="btn btn-danger">Disabled</a></td>


@endif

<td><a href="{{ route('editfee', ['id' => $c->id]) }}" class="btn btn-primary"><i class="ti-pencil-alt"></i></a>
<a href="{{ route('deletefee', ['id' => $c->id]) }}" class="btn btn-danger delete-button " data-confirm="Are you sure you want to delete this record?"><i class="ti-trash"></i></a>
</td>
</tr>
@endforeach

</tbody>
</table>

</div>
</div>
</div>
</div>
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
</script>



</div>
</div>
</div>

</div>



@endsection