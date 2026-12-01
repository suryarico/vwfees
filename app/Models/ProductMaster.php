<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ProductMaster extends Model
{
    use HasFactory;
    protected $table = 'product_master';
    protected $fillable = [
        'title',
        'status',
        'description',
      
    ];
    protected static function boot()
    {
        parent::boot();

        static::created(function ($product_master) {
            $product_master->slug = $product_master->createSlug($product_master->title);
            $product_master->save();
        });
    }

    /** 
     * Write code on Method
     *
     * @return response()
     */
    private function createSlug($product_master)
    {
        if (static::whereSlug($slug = Str::slug($product_master))->exists()) {
            $max = static::whereTitle($product_master)->latest('id')->skip(1)->value('slug');

            if (is_numeric($max[-1])) {
                return preg_replace_callback('/(\d+)$/', function ($mathces) {
                    return $mathces[1] + 1;
                }, $max);
            }

            return "{$slug}-2";
        }

        return $slug;
    }
}
