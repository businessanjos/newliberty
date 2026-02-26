<?php

namespace App\Http\Controllers\Webhooks\Evolution;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Services\Evolution\StatusEvolutionService;
use App\Http\Controllers\Controller;

class EvolutionStatusController extends Controller
{
    public function receiveStatus(Request $request, $token)
    {
        (new StatusEvolutionService)->statusUpdate($request, $token);
    }
}
