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
<h5 class="modal-title text_white">Edit Fee</h5>
</div>
<div class="modal-body">
<form method="POST" action="{{url('/fee/update')}}">
    @csrf
<div class="">
<input type="text" required name="name" class="form-control" value="{{$class->name}}">
</div>

<div class="">

<input type="number" required name="amount" class="form-control" value="{{$class->amount}}">
<input type="hidden" required name="id" class="form-control" value="{{$class->id}}">

</div>



<div class="form-group">
                <select required name="type" class="form-control" id="class">
                    <option disabled selected>Select Fee Type</option>
                    
                    <option @if($class->type=='one-time') selected @endif value="one-time">One Time</option>
                    <option @if($class->type=='annually') selected @endif value="annually">Annualy</option>
                    <option @if($class->type=='monthly') selected @endif value="monthly">Monthly</option>
                    <option @if($class->type=='other') selected @endif value="other">Other</option>

                    
                </select>
            
        </div>

<div class="form-group">
                <select required name="status" class="form-control" id="class">
                    <option disabled selected>Select Status</option>
                    
                    <option @if($class->status==1) selected @endif value="1">Active</option>
                    <option @if($class->status==0) selected @endif value="0">Disabled</option>
                    
                </select>
            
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








 @endsection