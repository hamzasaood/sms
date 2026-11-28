@extends('layout.default')



@section('content')
<style>
#myDataTable_filter{
    float:right;
    padding-bottom: 12px;

}
#myDataTable_paginate{
    float:right;
    cursor: pointer;


}
</style>
<div class="container-fluid p-0 ">

<div class="row">
<div class="col-12">
<div class="page_title_box d-flex flex-wrap align-items-center justify-content-between">
<div class="page_title_left d-flex align-items-center">
<h3 class="f_s_25 f_w_700 dark_text mr_30">Dashboard</h3>
</div>
</div>
</div>
</div>

<div class="row">
    <div class="col-xl-8">
        <div class="white_card mb_30 card_height_100">
            <div class="white_card_header">
                <div class="row align-items-center justify-content-between flex-wrap">
                    <div class="col-lg-4">
                        <div class="main-title">
                            <h3 class="m-0">Accounts Details</h3>
                        </div>
                    </div>
                    
                </div>
            </div>
            <div class="white_card_body">
                <!-- Graph Container -->
                <div id="management_bar">
                    <canvas id="accountChart" width="400" height="300"></canvas>
                </div>
            </div>
    </div>  
</div>

<div class="col-xl-4 ">
<div class="white_card card_height_100 mb_30 user_crm_wrapper">
<div class="row">
<div class="col-lg-6">
<div class="single_crm">
<div class="crm_head d-flex align-items-center justify-content-between">
<div class="thumb">
<img src="img/crm/businessman.svg" alt>
</div>
<i class="fas fa-ellipsis-h f_s_11 white_text"></i>
</div>
<div class="crm_body">
<h4>Students</h4>
<div class="student-count">
            <h2> {{ $studentCount }}</h2>
        </div>

</div>
</div>
</div>
<div class="col-lg-6">
<div class="single_crm ">
<div class="crm_head crm_bg_1 d-flex align-items-center justify-content-between">
<div class="thumb">
<img src="img/crm/customer.svg" alt>
</div>
<i class="fas fa-ellipsis-h f_s_11 white_text"></i>
</div>
<div class="crm_body">
<h4>Teachers</h4>
<div class="teacher-count">
            <h2> {{ $teacherCount }}</h2>
        </div>
</div>
</div>
</div>
<div class="col-lg-6">
<div class="single_crm">
<div class="crm_head crm_bg_2 d-flex align-items-center justify-content-between">
<div class="thumb">
<img src="img/crm/infographic.svg" alt>
</div>
<i class="fas fa-ellipsis-h f_s_11 white_text"></i>
</div>
<div class="crm_body">
<h4>Paid Vouchers</h4>
<div class="status">
                <h2>{{ $paidVoucherCount }}</h2>
            </div>
</div>
</div>
</div>
<div class="col-lg-6">
<div class="single_crm">
<div class="crm_head crm_bg_3 d-flex align-items-center justify-content-between">
<div class="thumb">
<img src="img/crm/sqr.svg" alt>
</div>
<i class="fas fa-ellipsis-h f_s_11 white_text"></i>
</div>
<div class="crm_body">
<h4>Unpaid Vouchers</h4>
<div class="status">
                <h2>{{ $unpaidVoucherCount }}</h2>
 </div>
</div>
</div>
</div>
</div>




<div class="white_card mb_30 card_height_80">
            <div class="white_card_header">
                <div class="row align-items-center justify-content-between flex-wrap">
                    <div class="col-lg-4">
                        <div class="main-title">
                            <h3 class="m-0">Students</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="white_card_body">
                <div id="custom_management_bar" style="position: relative;">
                    <!-- Adjust the canvas size to be responsive -->
                    <canvas id="customChart" style="max-width: 100%; height: 150px; display: block; box-sizing: border-box; width: 230px;" width="345" height="225"></canvas>
                </div>
            </div>
        </div>




</div>
</div>







