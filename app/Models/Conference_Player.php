<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conference_Player extends Model
{
    protected $table = 'conferences_players';

    protected $fillable = [
        'conference_id',
        'conference',
        'player_id',
        'players'

     ];
}
