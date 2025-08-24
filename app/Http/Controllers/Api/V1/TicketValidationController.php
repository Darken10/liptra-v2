<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TicketValidationController extends Controller
{
    public function verify(string $codeOrNumber): JsonResponse
    {
        return response()->json(['data' => ['input' => $codeOrNumber], 'meta' => ['message' => 'V1 ticket verify placeholder']]);
    }

    public function validateTicket(Request $request): JsonResponse
    {
        return response()->json(['message' => 'V1 ticket validate placeholder']);
    }
}
