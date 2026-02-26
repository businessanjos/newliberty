<?php

namespace App\Http\Controllers;

class ManageCustomFieldsController extends Controller
{
    public function index()
    {
        return view('contacts.manage-custom-fields.index');  
    }

    public function create()
    {
        return view('contacts.manage-custom-fields.create');
    }
    
    public function edit($id)
    {
        return view('contacts.manage-custom-fields.edit', compact('id'));  
    }
}
