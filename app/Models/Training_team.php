<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Training_team extends Model
{
   protected $table = 'trainings_teams';

    protected $fillable = [
        'train_id',
        'trainings',
        'team_id',
        'team'
    ];
}
