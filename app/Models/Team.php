<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = [
        'name',
        'field_side',
        'wins',
        'losses',
        'field_goal_score',
        'final_score',
        'halftime_alert_duration',
        'league_id'
    ];

    public function league(){
        return $this->belongsTo(League::class);
    }
    
    public function players(){
        return $this->hasMany(Player::class);
    }
    
    public function events(){
        return $this->hasMany(Event::class);
    }
}
