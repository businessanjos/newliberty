<?php

namespace App\Http\Controllers;

use App\Models\LostReasonNegotiation;
use Illuminate\Http\Request;

class LostReasonNegotiationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('lost_reason_negotiation.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(LostReasonNegotiation $lostReasonNegotiation)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LostReasonNegotiation $lostReasonNegotiation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LostReasonNegotiation $lostReasonNegotiation)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LostReasonNegotiation $lostReasonNegotiation)
    {
        //
    }
}
