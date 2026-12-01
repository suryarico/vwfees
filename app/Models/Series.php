<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Series extends Model
{
    use HasFactory;
    protected $table = 'series';
    protected $fillable = 
	[
		'title',
		'description',
		'brand_id',
		'year_id',
		'meta_title',
		'meta_keyword',
		'meta_description',
	];


	public function brand(){
		return $this->belongsTo('App\Models\Brand');
	  }
}
