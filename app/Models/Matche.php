<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matche extends Model
{
     protected $table = 'matches';

    protected $fillable = [
        'id_tournament',
        'tournament',
        'id_team_a',
        'team',
        'team',
        'uploaded_at'

    ];
}
   

