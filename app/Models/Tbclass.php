<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tbclass extends Model
{
    use HasFactory;


    protected $fillable = [
        'name',
       'status',
   ];


   public function students()
    {
        return $this->hasMany(Students::class, 'class_id');
    }
}
