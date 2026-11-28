<?php

namespace App\Imports;

use Rap2hpoutre\FastExcel\FastExcel;
use App\Models\Students;
use App\Models\Tbclass;
use App\Models\Sessiont;


class StudentImport
{
    public function import($file)
{
    if (!file_exists($file)) {
        throw new \Exception("File not found: {$file}");
    }

    (new FastExcel)->import($file, function ($row) {
        $class = Tbclass::firstOrCreate(['name' => $row['class']]);
         $sessiont = Sessiont::firstOrCreate(['name' => $row['sessiont']]);

        $tb=Students::create([
          'sessiont_id' => $sessiont->id,
            'serial_number' => $row['serial_number'],
            'name' => $row['name'],
            'fname' => $row['fname'],
            'student_bform' => $row['student_bform'],
            'father_cnic' => $row['father_cnic'],
            'address' => $row['address'],
            'phone' => $row['phone'],
            'f_cellno' => $row['f_cellno'],
            'city' => $row['city'],
            'country' => $row['country'],
            'state' => $row['state'],
            'class_id' => $class->id,
            'gender' => $row['gender'],
        ]);
         $on= $tb->id.str_pad(rand(0,9), 3, "0", STR_PAD_LEFT);
    $random='R'.$on;
    Students::where('id', $tb->id)->update(['reg_id' => $random ]);
        
        
    });
    
    
    
}

}
