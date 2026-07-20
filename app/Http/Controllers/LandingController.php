<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        // nanti kamu bisa bikin view landing sendiri
        // misalnya resources/views/landing.blade.php
        return view('landing'); 
    }
}
