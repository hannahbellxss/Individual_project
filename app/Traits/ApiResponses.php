<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponses
{
    protected function ok(string $message, mixed $data = null): JsonResponse
    {
        return $this->success($message, $data, 200);
    }

    protected function created(string $message, mixed $data = null): JsonResponse
    {
        return $this->success($message, $data, 201);
    }

    protected function success(
        string $message,
        mixed $data = null,
        int $statusCode = 200
    ): JsonResponse {
        return response()->json([
            'data' => $data,
            'message' => $message,
            'status' => $statusCode,
        ], $statusCode);
    }

    protected function noContent(string $message = 'No content'): JsonResponse
    {
        return response()->json([
            'data' => null,
            'message' => $message,
            'status' => 204,
        ], 204);
    }

    protected function error(
        string $message,
        int $statusCode = 400,
        mixed $errors = null
    ): JsonResponse {
        $response = [
            'message' => $message,
            'status' => $statusCode,
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $statusCode);
    }

    protected function notAuthorized(string $message = 'You are not authorized to perform this action.'): JsonResponse
    {
        return $this->error($message, 403);
    }
}
