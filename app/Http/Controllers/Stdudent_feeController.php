<?php

namespace App\Http\Controllers;

use App\Models\Tbclass;
use App\Models\Students;
use App\Models\Sessiont;
use App\Models\Voucher;
use App\Models\Student_voucher;
use App\Models\Fee;
use App\Models\Stdudent_fee;
use File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\StudentImport;
use DataTables;

class Stdudent_feeController extends Controller
{
    public function index(){

        $students = Students::with('class')->with('sessiont')->get();
        $fee = fee::where('type','other')->get();
       
        return view('student_voucher',compact('students','fee'));
       

    }


    
    public function editvoucher($id){

        $students = Voucher::with('fee_voucher.student_fee')->where('id',$id)->first();
        //dd($students);
       
        return view('edit_voucher',compact('students'));
       

    }



    public function updatevoucher(Request $request)
    {
        //validate data

     // $voucher=Voucher::where('id',$request->id)->first();

      //$due=$voucher->due_amount-$request->paid_amount;
      if($request->status=="Partial"){
      $totalPaid=0;
      $totaldue=0;


            $vids = $request->input('vid');
            $paidAmounts = $request->input('paid_amount');
        
            // Iterate through each id and update the corresponding record
            foreach ($vids as $index => $vid) {
                // Retrieve the current Student_voucher record
                $studentVoucher = Student_voucher::find($vid);
        
                // If the record exists
                if ($studentVoucher) {

                    // Calculate the new due amount
                    $dueAmount = $studentVoucher->grand_total - $paidAmounts[$index];
        
                    if($dueAmount==0){
                        $studentVoucher->status="Paid";

                    }
                    // Update the 'paid' amount and 'due_amount'
                    $studentVoucher->paid = $paidAmounts[$index];
                    $studentVoucher->due = $dueAmount;

                    
        
                    // Save the updated record
                    $studentVoucher->save();

                    $totalPaid+=$paidAmounts[$index];
                    $totaldue+=$dueAmount;
                    
                }
            }
            $status=$request->status;

          if($totaldue==0){
            $book = Voucher::where('id',$request->id)->update([
                'status'     => 'Paid',
                'paid'     => $totalPaid,
                'due_amount'     => $totaldue,
                'pdate'  => $request->pdate,
               
                
            ]);
        }else{

            

            $book = Voucher::where('id',$request->id)->update([
                'status'     => $request->status,
                'paid'     => $totalPaid,
                'due_amount'     => $totaldue,
                'pdate'  => $request->pdate,
               
                
            ]);


        }


    }
    elseif($request->status=="Paid"){

        $ty=Student_voucher::where('voucher_id',$request->id)->get();
        $voucher=Voucher::where('id',$request->id)->first();

foreach($ty as $y){

    $y->paid=$y->grand_total;
    $y->due='0.00';
    $y->status='Paid';
    $y->save();




}

        $book = Voucher::where('id',$request->id)->update([
            'status'     => 'Paid',
            'paid'     => $voucher->due_amount,
            'due_amount'     => '0.00',
            'pdate'  => $request->pdate,
           
            
        ]);


    }
    else{



$ty=Student_voucher::where('voucher_id',$request->id)->get();
        $voucher=Voucher::where('id',$request->id)->first();

foreach($ty as $y){

    $y->paid='0.00';
    $y->due=$y->grand_total;
    $y->status='Unpaid';
    $y->save();




}

        $book = Voucher::where('id',$request->id)->update([
            'status'     => 'Unpaid',
            'paid'     => '0.00',
            'due_amount'     => $voucher->grand_total,
            'pdate'  => $request->pdate,
           
            
        ]);






    }

        

if ($book) {
              
		
    return redirect()->route('vouchersshow')->with('message', 'Successfully Updated !!!');
		 }
            
			
			else {
                return redirect()->back()->with('error', 'Failed to Update');
            }

    

}



public function vouchersshowsd(){

    $students = Students::with('class','voucher_student.fee_voucher')->with('sessiont')->get();
    $fee = fee::where('type','other')->get();
   
    return view('paidvouchers',compact('students','fee'));
   

}



