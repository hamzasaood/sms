<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sessiont extends Model
{
    use HasFactory;

    protected $fillable = [
       
        'name',
     
   ];
   public function students()
    {
        return $this->hasMany(Students::class, 'sessiont_id');
    }
}
