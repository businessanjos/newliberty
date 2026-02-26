<?php

namespace App\Services\Integration;

use App\Models\Company;
use Tymon\JWTAuth\Facades\JWTAuth;

class JwtIntegrationService
{
    public function generateJwtTokenIntegration(Company $company) {
        $jwtToken = JWTAuth::fromUser($company);

        return $jwtToken;
    }
}