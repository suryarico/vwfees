<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class FreeDoorstep extends Model
{
    use HasFactory;
    protected $table = 'freedoorsteps';
    protected $fillable = [
     'fullname', 'pan_number', 'state_id', 'district_id', 'tahshil_id', 'mobile', 'otp' , ' otp_verify','updated_at'
    ];
   
    /** 
     * Write code on Method
     *
     * @return response()
     */
  
   
}
