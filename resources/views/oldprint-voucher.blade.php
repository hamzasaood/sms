@extends('layout.default')



@section('content')

@php //$hideSidebar = true; @endphp
@php
    $processedStudents = [];
@endphp


<style>
    @media print {

      .container-fluid,.sidebar{
        display:none;
      }
      

        .print-at{
            position: absolute;
            bottom: 0;
            left: 0;
        }
        .print-by{
            position: absolute;
            bottom: 0;
            right: 0;
        }
    }
    @page {
      size: auto !important;
      max-height:100%;
      max-width:100%
    }
    .sitehome{
        font-size: 25px !important;

    }
    .table th, .table td{
        border-top: 0px;
    }
</style>
@foreach($student as $s)

@php
        $isRepeatedStudent = in_array($s->student_records->id, $processedStudents);
        if (!$isRepeatedStudent) {
            $processedStudents[] = $s->student_records->id;
        }
        $totalAmount = 0;
        $feeDetails = [];
    @endphp





   



   








<div class="row">
      <div class="float-left m-0 p-3" style="height: 100% !important;float:left; width: 33.333333333333%">
        <table class="table table-bordered" style="border:2px solid black !important ;margin: 0px;">
          <thead>
            <tr>
              <td class="institute-logo delOnCheck" style="width:21%; ">
                <img src="{{ asset('assets/logo.png') }}" alt="" width="100" height="100">              </td>
              <td class="text-center" id="instName" colspan="2">
                <h5 class="institutenamee" style="margin:0px !important; padding: 0px !important; font-weight: bold;  ">
                  <b>Kids Castle Pre school</b>
                </h5>
                <h5 class="campusname" style="margin:0px !important; padding: 0px !important; font-weight: bold; border-bottom: 1px solid black; font-family: 'Courier' ">
                  Main Campus                </h5>
                                        <span class=" text-left " style=" padding-right:2px;">
                        Student Copy                      </span>
                                  </td>

              
            </tr>
          </thead>
          <tbody>
            <tr style="margin: 0px; padding: 0px;">
              <td colspan="4" class="text-center" style="margin: 0px; padding: 0px; vertical-align: middle;">
                <p style="margin: 0px; padding: 0px;"></p>
              </td>
            </tr>
          </tbody>
        </table>
        <table class="table table-sm table-striped table-bordered m-0 p-0">
          <thead class="print-challan-table-heading">
                  <tr>
                    <th colspan="2" style="border:1px solid black !important;">
                      Reg.ID: <span style="font-style: normal;">{{$s->student_records->reg_id}}</span>
                      <br>
                      Roll No.: 
                      
                     
                    
                    </th>
                    <th colspan="4" style="border:1px solid black !important;">
                      Challan No. <small>8159</small>
                      <br>
                      <span class="">
                        Challan Status: {{$s->status}}                      </span>
                    </th>
                  </tr>
                  <tr>
                    <th colspan="2" style="border:1px solid black !important;">Issue Date: </th>
<th colspan="4" style="border:1px solid black !important;">{{date('Y-m-d',strtotime($s->created_at))}}

