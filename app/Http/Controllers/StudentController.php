<?php

namespace App\Http\Controllers;
use App\Models\Tbclass;
use App\Models\Students;
use App\Models\Sessiont;
use App\Models\Fee;
use App\Models\Attendance;
use App\Models\Stdudent_fee;
use File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\StudentImport;
use DataTables;
use ImageOptimizer;


class StudentController extends Controller
{
    public function index()
    {
    $students = Students::with('class')->with('sessiont')->get();
    
    return view('student',compact('students'));



    }

    public function index_student_fee()
    {
    $students = Students::with('class')->with('sessiont')->get();
    
    return view('student_fee',compact('students'));



    }


    public function ajaxstudents()
    {
    $students = Students::with('class')->with('sessiont')->orderBy('serial_number', 'asc')->get();
    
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
        ->addColumn('action', function ($student) {
            return view('actions', ['student' => $student])->render();
        })
        ->make(true);


    }


    public function view_student($id)
    {
    $student = Students::where('id',$id)->with('class')->with('sessiont')->with('feePlans')->get();
    
    return view('student_view',compact('student'));


    }

       
    
    

    public function getStudentsid($id)
    {

        $students = Students::with('class')->where('class_id',$id)->get();
    
        // Iterate through each student and optimize their image
       
        
        // Return the students data as a JSON response
        return response()->json($students);
    }



    public function getStudents()
    {

        $students = Students::with('class')->get();
    
        // Iterate through each student and optimize their image
       
        
        // Return the students data as a JSON response
        return response()->json($students);
    }
    



    public function studentfeeajax($id)
    {
    $student = Students::where('id',$id)->with('class')->with('sessiont')->with('feePlans.fee')->first();
    $fee= Fee::all();
    
    $st_fee=Stdudent_fee::where('student_id',$student->id)->get();

    
    return response()->json(['data' => $student]);


    }

    public function editfeeplan($id)
    {
        $student = Students::where('id',$id)->with('class')->with('sessiont')->first();
        $fee= Fee::all();
        
        $st_fee=Stdudent_fee::where('student_id',$student->id)->with('fee')->get();
        return view('edit_fee_plan', compact('fee', 'student','st_fee'));
    }



    

    

    

