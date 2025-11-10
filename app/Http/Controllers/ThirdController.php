<?php

namespace App\Http\Controllers;

use App\Services\ThirdService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ThirdController extends Controller
{
    public function __construct(private ThirdService $service) {}

    public function cu(Request $request): JsonResponse
    {
        $payload = $request->all();
        $payload['opt'] = (int)($payload['opt'] ?? 0);

        [$ok, $msg] = $this->service->cu($payload);
        return $ok
            ? response()->json(['success' => true, 'message' => $msg], 200)
            : response()->json(['success' => false, 'message' => $msg], 422);
    }

    public function getList(int $opt, string $nitThree): JsonResponse
    {
        $data = $this->service->getList($opt, $nitThree);
        return response()->json(['success' => true, 'data' => $data], 200);
    }

    public function deleteList(int $opt, string $id, string $nitThree): JsonResponse
    {
        $ok = $this->service->deleteList($opt, $id, $nitThree);
        return $ok
            ? response()->json(['success' => true, 'message' => 'Eliminado'], 200)
            : response()->json(['success' => false, 'message' => 'No fue posible eliminar'], 409);
    }

    public function getThird(string $id): JsonResponse
    {
        $data = $this->service->getThird($id);
        if (!$data) return response()->json(['success' => false, 'message' => 'No encontrado'], 404);
        return response()->json(['success' => true, 'data' => $data], 200);
    }
}
