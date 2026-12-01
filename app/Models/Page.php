<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Page extends Model
{
    use HasFactory;
    protected $table = 'pages';
    protected $fillable = ['title', 'slug', 'description', 'status', 'order', 'meta_title', 'meta_keyword', 'meta_description',];
    protected static function boot()
    {
        parent::boot();

        static::created(function ($brand) {
            $brand->slug = $brand->createSlug($brand->title);
            $brand->save();
        });
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    private function createSlug($brand)
    {
        if (static::whereSlug($slug = Str::slug($brand))->exists()) {
            $max = static::whereTitle($brand)->latest('id')->skip(1)->value('slug');

            if (is_numeric($max[-1])) {
                return preg_replace_callback('/(\d+)$/', function ($mathces) {
                    return $mathces[1] + 1;
                }, $max);
            }

            return "{$slug}-2";
        }

        return $slug;
    }


    /**
     * Write code on Method
     *
     * @return response()
     */
}
