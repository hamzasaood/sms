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
<h5 class="modal-title text_white">Create  Certificate</h5>
</div>
<div class="modal-body">
<form method="POST" action="{{ route('certificates.store') }}" enctype="multipart/form-data">

    @csrf
    <div class="form-horizontal">
        <div class="form-group">
            <label for="name" class="col-sm-2 control-label">Title</label>
            <div class="col-sm-10">
                <input type="text" required name="title" class="form-control" id="title" placeholder="Enter Title">
            </div>
        </div>
        <div class="form-group">
            <label for="name" class="col-sm-2 control-label">Recipient Name</label>
            <div class="col-sm-10">
                <input type="text" required name="recipient" class="form-control" id="recipient" placeholder="Enter Recipient">
            </div>
        </div>
        <div class="form-group">
            <label for="fname" class="col-sm-2 control-label">Type</label>
            <div class="col-sm-10">
                <input type="text" required name="types" class="form-control" id="types" placeholder="Enter Certificate type">
            </div>
        </div>

        
       
        <div class="form-group">
            <label for="student_bform" class="col-sm-2 control-label">Description</label>
            <div class="col-sm-10">
                

            <textarea name="description" class="form-control" id="kt-ckeditor-1"></textarea>
            </div>
        </div>
       
   
        
        <div class="form-group">
            <div class="col-sm-offset-2 col-sm-10">
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
        </div>
    </div>


</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<script src="{!! asset('assets/js/jquery1-3.4.1.min.js') !!}"></script>


<script src="{!! asset('assets/vendors/text_editor/summernote-bs4.js') !!}"></script>
<script src="{!! asset('assets/js/ckeditor-classic.js') !!}"></script>



<!-- CKEditor CDN -->
<script>

        var Ckeditor = function () {
        // Private functions
        var demos = function () {
            ClassicEditor
                .create( document.querySelector( '#kt-ckeditor-1' ) )
                .then( editor => {
                    console.log( editor );
                } )
                .catch( error => {
                    console.error( error );
                } );
        }
    
        return {
            // public functions
            init: function() {
                demos();
            }
        };
    }();
    
    // Initialization
    $(document).ready(function() {
        Ckeditor.init();
    });
</script>



@endsection