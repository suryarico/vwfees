<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class HourMaster extends Model
{
    use HasFactory;
    protected $table = 'hours_master';
    protected $fillable = [
        'title',
        'status',
        'updated_at',
      
    ];
   
 
   
}
