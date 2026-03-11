<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tournement extends Model
{
    protected $table = 'tournement';

    protected $fillable = [
        'name',
        'start_datetime'
    ];
}
