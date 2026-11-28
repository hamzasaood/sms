<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Students extends Model
{
    use HasFactory;

    protected $fillable = [
        'reg_id',
        'serial_number',
        'name',
       'photo',
       'fname',
       'student_bform',
       
       'father_cnic',
       'address',
       'phone',
       'f_cellno',
       'city',
       'country',
       'state',
       'class_id',
       'status',
       'gender',
       'sessiont_id'
   ];


   public function class()
   {
       return $this->belongsTo(Tbclass::class, 'class_id');
   }

   public function voucher_student()
   {
       return $this->hasMany(Voucher::class, 'student_id','id');
   }

   public function sessiont()
   {
       return $this->belongsTo(Sessiont::class, 'sessiont_id');
   }

   public function feePlans()
{
    return $this->hasMany(Stdudent_fee::class,'student_id');
}

}
