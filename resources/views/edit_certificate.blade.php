@extends('layout.default')

@section('content')
<div class="main_content_iner ">
    <div class="container-fluid p-0">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="dashboard_header mb_50">
                    <div class="row">
                        <div class="col-lg-6">
                            <h2>Edit Certificate</h2>
                        </div>
                    </div>
                </div>
                <div class="white_box mb_30">
                    <div class="row justify-content-center">
                        <div class="col-lg-12">
                        <form method="POST" action="{{ route('certificates.update', $certificate->id) }}" enctype="multipart/form-data">

                                @csrf
                                @method('PUT')
                                <div class="form-horizontal">
                                    <div class="form-group">
                                        <label for="title" class="col-sm-2 control-label">Title</label>
                                        <div class="col-sm-10">
                                            <input type="text" name="title" class="form-control" id="title" value="{{ $certificate->title }}" required>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="title" class="col-sm-2 control-label">Recipient</label>
                                        <div class="col-sm-10">
                                            <input type="text" name="recipient" class="form-control" id="recipient" value="{{ $certificate->recipient }}" required>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="types" class="col-sm-2 control-label">Types</label>
                                        <div class="col-sm-10">
                                            <input type="text" name="types" class="form-control" id="types" value="{{ $certificate->types }}" required>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="description" class="col-sm-2 control-label">Description</label>
                                        <div class="col-sm-10">
                                            <textarea name="description" class="form-control" id="kt-ckeditor-1" required>{!! $certificate->description !!}</textarea>
                                        </div>
                                    </div>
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