    public function vouchersshow(){

        $students = Students::with('class','voucher_student.fee_voucher')->with('sessiont')->get();
        $fee = fee::where('type','other')->get();
       
        return view('vouchers',compact('students','fee'));
       

    }



    public function vouchersprint(Request $request){

        $student = Students::with('class','voucher_student.fee_voucher')->with('sessiont')->get();
        $fee = fee::all();

        $validator = Validator::make($request->all(), [
            'std_id' => 'required',
        ]);
    
        if ($validator->fails()) {
            return redirect()->back()->with('error', $validator->errors());
        }
    
        $stdId = $request->input('std_id');
        if (is_array($stdId)) {
            $stdId = implode(',', $stdId);
        }
    
        // Now explode the string to get individual student IDs
        $studentIds = explode(',', $stdId);

        

        //$student = Voucher::whereIn('id',$studentIds)->with('student_records.class')->with('student_records.sessiont')->with('fee_voucher.student_fee')
        //->where('status','Unpaid')
        //->get();

        //dd($student);


        $students = Voucher::whereIn('id', $studentIds)
        ->with(['student_records.class', 'student_records.sessiont', 'fee_voucher.student_fee'])
        ->where('status', '!=', 'Paid')
        ->get()
        ->groupBy('student_id');
    

        $mergedVouchers = [];

foreach ($students as $studentId => $vouchers) {
    $mergedVoucher = [
        'voucher' => $vouchers->first(),
        'student_records' => $vouchers->first()->student_records,
        'fee_details' => [],
        'total_amount' => 0
    ];
    
    foreach ($vouchers as $voucher) {
        foreach ($voucher->fee_voucher as $fee) {
        if($fee->due > 0){
            $mergedVoucher['fee_details'][] = [
                'month' => $voucher->date_start,
                'name' => $fee->student_fee->name,
                'amount' => $fee->due
            ];
            $mergedVoucher['total_amount'] += $fee->due;
        }
        }
    }

    $mergedVouchers[] = $mergedVoucher;
}

        return view('print-vouchers',compact('student','fee','mergedVouchers'));
       

    }




    public function vouchersprints(Request $request){

        $student = Students::with('class','voucher_student.fee_voucher')->with('sessiont')->get();
        $fee = fee::all();

        $validator = Validator::make($request->all(), [
            'std_id' => 'required',
        ]);
    
        if ($validator->fails()) {
            return redirect()->back()->with('error', $validator->errors());
        }
    
        $stdId = $request->input('std_id');
        if (is_array($stdId)) {
            $stdId = implode(',', $stdId);
        }
    
        // Now explode the string to get individual student IDs
        $studentIds = explode(',', $stdId);

        

        //$student = Voucher::whereIn('id',$studentIds)->with('student_records.class')->with('student_records.sessiont')->with('fee_voucher.student_fee')
        //->where('status','Unpaid')
        //->get();

        //dd($student);


        $students = Voucher::whereIn('id', $studentIds)
        ->with(['student_records.class', 'student_records.sessiont', 'fee_voucher.student_fee'])
        ->where('status', 'Paid')
        ->get()
        ->groupBy('student_id');
    

        $mergedVouchers = [];

foreach ($students as $studentId => $vouchers) {
    $mergedVoucher = [
        'voucher' => $vouchers->first(),
        'student_records' => $vouchers->first()->student_records,
        'fee_details' => [],
        'total_amount' => 0
    ];
    
    foreach ($vouchers as $voucher) {
        foreach ($voucher->fee_voucher as $fee) {
        
            $mergedVoucher['fee_details'][] = [
                'month' => $voucher->date_start,
                'name' => $fee->student_fee->name,
                'amount' => $fee->grand_total
            ];
            $mergedVoucher['total_amount'] += $fee->grand_total;
        
        }
    }

    $mergedVouchers[] = $mergedVoucher;
}

        return view('print-vouchers',compact('student','fee','mergedVouchers'));
       

    }


