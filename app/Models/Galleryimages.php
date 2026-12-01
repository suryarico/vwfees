<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Galleryimages extends Model
{
    use HasFactory;
    protected $table = 'galleryimages';
    protected $fillable = ['model_id', 'images'];
}
