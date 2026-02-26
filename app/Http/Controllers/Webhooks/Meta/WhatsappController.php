<?php

namespace App\Http\Controllers\Webhooks\Meta;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

class WhatsappController extends Controller
{
    public function handle(Request $request)
    {
        Log::info($request->all());
    }
}
