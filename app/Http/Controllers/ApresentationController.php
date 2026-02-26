<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApresentationController extends Controller
{
    public function index() {
        return view('apresentation.index');
    }
}
