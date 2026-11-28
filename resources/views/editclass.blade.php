@extends('layout.default')



@section('content')
{{-- 
<div class="col-lg-12">
<div class="white_card card_height_100 mb_30">
<div class="white_card_header">
<div class="box_header m-0">
<div class="main-title">
<h3 class="m-0">ADD Class</h3>
</div>
</div>
</div>

<form class="row g-3 align-items-center" enctype="multipart/form-data" method="POST" action="#">
		 
				@csrf
			
				
				
                    <div class>
<input required name="firstname"  class="form-control" id="formGroupExampleInput" type="text" placeholder="Class Name" />
					</div>
					
			
					
					<div class="col-12 third text-center">
                        <button class="btn btn-primary" type="submit">Save</button>
                    </div>
     
					
                  </form>


</div>
</div>
--}}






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
<h5 class="modal-title text_white">Add Class</h5>
</div>
<div class="modal-body">
<form method="POST" action="{{url('/class/update')}}">
    @csrf
<div class="">
<input type="text" required name="class" class="form-control" value="{{$class->name}}">
<input type="hidden" required name="id" class="form-control" value="{{$class->id}}">
</div>
<div class="">
<select  required name="status" class="form-control">
    
<option @if($class->status==0) selected  @endif value="0">Disable</option> 
<option @if($class->status==1) selected  @endif value="1">Active</option>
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