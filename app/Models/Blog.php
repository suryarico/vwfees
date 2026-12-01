<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
class Blog extends Model
{
    use HasFactory;
    protected $table = 'blog';
    protected $fillable = ['blogcategory_id', 'title', 'shortdesc', 'longdesc', 'status', 'metatitle', 'metadescription', 'metakeyword','blog_image,','cat_id','doc_id','blog_date','author','blog_type','slug','is_populer'];
	
	
	 protected static function boot()
    {
        parent::boot();

        static::created(function ($blog) {
            $blog->slug = $blog->createSlug($blog->title);
            $blog->save();
        });
    }

    /** 
     * Write code on Method
     *
     * @return response()
     */
    private function createSlug($blog)
    {
        if (static::whereSlug($slug = Str::slug($blog))->exists()) {
            $max = static::whereTitle($blog)->latest('id')->skip(1)->value('slug');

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
