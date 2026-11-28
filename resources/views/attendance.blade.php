@extends('layout.default')

@section('content')
<div class="container">
    <h2>Attendance</h2>
    <div class="row align-items-center">
    <div class="col-md-4">
        <div class="dropdown">
            <select class="form-select" aria-label="Select Class" id="classSelect">
                <option value="">Select a class</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    
   
    <div class="col-md-4">
    <input type="text" class="form-control" id="disabled-days">
</div>

</div>

    
    <table class="table table-bordered mt-4">
        <thead>
            <tr>
                <th>Registration ID</th>
                <th>Name</th>
                <th>Class</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody id="attendanceTable">
            @foreach($attendance as $attendances)
            <tr>
            <td>{{ $attendances->students->reg_id}}</td>

                <td>{{ $attendances->students->name}}</td>
                <td>{{ $attendances->students->class->name }}</td>
                <td>{{ $attendances->attendance_date }}</td>
                <td>{{ $attendances->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>


@endsection

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    $('#classSelect').change(fetchAttendance);

// Attach change event listener for the date input



$('#disabled-days').datepicker({
        dateFormat: 'yyyy-mm-dd', // Format the date in 'YYYY-MM-DD'
        onSelect: function (dateText, inst) {
            fetchAttendance(); // Call fetchAttendance when a date is selected
        }
    });

// Call fetchAttendance on page load if needed
fetchAttendance();
    });


function fetchAttendance() {
    var classId = document.getElementById('classSelect').value;
    var date = document.getElementById('disabled-days').value; // Date will be in 'YYYY-MM-DD' format
    var url = '{{ route("getattendance") }}';

    // Function to convert date format to Y-m-d
    function convertDateFormat(dateStr) {
        var dateObj = new Date(dateStr);
        var year = dateObj.getFullYear();
        var month = ('0' + (dateObj.getMonth() + 1)).slice(-2);
        var day = ('0' + dateObj.getDate()).slice(-2);
        return `${year}-${month}-${day}`;
    }

    // Convert the date format before sending it
    if (date) {
        date = convertDateFormat(date); // Convert to 'Y-m-d' format
    }

    // Construct the query parameters
    var queryParams = new URLSearchParams();
    if (classId) queryParams.append('class_id', classId);
    if (date) queryParams.append('date', date);

    fetch(`${url}?${queryParams.toString()}`)
        .then(response => response.json())
        .then(data => {
            var tableBody = document.getElementById('attendanceTable');
            tableBody.innerHTML = ''; // Clear previous data

            data.forEach(function (attendance) {
                var row = `<tr>
                    <td>${attendance.students.reg_id}</td>
                    <td>${attendance.students.name}</td>
                    <td>${attendance.students.class.name}</td>
                    <td>${attendance.attendance_date}</td>
                    <td>${attendance.status}</td>
                </tr>`;
                tableBody.insertAdjacentHTML('beforeend', row);
            });
        })
        .catch(error => console.error('Error:', error));
}

 

</script>