    public function feeupdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fee_id' => 'required|array',
            'std_id' => 'required',
        ]);
    
        if ($validator->fails()) {
            return redirect()->back()->with('error', $validator->errors());
        }
    
        $feeIds = $request->input('fee_id');
        $stdId = $request->input('std_id');
        $totalDiscounts = $request->input('total_discount');
        $totalFixed = $request->input('total_fixed');
        $totals = $request->input('total');
    
        // Get existing fee_ids associated with the student
        $existingFeeIds = Stdudent_fee::where('student_id', $stdId)->pluck('fee_id')->toArray();
    
        // Remove records for fee_ids that are not in the updated list
        $removedFeeIds = array_diff($existingFeeIds, $feeIds);
        Stdudent_fee::where('student_id', $stdId)->whereIn('fee_id', $removedFeeIds)->delete();
    
        // Loop through the arrays and update or create records
        foreach ($feeIds as $key => $feeId) {
            Stdudent_fee::updateOrCreate(
                ['fee_id' => $feeId, 'student_id' => $stdId],
                [
                    'discount' => $totalDiscounts[$key],
                    'total' => $totalFixed[$key],
                    'grand_total' => $totals[$key],
                ]
            );
        }
    
        return redirect('student/fees')->with('success', 'Success');
    }
    






    

    public function studentfee($id)
    {
    $student = Students::where('id',$id)->with('class')->with('sessiont')->first();
    $fee= Fee::all();
    
    $st_fee=Stdudent_fee::where('student_id',$student->id)->get();
if($st_fee->count()>0)
{
   
    return redirect()->back()->with('error','Already Created Fee plan for This Student');
}else{
    
    return view('create_fee_plan',compact('student','fee','st_fee'));
}

    }

    


    public function feesave(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'fee_id'     => 'required',
            'std_id'     => 'required',
           
            
            
            
        ]);
        
    if($validator->fails()) {
    
            return redirect()->back()->with('error', $validator->errors());
    
    } else {

        $feeIds = $request->input('fee_id');
        $stdId = $request->input('std_id');
        $totalDiscounts = $request->input('total_discount');
        $totalFixed = $request->input('total_fixed');
        $totals = $request->input('total');

        // Loop through the arrays and create records
        foreach ($feeIds as $key => $feeId) {
            Stdudent_fee::create([
                'fee_id' => $feeId,
                'student_id' => $stdId,
                'discount' => $totalDiscounts[$key],
                'total' => $totalFixed[$key],
                'grand_total' => $totals[$key],
            ]);
        }

    }
    
    return redirect('student/fees')->with('success','Success');


    }
    

    public function studentcard($id)
    {
        $students = Students::where('id',$id)->with('class')->get(); // Fetch the student data from your database
    
        return view('student-card', compact('students'));
    }

 
    public function CardsPrint($classId)
    {
        // Fetch students for the given class ID
        $students = Students::where('class_id', $classId)->get();
    
        // Pass the students data to the view
        return view('cardsprint', compact('students'));
    }
    
    
    
    public function studentCards()
    {
        // Fetch all classes from the database
        $classes = Tbclass::all();
        
    
        // Render the view with the classes data
        return view('student_cards', compact('classes'));
    }


    public function printableTable($id)
{
    $student = Students::where('id',$id)->with('class')->get(); // Adjust the query to fetch the data you need

    return view('student_table', compact('student'));
}




    public function addstudent()
    {
        $class = Tbclass::where('status','1')->get();
        $session=Sessiont::all();
       
       return view('addstudent',compact('class','session'));


    }


    public function promote_student()
    {
        $class = Tbclass::where('status','1')->with('students')->get();
        $student = Students::with('class')->get();
       
       
       return view('promote_student',compact('class','student'));


    }

    public function promote_student_update(Request $request)
    {
        $class = Tbclass::where('status','1')->with('students')->get();
        $student = Students::with('class')->get();
        $from=$request->from;
        $to=$request->to;

        $book = Students::where('class_id',$from)->update([
   
            
        'class_id' => $request->input('to'),
        
                    
                ]);
    if ($book) {
                  
            
        return redirect('/students/show')->with('message', 'Successfully Promoted Students !!!');
             }
             else{
       
       
        return redirect('/student/promote')->with('message', 'Not Promoted !!!');

             }
    }


    public function save(Request $request)
    {
       // $class = Tbclass::paginate(2);

       $validator = Validator::make($request->all(), [

        'name'     => 'required',
        'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Adjust the validation rules as needed.
        'fname'     => 'required',
        'class'     => 'required',
        'student_bform'     => 'required',
        'fcnic'     => 'required',
        'phone'     => 'required',
        'f_cellno'     => 'required',
        'city'     => 'required',
        'country'     => 'required',
        'state'     => 'required',
        'address'     => 'required',
        'sessiont_id' => 'required',
        'gender' => 'required'
        
        
        
    ]);
    
if($validator->fails()) {

        return redirect()->back()->with('error', $validator->errors());

} else {
    $image = time().'.'.$request->file('photo')->getClientOriginalExtension();
    $photoPath = $request->file('photo')->move(public_path('/students'),$image);
    // $request->file('photo')->store('public/students');
    //dd($request->input('fcnic'));

   
    $tb = Students::create([
        'name' => $request->input('name'),
        'photo'     =>  $image,
        'serial_number'=>$request->input('serial_number'),
        'fname' => $request->input('fname'),
        'class_id' => $request->input('class'),
        'student_bform' => $request->input('student_bform'),
        'father_cnic' => $request->input('fcnic'),
        'phone' => $request->input('phone'),
        'f_cellno' => $request->input('f_cellno'),
        'address' => $request->input('address'),
        'city' => $request->input('city'),
        'country' => $request->input('country'),
        'state' => $request->input('state'),
        'sessiont_id'=>$request->input('sessiont_id'),
        'gender'=>$request->input('gender'),
        'status' => 1,
        
    ]);
    $on= $tb->id.str_pad(rand(0,9), 3, "0", STR_PAD_LEFT);
    $random='R'.$on;

    Students::where('id', $tb->id)->update(['reg_id' => $random ]);
    
       
       
    return redirect('/students/show')->with('message', 'Successfully Saved !!!');

     }


    }

    

    public function importget()
    {
       //$std = Students::where('id',$id)->with('class')->get();
       //$class = Tbclass::where('status','1')->get();
       
       return view('importstudent');


    }

    public function import(Request $request)
{
    $request->validate([
        'file' => 'required|file|mimes:csv,xlsx',
    ]);

    $file = $request->file('file');
    $filePath = $file->store('uploads'); // Save the file to a permanent location

    // Use the saved file path
    (new StudentImport)->import(storage_path('app/' . $filePath));

    return redirect('/students/show')->with('message', 'Students imported successfully.');
}





    public function editstudent($id)
    {
       $std = Students::where('id',$id)->with('class')->with('sessiont')->get();
       $class = Tbclass::where('status','1')->get();
       $session=Sessiont::all();
       
       return view('editstudent',compact('std','class','session'));


    }

    public function updatestudent(Request $request)
    {
        //validate data

            if($request->file('photo')){
        $image = time().'.'.$request->file('photo')->getClientOriginalExtension();
    $photoPath = $request->file('photo')->move(public_path('/students'),$image);

        }
        else{
             
            $b = Students::where('id',$request->id)->first();

            $image=$b->photo;

        }
    $b = Students::where('id',$request->id)->first();
  if($b->reg_id==null){
    $on= $request->id.str_pad(rand(0,9), 3, "0", STR_PAD_LEFT);
    $random='R'.$on;
    Students::where('id', $request->id)->update(['reg_id' => $random ]);
  }
  
 
$book = Students::where('id',$request->id)->update([
   
        'name' => $request->input('name'),
        'photo'     =>  $image,
    'serial_number'=>$request->input('serial_number'),

    'fname' => $request->input('fname'),
    'class_id' => $request->input('class'),
    'student_bform' => $request->input('student_bform'),
    'father_cnic' => $request->input('fcnic'),
    'phone' => $request->input('phone'),
    'f_cellno' => $request->input('f_cellno'),
    'address' => $request->input('address'),
    'city' => $request->input('city'),
    'country' => $request->input('country'),
    'state' => $request->input('state'),
    //'reg_id' => $random,
    'sessiont_id'=>$request->input('sessiont_id'),
    'gender'=>$request->input('gender'),

    'status' => 1,
                
            ]);
           

        
            //Students::where('id', $tb->id)->update(['reg_id' => $random ]);
if ($book) {
              
		
    return redirect('/students/show')->with('message', 'Successfully Updated !!!');
		 }
            
			
			else {
                return redirect()->back()->with('error', 'Failed to Update');
            }

        

}


