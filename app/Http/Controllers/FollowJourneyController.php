<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FollowJourneyController extends Controller
{
    public function create()
    {
        return view('livewire.follow-up-rules-media.partials.create');
    }

    public function edit($journeyId)
    {
        return view('livewire.follow-up-rules-media.partials.edit', compact('journeyId'));
    }

}
