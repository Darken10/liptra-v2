<?php

namespace App\Http\Controllers\Api\V2;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class NotificationsController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return response()->json(['data' => [], 'meta' => ['message' => 'Notifications index placeholder']]);
    }

    public function markAsRead(Request $request): JsonResponse
    {
        return response()->json(['message' => 'mark-as-read placeholder']);
    }

    public function markAllAsRead(Request $request): JsonResponse
    {
        return response()->json(['message' => 'mark-all-as-read placeholder']);
    }

    public function destroy(string $id): JsonResponse
    {
        return response()->json(['message' => 'notification delete placeholder']);
    }

    public function destroyAll(): JsonResponse
    {
        return response()->json(['message' => 'notifications delete-all placeholder']);
    }
}
