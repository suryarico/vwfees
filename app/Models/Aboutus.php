<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aboutus extends Model
{
    use HasFactory;
    protected $table = 'aboutus';
    protected $fillable = [
        'bannertitle',
        'bannerimage',
        'righttitle1',
        'rightsubtitle1',
        'rightcontent1',
        'rightimage1',
        'righttitle2',
        'rightsubtitle2',
        'rightcontent2',
        'rightimage2',
        'righttitle3',
        'rightsubtitle3',
        'rightcontent3',
        'rightimage3',
        'created_at',
    ];
}
