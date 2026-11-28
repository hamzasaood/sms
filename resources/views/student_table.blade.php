@extends('layout.default')

@section('content')



<div class="container-fluid p-0">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="white_card card_height_100 mb_30">
                <div class="white_card_body">
                    <div class="QA_section">
                        <div class="white_box_tittle list_header">
                            <h4>Student Details</h4>
                            <div class="box_right d-flex lms_block">
                                <div class="add_button ms-2">
                                    <button onclick="printTable()" class="btn_1">Print</button>
                                </div>
                            </div>
                        </div>
                        <div class="table-container">
                            <div class="print-container">
                                <table class="table table-bordered" width="100">
                                    <tbody>
                                        @foreach($student as $c)
                                        <tr>
                                            <td><strong>Registration ID</strong></td>
                                            <td>{{ $c->reg_id }}</td>
                                        </tr>
                                        <!-- Add more table rows as needed -->
                                        @endforeach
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

<script>
    function printTable() {
        // Open the print dialog
        window.print();
    }
</script>
@endsection
