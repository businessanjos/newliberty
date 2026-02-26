<?php

namespace App\Http\Controllers\Webhooks\Evolution;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Evolution\ErrorsEvolutionService;

class EvolutionErrorsController extends Controller
{
    public function receiveErrors(Request $request)
    {
        (new ErrorsEvolutionService)->receiveErrors($request);
    }
}
