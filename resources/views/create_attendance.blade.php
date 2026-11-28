@extends('layout.default')

@section('content')
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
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

    {{--<div class="col-md-4">
        <input type="date" class="form-control" id="dateInput">
    </div>--}}
    <div class="col-md-4">
    <input type="text" class="form-control" id="disabled-days" data-language="en" >
</div>
</div>

<form id="dateFilterForm" class="form-row align-items-center" method="POST" action="{{ route('update-status') }}">
    @csrf
    <div class='table-responsive'>
        <table id="myDataTable" class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Class</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
    <div class="page_title_right d-flex align-items-center">
        <button type="button" id="filterButton" class="btn btn-primary">Submit</button>
    </div>
</form>
@endsection

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>

<script>
$(document).ready(function() {
    $("#dateInput").datepicker({
      dateFormat: 'yy-mm-dd', // Specify the format you want
      beforeShowDay: function(date) {
        var day = date.getDay();
        // Disable Saturday (day = 6) and Sunday (day = 0)
        return [(day !== 0 && day !== 6), ''];
      }
    });


    var dataTable = $('#myDataTable').DataTable({
        processing: true,
        serverSide: true,
        searching: true,
        paging: false,
        ajax: {
            url: "{{ url('/get/ajaxx') }}",
            type: 'POST',
            data: function(d) {
                d.class_id = $('#classSelect').val();
                d.date = $('#dateInput').val();
                d._token = '{{ csrf_token() }}';
            },
            dataSrc: 'data'
        },
        columns: [
            { data: 'name', name: 'name' },
            { data: 'class.name', name: 'class.name' },
            { 
                data: 'status', 
                name: 'status', 
                render: function(data, type, row) {
                    return `
                        <select class="form-select status-dropdown" data-student-id="${row.id}">
                            <option value="present" ${data === 'present' ? 'selected' : ''}>Present</option>
                            <option value="absent" ${data === 'absent' ? 'selected' : ''}>Absent</option>
                        </select>
                    `;
                }
            }
        ]
    });

    $('#filterButton').on('click', function() {
        var studentData = [];

        // Loop through all rows to gather the student data
        $('#myDataTable tbody tr').each(function() {
            var studentId = $(this).find('.status-dropdown').data('student-id');
            var status = $(this).find('.status-dropdown').val();
            var date = $('#dateInput').val();

            studentData.push({
                student_id: studentId,
                status: status,
                date: date
            });
        });

        $.ajax({
            url: '/update-status',
            type: 'POST',
            data: {
                students: studentData, // Send all student statuses at once
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                alert('Attendance updated successfully.');
            },
            error: function(response) {
                alert('Error updating attendance.');
            }
        });
    });

    $('#classSelect').on('change', function() {
        dataTable.ajax.reload();
    });
});

</script>
