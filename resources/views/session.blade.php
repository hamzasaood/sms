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
<h4>Sessions</h4>
<div class="box_right d-flex lms_block">
<div class="serach_field_2">
<div class="search_inner">

</div>
</div>
<div class="add_button ms-2">
<a href="{{url('/addsession')}}" data-toggle="modal" data-target="#addcategory" class="btn_1">Create Session</a>
</div>
</div>
</div>
<div class="QA_table mb_30">

<div id="DataTables_Table_0_wrapper" class="dataTables_wrapper no-footer">
    <table search="true" class="table lms_table_active dataTable no-footer dtr-inline" id="DataTables_Table_0" role="grid" aria-describedby="DataTables_Table_0_info" style="width: 886px;">
<thead>
<tr role="row">
    <th scope="col" class="sorting_asc" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 92.3333px;" aria-sort="ascending" aria-label="title: activate to sort column descending">Name</th>
    <th scope="col" class="sorting" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 122px;" aria-label="Category: activate to sort column ascending">Created at</th>
    <th scope="col" class="sorting" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 122px;" aria-label="Category: activate to sort column ascending">Updated at</th>

    <th scope="col" class="sorting" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 116px;" aria-label="Teacher: activate to sort column ascending">Action</th>
   
    </tr>
</thead>
<tbody>

@foreach($class as $c)
<tr role="row" class="odd">

<td>{{$c->name}} </td>

<td>{{date($c->created_at)}} </td>

<td>{{date($c->updated_at)}} </td>

<td><a href="{{ route('editsession', ['id' => $c->id]) }}" class="btn btn-primary"><i class="ti-pencil-alt"></i></a>
<a href="{{ route('deletesession', ['id' => $c->id]) }}" class="btn btn-danger delete-button " data-confirm="Are you sure you want to delete this record?"><i class="ti-trash"></i></a>
</td>
</tr>
@endforeach

</tbody>
</table>

</div>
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





@endsection