<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('accountChart').getContext('2d');
    const accountData = @json($accounts);

    const labels = accountData.map(item => item.month);
    const totalData = accountData.map(item => item.total);
    const paidData = accountData.map(item => item.paid);
    const profitData = accountData.map(item => item.profit);
    const profitPercentageData = accountData.map(item => item.profit_percentage);

    const chart = new Chart(ctx, {
        type: 'line', // You can use 'bar' for bar charts
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Total Expenses',
                    data: totalData,
                    borderColor: 'rgba(75, 192, 192, 1)',
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    fill: true
                },
                {
                    label: 'Revenue',
                    data: paidData,
                    borderColor: 'rgba(255, 99, 132, 1)',
                    backgroundColor: 'rgba(255, 99, 132, 0.2)',
                    fill: true
                },
                {
                    label: 'Profit',
                    data: profitData,
                    borderColor: 'rgba(54, 162, 235, 1)',
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    fill: true
                },
                {
                    label: 'Profit Percentage',
                    data: profitPercentageData,
                    borderColor: 'rgba(255, 206, 86, 1)',
                    backgroundColor: 'rgba(255, 206, 86, 0.2)',
                    fill: true
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>

<!-- Add FullCalendar CSS -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">

<div class="responsive">
    <div class="row">

<div class="col-md-12 col-12 col-sm-12 col-xs-12 ">
    <div class="white_card mb_30 card_height_100">
        <div class="white_card_header">
            <div class="row align-items-center justify-content-between flex-wrap">
                <div class="col-lg-4">
                    <div class="main-title">
                        <h3 class="m-0">Schedule</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="white_card_body">
            <!-- Set a smaller container size using CSS -->
            <div id="calendar" class="fc fc-ltr fc-unthemed" style="    overflow-y: auto;
"></div>
        </div>
    </div>
</div>
</div>
</div>
    <!-- FullCalendar Container -->
   <!-- <div class="col-md-8">
        <div class="white_card mb_30 card_height_100  ">
            <div class="white_card_header">
                <div class="row align-items-center justify-content-between flex-wrap">
                    <div class="col-lg-4">
                        <div class="main-title">
                            <h3 class="m-0">Calendar</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="white_card_body">
               
                <div id="calendar" style="max-width: 100%;"></div>
            </div>
        </div>
    </div>-->

    <!-- Doughnut Chart Container -->
   


<!-- Add FullCalendar JS -->
<!--<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        height: 400, // Adjust the height (make it smaller)
        events: [
           
        ],
        // Customize the appearance of each day
        dayCellDidMount: function(info) {
            var date = info.date;
            var dayOfWeek = date.getUTCDay(); // Sunday = 0, Monday = 1, ..., Saturday = 6

            // Change background for Saturdays and Sundays
            if (dayOfWeek == 5 || dayOfWeek == 6) {
                // Sunday or Saturday
                info.el.style.backgroundColor = '#ff7ea5'; // Set background color to red
                info.el.style.color = 'white'; // Set text color to white
                info.el.innerHTML = 'OFF'; // Change the text to 'OFF'
            } else {
                // Weekdays (Monday - Friday)
                info.el.innerHTML = 'Working'; // Change the text to 'Working'
            }
        }
    });
    
    calendar.render();
});
</script>-->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        height: 400,

        // Fetch attendance data via AJAX
        events: function(fetchInfo, successCallback, failureCallback) {
            $.ajax({
                url: '/get-attendance-for-calendar', // URL to fetch attendance data
                method: 'GET',
                success: function(data) {
                    successCallback(data); // Send the fetched events to the calendar
                },
                error: function() {
                    failureCallback();
                }
            });
        }
    });
    
    calendar.render();

    // Optional: Filter attendance by class
    $('#classSelect').on('change', function() {
        var classId = $(this).val();

        calendar.refetchEvents(); // Refresh the calendar events
        
        $.ajax({
            url: '/get-attendance-for-calendar?class_id=' + classId, // Pass the selected class ID
            method: 'GET',
            success: function(data) {
                calendar.removeAllEvents(); // Remove all existing events
                calendar.addEventSource(data); // Add new events based on the class selected
            },
            error: function() {
                alert('Failed to fetch attendance data.');
            }
        });
    });
});
</script>



<!-- Add Chart.js library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Doughnut Chart Script -->
<script>
    // Data from Laravel controller
    var maleCount = {{ $maleCount }};
    var femaleCount = {{ $femaleCount }};
    
    // Doughnut chart configuration
    var ctx2 = document.getElementById('customChart').getContext('2d');
    var myDoughnutChart = new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: ['Male', 'Female'],
            datasets: [{
                label: 'Count',
                data: [maleCount, femaleCount], // Use Laravel data here
                backgroundColor: ['#36A2EB', '#FF6384'], // Blue for males, pink for females
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                },
                tooltip: {
                    enabled: true,
                }
            }
        }
    });
</script>


<div class="card ">
    <div class="card-header">
        <h3 style="text-align:center">Due Vouchers </h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
        <table id="myDataTable" class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Challan Number</th>
                    <th>Name</th>
                    <th>Class</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Due Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <!-- Data will be populated by DataTables -->
            </tbody>
        </table>
        </div>
    </div>
</div>
</div>
</div>

<script>
$(document).ready(function() {
    var dataTable = $('#myDataTable').DataTable({
        processing: true,
        serverSide: true,
        searching: true,
        ajax: {
            url: "{{ route('get.vouchers') }}", // Correct route to fetch data
            dataSrc: 'data' // 'data' is where the returned JSON array is stored
        },
        columns: [
            { data: 'id', name: 'id' }, // Challan Number
            { data: 'student_name', name: 'student_name' }, // Student Name (new column)
            { data: 'class_name', name: 'class_name' }, // Class Name (new column)
            {data: 'date_month', name: 'date_month' }, // Class Name (new column)
            { data: 'grand_total', name: 'grand_total' }, // Total Amount
            { data: 'due_amount', name: 'due_amount' },
            { data: 'status', name: 'status', render: function (data, type, full, meta) {
                if(data=='Unpaid'){
                  return '<button class="btn btn-danger" >'+ data + '</button>';
                }
                else{
                    return '<button class="btn btn-warning" >'+ data + '</button>';


                }
              } }
        ]
    });
});
</script>






{{--<script src="{!! asset('assets/vendors/apex_chart/apex-chart2.js') !!}"></script>
<script src="{!! asset('assets/vendors/apex_chart/apex_dashboard.js') !!}"></script>


<script src="{!! asset('assets/vendors/chart_am/core.js') !!}"></script>
<script src="{!! asset('assets/vendors/chart_am/charts.js') !!}"></script>
<script src="{!! asset('assets/vendors/chart_am/animated.js') !!}"></script>
<script src="{!! asset('assets/vendors/chart_am/kelly.js') !!}"></script>
<script src="{!! asset('assets/vendors/chart_am/chart-custom.js') !!}"></script>--}}


@endsection