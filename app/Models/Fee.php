<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fee extends Model
{
    use HasFactory;


    protected $fillable = [
       
        'name',
        'type_id',
        'amount',
        'type',
        'status',

     
   ];

   public function feePlans()
{
    return $this->hasMany(Student_fee::class, 'fee_id','id');
}
public function student_voucher()
{
    return $this->hasMany(Student_voucher::class,'fee_id','id');
}


}
