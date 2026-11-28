@extends('layout.default')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" integrity="sha384-k6RqeWeci5ZR/Lv4MR0sA0FfDOMsyKfjxpl4nD6SuQnG+tnDxy6Dk1ZC/p+T0aZX" crossorigin="anonymous">

<style>
    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled,
    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover,
    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:active {
        cursor: pointer;
        color: blue !important;
        background-color: #f6f7fb !important;
        border: 0;
    }

    .dataTables_paginate {
        float: right;
    }

    .dataTables_filter {
        float: right;
    }

    @media print {
        body * {
            visibility: hidden;
        }

        table .action-column {
            display: none;
        }

        table {
            width: 100%;
        }

        .print-container, .print-container * {
            visibility: visible;
        }

        .print-container {
            position: center;
            left: 0;
            top: 0;
        }

        .dataTables_filter, .dataTables_length, .dataTables_info,
        .dataTables_paginate {
            display: none !important;
        }
    }

    .table-container {
        position: relative;
        overflow: visible;
    }

    .dropdown-menu {
        position: absolute;
        top: 100%;
        left: 0;
        z-index: 1000;
        display: none;
        float: left;
        min-width: 10rem;
        padding: 0.5rem 0;
        margin: 0.125rem 0 0;
        font-size: 1rem;
        color: #212529;
        text-align: left;
        list-style: none;
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid rgba(0, 0, 0, 0.125);
        border-radius: 0.25rem;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.175);
    }
</style>

<div class="container-fluid p-0">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="white_card card_height_100 mb_30">
                <div class="white_card_header">
                    @if (session()->has('message'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>{{ session('message') }}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session()->has('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>{{ session('error') }}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="box_header m-0">
                        <div class="main-title">
                            <div class="card">
                                <div class="card-header">
                                    <h3 style="text-align:center">Teachers</h3>
                                </div>
                                <div class="card-body">
                                    <div class="add_button col-md-2 mb-3">
                                        <a href="{{ url('/addteacher') }}" class="btn_1">Add New</a>
                                    </div>
                                    <div class="table-container print-container">
                                        <table id="myDataTable" class="table no-footer dtr-inline" width="100%">
                                            <thead>
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Father Name</th>
                                                    <th>Cell No</th>
                                                    <th>Subject</th>
                                                    <th>Gender</th>
                                                    <th>Salary</th>
                                                    <th>Qualification</th>
                                                    <th class="action-column">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody> 
                                              
                                            </tbody>
                                        </table>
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

@endsection

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function() {
        $('#myDataTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('teacher.view') }}",
            columns: [
                { data: 'name', name: 'name' },
                { data: 'fname', name: 'fname' },
                { data: 'cellno', name: 'cellno' },
                { data: 'subject', name: 'subject' },
                { data: 'gender', name: 'gender' },
                { data: 'salary', name: 'salary' },
                { data: 'qualification', name: 'qualification' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });
    });
</script>