({{ date('l', strtotime($s->created_at)) }})
</th>
                  </tr>
                  <tr>
                    <th colspan="2" style="border:1px solid black !important;">Name </th>
                    <th colspan="4" style="border:1px solid black !important;">{{$s->student_records->name}}</th>
                  </tr>
                  <tr>
                    <td colspan="2" style="border:1px solid black !important;">Father </td>
                    <td colspan="4" style="border:1px solid black !important;">{{$s->student_records->fname}}</td>
                  </tr>
                  <tr>
                    <td colspan="2" style="border:1px solid black !important;">Contact </td>
                    <td colspan="4" style="border:1px solid black !important;">{{$s->student_records->f_cellno}}</td>
                  </tr>
                                    <tr>
                    <td class="" style="border:1px solid black !important;">Class</td>
                    <td colspan="2" class="" style="border:1px solid black !important;">
                    {{$s->student_records->class->name}}
                    </td>
                    <td class="" style="border:1px solid black !important;">Section</td>
                    <td colspan="2" class="" style="border:1px solid black !important;">
                      A
                    </td>
                  </tr>
                  <tr>
                    <th colspan="3" style="border:1px solid black !important;">
                      Due Date              
                    </th>
                    
                    <td colspan="3" style="border:1px solid black !important;">
                    {{$s->due_date}}                    </td>
                                      </tr>
                  
          </thead>
        </table>
        <table class="table table-sm table-striped table-bordered " style="margin-bottom: -1px;border-top: double;">
          <thead>
            <tr class="print-challan-heading-row  " style="border-top: double; font-size: 17px;">
                <th class="srno text-center " style="border:1px solid black !important;">Fee Month</th>
                <th class="text-center " style="border:1px solid black !important;">Fee Type</th>
                                <th class="text-center" colspan="" style="border:1px solid black !important;">
                      Amount                </th>
            </tr>
          </thead>
                                          <tbody>

                              
                                          {{--  
@foreach($feeDetails as $fee)
                        <tr>
                            <td class="srno text-center" style="border: 1px solid black !important;">
                                {{$fee['month']}}
                            </td>
                            <td class="text-center" style="border: 1px solid black !important;">
                                {{$fee['name']}}
                            </td>
                            <td class="text-center" style="border: 1px solid black !important;">
                                {{$fee['amount']}}
                            </td>
                        </tr>
                    @endforeach

                    --}} 
                    
                    @foreach($s->fee_voucher as $f)
                                            <tr>
                    <td class="srno text-center " style="border:1px solid black !important;">
                      {{$s->date_start}}                    
                    </td>
                    <!-- particular -->
                    <td class="text-center " style="border:1px solid black !important;">
                      {{$f->student_fee->name}}                    
                    </td>
                    <!-- amount -->
                      <td class="text-center" style="border:1px solid black !important;">
                     {{$f->grand_total}}                 
                     </td>
                  </tr>
                  @endforeach
                 

               
              <tr class="total-row" style="font-size: 19px;font-weight: bold; text-align: center; font-size: 16px; border: 2px solid black;border-bottom: 2px solid black;">
                <th class="text-center font-weight-bold" colspan="2">Total</th>
                                <th class="text-center font-weight-bold">
                  {{$s->grand_total}}
                              </th>
              </tr>
              

               
               <tr class="">
                 <th colspan="2" style="border:1px solid black !important;">Payable Within Due Date</th>
                 <th style="border:1px solid black !important;">{{$s->grand_total}}</th>
               </tr>
               <tr class="d-none  " style="border:1px solid black !important;">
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
                    {{$s->grand_total}} + 100 Per Day                    </span>
                 </th>
               </tr>
               
               <tr>
                 <th colspan="4" style="border:1px solid black !important;">
                   <p>Received Amount By Officials:&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;Stamp &amp; Signature:</p>                 </th>
               </tr>

            </tbody>
        </table>
               </div>



               <div class="float-left m-0 p-3" style="height: 100% !important;float:left; width: 33.333333333333%">
        <table class="table table-bordered" style="border:2px solid black !important ;margin: 0px;">
          <thead>
            <tr>
              <td class="institute-logo delOnCheck" style="width:21%; ">
                <img src="{{ asset('assets/logo.png') }}" alt="" width="100" height="100">              </td>
              <td class="text-center" id="instName" colspan="2">
                <h5 class="institutenamee" style="margin:0px !important; padding: 0px !important; font-weight: bold;  ">
                  <b>Kids Castle Pre school</b>
                </h5>
                <h5 class="campusname" style="margin:0px !important; padding: 0px !important; font-weight: bold; border-bottom: 1px solid black; font-family: 'Courier' ">
                  Main Campus                </h5>
                                        <span class=" text-left " style=" padding-right:2px;">
                        Office Copy                      </span>
                                  </td>

              
            </tr>
          </thead>
          <tbody>
            <tr style="margin: 0px; padding: 0px;">
              <td colspan="4" class="text-center" style="margin: 0px; padding: 0px; vertical-align: middle;">
                <p style="margin: 0px; padding: 0px;"></p>
              </td>
            </tr>
          </tbody>
        </table>
        <table class="table table-sm table-striped table-bordered m-0 p-0">
          <thead class="print-challan-table-heading">
                  <tr>
                    <th colspan="2" style="border:1px solid black !important;">
                      Reg.ID: <span style="font-style: normal;">{{$s->student_records->reg_id}}</span>
                      <br>
                      Roll No.: 
                      
                     
                    
                    </th>
                    <th colspan="4" style="border:1px solid black !important;">
                      Challan No. <small>8159</small>
                      <br>
                      <span class="">
                        Challan Status: {{$s->status}}                      </span>
                    </th>
                  </tr>
                  <tr>
                    <th colspan="2" style="border:1px solid black !important;">Issue Date: </th>
