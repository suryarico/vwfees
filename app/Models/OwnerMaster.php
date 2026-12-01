<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class OwnerMaster extends Model
{
    use HasFactory;
    protected $table = 'owners_masters';
    protected $fillable = [
        'title',
        'status',
        'order',
        'updated_at',
      
    ];
   
  
}
