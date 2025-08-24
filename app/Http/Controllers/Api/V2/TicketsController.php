<?php

namespace App\Http\Controllers\Api\V2;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class TicketsController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return response()->json(['data' => [], 'meta' => ['message' => 'Tickets index placeholder']]);
    }

    public function show(string $id): JsonResponse
    {
        return response()->json(['data' => ['id' => $id], 'meta' => ['message' => 'Ticket detail placeholder']]);
    }

    public function store(Request $request): JsonResponse
    {
        return response()->json(['data' => [], 'meta' => ['message' => 'Ticket store placeholder']], 201);
    }

    public function cancel(string $id): JsonResponse
    {
        return response()->json(['message' => 'Ticket cancel placeholder']);
    }

    public function transfer(string $id, Request $request): JsonResponse
    {
        return response()->json(['message' => 'Ticket transfer placeholder']);
    }

    public function qrCode(string $id): JsonResponse
    {
        return response()->json(['data' => ['id' => $id, 'qr' => null], 'meta' => ['message' => 'Ticket QR placeholder']]);
    }
}
