<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class StateMaster extends Model
{
    use HasFactory;
    protected $table = 'states';
    protected $fillable = [
        'name',
        'country_id',
    ];
   
    /** 
     * Write code on Method
     *
     * @return response()
     */
  
   
}