    public function voucherspaidajax()
    {
        $students = Voucher::with(['student_records.class', 'student_records', 'student_records.feePlans.fee', 'student_records.sessiont'])
            ->whereHas('student_records')
            ->where('status','Paid')
            ->get();
    
            return Datatables::of($students)

            ->addColumn('checkboxstudents', function ($student) {
                
             return $student->id;
         })
             ->addColumn('action', function ($student) {
                 return view('action-voucher', ['student' => $student])->render();
             })
             
            
             ->make(true);
     
    }
    



    public function vouchersstajax()
    {
        $students = Voucher::with(['student_records.class', 'student_records', 'student_records.feePlans.fee', 'student_records.sessiont'])
            ->whereHas('student_records')
            ->where('status','!=','Paid')
            ->get();
    
            return Datatables::of($students)

            ->addColumn('checkboxstudents', function ($student) {
                
             return $student->id;
         })
             ->addColumn('action', function ($student) {
                 return view('action-voucher', ['student' => $student])->render();
             })
             
            
             ->make(true);
     
    }
    


    



    public function vouchersajax()
    {
        $students = Students::with('class','voucher_student', 'feePlans.fee', 'sessiont')
        ->whereHas('feePlans')
        ->get();

    //return view('student',compact('student'));

   /* return Datatables::of($students)
        ->addColumn('action', function ($student) {
            return '<a href="' . route('editstudent', ['id' => $student->id]) . '" class="btn btn-primary btn-sm">Edit</a>
                    <a href="' . route('deletestudent', ['id' => $student->id]) . '" class="btn btn-danger btn-sm delete-button" data-confirm="Are you sure you want to delete this record?">Delete</a>';
        })
        ->make(true);
*/

       // return response()->json(['data' => $students]);

       return Datatables::of($students)

       ->addColumn('checkboxstudents', function ($student) {
        return $student->id;
    })
        ->addColumn('action', function ($student) {
            return view('actions', ['student' => $student])->render();
        })
       
        ->make(true);


    }


/*
    public function savevoucher(Request $request)
    {
        //$vty=Student_voucher::with('student_fee')
                //->where('fee_id',$f->fee_id)
          //      ->get();
            //    dd($vty);
        $validator = Validator::make($request->all(), [
           // 'fee_id' => 'required|array',
            'std_id' => 'required',
        ]);
    
        if ($validator->fails()) {
            return redirect()->back()->with('error', $validator->errors());
        }
    
        //$feeIds = $request->input('fee_id');
        $stdId = $request->input('std_id');
        $end = $request->input('date_month');
        $start = $request->input('date_start');
        $due = $request->input('due_date');
    
        // Get existing fee_ids associated with the student
        //$existingFeeIds = Stdudent_fee::where('student_id', $stdId)->pluck('fee_id')->toArray();
    
        // Remove records for fee_ids that are not in the updated list
        //$removedFeeIds = array_diff($existingFeeIds, $feeIds);
        //Stdudent_fee::where('student_id', $stdId)->whereIn('fee_id', $removedFeeIds)->delete();
    
        // Loop through the arrays and update or create records
        
        // Extracting only the values of 'student_id'
//$studentIds = array_column($stdId, 'student_id');

//$stdIdArray = json_decode($stdId, true);
$studentIds = explode(',', $stdId[0]);
        foreach($studentIds as $sts) {

            $ftotal=0;
        $fdiscount=0;
        $fgrand=0;
           // $sts = (int)$sts;
            $fee = Stdudent_fee::where('student_id', $sts)->get();
           

            if(!empty($fee)){
            foreach($fee as $f)
            {
                $ftotal=$ftotal + $f->total;
                $fdiscount=$fdiscount + $f->discount;
                $fgrand=$fgrand + $f->grand_total;


            }
          
//dd($sts);

           $voucher = Voucher::create([

                    'student_id' => $sts,
                   'date_month'=> $end,
                   'date_start'=> $start,
                   'due_date' => $due,
                   'due_amount' => $fgrand,
                    'discount' => $fdiscount,
                    'total' => $ftotal,
                    'grand_total' => $fgrand,
                ]
            );
         
          
            foreach($fee as $f)
            {
                $vty=Student_voucher::with('student_fee.feePlans')
                ->first();
                
                //dd($vty);
                $feestable=Fee::where('id',$f->fee_id)->first();
                            
                if($feestable->type=='monthly'){
                $vs= Student_voucher::Create(
                    ['fee_id' => $f->fee_id,
                       'voucher_id'=> $voucher->id,
                       
                        'discount' => $f->discount,
                        'total' => $f->total,
                        'grand_total' => $f->grand_total,
                    ]
                );
            }
            if($feestable->type=='one-time' && $vty->status=="Unpaid")
            {
                $vs= Student_voucher::Create(
                    ['fee_id' => $f->fee_id,
                       'voucher_id'=> $voucher->id,
                       
                        'discount' => $f->discount,
                        'total' => $f->total,
                        'grand_total' => $f->grand_total,
                        'status' => 'Paid'
                    ]
                );
            }
            
            if($feestable->type=='annually' && $vty->status=="Unpaid" && $vty->created_at)

            {


                $vs= Student_voucher::Create(
                    ['fee_id' => $f->fee_id,
                       'voucher_id'=> $voucher->id,
                       
                        'discount' => $f->discount,
                        'total' => $f->total,
                        'grand_total' => $f->grand_total,
                        'status' => 'Paid'
                    ]
                );



            }


            }
        }

        }
    
        return redirect()->back()->with('success', 'Success');
    }
    
*/


public function savevoucher(Request $request)
{
    $validator = Validator::make($request->all(), [
        'std_id' => 'required',
    ]);

    if ($validator->fails()) {
        return redirect()->back()->with('error', $validator->errors());
    }
    //$currentYear = date('Y');
      //              dd($currentYear);

    $stdId = $request->input('std_id');
    $end = $request->input('date_month');
    $start = $request->input('date_start');
    $due = $request->input('due_date');

    if (is_array($stdId)) {
        $stdId = implode(',', $stdId);
    }

    // Now explode the string to get individual student IDs
    $studentIds = explode(',', $stdId);
    $selectedFees = $request->input('fees', []);
    
    foreach ($studentIds as $sts) {



        $ftotal = 0;
        $fdiscount = 0;
        $fgrand = 0;
        $fgrand2 = 0;


     


        $fee = Stdudent_fee::where('student_id', $sts)->get();

        if ($fee->isNotEmpty()) {
            foreach ($fee as $f) {
                $ftotal += $f->total;
                $fdiscount += $f->discount;
                $fgrand += $f->grand_total;
            }


            

            $voucher = Voucher::create([
                'student_id' => $sts,
                'date_month' => $end,
                'date_start' => $start,
                'due_date' => $due,
                'due_amount' => $fgrand,
                'discount' => $fdiscount,
                'total' => $ftotal,
                'grand_total' => $fgrand,
            ]);


            if($selectedFees){
                foreach($selectedFees as $tg){
                    
            $fgh=Fee::where('id',$tg)->first();
    
            $fgh->name;
            $fgh->amount;
    
            //$fgrand += $fgh->amount;
    
            Student_voucher::create([
                'fee_id' => $tg,
                'student_id' => $sts,
                'voucher_id' => $voucher->id,
                'discount' => '0',
                'total' => $fgh->amount,
                'grand_total' => $fgh->amount,
                'due' => $fgh->amount,
            ]);
    
            $fgrand2 += $fgh->amount;


            
    
            
                }
                $c=Voucher::where('id',$voucher->id)->first();
           $c->due_amount=$c->due_amount + $fgrand2;
           $c->grand_total=$c->grand_total + $fgrand2;

           $c->save();
            }
    

            foreach ($fee as $f) {
                $feestable = Fee::where('id', $f->fee_id)->first();

                if ($feestable->type == 'monthly') {
                    Student_voucher::create([
                        'fee_id' => $f->fee_id,
                        'student_id' => $sts,
                        'voucher_id' => $voucher->id,
                        'discount' => $f->discount,
                        'total' => $f->total,
                        'grand_total' => $f->grand_total,
                        'due' => $f->grand_total,
                    ]);


                } elseif ($feestable->type == 'one-time') {
                    $vty = Student_voucher::where('fee_id', $f->fee_id)->where('student_id', $sts)->first();
                    if (!$vty) {
                        Student_voucher::create([
                            'fee_id' => $f->fee_id,
                            'student_id' => $sts,
                            'voucher_id' => $voucher->id,
                            'discount' => $f->discount,
                            'total' => $f->total,
                            'grand_total' => $f->grand_total,
                            'due' => $f->grand_total,
                            'status' => 'Unpaid',
                        ]);
                    }
                    else{
                        $vgs = Voucher::where('id',$voucher->id)->first();
                        

                        $vgs->discount=$vgs->discount-$f->discount;
                        $vgs->total=$vgs->total-$f->total;
                        $vgs->grand_total=$vgs->grand_total-$f->grand_total;
                        $vgs->due_amount=$vgs->grand_total;
                        $vgs->save();



                    }
                } 
                elseif ($feestable->type == 'annually') {
                    $currentYear = date('Y');
                    //dd($currentYear);
                    $vty = Student_voucher::where('fee_id', $f->fee_id)
                        ->where('student_id', $sts)
                        ->whereYear('created_at', $currentYear)
                        //->where('status', 'Paid')
                        ->first();

                    if (!$vty) {
                        Student_voucher::create([
                            'fee_id' => $f->fee_id,
                            'student_id' => $sts,
                            'voucher_id' => $voucher->id,
                            'discount' => $f->discount,
                            'total' => $f->total,
                            'grand_total' => $f->grand_total,
                            'due' => $f->grand_total,
                            'status' => 'Unpaid',
                        ]);
                    }
                    else{
                        $vgs = Voucher::where('id',$voucher->id)->first();
                        

                        $vgs->discount=$vgs->discount-$f->discount;
                        $vgs->total=$vgs->total-$f->total;
                        $vgs->grand_total=$vgs->grand_total-$f->grand_total;
                        $vgs->due_amount=$vgs->grand_total;
                        $vgs->save();





                    }
                }
            }

            

        }
        



    }

    return redirect('/student/vouchers/all')->with('success', 'Success');
}







