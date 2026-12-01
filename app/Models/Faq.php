<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Faq extends Model
{
    use HasFactory;
    protected $table = 'faqs';
    protected $fillable = [
        'faq_page_id',
        'question',
        'answer',
        'updated_at',
      
    ];
   
 
   
}
