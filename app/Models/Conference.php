<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conference extends Model
{
    
    protected $table = 'conferences';

    protected $fillable = [
        'title',
        'start_date',
        'end_date',
        'id_team',
        'team',
        'id_player',
        'player',
        'id_coach'

    ];



}
