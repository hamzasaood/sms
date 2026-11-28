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
<form method="POST"class="justify-content-center"  action="{{ route('updateteacher', $teachers->id) }}" enctype="multipart/form-data">
    @csrf
    @foreach($tch as $t)
    <div class="form-horizontal">
        <div class="form-group">
            <label for="name" class="col-sm-2 control-label">Name</label>
            <div class="col-sm-10">
                <input type="text" required name="name" class="form-control" id="name" placeholder="Enter Name" value="{{$t->name}}">
            </div>
        </div>
        <div class="form-group">
            <label for="fname" class="col-sm-2 control-label">Father's Name</label>
            <div class="col-sm-10">
                <input type="text" required name="fname" class="form-control" id="fname" placeholder="Enter Father's Name" value="{{$t->fname}}">
            </div>
        </div>

        <div class="form-group">
    <label for="class" class="col-sm-2 control-label">Gender</label>
    <div class="col-sm-10">
        <select required name="gender" class="form-control" id="class">
            <option disabled>Select Gender</option>
            <option value="Male" {{ $t->gender == 'Male' ? 'selected' : '' }}>Male</option>
            <option value="Female" {{ $t->gender == 'Female' ? 'selected' : '' }}>Female</option>
        </select>
    </div>
</div>

       
        <div class="form-group">
            <label for="cnic" class="col-sm-2 control-label">CNIC</label>
            <div class="col-sm-10">
                <input type="text" required name="cnic" class="form-control" id="cnic" placeholder="Enter CNIC" value="{{$t->cnic}}">
            </div>
        </div>
        <div class="form-group">
            <label for="address" class="col-sm-2 control-label">Address</label>
            <div class="col-sm-10">
                <input type="text" required name="address" class="form-control" id="address" placeholder="Enter Address" value="{{$t->address}}">
            </div>
        </div>
        <div class="form-group">
            <label for="cellno" class="col-sm-2 control-label">Cell No</label>
            <div class="col-sm-10">
                <input type="text" required name="cellno" class="form-control" id="cellno" placeholder="Enter Cell No" value="{{$t->cellno}}">
            </div>
        </div>
        <div class="form-group">
            <label for="city" class="col-sm-2 control-label">City</label>
            <div class="col-sm-10">
                <input type="text" required name="city" class="form-control" id="city" placeholder="Enter City" value="{{$t->city}}">
            </div>
        </div>
        <div class="form-group">
            <label for="qualification" class="col-sm-2 control-label">Qualification</label>
            <div class="col-sm-10">
                <input type="text" required name="qualification" class="form-control" id="qualification" placeholder="Enter Qualification" value="{{$t->qualification}}">
            </div>
        </div>
        <div class="form-group">
            <label for="salary" class="col-sm-2 control-label">Salary</label>
            <div class="col-sm-10">
                <input type="number" required name="salary" class="form-control" id="salary" placeholder="Enter Salary" value="{{$t->salary}}">
            </div>
        </div>


        <div class="form-group">
            <label for="subject" class="col-sm-2 control-label">Subjects</label>
            <div class="col-sm-10">
            <input type="text" required name="subject" class="form-control" id="subject" placeholder="Enter Subject" value="{{$t->subject}}">  
            </div>
        </div>

        </div>
        @endforeach

        <div class="form-group">
            <div class="col-sm-offset-2 col-sm-10">
                <button type="submit" class="btn btn-primary">Update</button>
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