<th colspan="4" style="border:1px solid black !important;">{{date('Y-m-d',strtotime($s->created_at))}}

({{ date('l', strtotime($s->created_at)) }})
</th>
                  </tr>
                  <tr>
                    <th colspan="2" style="border:1px solid black !important;">Name </th>
                    <th colspan="4" style="border:1px solid black !important;">{{$s->student_records->name}}</th>
                  </tr>
                  <tr>
                    <td colspan="2" style="border:1px solid black !important;">Father </td>
                    <td colspan="4" style="border:1px solid black !important;">{{$s->student_records->fname}}</td>
                  </tr>
                  <tr>
                    <td colspan="2" style="border:1px solid black !important;">Contact </td>
                    <td colspan="4" style="border:1px solid black !important;">{{$s->student_records->f_cellno}}</td>
                  </tr>
                                    <tr>
                    <td class="" style="border:1px solid black !important;">Class</td>
                    <td colspan="2" class="" style="border:1px solid black !important;">
                    {{$s->student_records->class->name}}
                    </td>
                    <td class="" style="border:1px solid black !important;">Section</td>
                    <td colspan="2" class="" style="border:1px solid black !important;">
                      A
                    </td>
                  </tr>
                  <tr>
                    <th colspan="3" style="border:1px solid black !important;">
                      Due Date              
                    </th>
                    
                    <td colspan="3" style="border:1px solid black !important;">
                    {{$s->due_date}}                    </td>
                                      </tr>
                  
          </thead>
        </table>
        <table class="table table-sm table-striped table-bordered " style="margin-bottom: -1px;border-top: double;">
          <thead>
            <tr class="print-challan-heading-row  " style="border-top: double; font-size: 17px;">
                <th class="srno text-center " style="border:1px solid black !important;">Fee Month</th>
                <th class="text-center " style="border:1px solid black !important;">Fee Type</th>
                                <th class="text-center" colspan="" style="border:1px solid black !important;">
                      Amount                </th>
            </tr>
          </thead>
                                          <tbody>
                                            @foreach($s->fee_voucher as $f)
                                            <tr>
                    <td class="srno text-center " style="border:1px solid black !important;">
                      {{$s->date_start}}                    
                    </td>
                    <!-- particular -->
                    <td class="text-center " style="border:1px solid black !important;">
                      {{$f->student_fee->name}}                    
                    </td>
                    <!-- amount -->
                      <td class="text-center" style="border:1px solid black !important;">
                     {{$f->grand_total}}                 
                     </td>
                  </tr>
                  @endforeach

               
              <tr class="total-row" style="font-size: 19px;font-weight: bold; text-align: center; font-size: 16px; border: 2px solid black;border-bottom: 2px solid black;">
                <th class="text-center font-weight-bold" colspan="2">Total</th>
                                <th class="text-center font-weight-bold">
                  {{$s->grand_total}}
                              </th>
              </tr>
              

               
               <tr class="">
                 <th colspan="2" style="border:1px solid black !important;">Payable Within Due Date</th>
                 <th style="border:1px solid black !important;">{{$s->grand_total}}</th>
               </tr>
               <tr class="d-none  " style="border:1px solid black !important;">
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
                    {{$s->grand_total}} + 100 Per Day                    </span>
                 </th>
               </tr>
               
               <tr>
                 <th colspan="4" style="border:1px solid black !important;">
                   <p>Received Amount By Officials:&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;Stamp &amp; Signature:</p>                 </th>
               </tr>

            </tbody>
        </table>
               </div>

               <div class="float-left m-0 p-3" style="height: 100% !important;float:left; width: 33.333333333333%">
        <table class="table table-bordered" style="border:2px solid black !important ;margin: 0px;">
          <thead>
            <tr>
              <td class="institute-logo delOnCheck" style="width:21%; ">
                <img src="{{ asset('assets/logo.png') }}" alt="" width="100" height="100">              </td>
              <td class="text-center" id="instName" colspan="2">
                <h5 class="institutenamee" style="margin:0px !important; padding: 0px !important; font-weight: bold;  ">
                  <b>Kids Castle Pre school</b>
                </h5>
                <h5 class="campusname" style="margin:0px !important; padding: 0px !important; font-weight: bold; border-bottom: 1px solid black; font-family: 'Courier' ">
                  Main Campus                </h5>
                                        <span class=" text-left " style=" padding-right:2px;">
                        Bank Copy                      </span>
                                  </td>

              
            </tr>
          </thead>
          <tbody>
            <tr style="margin: 0px; padding: 0px;">
              <td colspan="4" class="text-center" style="margin: 0px; padding: 0px; vertical-align: middle;">
                <p style="margin: 0px; padding: 0px;"></p>
              </td>
            </tr>
          </tbody>
        </table>
        <table class="table table-sm table-striped table-bordered m-0 p-0">
          <thead class="print-challan-table-heading">
                  <tr>
                    <th colspan="2" style="border:1px solid black !important;">
                      Reg.ID: <span style="font-style: normal;">{{$s->student_records->reg_id}}</span>
                      <br>
                      Roll No.: 
                      
                     
                    
                    </th>
                    <th colspan="4" style="border:1px solid black !important;">
                      Challan No. <small>8159</small>
                      <br>
                      <span class="">
                        Challan Status: {{$s->status}}                      </span>
                    </th>
                  </tr>
                  <tr>
                    <th colspan="2" style="border:1px solid black !important;">Issue Date: </th>
