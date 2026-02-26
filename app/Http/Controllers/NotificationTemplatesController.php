<?php

namespace App\Http\Controllers;

class NotificationTemplatesController extends Controller
{
    public function index()
    {
        return view('notifications_templates.index');  
    }

    public function create()
    {
        return view('notifications_templates.create');  
    }

    public function edit($notificationTemplateId)
    {
        return view('livewire.notifications_templates.partials.edit', compact('notificationTemplateId'));  
    }
 
}
