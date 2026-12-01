<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MatchData extends Model
{
    protected $table = 'match_data';
    protected $fillable = [
        'match_name',
        'ball_type',
        'overs',
        'total_fees',
        'match_date'
    ];

    public function playerFees()
    {
        return $this->hasMany(
            MatchPlayerFee::class,
            'match_id',
            'id'
        );
    }
    public function fees()
    {
        return $this->hasMany(MatchPlayerFee::class, 'match_id');
    }
}