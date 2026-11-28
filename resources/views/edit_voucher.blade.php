@extends('layout.default')

@section('content')
<div class="main_content_iner ">
    <div class="container-fluid p-0">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="dashboard_header mb_50">
                    <div class="row">
                        <div class="col-lg-6">
                            <!-- Left side content -->
                        </div>
                        <div class="col-lg-6">
                            <!-- Right side content -->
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
                                    <h5 class="modal-title text_white">Edit Voucher Status</h5>
                                </div>
                                <div class="modal-body">
                                    <form method="POST" action="{{ url('/student/voucher/update') }}">
                                        @csrf
                                        <div class="">
                                            <input type="hidden" required name="id" class="form-control" value="{{ $students->id }}">
                                        </div>
                                        <div class="">
                                        <label class="form-group">Date</label>

                                        <input type="date" required name="pdate" class="form-control" value="{{$students->pdate}}">

                                        </div>
                                        <div class="">
                                        <label class="form-group">Status</label>

                                            <select id="statusSelect" required name="status" class="form-control">
                                                <option @if($students->status == 'Unpaid') selected @endif disabled value="Unpaid">Unpaid</option>
                                                <option @if($students->status == 'Partial') selected @endif value="Partial">Partial</option>
                                                <option @if($students->status == 'Paid') selected @endif value="Paid">Paid</option>
                                            </select>
                                        </div>
                                        <div id="partialAmountContainer" class="mt-3" style="display: none;">
                                        <table class="table table-bordered">
                                        <tr>
                                        
                                        <th>Fee</th>
                                        <th>Amount</th>
                                        <th>Paid</th>
                                        </tr>
                                     
                                        @foreach($students->fee_voucher as $f)
                                      <tr>
                                      @if($f->student_fee)
                                       
                                    <th>{{$f->student_fee->name}}</th>
                                    
                                    @endif
                                    <th>{{$f->grand_total}}</th>
                                    

                                    <input type="hidden" name="vid[]" id="vid" value="{{$f->id}}" class="form-control" placeholder="Enter paid Amount">

                                        

                                          <th>  
                                            @if($f->due==0)
                                            <input type="number" disabled name="paid_amount[]" id="paid" value="{{$f->paid}}" class="form-control" placeholder="Enter paid Amount">
                                            <input type="hidden"  name="paid_amount[]" id="paid" value="{{$f->paid}}" class="form-control" placeholder="Enter paid Amount">

                                            @else
                                       <input type="number" name="paid_amount[]" id="paid" value="{{$f->paid}}" class="form-control" placeholder="Enter paid Amount">

                                       @endif
                                       
                                        </th>
                                    </tr>
                                        
                                       
                                 
                                 @endforeach
                                 </table>
                                 </div>
                                        <button type="submit" class="btn_1 full_width text-center">Save</button>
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // Show or hide partial amount input based on selected status
        function togglePartialAmount() {
            var status = $('#statusSelect').val();
            if (status === 'Partial') {
                $('#partialAmountContainer').show();
            } else {
                $('#partialAmountContainer').hide();
            }
        }

        // Initial check on page load
        togglePartialAmount();

        // Check on status change
        $('#statusSelect').change(function() {
            togglePartialAmount();
        });


        $('#paid').on('input', function() {
    due();
});
        function due(){

     var paid = $('#paid').val();
     var due = {{$students->due_amount}};

     var rem = due-paid;

     $('#due').val(rem);


        }
    });
</script>
@endsection
