<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MonControleur extends Controller
{
    public function matches() {
        return view('matches');
        }
}
