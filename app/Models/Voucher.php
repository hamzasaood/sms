<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        
       'date_month',
       'date_start',
       'due_date',
       'status',
       'due_amount',
       'paid',
       'pdate',
       'total',
       'discount',
       'grand_total',
   ];

   public function fee_voucher()
{
    return $this->hasMany(Student_voucher::class,'voucher_id','id');
}

public function student_records()
    {
        return $this->belongsTo(Students::class,'student_id','id');
    }

}