    public function studentfeeajax($id)
    {
    $student = Students::where('id',$id)->with('class')->with('sessiont')->with('feePlans.fee')->first();
    
    $fee= Fee::all();
    
    //$st_fee=Stdudent_fee::where('student_id',$student->id)->get();

    
    return response()->json(['data' => $student]);


    }

    public function voucherfeeajax($id)
    {
    $student = Voucher::where('id',$id)->with('student_records.class')->with('student_records.sessiont')->with('fee_voucher.student_fee')->get();
    
    $fee= Fee::all();
    
    //$st_fee=Stdudent_fee::where('student_id',$student->id)->get();

    
    return response()->json(['data' => $student]);


    }
    
    
    
    //report 
    public function report() {
        return view('report');
    }
    
    public function getreport() {
        // Fetch data from the model with necessary relationships
        
        $vouchers = Voucher::with(['student_records.class', 'student_records', 'student_records.feePlans.fee', 'student_records.sessiont'])
        ->whereHas('student_records')
        
       
        ->get();
        return response()->json([
            'data' => $vouchers
        ]);
    }
    
    public function datereport(Request $request) {
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');
        $data = Voucher::with(['student_records.class', 'student_records', 'student_records.feePlans.fee', 'student_records.sessiont'])
        ->whereHas('student_records')
        
        ->whereBetween('created_at', [$start_date, $end_date])
       
        ->get();
       
    
        return response()->json([
            'data' => $data
        ]);
    }


}
