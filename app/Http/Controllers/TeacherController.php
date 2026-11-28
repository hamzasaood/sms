<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Log;

use App\Models\Teacher;
use App\Models\Voucher;
use App\Models\Account;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function teacher()
    {
        $teachers = Teacher::all();
        return view('teacher', compact('teachers'));
    }
    
  
    public function ajaxteacher()
    {
        $teachers = Teacher::select(['id', 'name', 'fname', 'cellno', 'subject', 'gender', 'salary', 'qualification']);

        return datatables()->of($teachers)
            ->addColumn('action', function ($teacher) {
                return '
                    <a href="'.route('editteacher', $teacher->id).'" class="btn btn-warning btn-sm" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="'.route('deletet', $teacher->id).'" method="POST" style="display:inline;">
                        '.csrf_field().'
                        '.method_field('DELETE').'
                        <button type="submit" class="btn btn-danger btn-sm" title="Delete" onclick="return confirm(\'Are you sure you want to delete this record?\');">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </form>
                ';
            })
            ->make(true);
    }


    public function addteacher()
    {
        return view('addteacher');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required',
            'fname' => 'required',
            'gender' => 'required',
            'cnic' => 'required',
            'address' => 'required',
            'cellno' => 'required',
            'city' => 'required',
            'qualification' => 'required',
            'salary' => 'required',
            'subject' => 'required',
            //'photo' => 'required|image',
        ]);

       // $photoPath = $request->file('photo')->store('photos', 'public');
       // $validatedData['photo'] = $photoPath;

        Teacher::create($validatedData);

        return redirect()->route('teacher')->with('message', 'Teacher added successfully.');
    }

    public function editteacher($id)
    {
        $teachers = Teacher::findOrFail($id);
        $tch = Teacher::where('id',$id)->get();
        return view('editteacher', compact('tch','teachers'));
    }

    public function updateteacher(Request $request, $id)
    {
        $teachers = Teacher::findOrFail($id);

        $validatedData = $request->validate([
            'name' => 'required',
            'fname' => 'required',
            'gender' => 'required',
            'cnic' => 'required',
            'address' => 'required',
            'cellno' => 'required',
            'city' => 'required',
            'qualification' => 'required',
            'salary' => 'required',
            'subject' => 'required',
            //'photo' => 'nullable|image',
        ]);

        $teachers->update($validatedData);

        return redirect()->route('teacher')->with('message', 'Teacher  updated successfully.');
    }

    public function deletet($id)
    {
        $teachers = Teacher::findOrFail($id);
        $teachers->delete();

        return redirect()->route('teacher')->with('message', 'Teacher deleted successfully.');
    }


    //expensses 


/*public function showExpensesPage()
{
    $totalSalary = Teacher::sum('salary');
    $totalvoucher = Voucher::sum('grand_total');
    return view('expenses', compact('totalSalary','totalvoucher'));
}*/
public function showExpensesPage(Request $request)
{
    $selectedMonth = $request->input('month') ?? date('Y-m'); // Default to the current month if no month is selected

    $totalSalary = Teacher::sum('salary');

    // Filter vouchers based on the selected month
    $totalVoucher = Voucher::where('date_month', $selectedMonth)
                           
                            ->sum('grand_total');

    return view('expenses', compact('totalSalary', 'totalVoucher', 'selectedMonth'));
}
public function fetchData(Request $request)
{
    $selectedMonth = $request->input('month');

    $totalSalary = Teacher::sum('salary');

    $totalVoucher = Voucher::where('date_month', $selectedMonth)
                           
                            ->sum('grand_total');

    return response()->json([
        'totalSalary' => $totalSalary,
        'totalVoucher' => $totalVoucher,
    ]);
}


public function save(Request $request)
{
    Log::info($request->all()); // Log the request data

    $request->validate([
        'salary' => 'required|numeric',
        'building_rent' => 'required|numeric',
        'electricity_bill' => 'required|numeric',
        'other_expenses' => 'required|numeric',
        'total' => 'required|numeric',
        'paid' => 'required|numeric',
        'profit' => 'required|numeric',
        'profit_percentage' => 'required|numeric',
        'month' => 'required|date_format:Y-m', // Validate the month field

    ]);

    $account = new Account();
    $account->salary = $request->input('salary');
    $account->building_rent = $request->input('building_rent');
    $account->electricity_bill = $request->input('electricity_bill');
    $account->other_expenses = $request->input('other_expenses');
    $account->total = $request->input('total');
    $account->paid = $request->input('paid');
    $account->profit = $request->input('profit');
    $account->profit_percentage = $request->input('profit_percentage');
    $account->month = $request->input('month'); // Save the month field

    $account->save();

    return redirect()->back()->with('success', 'Expense saved successfully!');
}

public function accounts()
{
    $accounts = Account::all();
    return view('accounts', compact('accounts'));
}
}

