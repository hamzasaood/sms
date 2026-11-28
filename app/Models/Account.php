<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use HasFactory;
    protected $fillable = [
        'salary',
        'building_rent', 
        'electricity_bill',
        'other_expenses', 
        'total',
        'paid',
        'profit',
        'profit_percentage'
       
   ];
}
