<?php

namespace App\Http\Controllers;
use App\Models\Students;
use App\Models\Teacher;
use App\Models\Voucher;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Make sure this is imported
use Illuminate\Support\Facades\Hash;
use App\Models\User;


class DashboardController extends Controller
{

  
    
    

    public function index()
{
   
        $studentCount = Students::count(); 
        $teacherCount = Teacher::count();

        $maleCount = Students::where('gender', 'male')->count();
        $femaleCount = Students::where('gender', 'female')->count();


        $paidVoucherCount = Voucher::where('status', 'Paid')
        ->count();
        $unpaidVoucherCount = Voucher::where('status', 'unpaid')
        ->count();
        $monthlyVoucherSums = Voucher::selectRaw('DATE_FORMAT(date_month, "%Y-%m") as month, SUM(grand_total) as total')
        ->groupBy('month')
        ->orderBy('month')  // Ensure data is ordered by month
        ->get()
        ->mapWithKeys(function ($item) {
            return [$item->month => $item->total];
        });


        $accounts = Account::select('total', 'paid', 'profit', 'profit_percentage', 'month')->get();
 
       
       
    

    return view('dashboard', compact('studentCount','teacherCount','paidVoucherCount' ,'unpaidVoucherCount' ,'monthlyVoucherSums','accounts','maleCount', 'femaleCount'));
    
}
public function getVouchers(Request $request)
{
    // Fetch vouchers with related student records and class information, 
    // only where status is 'unpaid' or 'partial'
    $vouchers = Voucher::with(['student_records.class']) // Eager load relationships
        ->whereIn('status', ['unpaid', 'partial']) // Filter by status
        ->select('id', 'total', 'due_amount', 'student_id', 'status') // Include relevant fields
        ->get();

    // Format the data for DataTables
    return datatables()->of($vouchers)
        ->addColumn('student_name', function ($voucher) {
            return $voucher->student_records->name; // Fetch the student's name
        })
        ->addColumn('class_name', function ($voucher) {
            return $voucher->student_records->class->name; // Fetch the class name
        })
        ->make(true);
}


/*public function getVouchers(Request $request)
{
    $vouchers = Voucher::with(['student_records.class', 'student_records', 'student_records.feePlans.fee', 'student_records.session'])
        ->whereHas('student_records')
        ->select('id', 'total', 'due_amount') // Only select relevant columns
        ->get();

    // Format the data for DataTables
    return datatables()->of($vouchers)->make(true);
}*/

   /* public function index()
    {

       return view('dashboard');

    }
    public function index($id)
{
   
        $studentCount = Students::where('id', $id)
                                ->with('class', 'sessiont', 'feePlans')
                                ->count();
    return view('dashboard', compact('studentCount'));
}*/

  
    public function settings()
{
    $user=Auth::user();
    return view('settings',compact('user'));
}

public function updatesettings(Request $request)
{
    $validatedData = $request->validate([
        'name' => 'nullable',
        'email' => 'nullable',
        'password' => 'nullable',
        'school_name' => 'nullable',
        
    ]);
    $id=Auth::user()->id;

    $cust = User::findOrFail($id);
    $cust->name = $validatedData['name'];
    $cust->email = $validatedData['email'];
    if(isset($request->password))
    {
    $cust->password = Hash::make($validatedData['password']);
    }
    $cust->school_name = $validatedData['school_name'];
    
if (isset($request->image)) 
        {
        $r=$request->image;
        $image = time().'.'.$r->getClientOriginalExtension();
        $r->move(public_path('/students'), $image);

$cust->image=$image;
 }

 
    $cust->save();

    return redirect()->back()->with(['success'=>'Updated Successfully..!!! ']);
}
}
