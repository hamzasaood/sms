<?php

namespace App\Http\Controllers;
use App\Models\Tbclass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class ClassController extends Controller
{
    public function index()
    {
        $class = Tbclass::paginate(20);
       
       
       return view('class',compact('class'));


    }


    

    public function addclass()
    {
       // $class = Tbclass::paginate(2);
       
       
       return view('addclass');


    }


    public function save(Request $request)
    {
       // $class = Tbclass::paginate(2);

       $validator = Validator::make($request->all(), [
        'class'     => 'required',
        
        
    ]);
    
if($validator->fails()) {

        return redirect()->back()->with('error', $validator->errors());

} else {

    $tb = Tbclass::create([
        'name' => $request->input('class'),
        'status'     =>  '1',
        
    ]);
       
       
    return redirect()->route('class')->with('message', 'Successfully Saved !!!');

     }


    }

    public function editclass($id)
    {
       $class = Tbclass::findOrFail($id);
       
       
       return view('editclass',compact('class'));


    }

    public function updateclass(Request $request)
    {
        //validate data
        
$book = Tbclass::where('id',$request->id)->update([
                'name'     => $request->class,
                'status'   => $request->status
                
            ]);
if ($book) {
              
		
    return redirect()->route('class')->with('message', 'Successfully Updated !!!');
		 }
            
			
			else {
                return redirect()->back()->with('error', 'Failed to Update');
            }

        

}


public function deleteclass($id)
    {
        $contact = Tbclass::findOrFail($id);
        $contact->delete();
if ($contact) {
           return redirect()->back()->with('message','Message deleted successfully');
}
	
	
	}

    
}
