<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OnboardingController extends Controller
{
    public function index()
    {
        return view('onboarding.index');
    }

    public function complete(Request $request)
    {
        $user = auth()->user();
        $user->onboarding_complete = true;
        $user->save();

        return redirect()->route('dashboard');
    }
}
