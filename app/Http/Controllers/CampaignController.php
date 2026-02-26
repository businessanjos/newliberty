<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Services\Campaign\CampaignService;

class CampaignController extends Controller
{
    public function __construct(protected CampaignService $campaignService)
    {}

    public function create()
    {
        return view('campaigns.create.index');
    }

    public function store()
    {

    }

    public function index()
    {
        return view('campaigns.index.index');
    }

    public function edit()
    {

    }

    public function update()
    {

    }

    public function destroy()
    {

    }
}
