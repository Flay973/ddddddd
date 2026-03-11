<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Follow extends Model
{
    
    protected $table = 'follows';

    protected $fillable = [
        'user_id',
        'user',
        'team_id',
        'team',
    ];
}
