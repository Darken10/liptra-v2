<?php

namespace App\Http\Controllers\Api\V2;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class ArticlesController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return response()->json(['data' => [], 'meta' => ['message' => 'Articles index placeholder']]);
    }

    public function show(string $id): JsonResponse
    {
        return response()->json(['data' => ['id' => $id], 'meta' => ['message' => 'Article detail placeholder']]);
    }

    public function like(string $id): JsonResponse
    {
        return response()->json(['message' => 'Article like placeholder']);
    }

    public function commentsIndex(string $id): JsonResponse
    {
        return response()->json(['data' => [], 'meta' => ['message' => 'Article comments index placeholder']]);
    }

    public function commentsStore(string $id, Request $request): JsonResponse
    {
        return response()->json(['data' => [], 'meta' => ['message' => 'Article comment store placeholder']], 201);
    }

    public function categories(): JsonResponse
    {
        return response()->json(['data' => [], 'meta' => ['message' => 'Article categories placeholder']]);
    }
}
