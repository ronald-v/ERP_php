<?php

namespace App\Http\Controllers;

use App\Services\BusinessService;
use Illuminate\Http\JsonResponse;

class BusinessController extends Controller
{
    public function __construct(private BusinessService $service) {}

    public function getBusinesses(): JsonResponse
    {
        $data = $this->service->getBusinesses();
        return response()->json(['success' => true, 'data' => $data], 200);
    }

    public function getDataBusiness(string $id): JsonResponse
    {
        $data = $this->service->getDataBusiness($id);
        if (!$data) return response()->json(['success' => false, 'message' => 'No encontrado'], 404);
        return response()->json(['success' => true, 'data' => $data], 200);
    }

    public function getBusiness(string $email): JsonResponse
    {
        $user = $this->service->getBusiness($email);
        if (!$user) return response()->json(['success' => false, 'message' => 'No encontrado'], 404);
        return response()->json(['success' => true, 'data' => $user], 200);
    }
}
