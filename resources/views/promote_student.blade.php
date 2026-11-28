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
<h5 class="modal-title text_white">Promote Students</h5>
</div>
<div class="modal-body">
<form method="POST"class="justify-content-center" action="{{ url('/student/promote/save') }}" enctype="multipart/form-data">
    @csrf
    <div class="form-horizontal">
      
        <div class="form-group">
            <label for="class" class="col-sm-2 control-label">From Class</label>
            <div class="col-sm-10">
                <select required name="from" class="form-control" id="class" >
                    <option disabled selected>Select Class</option>
                    @foreach($class as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>


        <div class="form-group">
            <label for="class" class="col-sm-2 control-label">To Class</label>
            <div class="col-sm-10">
            <select required name="to" class="form-control" id="class" >
                    <option disabled selected>Select Class</option>
                    @foreach($class as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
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