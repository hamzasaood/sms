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
<h5 class="modal-title text_white">Add Student</h5>
</div>
<div class="modal-body">
<form method="POST"class="justify-content-center" action="{{ url('/student/save') }}" enctype="multipart/form-data">
    @csrf
    <div class="form-horizontal">
        
         <div class="form-group">
            <label for="serial_number" class="col-sm-2 control-label">Serial Number</label>
            <div class="col-sm-10">
                <input type="text" required name="serial_number" class="form-control" id="serial_number" placeholder="Enter Serial Number">
            </div>
        </div>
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
            <label for="student_bform" class="col-sm-2 control-label">Student B-Form</label>
            <div class="col-sm-10">
                <input type="text" required name="student_bform" class="form-control" id="student_bform" placeholder="Enter Student B-Form">
            </div>
        </div>
        <div class="form-group">
            <label for="fcnic" class="col-sm-2 control-label">Father's CNIC</label>
            <div class="col-sm-10">
                <input type="text" required name="fcnic" class="form-control" id="fcnic" placeholder="Enter Father's CNIC">
            </div>
        </div>
        <div class="form-group">
            <label for="address" class="col-sm-2 control-label">Address</label>
            <div class="col-sm-10">
                <input type="text" required name="address" class="form-control" id="address" placeholder="Enter Address">
            </div>
        </div>
        <div class="form-group">
            <label for="phone" class="col-sm-2 control-label">Phone</label>
            <div class="col-sm-10">
                <input type="text" required name="phone" class="form-control" id="phone" placeholder="Enter Phone">
            </div>
        </div>
        <div class="form-group">
            <label for="f_cellno" class="col-sm-2 control-label">Father's Cell No</label>
            <div class="col-sm-10">
                <input type="text" required name="f_cellno" class="form-control" id="f_cellno" placeholder="Enter Father's Cell No">
            </div>
        </div>
        <div class="form-group">
            <label for="city" class="col-sm-2 control-label">City</label>
            <div class="col-sm-10">
                <input type="text" required name="city" class="form-control" id="city" placeholder="Enter City">
            </div>
        </div>
        <div class="form-group">
            <label for="country" class="col-sm-2 control-label">Country</label>
            <div class="col-sm-10">
                <input type="text" required name="country" class="form-control" id="country" placeholder="Enter Country">
            </div>
        </div>
        <div class="form-group">
            <label for="state" class="col-sm-2 control-label">State</label>
            <div class="col-sm-10">
                <input type="text" required name="state" class="form-control" id="state" placeholder="Enter State">
            </div>
        </div>


        <div class="form-group">
            <label for="class" class="col-sm-2 control-label">Class</label>
            <div class="col-sm-10">
                <select required name="class" class="form-control" id="class">
                    <option disabled selected>Select Class</option>
                    @foreach($class as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="class" class="col-sm-2 control-label">Class</label>
            <div class="col-sm-10">
                <select required name="sessiont_id" class="form-control" id="class">
                    <option disabled selected>Select Session</option>
                    @foreach($session as $s)
                    <option value="{{ $s->id }}">{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        
        <div class="form-group">
            <label for="photo" class="col-sm-2 control-label">Photo</label>
            <div class="col-sm-10">
                <input type="file" required name="photo" class="form-control" id="photo" placeholder="Enter Photo">
            </div>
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