<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class PaymentController extends Controller
{
    public function process(Request $request, string $provider): JsonResponse
    {
        // TODO: déléguer au service de paiement selon $provider
        return response()->json([
            'provider' => $provider,
            'status' => 'pending',
            'message' => 'Payment process placeholder',
        ], 202);
    }
}
