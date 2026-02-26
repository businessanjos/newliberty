<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AccountsController extends Controller
{
    public function index()
    {
        // if(!auth()->user()->type_of_person) {
        //     return redirect()->to(route('profile.show'));
        // }

        return view('accounts.index');
    }
}
