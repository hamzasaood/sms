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
<h4>Certificates</h4>
<div class="box_right d-flex lms_block">
<div class="serach_field_2">
<div class="search_inner">
<form active="#">
<div class="search_field">
<input type="text" placeholder="Search content here...">
</div>
<button type="submit"> <i class="ti-search"></i> </button>
</form>
</div>
</div>
<div class="add_button ms-2">
<a href="{{ url('certificates/create') }}" data-toggle="modal" data-target="#addcategory" class="btn_1">Add New</a>
</div>
</div>
</div>
<div class="QA_table mb_30">

<div id="DataTables_Table_0_wrapper" class="dataTables_wrapper no-footer">
    <div class="table-responsive">
    <table search="true" class="table lms_table_active dataTable no-footer dtr-inline" id="DataTables_Table_0" role="grid" aria-describedby="DataTables_Table_0_info" style="width: 886px;">
<thead>
<tr role="row">
    <th scope="col" class="sorting_asc" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 92.3333px;" aria-sort="ascending" aria-label="title: activate to sort column descending">Title </th>
    <th scope="col" class="sorting" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 122px;" aria-label="Category: activate to sort column ascending">Recipient Name</th>
    
      <th scope="col" class="sorting_asc" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 92.3333px;" aria-sort="ascending" aria-label="title: activate to sort column descending">Type </th>
    <th scope="col" class="sorting" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 122px;" aria-label="Category: activate to sort column ascending">Description</th>
    <th scope="col" class="sorting" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" style="width: 116px;" aria-label="Teacher: activate to sort column ascending">Action</th>
   
    </tr>
</thead>
<tbody>

@foreach($certificates as $certificate)
                                        <tr role="row" class="odd">
                                            <td>{{ $certificate->title }}</td>
                                            <td>{{ $certificate->recipient }}</td>
                                            <td>{{ $certificate->types }}</td>
                                            <td>{!!Str::limit($certificate->description,30,'...')!!}</td>
                                            <td>
                                            <div class="dropdown">
    <button class="btn btn-secondary dropdown-toggle" type="button" id="actionDropdown_{{ $certificate->id }}" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <i class="fas fa-ellipsis-h"></i>
    </button>
    <div class="dropdown-menu" aria-labelledby="actionDropdown_{{ $certificate->id }}">
        <a class="dropdown-item" href="{{ url('/view_certificate' ,$certificate->id) }}"><i class="fas fa-eye"></i> View</a>
                <a class="dropdown-item" href="{{ route('certificates.edit', $certificate->id) }}"><i class="fas fa-edit"></i> Edit</a>

        <a class="dropdown-item delete-button" data-confirm="Are you sure you want to delete this record?" href="{{ route('certificates.destroy', $certificate->id) }}"><i class="fas fa-trash"></i> Delete</a>



        
    </div>
</div>
                                                
                                         
                                         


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
</div>





@endsection