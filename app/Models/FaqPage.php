<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class FaqPage extends Model
{
    use HasFactory;
    //protected $table = 'faq_pages';
    protected $table = 'pages';
    protected $fillable = [
        'title',
        'slug',
        'updated_at',
      
    ];
   
 
   
}
