<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponses
{
    public function error(string|array $message, int $status): JsonResponse
    {
        $errors = is_array($message) ? $message : [
            [
                'status' => $status,
                'message' => $message,
            ]
        ];

        return response()->json([
            'errors' => $errors,
        ], $status);
    }

    public function notAuthorized(string $message = 'You are not authorized to perform this action.'): JsonResponse
    {
        return $this->error($message, 403);
    }
}