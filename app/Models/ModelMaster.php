<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;

class ModelMaster extends Model
{
    use HasFactory;
    protected $table = 'models';
    protected $fillable = [
        'model_type', 'brand_id', 'series_id', 'title', 'description', 'short_description', 'primary_image', 'created_at', 'updated_at', 'noofcylinder', 'hp_category', 'engine_type', 'engine_rated_rpm', 'max_torque', 'capacity_cc', 'air_filter', 'cooling_system', 'fule_type', 'bore_stroke', 'fule_pump_type', 'emission_standard', 'clutch', 'gearbox', 'gear_speed', 'forward_speed', 'reverse_speed', 'gear_lever_position', 'brakes', 'rear_axle', 'steering_type', 'steering_adjustment', 'pto_hp', 'pto_speed', 'rpm', 'fule_capacity', 'lifting_capacity', 'point3_linkage', 'hydraulic_controls', 'remote_auxillaryvalve', 'wheel_drive', 'tyre_front', 'tyre_rear', 'total_weight', 'wheel_base', 'overall_length', 'overall_width', 'ground_clearance', 'turning_radius_with_brake', 'battery', 'alternator', 'neutral_safety_switch', 'differential_lock', 'rops', 'clutch_safety_lock', 'warranty', 'instrument_cluster', 'platform', 'driver_seat', 'accessories', 'additional_features', 'is_new', 'is_populer', 'is_upcoming', 'is_mini_tractor', 'is_4wd_tractor', 'is_ac_cabin_tractor', 'status', 'is_discontinued', 'display_hp', 'product_id',
        'meta_title',
        'meta_keyword',
        'meta_description',
        'year_id',
        'order',
    ];
    protected static function boot()
    {
        parent::boot();

        // static::created(function ($brand) {
        //     $brand->slug = $brand->createSlug($brand->title);
        //     $brand->save();
        // });
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    // private function createSlug($brand)
    // {
    //     if (static::whereSlug($slug = Str::slug($brand))->exists()) {
    //         $max = static::whereTitle($brand)->latest('id')->skip(1)->value('slug');

    //         if (is_numeric($max[-1])) {
    //             return preg_replace_callback('/(\d+)$/', function ($mathces) {
    //                 return $mathces[1] + 1;
    //             }, $max);
    //         }

    //         return "{$slug}-2";
    //     }

    //     return $slug;
    // }

}
