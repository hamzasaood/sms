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
<div class="col-lg-12">
@if (session()->has('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif
<div class="modal-content cs_modal">
<div class="modal-header justify-content-center theme_bg_1">
<h5 class="modal-title text_white">Add Teacher</h5>
</div>
<div class="modal-body">
<form method="POST"class="justify-content-center" action="{{ url('/teacher/store') }}" enctype="multipart/form-data">
    @csrf
    <div class="form-horizontal">
        <div class="form-group">
            <label for="name" class="col-sm-2 control-label">Name</label>
            <div class="col-sm-10">
                <input type="text" required name="name" class="form-control" id="name" placeholder="Enter Name">
            </div>
        </div>
        <div class="form-group">
            <label for="fname" class="col-sm-2 control-label">Father's Name</label>
            <div class="col-sm-10">
                <input type="text" required name="fname" class="form-control" id="fname" placeholder="Enter Father's Name">
            </div>
        </div>

        <div class="form-group">
            <label for="class" class="col-sm-2 control-label">Gender</label>
            <div class="col-sm-10">
                <select required name="gender" class="form-control" id="class">
                    <option disabled selected>Select Gender</option>
                    
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    
                </select>
            </div>
        </div>
       
        <div class="form-group">
            <label for="cnic" class="col-sm-2 control-label">CNIC</label>
            <div class="col-sm-10">
                <input type="text" required name="cnic" class="form-control" id="cnic" placeholder="Enter CNIC">
            </div>
        </div>
        <div class="form-group">
            <label for="address" class="col-sm-2 control-label">Address</label>
            <div class="col-sm-10">
                <input type="text" required name="address" class="form-control" id="address" placeholder="Enter Address">
            </div>
        </div>
        <div class="form-group">
            <label for="cellno" class="col-sm-2 control-label">Cell No</label>
            <div class="col-sm-10">
                <input type="text" required name="cellno" class="form-control" id="cellno" placeholder="Enter Cell No">
            </div>
        </div>
        <div class="form-group">
            <label for="city" class="col-sm-2 control-label">City</label>
            <div class="col-sm-10">
                <input type="text" required name="city" class="form-control" id="city" placeholder="Enter City">
            </div>
        </div>
        <div class="form-group">
            <label for="qualification" class="col-sm-2 control-label">Qualification</label>
            <div class="col-sm-10">
                <input type="text" required name="qualification" class="form-control" id="qualification" placeholder="Enter Qualification">
            </div>
        </div>
        <div class="form-group">
            <label for="salary" class="col-sm-2 control-label">Salary</label>
            <div class="col-sm-10">
                <input type="number" required name="salary" class="form-control" id="salary" placeholder="Enter Salary">
            </div>
        </div>


        <div class="form-group">
            <label for="subject" class="col-sm-2 control-label">Subjects</label>
            <div class="col-sm-10">
            <input type="text" required name="subject" class="form-control" id="subject" placeholder="Enter Subject">  
            </div>
        </div>

        
        
       {{-- <div class="form-group">
            <label for="photo" class="col-sm-2 control-label">Photo</label>
            <div class="col-sm-10">
                <input type="file" required name="photo" class="form-control" id="photo" placeholder="Enter Photo">
            </div>--}}
        </div>
        <div class="form-group">
            <div class="col-sm-offset-2 col-sm-10">
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
        </div>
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
 @endsection