public function deletestudent($id)
    {
        $contact = Students::findOrFail($id);
        $contact->delete();
if ($contact) {
           return redirect()->back()->with('message','Deleted successfully');
}
	
	
	}
//attendance
public function attendance()
{
    $classes = Tbclass::all();
    $attendance = Attendance::with('students.class')->get();
    return view('attendance', compact('attendance', 'classes'));
}
public function getattendance(Request $request)
{
    $classId = $request->class_id;
    $date = $request->date; // Get the date parameter from the request

    $query = Attendance::with('students.class');

    if ($classId) {
        $query->where('class_id', $classId);
    }

    if ($date) {
        $query->whereDate('attendance_date', $date); // Filter by the attendance date
    }
    if($date && $classId){

        $query->whereDate('attendance_date', $date)->where('class_id', $classId); // Filter by the attendance date
 
    }

    $attendance = $query->get();

    return response()->json($attendance);
}






// Method to show the attendance creation view
public function create_attendance()
{
    $classes = Tbclass::all();
   

    return view('create_attendance', compact('classes'));
}


 


public function ajaxx(Request $request)
{
    try {
        $students = Students::with('class');

        if ($request->class_id) {
            $students->where('class_id', $request->class_id);
        }

        if ($request->date) {
            // Ensure you have a 'date' field in the attendance or student record
            $students->whereDate('attendance_date', $request->date);
        }

        $students = $students->get();

        $students->transform(function($student) {
            return [
                'id' => $student->id,
                'name' => $student->name,
                'class' => ['name' => $student->class->name],
                'status' => $student->status // 'present' or 'absent'
            ];
        });

        return response()->json(['data' => $students]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500); // Return error if something goes wrong
    }
}

// Method to update student attendance status
public function updateStatus(Request $request)
{
    $request->validate([
        'students' => 'required|array',
        'students.*.student_id' => 'required|exists:students,id',
        'students.*.status' => 'required|in:present,absent',
        'students.*.date' => 'required|date'
    ]);

    foreach ($request->students as $studentData) {
        // Find the student by ID
        $student = Students::find($studentData['student_id']);

        if ($student) {
            // Find existing attendance record for the student on the specific date or create a new one
            $attendance = Attendance::firstOrNew([
                'student_id' => $student->id,
                'class_id' => $student->class_id,
                'attendance_date' => $studentData['date']
            ]);

            // Update the status
            $attendance->status = $studentData['status'];
            $attendance->save();
        }
    }

    return response()->json(['message' => 'Attendance updated successfully.']);
}


}
