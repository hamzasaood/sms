<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stdudent_fee extends Model
{
    use HasFactory;


    protected $fillable = [
        'student_id',
        
       'fee_id',
       'discount',
       'total',
       'grand_total',
       
   ];


   public function student()
{
    return $this->belongsTo(Students::class,'student_id');
}

public function fee()
{
    return $this->belongsTo(Fee::class,'fee_id','id');
}

}
