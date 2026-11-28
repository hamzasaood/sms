<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;
    protected $fillable = [
        'student_id',
        'class_id',
        'attendance_date',
        'status'
       
   ];
   public function students()
{
    return $this->belongsTo(Students::class, 'student_id');
}
}
