<?php

namespace App\Http\Controllers;

class RequestTransferController extends Controller
{
    public function index()
    {
        if (auth()->user()->hasRole('staff') && auth()->user()->manager == 0) {
            return view('request_transfers.index'); 
        }
        else {
            return redirect()->route('dashboard');
        } 
    }
}
