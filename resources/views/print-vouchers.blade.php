<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<style>
    @media print {
        nav, .container-fluid {
            visibility: hidden !important;
        }
        .row {
            display: block !important;
            float: left !important;
            margin-right: 0px !important;
    margin-left: 0px !important;
        }
        .main_content {
    padding-left: 0;
    padding-top: 0;
        }
    }

    @page {
        size: auto !important;
        margin: 0 !important;
        max-height:100%;
      max-width:100%
    }
    
</style>

@foreach($mergedVouchers as $voucher)
<div class="row">
    @for ($i = 0; $i < 3; $i++)
    <div class="float-left m-0 p-3" style="height: 100% !important; float:left; width: 33.333333333333%">
        <table class="table table-bordered" style="border: 2px solid black !important; margin: 0px;">
            <thead>
                <tr>
                    <td class="institute-logo delOnCheck" style="width: 21%;">
                        <img src="{{ asset('assets/logo.png') }}" alt="" width="100" height="100">
                    </td>
                    <td class="text-center" id="instName" colspan="2">
                        <h5 class="institutename" style="margin: 0px !important; padding: 0px !important; font-weight: bold;">
                            <b>Kids Castle Pre school</b>
                        </h5>
                        <h5 class="campusname" style="margin: 0px !important; padding: 0px !important; font-weight: bold; border-bottom: 1px solid black; font-family: 'Courier' ">
                            Main Campus
                        </h5>
                        <span class="text-left" style="padding-right: 2px;">
                            {{ $i == 0 ? 'Bank Copy' : ($i == 1 ? 'Student Copy' : 'Office Copy') }}
                        </span>
                    </td>
                </tr>
            </thead>
            <tbody>
                
            </tbody>
        </table>
        <table class="table table-sm table-striped table-bordered m-0 p-0">
            <thead class="print-challan-table-heading">
                <tr>
                    <th colspan="2" style="border: 1px solid black !important;">
                        Reg.ID: <span style="font-style: normal;">{{ $voucher['student_records']->reg_id }}</span>
                        <br>
                        Roll No.:
                    </th>
                    <th colspan="4" style="border: 1px solid black !important;">
                        Challan No. <small>{{ $voucher['voucher']->id }}</small>
                        <br>
                        <span class="">
                            Challan Status: {{ $voucher['voucher']->status }}
                        </span>
                    </th>

                    
                </tr>

                <tr>
                <th colspan="2" style="border: 1px solid black !important;">Issue Date: </th>
                    
                    <th colspan="4" style="border: 1px solid black !important;">{{ date('Y-m-d') }}
                        ({{ date('l') }})
                    </th>
                </tr>
               
                <tr>
                    <th colspan="2" style="border: 1px solid black !important;">Name </th>
                    <th colspan="4" style="border: 1px solid black !important;">{{ $voucher['student_records']->name }}</th>
                </tr>
                <tr>
                    <td colspan="2" style="border: 1px solid black !important;">Father </td>
                    <td colspan="4" style="border: 1px solid black !important;">{{ $voucher['student_records']->fname }}</td>
                </tr>
                <tr>
                    <td colspan="2" style="border: 1px solid black !important;">Contact </td>
                    <td colspan="4" style="border: 1px solid black !important;">{{ $voucher['student_records']->f_cellno }}</td>
                </tr>
                <tr>
                    <td class="" style="border: 1px solid black !important;">Class</td>
                    <td colspan="2" class="" style="border: 1px solid black !important;">
                        {{ $voucher['student_records']->class->name }}
                    </td>
                    <td class="" style="border: 1px solid black !important;">Section</td>
                    <td colspan="2" class="" style="border: 1px solid black !important;">
                        A
                    </td>
                </tr>
                <tr>
                    <th colspan="3" style="border: 1px solid black !important;">
                        Due Date
                    </th>
                    <td colspan="3" style="border: 1px solid black !important;">
                        {{ $voucher['voucher']->due_date }}
                    </td>
                </tr>
            </thead>
        </table>
        <table class="table table-sm table-striped table-bordered" style="margin-bottom: -1px; border-top: double;">
            <thead>
                <tr class="print-challan-heading-row" style="border-top: double; font-size: 17px;">
                    <th class="srno text-center" style="border: 1px solid black !important;">Fee Month</th>
                    <th class="text-center" style="border: 1px solid black !important;">Fee Type</th>
                    <th class="text-center" style="border: 1px solid black !important;">
                        Amount
                    </th>
                </tr>
            </thead>
            <tbody>
                
                @foreach($voucher['fee_details'] as $fee)
                <tr>
                    <td class="srno text-center" style="border: 1px solid black !important;">
                        {{ $fee['month'] }}
                    </td>
                    <td class="text-center" style="border: 1px solid black !important;">
                        {{ $fee['name'] }}
                    </td>
                    <td class="text-center" style="border: 1px solid black !important;">
                        {{ $fee['amount'] }}
                    </td>
                </tr>
                @endforeach
                
               
                <tr class="total-row" style="font-size: 19px; font-weight: bold; text-align: center; font-size: 16px; border: 2px solid black; border-bottom: 2px solid black;">
                    <th class="text-center font-weight-bold" colspan="2">Total</th>
                    <th class="text-center font-weight-bold">
                        {{ $voucher['total_amount'] }}
                    </th>
                </tr>
                
            



                <tr class="">
                 <th colspan="2" style="border:1px solid black !important;">Payable Within Due Date</th>
                 

          
                 <th style="border:1px solid black !important;">{{ $voucher['total_amount'] }}</th>
               

               </tr>
               <tr class=" " style="border:1px solid black !important;">
                 <th class="bg-light" colspan="2" style="color: black;border:1px solid black !important;">Fine / Surcharge (After Due Date)</th>
                 <th style="border:1px solid black !important;">
                   Rs.100 Per Day                 </th>
               </tr>

               <tr style="border:1px solid black !important;" class="">
                 <th colspan="2" style="border:1px solid black !important;">
                  Payable After Due Date.
                 </th>
                 <th style="border:1px solid black !important;">
                 
                    <span class="payableAfterDueDAmount">
                    {{ $voucher['total_amount'] }} + 100 Per Day             
                         </span>

                 </th>
               </tr>
               
               <tr>
                 <th colspan="4" style="border:1px solid black !important;">
                   <p>Received Amount By Officials:&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                   <br> Stamp &amp; Signature:</p>                 </th>
               </tr>
               <tr>
                
            </tbody>
        </table>
    </div>
    @endfor
    @if ($i < 2)
    <hr style="border-top: 2px dashed black; margin: 20px 0;"><span style="background-color:yellow">Generated by Admin at {{date('d-m-Y')}}</span>
    @endif
</div>
@endforeach

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  /*
$(document).ready(function() {
    printCustomerDetails();
});

function printCustomerDetails() {
    var printableContent = $('.row').clone();
    printableContent.find('.btn').remove();
    

    var printWindow = window.open('', '_blank');
    printWindow.document.write('<html><head><title>Student Fee Voucher</title>');
    printWindow.document.write('<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    
    <link rel="stylesheet" href="{!! asset('assets/css/bootstrap1.min.css') !!}" />

    ');
    printWindow.document.write('<style>body { margin: 0; } @media print { body > *:not(.row) { display: none !important; } .row { display: block !important; float: left !important; } }</style>');
    printWindow.document.write('</head><body>');
    printWindow.document.write('<div class="modal-content">' + printableContent.html() + '</div>');
    printWindow.document.write('</body></html>');
    printWindow.document.close();

    printWindow.onload = function () {
        printWindow.print();
        printWindow.close();
    };
}
*/
</script>

