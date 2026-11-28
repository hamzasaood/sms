@extends('layout.default')

@section('content')

<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">



 
 <div class="container-fluid p-0">
    <div class="card">
<div class="card-header">  
                  <h3 style="text-align:center"> Settings</h3>
                   
</div>
    <div class="card-body">
    <form action="{{ url('/update/settings') }}" method="POST" enctype="multipart/form-data">

        @csrf
        <div class="form-group">
            <label for="customer">User:</label>
            <input type="text" id="customer" class="form-control" name="name" value="{{$user->name}}">
        </div>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="text" id="email" class="form-control" name="email" value="{{$user->email}}">
        </div>
        <div class="form-group">
            <label for="contact">Change Pass:</label>
            <input type="password" id="contact" class="form-control" name="password" value="">
        </div>
        <div class="form-group">
            <label for="adress">School Name:</label>
            <input type="text" id="adress" class="form-control" name="school_name" value="{{$user->school_name}}">
        </div>
        
        <div class="form-group">
    <label for="adress">School Logo:</label>
    @if($user->image)
        <img src="{{ asset('public/students/' . $user->image) }}" alt="School Image" height="60" width="60">
    @endif
    <input type="file" id="adress" class="form-control" name="image" >
</div>


        
        
        <button type="submit" class="btn btn-primary" >Save</button>
    </form>
    </div>
</div>
</div>

@endsection
