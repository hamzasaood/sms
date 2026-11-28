@extends('layout.default')



@section('content')






<div class="main_content_iner ">
<div class="container-fluid p-0">
<div class="row justify-content-center">
<div class="col-12">
<div class="dashboard_header mb_50">
<div class="row">
<div class="col-lg-6">

</div>
<div class="col-lg-6">

</div>
</div>
</div>
</div>
<div class="col-lg-12">
<div class="white_box mb_30">
<div class="row justify-content-center">
<div class="col-lg-6">
@if (session()->has('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif
<div class="modal-content cs_modal">
<div class="modal-header justify-content-center theme_bg_1">
<h5 class="modal-title text_white">Import Studens File</h5><br>
</div>


<button class="btn btn-info" onclick="openmodal()">See File Format</button>

<div class="modal-body">
<form method="POST" action="{{url('/import/students')}}" enctype="multipart/form-data">
    @csrf
<div class="">
<input type="file" required name="file" class="form-control" >
</div>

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


<div class="modal fade" id="customerDetailsModal" tabindex="-1" role="dialog" aria-labelledby="customerDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="justify-content: center;">
            
                
<h4>File should be in this formate (csv,xlsx). Heading row should be according to the same name mentioned below</h4>

               
            </div>




<div class="modal-body" id="customerDetailsContent">
    <div class="table-responsive">
    <table class="table table-bordered">
    <thead>
        <tr>
            
            <th>serial_number</th>
            <th>name</th>
            <th>fname</th>
            <th>student_bform</th>
            <th>father_cnic</th>
            <th>address</th>
            <th>phone</th>
            <th>f_cellno</th>
            
             <th>city</th>
            <th>country</th>
            <th>state</th>
            <th>class</th>
            <th>gender</th>

            
    
    </tr>
        </thead>    
        
    </table>
    
    </div>
    
    
    </div>
    
             <div class="modal-footer">
    <button type="button" class="btn btn-danger" onclick="closeModal()" >Close</button>


    
      
   
</div>
    </div>
    </div>
    </div>


<script>

 function closeModal(){
        console.log('oakksdad');

        $('#customerDetailsModal').modal('hide');



    }
function openmodal(){
    
    
    $('#customerDetailsModal').modal('show');
}

</script>


 @endsection