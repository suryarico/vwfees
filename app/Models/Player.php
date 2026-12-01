<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    protected $fillable = [
        'name',
        'mobile',
        'status'
    ];

    public function matchFees()
    {
        return $this->hasMany(MatchPlayerFee::class);
    }
}