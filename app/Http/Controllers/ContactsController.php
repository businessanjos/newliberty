<?php

namespace App\Http\Controllers;

class ContactsController extends Controller
{
    public function index()
    {
        return view('contacts.index');  
    }

    public function create()
    {
        return view('contacts.create');  
    }

}