<th colspan="4" style="border:1px solid black !important;">{{date('Y-m-d',strtotime($s->created_at))}}

({{ date('l', strtotime($s->created_at)) }})
</th>
                  </tr>
                  <tr>
                    <th colspan="2" style="border:1px solid black !important;">Name </th>
                    <th colspan="4" style="border:1px solid black !important;">{{$s->student_records->name}}</th>
                  </tr>
                  <tr>
                    <td colspan="2" style="border:1px solid black !important;">Father </td>
                    <td colspan="4" style="border:1px solid black !important;">{{$s->student_records->fname}}</td>
                  </tr>
                  <tr>
                    <td colspan="2" style="border:1px solid black !important;">Contact </td>
                    <td colspan="4" style="border:1px solid black !important;">{{$s->student_records->f_cellno}}</td>
                  </tr>
                                    <tr>
                    <td class="" style="border:1px solid black !important;">Class</td>
                    <td colspan="2" class="" style="border:1px solid black !important;">
                    {{$s->student_records->class->name}}
                    </td>
                    <td class="" style="border:1px solid black !important;">Section</td>
                    <td colspan="2" class="" style="border:1px solid black !important;">
                      A
                    </td>
                  </tr>
                  <tr>
                    <th colspan="3" style="border:1px solid black !important;">
                      Due Date              
                    </th>
                    
                    <td colspan="3" style="border:1px solid black !important;">
                    {{$s->due_date}}                    </td>
                                      </tr>
                  
          </thead>
        </table>
        <table class="table table-sm table-striped table-bordered " style="margin-bottom: -1px;border-top: double;">
          <thead>
            <tr class="print-challan-heading-row  " style="border-top: double; font-size: 17px;">
                <th class="srno text-center " style="border:1px solid black !important;">Fee Month</th>
                <th class="text-center " style="border:1px solid black !important;">Fee Type</th>
                                <th class="text-center" colspan="" style="border:1px solid black !important;">
                      Amount                </th>
            </tr>
          </thead>
                                          <tbody>
                                            @foreach($s->fee_voucher as $f)
                                            <tr>
                    <td class="srno text-center " style="border:1px solid black !important;">
                      {{$s->date_start}}                    
                    </td>
                    <!-- particular -->
                    <td class="text-center " style="border:1px solid black !important;">
                      {{$f->student_fee->name}}                    
                    </td>
                    <!-- amount -->
                      <td class="text-center" style="border:1px solid black !important;">
                     {{$f->grand_total}}                 
                     </td>
                  </tr>
                  @endforeach

               
              <tr class="total-row" style="font-size: 19px;font-weight: bold; text-align: center; font-size: 16px; border: 2px solid black;border-bottom: 2px solid black;">
                <th class="text-center font-weight-bold" colspan="2">Total</th>
                                <th class="text-center font-weight-bold">
                  {{$s->grand_total}}
                              </th>
              </tr>
              

               
               <tr class="">
                 <th colspan="2" style="border:1px solid black !important;">Payable Within Due Date</th>
                 <th style="border:1px solid black !important;">{{$s->grand_total}}</th>
               </tr>
               <tr class="d-none  " style="border:1px solid black !important;">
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
                    {{$s->grand_total}} + 100 Per Day                    </span>
                 </th>
               </tr>
               
               <tr>
                 <th colspan="4" style="border:1px solid black !important;">
                   <p>Received Amount By Officials:&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;Stamp &amp; Signature:</p>                 </th>
               </tr>

            </tbody>
        </table>
               </div>




</div>

@endforeach


@endsection