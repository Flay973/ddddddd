<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Training extends Model
{
    protected $table = 'tournement';

    protected $fillable = [
        'id_team',
        'team',
        'start_datetime',
        'end_datetime',
        'localisation',
    ];
    
}
