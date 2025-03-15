<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DevController
{
    public function index(){
        return view('dev');
    }
}
