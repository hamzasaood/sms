<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student_voucher extends Model
{
    use HasFactory;

    protected $fillable = [
        'fee_id',
       'voucher_id',
       'student_id',
       'paid',
       'due',
       'total',
       'discount',
       'grand_total',
       'status'
   ];


   public function voucher()
{
    return $this->belongsTo(Voucher::class,'voucher_id','id');
}
public function student_fee()
{
    return $this->belongsTo(Fee::class,'fee_id','id');
}
}
