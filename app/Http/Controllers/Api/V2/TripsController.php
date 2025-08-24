<?php

namespace App\Http\Controllers\Api\V2;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class TripsController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        // TODO: implémenter recherche / liste des voyages (pagination, filtres)
        return response()->json([
            'data' => [],
            'meta' => ['message' => 'Trips index placeholder'],
        ]);
    }

    public function show(string $id): JsonResponse
    {
        // TODO: implémenter détail voyage
        return response()->json([
            'data' => ['id' => $id],
            'meta' => ['message' => 'Trip detail placeholder'],
        ]);
    }

    public function seats(string $id): JsonResponse
    {
        // TODO: implémenter disponibilité des sièges pour une instance donnée
        return response()->json([
            'data' => ['trip_id' => $id, 'seats' => []],
            'meta' => ['message' => 'Trip seats placeholder'],
        ]);
    }
}
