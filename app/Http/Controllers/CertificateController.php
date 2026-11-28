<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function index()
    {
        $certificates = Certificate::all();
        return view('certificates', compact('certificates'));
    }

    public function create()
    {
        return view('create_certificates');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required',
            'recipient' => 'required',
            'types' => 'required',
            'description' => 'required'
        ]);
    
        Certificate::create($validatedData);
    
        return redirect()->route('certificates.index')->with('message', 'Certificate created successfully!');
    }
    public function edit($id)
    {
        
        $certificate = Certificate::findOrFail($id);

        
        return view('edit_certificate', compact('certificate'));
    }
    
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'title' => 'required',
            'recipient' => 'required',
            'types' => 'required',
            'description' => 'required'
        ]);
    
        $certificate = Certificate::findOrFail($id);
        $certificate->update($validatedData);
    
        return redirect()->route('certificates.index')->with('message', 'Certificate updated successfully!');
    }
    
    public function destroy($id)
    {
        $certificate = Certificate::findOrFail($id);
        $certificate->delete();
    
        return redirect()->route('certificates.index')->with('message', 'Certificate deleted successfully!');
    }

    public function view($id)
    {
       
        $certificates = Certificate::where('id', $id)->first();

        return view('view_certificate', compact('certificates'));
    }
    
}
