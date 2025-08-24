<?php

namespace App\Http\Controllers\Api\V1\Compagnie;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class VoyagesController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['data' => [], 'meta' => ['message' => 'V1 compagnie voyages index placeholder']]);
    }

    public function showWithPassagers(string $id): JsonResponse
    {
        return response()->json(['data' => ['id' => $id, 'passagers' => []], 'meta' => ['message' => 'V1 compagnie show-with-passagers placeholder']]);
    }

    public function instanceDetails(string $id): JsonResponse
    {
        return response()->json(['data' => ['id' => $id], 'meta' => ['message' => 'V1 compagnie instance-details placeholder']]);
    }
}
