<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MatchesController extends Controller
{
    
    public function matches() {
        return view('matches'); 
    }
}
