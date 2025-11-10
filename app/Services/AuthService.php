<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Tymon\JWTAuth\Facades\JWTFactory;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Helpers\Crypto;

class AuthService
{
    public function login(string $email, string $password, string $business): ?string
    {
        $emailD = Crypto::decrypt($email) ?? $email;
        $passwordD = Crypto::decrypt($password) ?? $password;
        $businessD = Crypto::decrypt($business) ?? $business;

        $res = DB::select('CALL sps_login(?, ?, ?)', [$emailD, $passwordD, $businessD]);
        if (empty($res)) {
            return null;
        }
        
        // Generar token con claims personalizados (sin depender de tabla users)
        $payload = JWTFactory::customClaims([
            'sub'    => $emailD,
            'email'  => $emailD,
            'empresa'=> $businessD,
        ])->make();

        return JWTAuth::encode($payload)->get();
        
    }
}
