<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sitemanagement extends Model
{
    use HasFactory;
    protected $table = 'site_management';
    protected $fillable = ['title', 'logo', 'youtube', 'facebook', 'linkedin', 'whatsapp', 'tollfree', 'email'];
}
