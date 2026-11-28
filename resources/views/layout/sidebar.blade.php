<nav class="sidebar dark_sidebar">
<div class="logo d-flex justify-content-between " style="    justify-content: center !important;
    padding: 5px !important;

">
<a class="large_logo" href="#"><img src="{!! asset('assets/logo.png') !!}" height="100"  alt></a>
<a class="small_logo" href="#"><img src="{!! asset('assets/logo.png') !!}" height="50" alt></a>
<div class="sidebar_close_icon d-lg-none">
<i class="ti-close"></i>
</div>
</div>
<ul id="sidebar_menu">
<li class>
<a class="{{ request()->is('/') ? 'active' : '' }}" href="{{url('/')}}" >
<div class="nav_icon_small">
<img src="{!! asset('assets/img/menu-icon/dashboard.svg') !!}" alt>
</div>
<div class="nav_title">
<span>Dashboard </span>
</div>
</a>

</li>


<li class>
<a class="has-arrow" href="#" aria-expanded="false">
<div class="nav_icon_small">
<img src="{!! asset('assets/img/menu-icon/4.svg') !!}" alt>
</div>
<div class="nav_title">
<span>Students </span>
</div>
</a>
<ul>
<li><a class="{{ request()->is('addstudent') ? 'active' : '' }}" href="{{url('/addstudent')}}">Admit Student</a></li>
<li><a href="{{url('/student/bulk/add')}}">Add Bulk Students</a></li>
<li><a href="{{route('students')}}">View Students</a></li>
<li><a href="{{url('/student/promote')}}">Promote Students</a></li>
<li><a href="{{url('/student/fees')}}">Student Fee PLan</a></li>

<li><a href="{{url('/student/vouchers')}}">Students Vouchers</a></li>



</ul>
</li>


<li class>
<a class="has-arrow" href="#" aria-expanded="false">
<div class="nav_icon_small">
    
<img src="{!! asset('assets/img/menu-icon/6.svg') !!}" alt>
</div>
<div class="nav_title">
<span>Attadence </span>
</div>
</a>
<ul>
<li><a href="{{url('/create_attendance')}}">Add Attadence</a></li>
<li><a href="{{url('/attendance')}}">View Attadence</a></li>

</ul>
</li>


<li class>
<a class="has-arrow" href="#" aria-expanded="false">
<div class="nav_icon_small">
    
<img src="{!! asset('assets/img/menu-icon/6.svg') !!}" alt>
</div>
<div class="nav_title">
<span>Sessions </span>
</div>
</a>
<ul>
<li><a href="{{url('/addsession')}}">Add Session</a></li>
<li><a href="{{url('/session')}}">View Sessions</a></li>

</ul>
</li>


<li class>
<a class="has-arrow" href="#" aria-expanded="false">
<div class="nav_icon_small">
    
<img src="{!! asset('assets/img/menu-icon/3.svg') !!}" alt>
</div>
<div class="nav_title">
<span>Vouchers </span>
</div>
</a>
<ul>
<li><a href="{{url('/student/paid/vouchers/')}}">Paid Vouchers</a></li>
<li><a href="{{url('/student/vouchers/all')}}">View Vouchers</a></li>

</ul>
</li>











<li class>
<a class="has-arrow" href="#" aria-expanded="false">
<div class="nav_icon_small">
    
<img src="{!! asset('assets/img/menu-icon/11.svg') !!}" alt>
</div>
<div class="nav_title">
<span>Class </span>
</div>
</a>
<ul>
<li><a href="{{url('/addclass')}}">Add Class</a></li>
<li><a href="{{url('/class')}}">View Class</a></li>

</ul>
</li>



<li class>
<a class="has-arrow" href="#" aria-expanded="false">
<div class="nav_icon_small">
    
<img src="{!! asset('assets/img/menu-icon/7.svg') !!}" alt>
</div>
<div class="nav_title">
<span>Fee </span>
</div>
</a>
<ul>
<li><a href="{{url('/addfee')}}">Add Fee</a></li>
<li><a href="{{url('/fee')}}">View Fee</a></li>


</ul>
</li>


<li class>
<a class="has-arrow" href="#" aria-expanded="false">
<div class="nav_icon_small">
    
<img src="{!! asset('assets/img/menu-icon/11.svg') !!}" alt>
</div>
<div class="nav_title">
<span>Certificate </span>
</div>
</a>
<ul>
<li><a href="{{url('/certificates')}}">Certificate</a></li>
<li><a href="{{url('/certificates/create')}}"> Create Certificate</a></li>


</ul>
</li>







<li class>
<a class="has-arrow" href="#" aria-expanded="false">
<div class="nav_icon_small">
    
<img src="{!! asset('assets/img/menu-icon/20.svg') !!}" alt>
</div>
<div class="nav_title">
<span>Reports </span>
</div>
</a>
<ul>
<li><a href="{{url('/report')}}">Fee Report</a></li>


</ul>
</li>



<li class>
<a class="has-arrow" href="#" aria-expanded="false">
<div class="nav_icon_small">
    
<img src="{!! asset('assets/img/menu-icon/5.svg') !!}" alt>
</div>
<div class="nav_title">
<span>Teachers </span>
</div>
</a>
<ul>
<li><a href="{{url('/addteacher')}}">Add Teacher</a></li>
<li><a href="{{url('/teacher')}}">View Teacher</a></li>

</ul>
</li>



<li class>
<a class="has-arrow" href="#" aria-expanded="false">
<div class="nav_icon_small">
    
<img src="{!! asset('assets/img/menu-icon/19.svg') !!}" alt>
</div>
<div class="nav_title">
<span>Accounts </span>
</div>
</a>
<ul>
<li><a href="{{url('/expenses')}}">Add Expenses</a></li>
<li><a href="{{url('/accounts')}}">Accounts</a></li>


</ul>
</li>



<li class>
<a class="has-arrow" href="#" aria-expanded="false">
<div class="nav_icon_small">
    
<img src="{!! asset('assets/img/menu-icon/10.svg') !!}" alt>
</div>
<div class="nav_title">
<span>Settings </span>
</div>
</a>
<ul>
<li><a href="{{url('/settings')}}">Settings</a></li>


</ul>
</li>


</ul>
</nav>
