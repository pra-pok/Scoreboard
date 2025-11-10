<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'team_id',
        'player_id',
        'type',
        'value'
    ];

    public function team(){
        return $this->belongsTo(Team::class);
    }
    
    public function player(){
        return $this->belongsTo(Player::class);
    }
}
