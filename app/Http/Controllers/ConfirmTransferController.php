<?php

namespace App\Http\Controllers;

class ConfirmTransferController extends Controller
{
    public function index()
    {
        if (auth()->user()->hasRole('staff') && auth()->user()->manager == 1) {
            return view('confirm_transfers.index'); 
        }
        else {
            return redirect()->route('dashboard');
        } 
    }
}
