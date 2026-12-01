<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;



class MatchPlayerFee extends Model
{
    protected $fillable = [
        'match_id',
        'player_id',
        'actual_fee',
        'paid_fee',
        'pending_fee',
        'payment_status'
    ];

    public function match()
    {
        return $this->belongsTo(
            MatchData::class,
            'match_id',
            'id'
        );
    }

    public function player()
    {
        return $this->belongsTo(
            Player::class,
            'player_id',
            'id'
        );
    }
}