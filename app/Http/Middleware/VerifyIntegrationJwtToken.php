<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Facades\JWTAuth;

class VerifyIntegrationJwtToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->route('token'); // Pega da URL

        if (!$token) {
            return response()->json(['message' => 'Token não informado'], 401);
        }

        try {
            $payload = JWTAuth::setToken($token)->getPayload();

            $request->attributes->set('decoded_jwt', $payload->toArray());

            return $next($request);
        } catch (JWTException $e) {
            return response()->json(['message' => 'Token invalido', 'error' => $e->getMessage()], 401);
        }
    }
}
