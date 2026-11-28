<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fee;
use App\Models\Feetype;

use Illuminate\Support\Facades\Validator;

class FeeController extends Controller
{
    //



    public function index()
    {
        $class = Fee::all();
       
       
       return view('fee',compact('class'));


    }

    public function getFeeDetails($id) {
        // Fetch fee details from your database based on the $id
        $fee = Fee::find($id);
    
        return response()->json($fee);
    }


    

    public function addfee()
    {
       // $class = Tbclass::paginate(2);
       
       
       return view('addfee');


    }


    public function save(Request $request)
    {
       // $class = Tbclass::paginate(2);

       $validator = Validator::make($request->all(), [
        'name'     => 'required',
        'amount' =>'required',
        'type' =>'required',
        'status'=>'required',
        
        
    ]);
    
if($validator->fails()) {

        return redirect()->back()->with('error', $validator->errors());

} else {

    $tb = Fee::create([
        'name' => $request->input('name'),
        'amount' => $request->input('amount'),
        'type'     => $request->input('type'),
       'status'     =>  $request->input('status'),
        
    ]);
       
       
    return redirect()->route('fee')->with('message', 'Successfully Saved !!!');

     }


    }

    public function editfee($id)
    {
       $class = Fee::findOrFail($id);
       
       
       return view('editfee',compact('class'));


    }

    public function updatefee(Request $request)
    {
        //validate data

      
        
$book = Fee::where('id',$request->id)->update([
                'name'     => $request->name,
                'amount'     => $request->amount,
                'type'     => $request->type,
                'status'     => $request->status,
               
                
            ]);
if ($book) {
              
		
    return redirect()->route('fee')->with('message', 'Successfully Updated !!!');
		 }
            
			
			else {
                return redirect()->back()->with('error', 'Failed to Update');
            }

    

}


public function deletefee($id)
    {
        $contact = Fee::findOrFail($id);
        $contact->delete();
if ($contact) {
           return redirect()->back()->with('message','Message deleted successfully');
}
	
	
	}








    public function feetype()
    {
        $class = Feetype::all();
       
       
       return view('fee.fee',compact('class'));


    }

    public function getfeetype($id) {
        // Fetch fee details from your database based on the $id
        $fee = Fee::find($id);
    
        return response()->json($fee);
    }


    

    public function addfeetype()
    {
       // $class = Tbclass::paginate(2);
       
       
       return view('fee.addfee');


    }


    public function savefeetype(Request $request)
    {
       // $class = Tbclass::paginate(2);

       $validator = Validator::make($request->all(), [
       
        'type' =>'required',
        
        
        
    ]);
    
if($validator->fails()) {

        return redirect()->back()->with('error', $validator->errors());

} else {

    $tb = Feetype::create([
        
        'type'     => $request->input('type'),
       
        
    ]);
       
       
    return redirect()->route('feetype')->with('message', 'Successfully Saved !!!');

     }


    }

    public function editfeetype($id)
    {
       $class = Feetype::findOrFail($id);
       
       
       return view('fee.editfee',compact('class'));


    }

    public function updatefeetype(Request $request)
    {
        //validate data

      
        
$book = Feetype::where('id',$request->id)->update([
                
                'type'     => $request->type,
               
               
                
            ]);
if ($book) {
              
		
    return redirect()->route('feetype')->with('message', 'Successfully Updated !!!');
		 }
            
			
			else {
                return redirect()->back()->with('error', 'Failed to Update');
            }

    

}


public function deletefeetype($id)
    {
        $contact = Feetype::findOrFail($id);
        $contact->delete();
if ($contact) {
           return redirect()->back()->with('message','Message deleted successfully');
}
	
	
	}
}
