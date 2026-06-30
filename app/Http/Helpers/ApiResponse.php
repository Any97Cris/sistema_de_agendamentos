<?php

namespace App\Http\Helpers;

use Illuminate\Http\JsonResponse;

class ApiResponse
{
    public static function success(mixed $data, string $message = 'OK', int $code = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data'    => $data,
        ], $code);
    }

    public static function created(mixed $data, string $message = 'Criado com sucesso'): JsonResponse
    {
        return self::success($data, $message, 201);
    }

    public static function error(string $message, int $code = 400, array $errors = []): JsonResponse
    {
        $body = [
            'success' => false,
            'message' => $message,
        ];

        if (! empty($errors)) {
            $body['errors'] = $errors;
        }

        return response()->json($body, $code);
    }

    public static function notFound(string $message = 'Recurso não encontrado'): JsonResponse
    {
        return self::error($message, 404);
    }

    public static function forbidden(string $message = 'Acesso não permitido'): JsonResponse
    {
        return self::error($message, 403);
    }
}
