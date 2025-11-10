<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(private AuthService $auth) {}

    public function login(LoginRequest $request): JsonResponse
    {
        $token = $this->auth->login($request->email, $request->password, $request->business);
        if (!$token) {
            return response()->json(['success' => false, 'message' => 'Credenciales inválidas'], 401);
        }
        return response()->json(['success' => true, 'token' => $token], 200);
    }

    public function refresh(): JsonResponse
    {
        try {
            $token = JWTAuth::parseToken()->refresh();
            return response()->json(['success' => true, 'token' => $token], 200);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'No se pudo refrescar el token'], 401);
        }
    }

    public function me(): JsonResponse
    {
        $user = auth()->user(); // con nuestro payload personalizado, puede ser null; devolvemos claims
        return response()->json(['success' => true, 'data' => JWTAuth::parseToken()->getPayload()->toArray()], 200);
    }

    public function logout(): JsonResponse
    {
        try {
            JWTAuth::parseToken()->invalidate();
            return response()->json(['success' => true, 'message' => 'Logout OK'], 200);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Token inválido'], 401);
        }
    }
}
