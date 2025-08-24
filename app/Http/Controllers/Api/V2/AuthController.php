<?php

namespace App\Http\Controllers\Api\V2;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        return response()->json(['message' => 'register placeholder']);
    }

    public function login(Request $request): JsonResponse
    {
        return response()->json(['message' => 'login placeholder']);
    }

    public function logout(Request $request): JsonResponse
    {
        return response()->json(['message' => 'logout placeholder']);
    }

    public function sendOtp(Request $request): JsonResponse
    {
        return response()->json(['message' => 'send-otp placeholder']);
    }

    public function verifyOtp(Request $request): JsonResponse
    {
        return response()->json(['message' => 'verify-otp placeholder']);
    }

    public function forgotPassword(Request $request): JsonResponse
    {
        return response()->json(['message' => 'forgot-password placeholder']);
    }

    public function resetPassword(Request $request): JsonResponse
    {
        return response()->json(['message' => 'reset-password placeholder']);
    }
}
