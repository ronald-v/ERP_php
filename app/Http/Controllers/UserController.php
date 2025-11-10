<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    public function __construct(private UserService $service) {}

    public function getUser(string $email, string $business): JsonResponse
    {
        $user = $this->service->getUser($email, $business);
        if (!$user) return response()->json(['success' => false, 'message' => 'No encontrado'], 404);
        return response()->json(['success' => true, 'data' => $user], 200);
    }
}
