<?php
namespace App\Http\Controllers;

use App\Models\Company;
use App\Services\Google\GoogleCalendarService;
use Illuminate\Http\Request;

class AITrainingController extends Controller
{
    public function index()
    {
        return view('ai-training');
    }

    public function store(Request $request)
    {
        // You can handle form submission here
        // Example: $request->input('field_1') for Assistant Data

        return back()->with('success', 'AI Training saved successfully!');
    }
}
