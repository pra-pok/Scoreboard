<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    protected $fillable = [
        'name',
        'goals',
        'fouls',
        'team_id'
    ];

    public function team(){
        return $this->belongsTo(Team::class);
    }
    
    public function events(){
        return $this->hasMany(Event::class);
    }
}
