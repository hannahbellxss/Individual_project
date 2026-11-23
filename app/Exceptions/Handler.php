<?php

namespace App\Exceptions;

use App\Traits\ApiResponses;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class Handler extends ExceptionHandler
{
    use ApiResponses;

    public function render($request, Throwable $e): Response
    {
        $response = parent::render($request, $e);

        if (! $request->is('api', 'api/*') || ! $response instanceof JsonResponse || $response->getStatusCode() < 400) {
            return $response;
        }

        $status = $response->getStatusCode();
        $message = $status >= 500
            ? (Response::$statusTexts[$status] ?? 'Server Error')
            : ($response->getData(true)['message'] ?? Response::$statusTexts[$status] ?? 'Request failed.');

        $errors = [];
        if ($e instanceof ValidationException) {
            foreach ($e->errors() as $field => $messages) {
                foreach ($messages as $fieldMessage) {
                    $errors[] = ['status' => $status, 'message' => $fieldMessage, 'source' => $field];
                }
            }
        }

        $formatted = $this->error($errors ?: [
            ['status' => $status, 'message' => $message, 'source' => ''],
        ], $status);

        return $response->setData($formatted->getData(true));
    }
}
