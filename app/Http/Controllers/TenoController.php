<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TenoController extends Controller
{
    public function index () {
        return view  ('teno.index');
    }
}
