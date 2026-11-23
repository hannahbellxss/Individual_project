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

    /**
     * @param  string|list<array{status: int, message: string, source: string}>  $errors
     */
    protected function error(string|array $errors = [], ?int $statusCode = null): JsonResponse
    {
        $status = $statusCode ?? (is_string($errors) ? 400 : ($errors[0]['status'] ?? 500));

        if ($status < 100 || $status > 599) {
            $status = 500;
        }

        $body = is_string($errors)
            ? ['message' => $errors, 'status' => $status]
            : ['errors' => $errors];

        return response()->json($body, $status);
    }

    protected function notAuthorized(string $message = 'You are not authorized to perform this action.'): JsonResponse
    {
        return $this->error([
            ['status' => 403, 'message' => $message, 'source' => ''],
        ]);
    }
}
