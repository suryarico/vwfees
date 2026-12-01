<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Settings extends Model
{
    use HasFactory;
    protected $table = 'site_settings';
    protected $fillable = ['title', 'logo', 'youtube', 'facebook', 'linkedin', 'whatsapp', 'tollfree', 'email'];

}
