<?php

namespace App\Http\Controllers;

use App\Models\UserAgenda;
use App\Services\Google\GoogleCalendarService;
use Carbon\Carbon;

class ScheduleController extends Controller
{
    public function index()
    {
        return view('schedule.index');
    }
}
