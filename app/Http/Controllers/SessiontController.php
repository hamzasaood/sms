<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sessiont;
use Illuminate\Support\Facades\Validator;

class SessiontController extends Controller
{
    

    public function index()
    {
        $class = Sessiont::all();
       
       
       return view('session',compact('class'));


    }


    

    public function addsession()
    {
       // $class = Tbclass::paginate(2);
       
       
       return view('addsession');


    }


    public function save(Request $request)
    {
       // $class = Tbclass::paginate(2);

       $validator = Validator::make($request->all(), [
        'name'     => 'required|regex:/^\d{4}-\d{4}$/',
        
        
    ]);
    
if($validator->fails()) {

        return redirect()->back()->with('error', $validator->errors());

} else {

    $tb = Sessiont::create([
        'name' => $request->input('name'),
       // 'status'     =>  '1',
        
    ]);
       
       
    return redirect()->route('session')->with('message', 'Successfully Saved !!!');

     }


    }

    public function editsession($id)
    {
       $class = Sessiont::findOrFail($id);
       
       
       return view('editsession',compact('class'));


    }

    public function updatesession(Request $request)
    {
        //validate data

        $validator = Validator::make($request->all(), [
            'name'     => 'required|regex:/^\d{4}-\d{4}$/',
            
            
        ]);
        
    if($validator->fails()) {
    
            return redirect()->back()->with('error', $validator->errors());
    
    } else {
        
$book = Sessiont::where('id',$request->id)->update([
                'name'     => $request->name,
               
                
            ]);
if ($book) {
              
		
    return redirect()->route('session')->with('message', 'Successfully Updated !!!');
		 }
            
			
			else {
                return redirect()->back()->with('error', 'Failed to Update');
            }

    }

}


public function deletesession($id)
    {
        $contact = Sessiont::findOrFail($id);
        $contact->delete();
if ($contact) {
           return redirect()->back()->with('message','Message deleted successfully');
}
	
	
	}
}
